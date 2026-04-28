<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePaymentRequest;
use App\Http\Requests\UpdatePaymentRequest;
use App\Models\Invoice;
use App\Models\Payment;
use App\Services\PaymentService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PaymentController extends Controller
{
    public function __construct(private readonly PaymentService $paymentService)
    {
    }

    public function index(Request $request): View
    {
        $payments = Payment::query()
            ->with(['invoice.customer'])
            ->latest('paid_at')
            ->paginate(10)
            ->withQueryString();

        return view('payments.index', compact('payments'));
    }

    public function create(Request $request): View
    {
        $invoices = Invoice::query()
            ->with('customer')
            ->where('balance_due', '>', 0)
            ->latest()
            ->get();

        $invoiceId = $request->integer('invoice_id');
        $invoice = $invoiceId ? Invoice::query()->with('customer')->findOrFail($invoiceId) : $invoices->first();

        return view('payments.create', [
            'payment' => new Payment(),
            'invoice' => $invoice,
            'invoices' => $invoices,
        ]);
    }

    public function store(StorePaymentRequest $request): RedirectResponse
    {
        $invoice = Invoice::query()->findOrFail($request->validated('invoice_id'));
        $payment = $this->paymentService->createPayment($invoice, $request->validated());

        return redirect()->route('invoices.show', $invoice)->with('status', 'Payment recorded successfully.');
    }

    public function show(Payment $payment): View
    {
        $payment->load(['invoice.customer']);

        return view('payments.show', compact('payment'));
    }

    public function edit(Payment $payment): View
    {
        $payment->load(['invoice.customer']);

        return view('payments.edit', compact('payment'));
    }

    public function update(UpdatePaymentRequest $request, Payment $payment): RedirectResponse
    {
        $this->paymentService->updatePayment($payment, $request->validated());

        return redirect()->route('payments.show', $payment)->with('status', 'Payment updated successfully.');
    }

    public function destroy(Payment $payment): RedirectResponse
    {
        $invoice = $payment->invoice()->firstOrFail();
        $this->paymentService->deletePayment($payment);

        return redirect()->route('invoices.show', $invoice)->with('status', 'Payment deleted successfully.');
    }

    public function refund(Payment $payment): RedirectResponse
    {
        $this->paymentService->refundPayment($payment);

        return back()->with('status', 'Payment refunded successfully.');
    }
}