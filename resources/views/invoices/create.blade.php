@extends('layouts.app')

@section('content')
<div class="mb-4">
    <h1 class="h3 mb-1">Generate Invoices</h1>
    <p class="text-muted mb-0">Create monthly invoices for all customers or a single customer.</p>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        <form action="{{ route('invoices.store') }}" method="POST" class="row g-3">
            @csrf
            <div class="col-md-6">
                <label for="month" class="form-label">Month</label>
                <input type="month" name="month" id="month" class="form-control" value="{{ $month }}" required>
            </div>
            <div class="col-md-6">
                <label for="customer_id" class="form-label">Customer</label>
                <select name="customer_id" id="customer_id" class="form-select">
                    <option value="">All Customers</option>
                    @foreach ($customers as $customer)
                        <option value="{{ $customer->id }}">{{ $customer->display_name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-12 d-flex justify-content-end gap-2">
                <a href="{{ route('invoices.index') }}" class="btn btn-outline-secondary">Cancel</a>
                <button type="submit" class="btn btn-primary">Generate</button>
            </div>
        </form>
    </div>
</div>
@endsection