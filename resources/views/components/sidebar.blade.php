@props(['user' => auth()->user()])

<aside class="sidebar bg-dark border-end border-dark" style="width: 280px; min-height: 100vh; position: sticky; top: 0;">
    <!-- Sidebar Header --> 
    <div style="height: 75px; display: flex; align-items: center; justify-content: center;">
        <a href="{{ route('dashboard') }}" class="d-flex align-items-center gap-2 text-decoration-none text-white">
           <img src="{{ asset('assets/logos/caterio.png') }}" alt="{{ $user->name }}" style="height: 65px; object-fit: cover;">
        </a>
    </div>

    <!-- Navigation Menu -->
    <nav class="flex-grow-1 p-3">
        <div class="nav-section mb-4">
            <a href="{{ route('dashboard') }}" class="nav-link d-flex align-items-center gap-2 text-decoration-none text-secondary hover-text-white transition-colors px-3 py-2 rounded @if(request()->routeIs('dashboard*')) active bg-primary text-white @endif">
                <i class="bi bi-speedometer2"></i>
                <span>Dashboard</span>
            </a>
        </div>

        @if($user->hasRole('Admin'))
            <div class="nav-section mb-4">
                <div class="nav-section-title small fw-semibold text-secondary text-uppercase px-3 mb-2">Management</div>
                
                <a href="{{ route('customers.index') }}" class="nav-link d-flex align-items-center gap-2 text-decoration-none text-secondary hover-text-white transition-colors px-3 py-2 rounded @if(request()->routeIs('customers.*')) active bg-primary text-white @endif">
                    <i class="bi bi-people-fill"></i>
                    <span>Customers</span>
                </a>

                <a href="{{ route('packages.index') }}" class="nav-link d-flex align-items-center gap-2 text-decoration-none text-secondary hover-text-white transition-colors px-3 py-2 rounded @if(request()->routeIs('packages.*')) active bg-primary text-white @endif">
                    <i class="bi bi-box-seam"></i>
                    <span>Packages</span>
                </a>

                <a href="{{ route('menu-items.index') }}" class="nav-link d-flex align-items-center gap-2 text-decoration-none text-secondary hover-text-white transition-colors px-3 py-2 rounded @if(request()->routeIs('menu-items.*')) active bg-primary text-white @endif">
                    <i class="bi bi-cup-straw"></i>
                    <span>Menu Items</span>
                </a>

                <a href="{{ route('orders.index') }}" class="nav-link d-flex align-items-center gap-2 text-decoration-none text-secondary hover-text-white transition-colors px-3 py-2 rounded @if(request()->routeIs('orders.*')) active bg-primary text-white @endif">
                    <i class="bi bi-receipt"></i>
                    <span>One-Time Orders</span>
                </a>
            </div>

            <div class="nav-section mb-4">
                <div class="nav-section-title small fw-semibold text-secondary text-uppercase px-3 mb-2">Operations</div>
                
                <a href="{{ route('subscriptions.index') }}" class="nav-link d-flex align-items-center gap-2 text-decoration-none text-secondary hover-text-white transition-colors px-3 py-2 rounded @if(request()->routeIs('subscriptions.*')) active bg-primary text-white @endif">
                    <i class="bi bi-calendar-check"></i>
                    <span>Subscriptions</span>
                </a>

                <a href="{{ route('daily-meal-requests.index') }}" class="nav-link d-flex align-items-center gap-2 text-decoration-none text-secondary hover-text-white transition-colors px-3 py-2 rounded @if(request()->routeIs('daily-meal-requests.*')) active bg-primary text-white @endif">
                    <i class="bi bi-calendar-day"></i>
                    <span>Daily Meals</span>
                </a>

                <a href="{{ route('deliveries.index') }}" class="nav-link d-flex align-items-center gap-2 text-decoration-none text-secondary hover-text-white transition-colors px-3 py-2 rounded @if(request()->routeIs('deliveries.*')) active bg-primary text-white @endif">
                    <i class="bi bi-truck"></i>
                    <span>Deliveries</span>
                </a>
            </div>

            <div class="nav-section mb-4">
                <div class="nav-section-title small fw-semibold text-secondary text-uppercase px-3 mb-2">Financial</div>
                
                <a href="{{ route('invoices.index') }}" class="nav-link d-flex align-items-center gap-2 text-decoration-none text-secondary hover-text-white transition-colors px-3 py-2 rounded @if(request()->routeIs('invoices.*')) active bg-primary text-white @endif">
                    <i class="bi bi-file-earmark-text"></i>
                    <span>Invoices</span>
                </a>

                <a href="{{ route('payments.index') }}" class="nav-link d-flex align-items-center gap-2 text-decoration-none text-secondary hover-text-white transition-colors px-3 py-2 rounded @if(request()->routeIs('payments.*')) active bg-primary text-white @endif">
                    <i class="bi bi-credit-card"></i>
                    <span>Payments</span>
                </a>
            </div>
        @elseif($user->hasRole(['Corporate Customer', 'Individual Customer']))
            <div class="nav-section mb-4">
                <a href="{{ route('daily-meal-requests.index') }}" class="nav-link d-flex align-items-center gap-2 text-decoration-none text-secondary hover-text-white transition-colors px-3 py-2 rounded @if(request()->routeIs('daily-meal-requests.*')) active bg-primary text-white @endif">
                    <i class="bi bi-calendar-day"></i>
                    <span>Daily Meals</span>
                </a>

                <a href="{{ route('deliveries.index') }}" class="nav-link d-flex align-items-center gap-2 text-decoration-none text-secondary hover-text-white transition-colors px-3 py-2 rounded @if(request()->routeIs('deliveries.*')) active bg-primary text-white @endif">
                    <i class="bi bi-truck"></i>
                    <span>Deliveries</span>
                </a>

                <a href="{{ route('orders.index') }}" class="nav-link d-flex align-items-center gap-2 text-decoration-none text-secondary hover-text-white transition-colors px-3 py-2 rounded @if(request()->routeIs('orders.*')) active bg-primary text-white @endif">
                    <i class="bi bi-receipt"></i>
                    <span>My Orders</span>
                </a>
            </div>
        @elseif($user->hasRole(['Delivery Staff', 'Kitchen Staff']))
            <div class="nav-section mb-4">
                <a href="{{ route('deliveries.index') }}" class="nav-link d-flex align-items-center gap-2 text-decoration-none text-secondary hover-text-white transition-colors px-3 py-2 rounded @if(request()->routeIs('deliveries.*')) active bg-primary text-white @endif">
                    <i class="bi bi-truck"></i>
                    <span>Deliveries</span>
                </a>

                @if($user->hasRole('Kitchen Staff'))
                    <a href="{{ route('daily-meal-requests.index') }}" class="nav-link d-flex align-items-center gap-2 text-decoration-none text-secondary hover-text-white transition-colors px-3 py-2 rounded @if(request()->routeIs('daily-meal-requests.*')) active bg-primary text-white @endif">
                        <i class="bi bi-calendar-day"></i>
                        <span>Meal Requests</span>
                    </a>
                @endif
            </div>
        @endif
    </nav>
</aside>

<style>
    .sidebar {
        display: flex !important;
        flex-direction: column !important;
    }

    .nav-section-title {
        letter-spacing: 0.05em !important;
    }

    .nav-link {
        font-size: 0.95rem !important;
        color: #adb5bd !important;
        transition: all 0.2s ease   !important;
    }

    .nav-link:hover {
        color: #fff !important;
        background-color: rgba(13, 110, 253, 0.1) !important;
    }

    .nav-link.active {
        background-color: #0d6efd !important;
        color: #fff !important;
    }

    .nav-link i {
        width: 20px !important;
        text-align: center !important;
    }
</style>
