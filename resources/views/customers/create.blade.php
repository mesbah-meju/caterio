@extends('layouts.app')

@section('content')
<div class="mb-4">
    <h1 class="h3 mb-1">Add Customer</h1>
    <p class="text-muted mb-0">Create a new individual or corporate customer record.</p>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        @include('customers._form', ['customer' => $customer, 'action' => route('customers.store'), 'method' => 'POST', 'buttonLabel' => 'Save Customer'])
    </div>
</div>
@endsection