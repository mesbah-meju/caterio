@extends('layouts.app')

@section('content')
<div class="mb-4">
    <h1 class="h3 mb-1">Assign Delivery</h1>
    <p class="text-muted mb-0">Assign an approved order to a delivery staff member.</p>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        @include('deliveries._form', ['delivery' => $delivery, 'orders' => $orders, 'drivers' => $drivers, 'action' => route('deliveries.store'), 'method' => 'POST', 'buttonLabel' => 'Assign Delivery'])
    </div>
</div>
@endsection