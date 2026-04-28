@extends('layouts.app')

@section('content')
<div class="mb-4">
    <h1 class="h3 mb-1">Record Payment</h1>
    <p class="text-muted mb-0">Apply a payment to the selected invoice.</p>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        <div class="mb-4">
            <label for="invoice_id" class="form-label">Invoice</label>
            <select id="invoice_id" name="invoice_id" form="payment-form" class="form-select">
                @foreach ($invoices as $candidate)
                    <option value="{{ $candidate->id }}" @selected(optional($invoice)->id === $candidate->id)>
                        {{ $candidate->invoice_number }} - {{ $candidate->customer?->display_name }} (Due {{ number_format((float) $candidate->balance_due, 2) }})
                    </option>
                @endforeach
            </select>
        </div>
        @include('payments._form', ['payment' => $payment, 'invoice' => $invoice, 'action' => route('payments.store'), 'method' => 'POST', 'buttonLabel' => 'Save Payment', 'showInvoiceSelector' => true])
    </div>
</div>
@endsection