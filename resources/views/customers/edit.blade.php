@extends('layouts.app')

@section('content')
<div class="mb-4">
    <h1 class="h3 mb-1">Edit Customer</h1>
    <p class="text-muted mb-0">Update customer details and type-specific information.</p>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        @include('customers._form', ['customer' => $customer, 'action' => route('customers.update', $customer), 'method' => 'PUT', 'buttonLabel' => 'Update Customer'])
    </div>
</div>
@endsection