@extends('layouts.app')

@section('content')
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
    <div>
        <h1 class="h3 mb-1">Menu Item Details</h1>
        <p class="text-muted mb-0">View the item and the packages it belongs to.</p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('menu-items.edit', $menuItem) }}" class="btn btn-outline-primary">Edit</a>
        <a href="{{ route('menu-items.index') }}" class="btn btn-outline-secondary">Back</a>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-4">
        <div class="card shadow-sm h-100">
            <div class="card-body">
                <h2 class="h4 mb-3">{{ $menuItem->name }}</h2>
                <dl class="row mb-0">
                    <dt class="col-5">SKU</dt>
                    <dd class="col-7">{{ $menuItem->sku ?? '-' }}</dd>

                    <dt class="col-5">Price</dt>
                    <dd class="col-7">{{ number_format((float) $menuItem->unit_price, 2) }}</dd>

                    <dt class="col-5">Status</dt>
                    <dd class="col-7">{{ $menuItem->active ? 'Active' : 'Inactive' }}</dd>

                    <dt class="col-5">Preparation</dt>
                    <dd class="col-7">{{ $menuItem->preparation_time_minutes ? $menuItem->preparation_time_minutes . ' mins' : '-' }}</dd>
                </dl>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card shadow-sm">
            <div class="card-header bg-white">
                <h3 class="h5 mb-0">Packages Using This Item</h3>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Package</th>
                            <th>Meal Type</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($menuItem->packages as $package)
                            <tr>
                                <td>{{ $package->name }}</td>
                                <td>{{ ucfirst($package->meal_type) }}</td>
                                <td>{{ ucfirst($package->status) }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="text-center py-5 text-muted">This item is not assigned to any package.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection