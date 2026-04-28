@extends('layouts.app')

@section('content')
<div class="mb-4">
    <h1 class="h3 mb-1">Create Order</h1>
    <p class="text-muted mb-0">Select a package, quantity, and event date. Pricing is calculated by the service layer.</p>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        @include('orders._form', ['order' => $order, 'customers' => $customers, 'packages' => $packages, 'action' => route('orders.store'), 'method' => 'POST', 'buttonLabel' => 'Place Order'])
    </div>
</div>
@endsection