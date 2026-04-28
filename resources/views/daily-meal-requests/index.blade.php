@extends('layouts.app')

@section('content')
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
    <div>
        <h1 class="h3 mb-1">Daily Meal Requests</h1>
        <p class="text-muted mb-0">Calendar-based meal quantities for corporate subscriptions.</p>
    </div>
</div>

<div class="card shadow-sm mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('daily-meal-requests.index') }}" class="row g-3">
            <div class="col-md-5">
                <label for="subscription_id" class="form-label">Subscription</label>
                <select name="subscription_id" id="subscription_id" class="form-select" onchange="this.form.submit()">
                    @foreach ($subscriptions as $subscription)
                        <option value="{{ $subscription->id }}" @selected(optional($selectedSubscription)->id === $subscription->id)>
                            {{ $subscription->customer?->display_name ?? 'Subscription' }} - {{ $subscription->package?->name ?? '' }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label for="month" class="form-label">Month</label>
                <input type="month" name="month" id="month" class="form-control" value="{{ $month->format('Y-m') }}" onchange="this.form.submit()">
            </div>
        </form>
    </div>
</div>

@if ($selectedSubscription)
    <form action="{{ route('daily-meal-requests.store', $selectedSubscription) }}" method="POST">
        @csrf
        <input type="hidden" name="month" value="{{ $month->format('Y-m') }}">
        <div class="card shadow-sm">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <div>
                    <h2 class="h5 mb-0">{{ $month->format('F Y') }}</h2>
                    <small class="text-muted">{{ $selectedSubscription->customer?->display_name }} - {{ $selectedSubscription->package?->name }}</small>
                </div>
                <button type="submit" class="btn btn-primary">Save Month</button>
            </div>
            <div class="table-responsive">
                <table class="table table-bordered align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th style="width: 120px;">Day</th>
                            <th>Date</th>
                            <th style="width: 180px;">Quantity</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php
                            $daysInMonth = $month->daysInMonth;
                        @endphp

                        @for ($day = 1; $day <= $daysInMonth; $day++)
                            @php
                                $date = $month->copy()->day($day)->toDateString();
                                $request = $requestsByDate[$date]->first() ?? null;
                            @endphp
                            <tr>
                                <td class="fw-semibold">{{ $day }}</td>
                                <td>{{ $month->copy()->day($day)->format('D, M d') }}</td>
                                <td>
                                    <input type="number" min="0" name="days[{{ $date }}]" value="{{ old("days.$date", $request?->quantity ?? 0) }}" class="form-control">
                                </td>
                                <td>
                                    @if ($request)
                                        <span class="badge text-bg-{{ $request->status === 'requested' ? 'secondary' : 'success' }}">{{ ucfirst($request->status) }}</span>
                                    @else
                                        <span class="badge text-bg-light text-dark">Not saved</span>
                                    @endif
                                </td>
                            </tr>
                        @endfor
                    </tbody>
                </table>
            </div>
        </div>
    </form>
@else
    <div class="alert alert-info shadow-sm">No subscriptions available.</div>
@endif
@endsection