@extends('layouts.app')
<style>
    .table-modern {
        border-collapse: separate;
        border-spacing: 0 10px;
    }

    .table-modern thead th {
        background: #f6f8fb;
        border: none !important;
        font-size: 12px;
        letter-spacing: .5px;
        text-transform: uppercase;
        color: #6c757d;
        padding: 14px 12px;
    }

    .table-modern tbody tr {
        background: #fff;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.04);
        transition: .2s ease;
    }

    .table-modern tbody tr:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 22px rgba(0, 0, 0, 0.08);
    }

    .table-modern tbody td {
        border: none !important;
        padding: 14px 12px;
        vertical-align: middle;
    }

    /* Reference badge (QT-00013 style upgrade) */
    .ref-badge {
        display: inline-block;
        padding: 6px 10px;
        border-radius: 8px;
        border: 1px solid #ff5a3c;
        color: #ff5a3c;
        font-weight: 600;
        font-size: 12px;
        background: rgba(255, 90, 60, 0.06);
    }

    /* Status badge */
    .status-badge {
        padding: 5px 10px;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 500;
    }

    /* Action buttons (DataTables style) */
    .action-btns {
        display: flex;
        justify-content: flex-end;
        gap: 6px;
    }

    .action-btns .btn {
        width: 30px;
        height: 30px;
        padding: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 8px;
    }

    .action-btns .btn i {
        font-size: 0.8rem !important;
    }
</style>
@section('content')
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
    <div>
        <h1 class="h3 mb-1">Packages</h1>
        <p class="text-muted mb-0">Manage catering packages and their meal composition.</p>
    </div>
    <a href="{{ route('packages.create') }}" class="btn btn-primary">Add Package</a>
</div>

<div class="card shadow-sm mb-4 border-0">
    <div class="card-body">
        <form method="GET" action="{{ route('packages.index') }}" class="row g-3">
            <div class="col-md-10">
                <label for="search" class="form-label">Search</label>
                <input type="text" class="form-control" id="search" name="search" value="{{ $search }}" placeholder="Search by name, meal type, or status">
            </div>
            <div class="col-md-2 d-flex align-items-end">
                <button type="submit" class="btn btn-dark w-100">Search</button>
            </div>
        </form>
    </div>
</div>

<div class="card shadow-sm mb-4 border-0">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-modern align-middle mb-0">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Meal Type</th>
                        <th>Status</th>
                        <th>Price</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($packages as $package)
                    <tr>
                        <td class="fw-semibold">{{ $package->name }}</td>
                        <td>{{ ucfirst($package->meal_type) }}</td>
                        <td>
                            <span class="badge text-bg-{{ $package->status === 'active' ? 'success' : 'secondary' }}">{{ ucfirst($package->status) }}</span>
                        </td>
                        <td>{{ number_format((float) $package->price, 2) }}</td>
                        <td class="text-end">
                             <div class="action-group d-inline-flex gap-2 action-btns">
                                <a href="{{ route('packages.show', $package) }}" class="btn btn-secondary">
                                    <i class="bi bi-eye-fill"></i>
                                </a>
                                <a href="{{ route('packages.edit', $package) }}" class="btn btn-primary">
                                    <i class="bi bi-pencil-fill"></i>
                                </a>
                                <form action="{{ route('packages.destroy', $package) }}" method="POST" onsubmit="return confirm('Delete this package?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger">
                                        <i class="bi bi-trash-fill"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center py-5 text-muted">No packages found.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="card-footer bg-white">
            {{ $packages->links('pagination::bootstrap-5') }}
        </div>
    </div>
</div>
@endsection