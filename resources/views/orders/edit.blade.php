@extends('layouts.app')

@section('content')
<div class="mb-4">
    <h1 class="h3 mb-1">Edit Order</h1>
    <p class="text-muted mb-0">Update order selection before approval.</p>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        @include('orders._form', ['order' => $order, 'customers' => $customers, 'packages' => $packages, 'action' => route('orders.update', $order), 'method' => 'PUT', 'buttonLabel' => 'Update Order'])
    </div>
</div>
@endsection