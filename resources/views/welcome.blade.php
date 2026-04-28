<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <!doctype html>
    <html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>{{ config('app.name', 'Laravel') }}</title>

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>

<body class="bg-body-tertiary text-body">
    <div class="container px-5">
        <div class="min-vh-100 d-flex align-items-center py-5">
            <div class="container">
                <div class="row align-items-center g-4">
                    <div class="col-lg-6">
                        <span class="badge text-bg-dark mb-3">Caterio RBAC</span>
                        <h1 class="display-4 fw-bold mb-3">Role-aware access for a multi-tenant catering workflow.</h1>
                        <p class="lead text-secondary mb-4">Admin, corporate customer, individual customer, delivery staff, and kitchen staff all land on protected dashboards with middleware-backed access control.</p>

                        <div class="d-flex flex-wrap gap-3">
                            @auth
                            <a href="{{ route('dashboard') }}" class="btn btn-dark btn-lg">Go to dashboard</a>
                            @else
                            <a href="{{ route('login') }}" class="btn btn-dark btn-lg">Log in</a>
                            @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="btn btn-outline-dark btn-lg">Register</a>
                            @endif
                            @endauth
                        </div>
                    </div>

                    <div class="col-lg-6">
                        <div class="row g-3">
                            @foreach ([
                            ['title' => 'Admin', 'text' => 'System oversight and user governance.'],
                            ['title' => 'Corporate Customer', 'text' => 'Company-level ordering and approvals.'],
                            ['title' => 'Individual Customer', 'text' => 'Personal ordering and account history.'],
                            ['title' => 'Delivery Staff', 'text' => 'Dispatch, delivery, and status updates.'],
                            ['title' => 'Kitchen Staff', 'text' => 'Prep queue and kitchen execution.'],
                            ] as $card)
                            <div class="col-md-6">
                                <div class="card border-0 shadow-sm rounded-4 h-100">
                                    <div class="card-body">
                                        <h2 class="h5 fw-semibold">{{ $card['title'] }}</h2>
                                        <p class="text-secondary mb-0">{{ $card['text'] }}</p>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>

</html>

</body>

</html>