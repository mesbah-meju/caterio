@extends('layouts.app')

@section('content')
<div class="mb-4">
    <h1 class="h3 mb-1">Edit Subscription</h1>
    <p class="text-muted mb-0">Update subscription details.</p>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        @include('subscriptions._form', ['subscription' => $subscription, 'customers' => $customers, 'packages' => $packages, 'action' => route('subscriptions.update', $subscription), 'method' => 'PUT', 'buttonLabel' => 'Update Subscription'])
    </div>
</div>
@endsection