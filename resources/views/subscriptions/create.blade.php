@extends('layouts.app')

@section('content')
<div class="mb-4">
    <h1 class="h3 mb-1">Add Subscription</h1>
    <p class="text-muted mb-0">Assign a package to a customer for recurring billing.</p>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        @include('subscriptions._form', ['subscription' => $subscription, 'customers' => $customers, 'packages' => $packages, 'action' => route('subscriptions.store'), 'method' => 'POST', 'buttonLabel' => 'Save Subscription'])
    </div>
</div>
@endsection