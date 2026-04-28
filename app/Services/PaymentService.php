<?php

namespace App\Services;

use App\Models\Invoice;
use App\Models\Payment;
use Illuminate\Database\QueryException;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use InvalidArgumentException;

class PaymentService
{
    public function createPayment(Invoice $invoice, array $data): Payment
    {
        return DB::transaction(function () use ($invoice, $data) {
            $invoice->refresh();

            $amount = round((float) $data['amount'], 2);
            if ($amount <= 0) {
                throw new InvalidArgumentException('Payment amount must be greater than zero.');
            }

            if ($amount > (float) $invoice->balance_due) {
                throw new InvalidArgumentException('Payment amount cannot exceed the outstanding balance.');
            }

            $payment = Payment::create([
                'uuid' => (string) Str::uuid(),
                'invoice_id' => $invoice->id,
                'order_id' => $invoice->order_id,
                'customer_id' => $invoice->customer_id,
                'amount' => $amount,
                'method' => $data['method'],
                'status' => Payment::STATUS_COMPLETED,
                'transaction_reference' => Arr::get($data, 'transaction_reference'),
                'paid_at' => now(),
                'meta' => Arr::get($data, 'meta'),
            ]);

            $this->syncInvoiceState($invoice);

            return $payment->refresh();
        });
    }

    public function updatePayment(Payment $payment, array $data): Payment
    {
        return DB::transaction(function () use ($payment, $data) {
            $payment->update([
                'amount' => round((float) $data['amount'], 2),
                'method' => $data['method'],
                'transaction_reference' => Arr::get($data, 'transaction_reference'),
                'meta' => Arr::get($data, 'meta'),
            ]);

            $this->syncInvoiceState($payment->invoice()->firstOrFail());

            return $payment->refresh();
        });
    }

    public function refundPayment(Payment $payment): Payment
    {
        return DB::transaction(function () use ($payment) {
            $payment->update([
                'status' => Payment::STATUS_REFUNDED,
                'meta' => array_merge($payment->meta ?? [], ['refunded_at' => now()->toDateTimeString()]),
            ]);

            $this->syncInvoiceState($payment->invoice()->firstOrFail());

            return $payment->refresh();
        });
    }

    public function deletePayment(Payment $payment): void
    {
        DB::transaction(function () use ($payment) {
            $invoice = $payment->invoice()->firstOrFail();
            $payment->delete();
            $this->syncInvoiceState($invoice);
        });
    }

    public function syncInvoiceState(Invoice $invoice): Invoice
    {
        $invoice->load('payments');

        $amountPaid = (float) $invoice->payments()
            ->where('status', Payment::STATUS_COMPLETED)
            ->sum('amount');

        $balanceDue = max(0, round((float) $invoice->amount - $amountPaid, 2));

        $status = match (true) {
            $balanceDue <= 0 => Invoice::STATUS_PAID,
            $amountPaid > 0 => Invoice::STATUS_PARTIALLY_PAID,
            $invoice->due_at && now()->greaterThan($invoice->due_at) => Invoice::STATUS_OVERDUE,
            default => Invoice::STATUS_ISSUED,
        };

        $invoice->update([
            'amount_paid' => $amountPaid,
            'balance_due' => $balanceDue,
            'status' => $status,
            'paid_at' => $balanceDue <= 0 ? now() : null,
        ]);

        return $invoice->refresh();
    }
}