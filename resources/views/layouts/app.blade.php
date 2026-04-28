<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title ?? '' }} - {{ config('app.name', 'Caterio') }}</title>

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <!-- Vite -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body {
            display: flex;
            min-height: 100vh;
            background-color: #f8f9fa;
        }

        .main-content {
            flex: 1;
            display: flex;
            flex-direction: column;
            overflow-x: hidden;
        }


        @media (max-width: 768px) {
            body {
                flex-direction: column;
            }

            .sidebar {
                width: 100% !important;
                min-height: auto !important;
                position: relative !important;
                top: auto !important;
                border-right: none;
                border-bottom: 1px solid #dee2e6;
            }
        }
    </style>
    <style>
        .dashboard-navbar {
            height: 80px;
            background: linear-gradient(135deg, #ffffff, #f8fafc);
            border-bottom: 1px solid #eef1f4;
            display: flex;
            align-items: center;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.03);
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        /* Brand / Title */
        .dashboard-navbar .navbar-brand {
            font-size: 1.2rem;
            font-weight: 600;
            color: #34495e;
            letter-spacing: 0.3px;
        }

        /* Right section spacing */
        .dashboard-navbar .right-section {
            display: flex;
            align-items: center;
        }

        /* Profile Button */
        .dashboard-navbar .profile-btn {
            display: flex;
            align-items: center;
            gap: 8px;
            background: #ffffff;
            border: 1px solid #e3e6ea;
            padding: 6px 12px;
            border-radius: 8px;
            font-size: 0.9rem;
            font-weight: 500;
            color: #2c3e50;
            transition: all 0.25s ease;
        }

        .dashboard-navbar .profile-btn i {
            font-size: 1.2rem;
            color: #6c757d;
        }

        .dashboard-navbar .profile-btn:hover {
            background: #f4f7fb;
            border-color: #d6dbe1;
        }

        /* Dropdown */
        .dashboard-navbar .dropdown-menu {
            border-radius: 12px;
            border: none;
            box-shadow: 0 12px 30px rgba(0, 0, 0, 0.08);
            padding: 8px 0;
            min-width: 180px;
        }

        /* Dropdown Items */
        .dashboard-navbar .dropdown-item {
            padding: 10px 16px;
            font-size: 0.9rem;
            display: flex;
            align-items: center;
            gap: 10px;
            transition: 0.2s;
        }

        .dashboard-navbar .dropdown-item i {
            font-size: 1rem;
            color: #6c757d;
        }

        .dashboard-navbar .dropdown-item:hover {
            background: #f5f7fa;
        }

        /* Logout */
        .dashboard-navbar .dropdown-item.text-danger:hover {
            background: #fff5f5;
        }
    </style>


    @stack('styles')
</head>

<body>
    <!-- Sidebar -->
    <x-sidebar :user="auth()->user()" />

    <!-- Main Content -->
    <div class="main-content">
        <!-- Top Navbar -->
        <div class="navbar dashboard-navbar">
            <div class="container-fluid px-4">
                <div class="d-flex align-items-center justify-content-between w-100">

                    <!-- Left: Title -->
                    <div class="navbar-brand mb-0">
                        <span class="fw-semibold text-dark">
                            {{ config('app.name', 'Caterio') }}
                        </span>
                        <small class="text-muted ms-2">
                            {{ config('app.description', 'Catering Management System') }}
                        </small>
                    </div>

                    <!-- Right: User Section -->
                    <div class="right-section">

                        <!-- Profile Dropdown -->
                        <div class="dropdown">
                            <button class="profile-btn" type="button" data-bs-toggle="dropdown">

                                <span class="text-muted small">
                                    {{ auth()->user()->primaryRoleName() ?? 'User' }}
                                </span>

                                <i class="bi bi-person-circle"></i>
                            </button>

                            <ul class="dropdown-menu dropdown-menu-end">

                                <li>
                                    <a class="dropdown-item" href="{{ route('profile.edit') }}">
                                        <i class="bi bi-person"></i> Profile
                                    </a>
                                </li>

                                <li>
                                    <hr class="dropdown-divider">
                                </li>

                                <li>
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit" class="dropdown-item text-danger">
                                            <i class="bi bi-box-arrow-right"></i> Logout
                                        </button>
                                    </form>
                                </li>

                            </ul>
                        </div>

                    </div>

                </div>
            </div>
        </div>


        <!-- Page Content -->
        <div class="container-fluid p-4">
            @if ($errors->any())
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <strong>{{ __('Whoops! Something went wrong.') }}</strong>
                <ul class="mb-0 mt-2">
                    @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            @endif

            @if (session('status'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('status') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            @endif

            @yield('content')
            {{ $slot ?? '' }}
        </div>
    </div>
    @stack('scripts')
</body>

</html>