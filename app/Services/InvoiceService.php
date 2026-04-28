<?php

namespace App\Services;

use App\Models\Customer;
use App\Models\DailyMealRequest;
use App\Models\Invoice;
use App\Models\InvoiceLine;
use App\Models\Order;
use App\Models\Subscription;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Database\QueryException;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use InvalidArgumentException;

class InvoiceService
{
    public function generateMonthlyInvoices(string|Carbon $month, ?Customer $customer = null): Collection
    {
        $month = $month instanceof Carbon ? $month->copy()->startOfMonth() : Carbon::createFromFormat('Y-m', $month)->startOfMonth();
        $customers = $customer ? collect([$customer]) : $this->getBillableCustomers($month);

        return DB::transaction(function () use ($customers, $month) {
            return $customers->map(function (Customer $customer) use ($month) {
                return $this->generateMonthlyInvoiceForCustomer($customer, $month);
            })->filter();
        });
    }

    public function generateMonthlyInvoiceForCustomer(Customer $customer, Carbon $month): ?Invoice
    {
        $periodStart = $month->copy()->startOfMonth()->toDateString();
        $periodEnd = $month->copy()->endOfMonth()->toDateString();

        $existing = Invoice::query()
            ->where('customer_id', $customer->id)
            ->whereDate('period_start', $periodStart)
            ->first();

        if ($existing) {
            return $existing->load(['lines.sourceable', 'payments']);
        }

        $sourceLines = collect();

        $sourceLines = $sourceLines->merge($this->buildOrderLines($customer, $month));
        $sourceLines = $sourceLines->merge($this->buildSubscriptionLines($customer, $month));
        $sourceLines = $sourceLines->merge($this->buildDailyMealRequestLines($customer, $month));

        if ($sourceLines->isEmpty()) {
            return null;
        }

        $totals = $this->calculateInvoiceTotals($sourceLines);

        $invoice = Invoice::create([
            'uuid' => (string) Str::uuid(),
            'invoice_number' => $this->generateInvoiceNumber($month),
            'invoice_type' => 'monthly',
            'period_start' => $periodStart,
            'period_end' => $periodEnd,
            'customer_id' => $customer->id,
            'amount' => $totals['amount'],
            'tax' => $totals['tax'],
            'amount_paid' => 0,
            'balance_due' => $totals['balance_due'],
            'status' => Invoice::STATUS_ISSUED,
            'issued_at' => now(),
            'due_at' => now()->copy()->addDays(14),
            'generated_by' => auth()->id(),
            'meta' => [
                'month' => $month->format('Y-m'),
                'generated_for' => $customer->display_name,
            ],
        ]);

        foreach ($sourceLines as $line) {
            $invoice->lines()->create($line);
        }

        return $invoice->load(['lines.sourceable', 'payments']);
    }

