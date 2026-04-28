@extends('layouts.app')

@section('content')
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
    <div>
        <h1 class="h3 mb-1">Payment Details</h1>
        <p class="text-muted mb-0">View payment details and invoice impact.</p>
    </div>
    <div class="d-flex gap-2">
        <form action="{{ route('payments.refund', $payment) }}" method="POST">
            @csrf
            <button type="submit" class="btn btn-outline-warning">Refund</button>
        </form>
        <a href="{{ route('payments.edit', $payment) }}" class="btn btn-outline-primary">Edit</a>
        <a href="{{ route('payments.index') }}" class="btn btn-outline-secondary">Back</a>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="card shadow-sm">
            <div class="card-body">
                <dl class="row mb-0">
                    <dt class="col-sm-4">Invoice</dt>
                    <dd class="col-sm-8">{{ $payment->invoice?->invoice_number }}</dd>

                    <dt class="col-sm-4">Customer</dt>
                    <dd class="col-sm-8">{{ $payment->invoice?->customer?->display_name }}</dd>

                    <dt class="col-sm-4">Amount</dt>
                    <dd class="col-sm-8">{{ number_format((float) $payment->amount, 2) }}</dd>

                    <dt class="col-sm-4">Method</dt>
                    <dd class="col-sm-8">{{ ucfirst(str_replace('_', ' ', $payment->method)) }}</dd>

                    <dt class="col-sm-4">Status</dt>
                    <dd class="col-sm-8">{{ ucfirst($payment->status) }}</dd>

                    <dt class="col-sm-4">Transaction Reference</dt>
                    <dd class="col-sm-8">{{ $payment->transaction_reference ?? '-' }}</dd>
                </dl>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card shadow-sm">
            <div class="card-body">
                <h2 class="h6 text-uppercase text-muted">Invoice Balance</h2>
                <div class="d-grid gap-2">
                    <div class="d-flex justify-content-between"><span>Total</span><strong>{{ number_format((float) $payment->invoice?->amount, 2) }}</strong></div>
                    <div class="d-flex justify-content-between"><span>Paid</span><strong>{{ number_format((float) $payment->invoice?->amount_paid, 2) }}</strong></div>
                    <div class="d-flex justify-content-between"><span>Remaining</span><strong>{{ number_format((float) $payment->invoice?->balance_due, 2) }}</strong></div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection