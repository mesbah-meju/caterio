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
        <h1 class="h3 mb-1">Customers</h1>
        <p class="text-muted mb-0">Manage individual and corporate customers.</p>
    </div>
    <a href="{{ route('customers.create') }}" class="btn btn-primary">Add Customer</a>
</div>

<div class="card shadow-sm mb-4 border-0">
    <div class="card-body border-0">
        <form method="GET" action="{{ route('customers.index') }}" class="row g-3">
            <div class="col-md-6">
                <label for="search" class="form-label">Search</label>
                <input type="text" class="form-control" id="search" name="search" value="{{ $search }}" placeholder="Search by name, company, email, or phone">
            </div>
            <div class="col-md-4">
                <label for="type" class="form-label">Customer Type</label>
                <select class="form-select" id="type" name="type">
                    <option value="">All Types</option>
                    <option value="individual" @selected($type==='individual' )>Individual</option>
                    <option value="corporate" @selected($type==='corporate' )>Corporate</option>
                </select>
            </div>
            <div class="col-md-2 d-flex align-items-end gap-2">
                <button type="submit" class="btn btn-dark w-100">Filter</button>
            </div>
        </form>
    </div>
</div>

<div class="card shadow-sm mb-4 border-0">
    <div class="card-body border-0">
        <div class="table-responsive">
            <table class="table table-modern align-middle mb-0">

                <thead>
                    <tr>
                        <th>Customer</th>
                        <th>Type</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse ($customers as $customer)
                    <tr>

                        <!-- Customer -->
                        <td>
                            <div class="fw-semibold text-dark">
                                {{ $customer->display_name }}
                            </div>
                        </td>

                        <!-- Type -->
                        <td>
                            <span class="badge rounded-pill text-bg-{{ $customer->customer_type === 'corporate' ? 'primary' : 'secondary' }}">
                                {{ $customer->type_label }}
                            </span>
                        </td>

                        <!-- Email -->
                        <td class="text-muted">
                            {{ $customer->email ?? '-' }}
                        </td>

                        <!-- Phone -->
                        <td class="text-muted">
                            {{ $customer->phone ?? '-' }}
                        </td>

                        <!-- Actions -->
                        <td class="text-end">
                            <div class="action-group d-inline-flex gap-2 action-btns">

                                <a href="{{ route('customers.show', $customer) }}"
                                    class="btn btn-light border">
                                    <i class="bi bi-eye-fill"></i>
                                </a>

                                <a href="{{ route('customers.edit', $customer) }}"
                                    class="btn btn-primary">
                                    <i class="bi bi-pencil-fill"></i>
                                </a>

                                <form action="{{ route('customers.destroy', $customer) }}"
                                    method="POST"
                                    onsubmit="return confirm('Delete this customer?');"
                                    class="m-0">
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
                        <td colspan="5" class="text-center py-5 text-muted">
                            No customers found.
                        </td>
                    </tr>
                    @endforelse

                </tbody>
            </table>
            <div class="card-footer bg-white">
                {{ $customers->links('pagination::bootstrap-5') }}
            </div>
        </div>
    </div>
</div>
@endsection