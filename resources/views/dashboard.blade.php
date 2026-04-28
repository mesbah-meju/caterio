@extends('layouts.app')

@section('content')
@if ($role === 'Admin' && $adminDashboard)
<div class="row g-4 mb-4">
    @php
    $icons = [
    'Revenue this month' => 'bi-currency-dollar',
    "Today's orders" => 'bi-bag-check',
    'Total customers' => 'bi-people',
    'Active subscriptions' => 'bi-calendar-check',
    'Pending deliveries' => 'bi-truck'
    ];
    @endphp
    @foreach ($adminDashboard['cards'] as $card)
    <div class="col-12 col-sm-6 col-xl-4">
        <div class="card border-0 shadow-sm rounded-4 h-100 bg-{{ $card['tone'] }} bg-opacity-10 text-{{ $card['tone'] }}">
            <div class="card-body p-4 d-flex align-items-center justify-content-between gap-3">
                <div>
                    <div class="text-secondary small text-uppercase">{{ $card['label'] }}</div>
                    <div class="fs-3 fw-semibold">
                        {{ !empty($card['currency']) ? 'BDT ' . number_format((float) $card['value'], 2) : number_format((float) $card['value']) }}
                    </div>
                </div>
                <div class="rounded-circle bg-{{ $card['tone'] }} bg-opacity-10 text-{{ $card['tone'] }} d-inline-flex align-items-center justify-content-center" style="width: 3rem; height: 3rem;">
                    <i class="{{ $icons[$card['label']] ?? 'bi-circle' }}"></i>
                </div>
            </div>
        </div>
    </div>
    @endforeach
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
                    <div>
                        <h2 class="h5 fw-semibold mb-1">Revenue this month</h2>
                        <p class="text-secondary mb-0">Completed payments grouped by day.</p>
                    </div>
                    <span class="badge text-bg-light text-dark border">Updated {{ $adminDashboard['updated_at'] }}</span>
                </div>
                <canvas id="revenueChart" height="120"></canvas>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-body p-4">
                <h2 class="h5 fw-semibold mb-3">Operational snapshot</h2>
                <p class="text-secondary">A quick look at today’s live workload.</p>
                <canvas id="operationsChart" height="240"></canvas>
            </div>
        </div>
    </div>
</div>
@else
<div class="row g-4">
    <div class="col-lg-8">
        <div class="card border-0 shadow-lg rounded-4 h-100">
            <div class="card-body p-4 p-md-5">
                <div class="d-flex flex-wrap gap-2 align-items-center mb-3">
                    <span class="badge text-bg-primary">{{ $role }}</span>
                    <span class="badge text-bg-light text-dark border">Authenticated</span>
                </div>

                <h1 class="display-6 fw-semibold mb-3">{{ $dashboard['title'] }}</h1>
                <p class="lead text-secondary mb-4">{{ $dashboard['description'] }}</p>

                <div class="row g-3">
                    @foreach ($dashboard['highlights'] as $highlight)
                    <div class="col-md-4">
                        <div class="border rounded-4 bg-body-tertiary p-3 h-100">
                            <div class="text-uppercase small text-secondary mb-2">{{ $highlight['label'] }}</div>
                            <div class="fw-semibold">{{ $highlight['value'] }}</div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-body p-4">
                <h2 class="h5 fw-semibold mb-4">Account snapshot</h2>

                <div class="list-group list-group-flush">
                    <div class="list-group-item px-0 d-flex justify-content-between align-items-center">
                        <span class="text-secondary">Name</span>
                        <span class="fw-semibold">{{ $user->name }}</span>
                    </div>
                    <div class="list-group-item px-0 d-flex justify-content-between align-items-center">
                        <span class="text-secondary">Email</span>
                        <span class="fw-semibold text-break text-end">{{ $user->email }}</span>
                    </div>
                    <div class="list-group-item px-0 d-flex justify-content-between align-items-center">
                        <span class="text-secondary">Primary role</span>
                        <span class="fw-semibold">{{ $user->primaryRoleName() ?? 'Unassigned' }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4 mt-1">
    <div class="col-md-4">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-body">
                <h3 class="h6 fw-semibold">Protected access</h3>
                <p class="text-secondary mb-0">The dashboard route is protected by auth, email verification, and role middleware.</p>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-body">
                <h3 class="h6 fw-semibold">Service-driven redirect</h3>
                <p class="text-secondary mb-0">Login and registration both resolve the destination through a dedicated service class.</p>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-body">
                <h3 class="h6 fw-semibold">Default onboarding</h3>
                <p class="text-secondary mb-0">New registrations are assigned the Individual Customer role automatically.</p>
            </div>
        </div>
    </div>
</div>
@endif

@if ($role === 'Admin' && $adminDashboard)
<script src="{{ asset('js/chart.umd.min.js') }}"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const revenueCtx = document.getElementById('revenueChart');
        const operationsCtx = document.getElementById('operationsChart');

        if (revenueCtx) {
            new Chart(revenueCtx, {
                type: 'line',
                data: {
                    labels: @json($adminDashboard['charts']['revenue']['labels']),
                    datasets: [{
                        label: 'Revenue',
                        data: @json($adminDashboard['charts']['revenue']['values']),
                        borderColor: '#0d6efd',
                        backgroundColor: 'rgba(13, 110, 253, 0.15)',
                        fill: true,
                        tension: 0.35,
                    }],
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: {
                            display: false
                        },
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                        },
                    },
                },
            });
        }

        if (operationsCtx) {
            new Chart(operationsCtx, {
                type: 'doughnut',
                data: {
                    labels: @json($adminDashboard['charts']['operations']['labels']),
                    datasets: [{
                        data: @json($adminDashboard['charts']['operations']['values']),
                        backgroundColor: ['#0d6efd', '#198754', '#0dcaf0', '#dc3545'],
                    }],
                },
                options: {
                    responsive: true,
                    cutout: '68%',
                    plugins: {
                        legend: {
                            position: 'bottom',
                        },
                    },
                },
            });
        }
    });
</script>
@endif
@endsection