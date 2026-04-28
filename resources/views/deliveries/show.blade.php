@extends('layouts.app')

@section('content')
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
    <div>
        <h1 class="h3 mb-1">Delivery Details</h1>
        <p class="text-muted mb-0">Track delivery status and complete the workflow.</p>
    </div>
    <div class="d-flex gap-2 flex-wrap">
        @if(auth()->user()->hasRole('Admin'))
            <a href="{{ route('deliveries.edit', $delivery) }}" class="btn btn-outline-primary">Edit</a>
        @endif
        <a href="{{ route('deliveries.index') }}" class="btn btn-outline-secondary">Back</a>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="card shadow-sm mb-4">
            <div class="card-body">
                <dl class="row mb-0">
                    <dt class="col-sm-4">Order</dt>
                    <dd class="col-sm-8">{{ $delivery->order?->uuid }}</dd>

                    <dt class="col-sm-4">Customer</dt>
                    <dd class="col-sm-8">{{ $delivery->order?->customer?->display_name }}</dd>

                    <dt class="col-sm-4">Driver</dt>
                    <dd class="col-sm-8">{{ $delivery->driver?->name ?? '-' }}</dd>

                    <dt class="col-sm-4">Vehicle</dt>
                    <dd class="col-sm-8">{{ $delivery->vehicle_info ?? '-' }}</dd>

                    <dt class="col-sm-4">Status</dt>
                    <dd class="col-sm-8">{{ ucfirst(str_replace('_', ' ', $delivery->status)) }}</dd>
                </dl>
            </div>
        </div>

        <div class="card shadow-sm">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <h2 class="h5 mb-0">Status Workflow</h2>
                <span class="badge text-bg-{{ $delivery->status === 'delivered' ? 'success' : ($delivery->status === 'on_the_way' ? 'primary' : ($delivery->status === 'assigned' ? 'warning' : 'secondary')) }}">{{ ucfirst(str_replace('_', ' ', $delivery->status)) }}</span>
            </div>
            <div class="card-body d-flex flex-wrap gap-2">
                <span class="badge text-bg-secondary">Pending</span>
                <span class="badge text-bg-warning">Assigned</span>
                <span class="badge text-bg-primary">On the Way</span>
                <span class="badge text-bg-success">Delivered</span>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card shadow-sm mb-4">
            <div class="card-body d-grid gap-2">
                @if ($delivery->status === 'assigned' && (auth()->user()->hasRole('Delivery Staff') || auth()->user()->hasRole('Admin')))
                    <form action="{{ route('deliveries.on-the-way', $delivery) }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-outline-primary w-100">Mark On the Way</button>
                    </form>
                @endif
                @if (in_array($delivery->status, ['assigned', 'on_the_way'], true) && (auth()->user()->hasRole('Delivery Staff') || auth()->user()->hasRole('Admin')))
                    <form action="{{ route('deliveries.delivered', $delivery) }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-success w-100">Mark Delivered</button>
                    </form>
                @endif
            </div>
        </div>

        <div class="card shadow-sm">
            <div class="card-body">
                <h2 class="h6 text-uppercase text-muted">Timestamps</h2>
                <div class="small text-muted d-grid gap-1">
                    <div>Assigned: {{ optional($delivery->assigned_at)->format('M d, Y H:i') ?? '-' }}</div>
                    <div>On the Way: {{ optional($delivery->on_the_way_at)->format('M d, Y H:i') ?? '-' }}</div>
                    <div>Delivered: {{ optional($delivery->delivered_at)->format('M d, Y H:i') ?? '-' }}</div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection