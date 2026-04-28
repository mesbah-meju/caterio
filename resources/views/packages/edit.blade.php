@extends('layouts.app')

@section('content')
<div class="mb-4">
    <h1 class="h3 mb-1">Edit Package</h1>
    <p class="text-muted mb-0">Update package details.</p>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        @include('packages._form', ['package' => $package, 'action' => route('packages.update', $package), 'method' => 'PUT', 'buttonLabel' => 'Update Package'])
    </div>
</div>
@endsection