@extends('layouts.app')

@section('content')
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
    <div>
        <h1 class="h3 mb-1">Package Details</h1>
        <p class="text-muted mb-0">Manage package information and assigned menu items.</p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('packages.edit', $package) }}" class="btn btn-outline-primary">Edit</a>
        <a href="{{ route('packages.index') }}" class="btn btn-outline-secondary">Back</a>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-4">
        <div class="card shadow-sm h-100">
            <div class="card-body">
                <h2 class="h4 mb-3">{{ $package->name }}</h2>
                <dl class="row mb-0">
                    <dt class="col-5">Price</dt>
                    <dd class="col-7">{{ number_format((float) $package->price, 2) }}</dd>

                    <dt class="col-5">Meal Type</dt>
                    <dd class="col-7">{{ ucfirst($package->meal_type) }}</dd>

                    <dt class="col-5">Status</dt>
                    <dd class="col-7">{{ ucfirst($package->status) }}</dd>

                    <dt class="col-5">Items</dt>
                    <dd class="col-7">{{ $package->menuItems->count() }}</dd>
                </dl>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card shadow-sm mb-4">
            <div class="card-body">
                <h3 class="h5 mb-3">Attach Menu Item</h3>
                <form action="{{ route('packages.items.attach', $package) }}" method="POST" class="row g-3">
                    @csrf
                    <div class="col-md-6">
                        <label for="menu_item_id" class="form-label">Menu Item</label>
                        <select name="menu_item_id" id="menu_item_id" class="form-select @error('menu_item_id') is-invalid @enderror" required>
                            <option value="">Select item</option>
                            @foreach ($availableMenuItems as $item)
                                <option value="{{ $item->id }}">{{ $item->name }} ({{ number_format((float) $item->unit_price, 2) }})</option>
                            @endforeach
                        </select>
                        @error('menu_item_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-3">
                        <label for="quantity" class="form-label">Quantity</label>
                        <input type="number" step="0.01" min="1" name="quantity" id="quantity" class="form-control @error('quantity') is-invalid @enderror" value="{{ old('quantity', 1) }}" required>
                        @error('quantity')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-3 d-flex align-items-end">
                        <button type="submit" class="btn btn-primary w-100">Attach</button>
                    </div>
                </form>
            </div>
        </div>

        <div class="card shadow-sm">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Menu Item</th>
                            <th>Unit Price</th>
                            <th>Qty</th>
                            <th class="text-end">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($package->menuItems as $item)
                            <tr>
                                <td>{{ $item->name }}</td>
                                <td>{{ number_format((float) $item->unit_price, 2) }}</td>
                                <td>{{ $item->pivot->quantity }}</td>
                                <td class="text-end">
                                    <form action="{{ route('packages.items.detach', [$package, $item]) }}" method="POST" onsubmit="return confirm('Detach this item?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger">Detach</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center py-5 text-muted">No menu items attached.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection