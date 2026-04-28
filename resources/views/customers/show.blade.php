@extends('layouts.app')

@section('content')
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
    <div>
        <h1 class="h3 mb-1">Customer Details</h1>
        <p class="text-muted mb-0">View the customer profile and activity summary.</p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('customers.edit', $customer) }}" class="btn btn-outline-primary">Edit</a>
        <a href="{{ route('customers.index') }}" class="btn btn-outline-secondary">Back</a>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="card shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start mb-4">
                    <div>
                        <h2 class="h4 mb-1">{{ $customer->display_name }}</h2>
                        <span class="badge text-bg-{{ $customer->customer_type === 'corporate' ? 'primary' : 'secondary' }}">{{ $customer->type_label }}</span>
                    </div>
                </div>

                <dl class="row mb-0">
                    <dt class="col-sm-4">Contact Person</dt>
                    <dd class="col-sm-8">{{ $customer->contact_person }}</dd>

                    <dt class="col-sm-4">Company Name</dt>
                    <dd class="col-sm-8">{{ $customer->company_name ?? '-' }}</dd>

                    <dt class="col-sm-4">Email</dt>
                    <dd class="col-sm-8">{{ $customer->email ?? '-' }}</dd>

                    <dt class="col-sm-4">Phone</dt>
                    <dd class="col-sm-8">{{ $customer->phone ?? '-' }}</dd>

                    <dt class="col-sm-4">Billing Address</dt>
                    <dd class="col-sm-8">{{ $customer->billing_address ?? '-' }}</dd>
                </dl>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card shadow-sm mb-4">
            <div class="card-body">
                <h3 class="h6 text-uppercase text-muted">Summary</h3>
                <div class="d-grid gap-2">
                    <div class="d-flex justify-content-between"><span>Orders</span><strong>{{ $customer->orders_count }}</strong></div>
                    <div class="d-flex justify-content-between"><span>Subscriptions</span><strong>{{ $customer->subscriptions_count }}</strong></div>
                    <div class="d-flex justify-content-between"><span>Meal Requests</span><strong>{{ $customer->daily_meal_requests_count }}</strong></div>
                    <div class="d-flex justify-content-between"><span>Invoices</span><strong>{{ $customer->invoices_count }}</strong></div>
                    <div class="d-flex justify-content-between"><span>Payments</span><strong>{{ $customer->payments_count }}</strong></div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection