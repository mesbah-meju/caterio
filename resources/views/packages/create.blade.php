@extends('layouts.app')

@section('content')
<div class="mb-4">
    <h1 class="h3 mb-1">Add Package</h1>
    <p class="text-muted mb-0">Create a new catering package.</p>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        @include('packages._form', ['package' => $package, 'action' => route('packages.store'), 'method' => 'POST', 'buttonLabel' => 'Save Package'])
    </div>
</div>
@endsection