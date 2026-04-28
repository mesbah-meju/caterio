@extends('layouts.app')

@section('content')
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
    <div>
        <h1 class="h3 mb-1">Subscription Details</h1>
        <p class="text-muted mb-0">Review subscription status and generated meal requests.</p>
    </div>
    <div class="d-flex gap-2 flex-wrap">
        <form action="{{ route('subscriptions.generate-daily', $subscription) }}" method="POST">
            @csrf
            <button type="submit" class="btn btn-outline-success">Generate Meals</button>
        </form>
        @if ($subscription->status === 'active')
            <form action="{{ route('subscriptions.pause', $subscription) }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-outline-warning">Pause</button>
            </form>
        @elseif ($subscription->status === 'paused')
            <form action="{{ route('subscriptions.resume', $subscription) }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-outline-success">Resume</button>
            </form>
        @endif
        <a href="{{ route('subscriptions.edit', $subscription) }}" class="btn btn-outline-primary">Edit</a>
        <a href="{{ route('subscriptions.index') }}" class="btn btn-outline-secondary">Back</a>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-4">
        <div class="card shadow-sm h-100">
            <div class="card-body">
                <dl class="row mb-0">
                    <dt class="col-5">Customer</dt>
                    <dd class="col-7">{{ $subscription->customer?->display_name ?? '-' }}</dd>

                    <dt class="col-5">Package</dt>
                    <dd class="col-7">{{ $subscription->package?->name ?? '-' }}</dd>

                    <dt class="col-5">Cycle</dt>
                    <dd class="col-7">{{ ucfirst($subscription->billing_cycle) }}</dd>

                    <dt class="col-5">Price</dt>
                    <dd class="col-7">{{ number_format((float) $subscription->price, 2) }}</dd>

                    <dt class="col-5">Status</dt>
                    <dd class="col-7">{{ ucfirst($subscription->status) }}</dd>
                </dl>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card shadow-sm">
            <div class="card-header bg-white">
                <h2 class="h5 mb-0">Daily Meal Requests</h2>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Date</th>
                            <th>Meal Type</th>
                            <th>Menu Item</th>
                            <th>Qty</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($subscription->dailyMealRequests as $request)
                            <tr>
                                <td>{{ optional($request->date)->format('M d, Y') }}</td>
                                <td>{{ ucfirst($request->meal_type) }}</td>
                                <td>{{ $request->menuItem?->name ?? '-' }}</td>
                                <td>{{ $request->quantity }}</td>
                                <td>{{ ucfirst($request->status) }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-5 text-muted">No daily meal requests yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection