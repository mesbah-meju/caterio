<?php

namespace App\Http\Controllers;

use App\Http\Requests\CreateInvoiceRequest;
use App\Http\Requests\GenerateMonthlyInvoicesRequest;
use App\Http\Requests\RecordInvoicePaymentRequest;
use App\Models\Customer;
use App\Models\Invoice;
use App\Services\InvoiceService;
use App\Services\PaymentService;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class InvoiceController extends Controller
{
    public function __construct(
        private readonly InvoiceService $invoiceService,
        private readonly PaymentService $paymentService,
    ) {
    }

    public function index(Request $request): View
    {
        $invoices = Invoice::query()
            ->with(['customer', 'payments'])
            ->when($request->filled('month'), fn ($query) => $query->whereDate('period_start', Carbon::createFromFormat('Y-m', $request->string('month')->toString())->startOfMonth()->toDateString()))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('invoices.index', [
            'invoices' => $invoices,
            'month' => $request->string('month')->toString() ?: now()->format('Y-m'),
        ]);
    }

    public function create(): View
    {
        return view('invoices.create', [
            'customers' => Customer::query()->orderBy('company_name')->get(),
            'month' => now()->format('Y-m'),
        ]);
    }

    public function store(CreateInvoiceRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $month = Carbon::createFromFormat('Y-m', $validated['month']);
        $customer = ! empty($validated['customer_id']) ? Customer::findOrFail($validated['customer_id']) : null;

        $generated = $this->invoiceService->generateMonthlyInvoices($month, $customer);

        return redirect()->route('admin.invoices.index', ['month' => $validated['month']])->with('status', 'Invoice generation completed.');
    }

    public function show(Invoice $invoice): View
    {
        $invoice->load(['customer', 'generatedBy', 'lines.sourceable', 'payments']);

        return view('invoices.show', compact('invoice'));
    }

    public function recordPayment(RecordInvoicePaymentRequest $request, Invoice $invoice): RedirectResponse
    {
        $this->paymentService->createPayment($invoice, $request->validated());

        return back()->with('status', 'Payment recorded successfully.');
    }

    public function generateMonthly(GenerateMonthlyInvoicesRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $month = Carbon::createFromFormat('Y-m', $validated['month']);
        $customer = ! empty($validated['customer_id']) ? Customer::findOrFail($validated['customer_id']) : null;

        $this->invoiceService->generateMonthlyInvoices($month, $customer);

        return back()->with('status', 'Monthly invoices generated successfully.');
    }
}