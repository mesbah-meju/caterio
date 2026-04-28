@extends('layouts.app')

@section('content')
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
    <div>
        <h1 class="h3 mb-1">Deliveries</h1>
        <p class="text-muted mb-0">Assign orders to delivery staff and track status changes.</p>
    </div>
    @if(auth()->user()->hasRole('Admin'))
        <a href="{{ route('deliveries.create') }}" class="btn btn-primary">Assign Delivery</a>
    @endif
</div>

<div class="card shadow-sm mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('deliveries.index') }}" class="row g-3">
            <div class="col-md-6">
                <label for="search" class="form-label">Search</label>
                <input type="text" class="form-control" id="search" name="search" value="{{ $search }}" placeholder="Search customer or driver">
            </div>
            <div class="col-md-4">
                <label for="status" class="form-label">Status</label>
                <select id="status" name="status" class="form-select">
                    <option value="">All Statuses</option>
                    <option value="pending" @selected($status === 'pending')>Pending</option>
                    <option value="assigned" @selected($status === 'assigned')>Assigned</option>
                    <option value="on_the_way" @selected($status === 'on_the_way')>On the Way</option>
                    <option value="delivered" @selected($status === 'delivered')>Delivered</option>
                </select>
            </div>
            <div class="col-md-2 d-flex align-items-end">
                <button type="submit" class="btn btn-dark w-100">Filter</button>
            </div>
        </form>
    </div>
</div>

<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Order</th>
                    <th>Customer</th>
                    <th>Driver</th>
                    <th>Status</th>
                    <th>Assigned</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($deliveries as $delivery)
                    <tr>
                        <td>{{ $delivery->order?->uuid }}</td>
                        <td>{{ $delivery->order?->customer?->display_name ?? '-' }}</td>
                        <td>{{ $delivery->driver?->name ?? '-' }}</td>
                        <td>
                            <span class="badge text-bg-{{ $delivery->status === 'delivered' ? 'success' : ($delivery->status === 'on_the_way' ? 'primary' : ($delivery->status === 'assigned' ? 'warning' : 'secondary')) }}">
                                {{ ucfirst(str_replace('_', ' ', $delivery->status)) }}
                            </span>
                        </td>
                        <td>{{ optional($delivery->assigned_at)->format('M d, Y H:i') ?? '-' }}</td>
                        <td class="text-end">
                            <div class="btn-group btn-group-sm" role="group">
                                <a href="{{ route('deliveries.show', $delivery) }}" class="btn btn-outline-dark">View</a>
                                @if(auth()->user()->hasRole('Admin'))
                                    <a href="{{ route('deliveries.edit', $delivery) }}" class="btn btn-outline-primary">Edit</a>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-5 text-muted">No deliveries found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection