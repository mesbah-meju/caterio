@extends('layouts.app')

@section('content')
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
    <div>
        <h1 class="h3 mb-1">Order Details</h1>
        <p class="text-muted mb-0">Review the order and move it through approval states.</p>
    </div>
    <div class="d-flex gap-2">
        @if ($order->status === 'pending')
            <form action="{{ route('orders.approve', $order) }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-primary">Approve</button>
            </form>
        @endif
        @if ($order->status === 'approved')
            <form action="{{ route('orders.deliver', $order) }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-success">Mark Delivered</button>
            </form>
        @endif
        <a href="{{ route('orders.edit', $order) }}" class="btn btn-outline-primary">Edit</a>
        <a href="{{ route('orders.index') }}" class="btn btn-outline-secondary">Back</a>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="card shadow-sm h-100">
            <div class="card-body">
                <dl class="row mb-0">
                    <dt class="col-sm-4">Customer</dt>
                    <dd class="col-sm-8">{{ $order->customer?->display_name ?? '-' }}</dd>

                    <dt class="col-sm-4">Package</dt>
                    <dd class="col-sm-8">{{ $order->package?->name ?? '-' }}</dd>

                    <dt class="col-sm-4">Quantity</dt>
                    <dd class="col-sm-8">{{ $order->quantity }}</dd>

                    <dt class="col-sm-4">Event Date</dt>
                    <dd class="col-sm-8">{{ optional($order->event_date)->format('M d, Y') }}</dd>

                    <dt class="col-sm-4">Subtotal</dt>
                    <dd class="col-sm-8">{{ number_format((float) $order->subtotal, 2) }}</dd>

                    <dt class="col-sm-4">Tax</dt>
                    <dd class="col-sm-8">{{ number_format((float) $order->tax, 2) }}</dd>

                    <dt class="col-sm-4">Total</dt>
                    <dd class="col-sm-8">{{ number_format((float) $order->total, 2) }}</dd>

                    <dt class="col-sm-4">Notes</dt>
                    <dd class="col-sm-8">{{ data_get($order->notes, 'text', '-') }}</dd>
                </dl>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card shadow-sm">
            <div class="card-body">
                <h3 class="h6 text-uppercase text-muted">Status</h3>
                <span class="badge text-bg-{{ $order->status === 'delivered' ? 'success' : ($order->status === 'approved' ? 'primary' : 'secondary') }}">{{ ucfirst($order->status) }}</span>
                <div class="mt-3 small text-muted">
                    <div>Placed at: {{ optional($order->placed_at)->format('M d, Y H:i') ?? '-' }}</div>
                    <div>Approved at: {{ optional($order->approved_at)->format('M d, Y H:i') ?? '-' }}</div>
                    <div>Delivered at: {{ optional($order->delivered_at)->format('M d, Y H:i') ?? '-' }}</div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection