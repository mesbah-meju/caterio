@extends('layouts.app')

@section('content')
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
    <div>
        <h1 class="h3 mb-1">Invoices</h1>
        <p class="text-muted mb-0">Monthly invoices combining orders, subscriptions, and daily meal requests.</p>
    </div>
    <a href="{{ route('invoices.create') }}" class="btn btn-primary">Generate Invoice Batch</a>
</div>

<div class="card shadow-sm mb-4">
    <div class="card-body">
        <div class="row g-3">
            <div class="col-md-6">
                <form method="GET" action="{{ route('invoices.index') }}" class="d-flex gap-2">
                    <input type="month" name="month" class="form-control" value="{{ $month }}">
                    <button type="submit" class="btn btn-dark">Filter</button>
                </form>
            </div>
            <div class="col-md-6 d-flex justify-content-md-end">
                <form action="{{ route('invoices.generate-monthly') }}" method="POST" class="d-flex gap-2">
                    @csrf
                    <input type="month" name="month" class="form-control" value="{{ $month }}">
                    <button type="submit" class="btn btn-success">Generate</button>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Invoice #</th>
                    <th>Customer</th>
                    <th>Period</th>
                    <th>Total</th>
                    <th>Paid</th>
                    <th>Balance</th>
                    <th>Status</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($invoices as $invoice)
                    <tr>
                        <td>{{ $invoice->invoice_number }}</td>
                        <td>{{ $invoice->customer?->display_name ?? '-' }}</td>
                        <td>{{ optional($invoice->period_start)->format('M Y') ?? '-' }}</td>
                        <td>{{ number_format((float) $invoice->amount, 2) }}</td>
                        <td>{{ number_format((float) $invoice->amount_paid, 2) }}</td>
                        <td>{{ number_format((float) $invoice->balance_due, 2) }}</td>
                        <td><span class="badge text-bg-{{ $invoice->status === 'paid' ? 'success' : ($invoice->status === 'partially_paid' ? 'warning' : ($invoice->status === 'overdue' ? 'danger' : 'secondary')) }}">{{ ucfirst(str_replace('_', ' ', $invoice->status)) }}</span></td>
                        <td class="text-end"><a href="{{ route('invoices.show', $invoice) }}" class="btn btn-sm btn-outline-dark">View</a></td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center py-5 text-muted">No invoices found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-footer bg-white">{{ $invoices->links('pagination::bootstrap-5') }}</div>
</div>
@endsection