    public function refreshInvoicePaymentState(Invoice $invoice): Invoice
    {
        $invoice->refresh()->load('payments');

        $amountPaid = (float) $invoice->payments
            ->where('status', 'completed')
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

    public function markOverdueInvoices(): int
    {
        return Invoice::query()
            ->whereIn('status', [Invoice::STATUS_ISSUED, Invoice::STATUS_PARTIALLY_PAID])
            ->whereNotNull('due_at')
            ->whereDate('due_at', '<', now()->toDateString())
            ->update(['status' => Invoice::STATUS_OVERDUE]);
    }

    public function generateInvoiceNumber(Carbon $month): string
    {
        $prefix = 'INV-' . $month->format('Ym');
        $sequence = ((int) Invoice::query()
            ->where('invoice_number', 'like', $prefix . '-%')
            ->count()) + 1;

        return $prefix . '-' . str_pad((string) $sequence, 4, '0', STR_PAD_LEFT);
    }

    public function calculateInvoiceTotals(Collection $lines): array
    {
        $subtotal = round((float) $lines->sum('total_amount'), 2);
        $tax = round($subtotal * 0.1, 2);
        $amount = round($subtotal + $tax, 2);

        return [
            'amount' => $amount,
            'tax' => $tax,
            'balance_due' => $amount,
        ];
    }

    public function getBillableCustomers(Carbon $month): Collection
    {
        $customerIds = collect()
            ->merge(Order::query()->whereBetween('event_date', [$month->copy()->startOfMonth()->toDateString(), $month->copy()->endOfMonth()->toDateString()])->pluck('customer_id'))
            ->merge(Subscription::query()->where('status', Subscription::STATUS_ACTIVE)->pluck('customer_id'))
            ->merge(DailyMealRequest::query()->whereBetween('date', [$month->copy()->startOfMonth()->toDateString(), $month->copy()->endOfMonth()->toDateString()])->pluck('customer_id'))
            ->unique()
            ->values();

        return Customer::query()->whereIn('id', $customerIds)->orderBy('company_name')->get();
    }

    public function buildOrderLines(Customer $customer, Carbon $month): Collection
    {
        return Order::query()
            ->with('package')
            ->where('customer_id', $customer->id)
            ->whereIn('status', [Order::STATUS_APPROVED, Order::STATUS_DELIVERED])
            ->whereBetween('event_date', [$month->copy()->startOfMonth()->toDateString(), $month->copy()->endOfMonth()->toDateString()])
            ->get()
            ->map(function (Order $order) {
                return [
                    'sourceable_type' => Order::class,
                    'sourceable_id' => $order->id,
                    'description' => 'One-time order: ' . $order->package?->name,
                    'quantity' => $order->quantity,
                    'unit_amount' => round(((float) $order->total) / max(1, (int) $order->quantity), 2),
                    'total_amount' => (float) $order->total,
                    'meta' => [
                        'order_uuid' => $order->uuid,
                        'event_date' => optional($order->event_date)->toDateString(),
                    ],
                ];
            });
    }

    public function buildSubscriptionLines(Customer $customer, Carbon $month): Collection
    {
        return Subscription::query()
            ->with('package')
            ->where('customer_id', $customer->id)
            ->where('status', Subscription::STATUS_ACTIVE)
            ->get()
            ->flatMap(function (Subscription $subscription) use ($month) {
                $start = Carbon::parse($subscription->start_date)->max($month->copy()->startOfMonth());
                $end = $subscription->end_date
                    ? Carbon::parse($subscription->end_date)->min($month->copy()->endOfMonth())
                    : $month->copy()->endOfMonth();

                if ($end->lessThan($start)) {
                    return collect();
                }

                return match ($subscription->billing_cycle) {
                    'daily' => collect(CarbonPeriod::create($start->copy(), '1 day', $end->copy()))->map(function (Carbon $date) use ($subscription) {
                        return [
                            'sourceable_type' => Subscription::class,
                            'sourceable_id' => $subscription->id,
                            'description' => 'Subscription meal charge - ' . $subscription->package?->name . ' (' . $date->toDateString() . ')',
                            'quantity' => 1,
                            'unit_amount' => (float) $subscription->price,
                            'total_amount' => (float) $subscription->price,
                            'meta' => ['date' => $date->toDateString(), 'billing_cycle' => 'daily'],
                        ];
                    }),
                    'weekly' => collect(CarbonPeriod::create($start->copy(), '1 week', $end->copy()))->map(function (Carbon $date) use ($subscription) {
                        return [
                            'sourceable_type' => Subscription::class,
                            'sourceable_id' => $subscription->id,
                            'description' => 'Subscription weekly charge - ' . $subscription->package?->name . ' (' . $date->toDateString() . ')',
                            'quantity' => 1,
                            'unit_amount' => (float) $subscription->price,
                            'total_amount' => (float) $subscription->price,
                            'meta' => ['date' => $date->toDateString(), 'billing_cycle' => 'weekly'],
                        ];
                    }),
                    default => collect([[
                        'sourceable_type' => Subscription::class,
                        'sourceable_id' => $subscription->id,
                        'description' => 'Subscription monthly charge - ' . $subscription->package?->name,
                        'quantity' => 1,
                        'unit_amount' => (float) $subscription->price,
                        'total_amount' => (float) $subscription->price,
                        'meta' => ['month' => $month->format('Y-m'), 'billing_cycle' => 'monthly'],
                    ]]),
                };
            });
    }

    public function buildDailyMealRequestLines(Customer $customer, Carbon $month): Collection
    {
        return DailyMealRequest::query()
            ->with(['subscription.package'])
            ->where('customer_id', $customer->id)
            ->whereBetween('date', [$month->copy()->startOfMonth()->toDateString(), $month->copy()->endOfMonth()->toDateString()])
            ->get()
            ->map(function (DailyMealRequest $request) {
                $packagePrice = (float) ($request->subscription?->package?->price ?? 0);
                $unitAmount = $packagePrice;

                return [
                    'sourceable_type' => DailyMealRequest::class,
                    'sourceable_id' => $request->id,
                    'description' => 'Daily meal request - ' . $request->date->toDateString(),
                    'quantity' => (int) $request->quantity,
                    'unit_amount' => $unitAmount,
                    'total_amount' => round($unitAmount * max(1, (int) $request->quantity), 2),
                    'meta' => [
                        'meal_type' => $request->meal_type,
                        'date' => $request->date->toDateString(),
                    ],
                ];
            });
    }
}