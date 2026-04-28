<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\DeliveryController;
use App\Http\Controllers\MenuItemController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\DailyMealRequestController;
use App\Http\Controllers\PackageController;
use App\Http\Controllers\SubscriptionController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

// ==================== PUBLIC ROUTES ====================
Route::get('/', function () {
    return view('welcome');
});

// ==================== AUTHENTICATED ROUTES ====================
Route::middleware(['auth', 'verified'])->group(function () {
    // Dashboard redirect based on role
    Route::get('/dashboard', [DashboardController::class, 'redirect'])->name('dashboard');

    // Role-specific dashboards
    Route::get('/admin/dashboard', [DashboardController::class, 'show'])
        ->middleware('role:Admin')
        ->defaults('role', 'Admin')
        ->name('dashboard.admin');

    Route::get('/corporate-customer/dashboard', [DashboardController::class, 'show'])
        ->middleware('role:Corporate Customer')
        ->defaults('role', 'Corporate Customer')
        ->name('dashboard.corporate-customer');

    Route::get('/individual-customer/dashboard', [DashboardController::class, 'show'])
        ->middleware('role:Individual Customer')
        ->defaults('role', 'Individual Customer')
        ->name('dashboard.individual-customer');

    Route::get('/delivery-staff/dashboard', [DashboardController::class, 'show'])
        ->middleware('role:Delivery Staff')
        ->defaults('role', 'Delivery Staff')
        ->name('dashboard.delivery-staff');

    Route::get('/kitchen-staff/dashboard', [DashboardController::class, 'show'])
        ->middleware('role:Kitchen Staff')
        ->defaults('role', 'Kitchen Staff')
        ->name('dashboard.kitchen-staff');

    // Profile routes - available to all authenticated users
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// ==================== CUSTOMER ROUTES ====================
Route::middleware(['auth', 'verified', 'role:Corporate Customer|Individual Customer|Delivery Staff|Kitchen Staff'])->group(function () {
    // Daily meal requests - for customers to manage their meal requests
    Route::get('/daily-meal-requests', [DailyMealRequestController::class, 'index'])->name('daily-meal-requests.index');
    Route::post('/daily-meal-requests/{subscription}', [DailyMealRequestController::class, 'store'])->name('daily-meal-requests.store');
    Route::post('/daily-meal-requests/{dailyMealRequest}', [DailyMealRequestController::class, 'update'])->name('daily-meal-requests.update');

    // Deliveries - for customers and delivery staff to view
    Route::get('/deliveries', [DeliveryController::class, 'index'])->name('deliveries.index');
    Route::get('/deliveries/{delivery}', [DeliveryController::class, 'show'])->name('deliveries.show');
    
    // Delivery staff can mark as on-the-way and delivered
    Route::post('/deliveries/{delivery}/on-the-way', [DeliveryController::class, 'onTheWay'])->name('deliveries.on-the-way')->middleware('role:Delivery Staff');
    Route::post('/deliveries/{delivery}/delivered', [DeliveryController::class, 'markDelivered'])->name('deliveries.delivered')->middleware('role:Delivery Staff');
});

// ==================== ADMIN ROUTES ====================
Route::middleware(['auth', 'verified', 'role:Admin'])->prefix('admin')->group(function () {
    // Customer Management
    Route::resource('customers', CustomerController::class);

    // Package Management
    Route::resource('packages', PackageController::class)->names([
        'index' => 'packages.index',
        'create' => 'packages.create',
        'store' => 'packages.store',
        'show' => 'packages.show',
        'edit' => 'packages.edit',
        'update' => 'packages.update',
        'destroy' => 'packages.destroy',
    ]);
    Route::post('packages/{package}/items', [PackageController::class, 'attachItem'])->name('packages.items.attach');
    Route::delete('packages/{package}/items/{menuItem}', [PackageController::class, 'detachItem'])->name('packages.items.detach');

    // Menu Item Management
    Route::resource('menu-items', MenuItemController::class)->names([
        'index' => 'menu-items.index',
        'create' => 'menu-items.create',
        'store' => 'menu-items.store',
        'show' => 'menu-items.show',
        'edit' => 'menu-items.edit',
        'update' => 'menu-items.update',
        'destroy' => 'menu-items.destroy',
    ]);

    // Order Management
    Route::resource('orders', OrderController::class)->names([
        'index' => 'orders.index',
        'create' => 'orders.create',
        'store' => 'orders.store',
        'show' => 'orders.show',
        'edit' => 'orders.edit',
        'update' => 'orders.update',
        'destroy' => 'orders.destroy',
    ]);
    Route::post('orders/{order}/approve', [OrderController::class, 'approve'])->name('orders.approve');
    Route::post('orders/{order}/deliver', [OrderController::class, 'deliver'])->name('orders.deliver');

    // Subscription Management
    Route::resource('subscriptions', SubscriptionController::class)->names([
        'index' => 'subscriptions.index',
        'create' => 'subscriptions.create',
        'store' => 'subscriptions.store',
        'show' => 'subscriptions.show',
        'edit' => 'subscriptions.edit',
        'update' => 'subscriptions.update',
        'destroy' => 'subscriptions.destroy',
    ]);
    Route::post('subscriptions/{subscription}/pause', [SubscriptionController::class, 'pause'])->name('subscriptions.pause');
    Route::post('subscriptions/{subscription}/resume', [SubscriptionController::class, 'resume'])->name('subscriptions.resume');
    Route::post('subscriptions/{subscription}/generate-daily', [SubscriptionController::class, 'generateDailyMeals'])->name('subscriptions.generate-daily');
    Route::post('subscriptions/generate-today', [SubscriptionController::class, 'generateTodayMeals'])->name('subscriptions.generate-today');

    // Delivery Management
    Route::get('deliveries/create', [DeliveryController::class, 'create'])->name('deliveries.create');
    Route::post('deliveries', [DeliveryController::class, 'store'])->name('deliveries.store');
    Route::get('deliveries/{delivery}/edit', [DeliveryController::class, 'edit'])->name('deliveries.edit');
    Route::put('deliveries/{delivery}', [DeliveryController::class, 'update'])->name('deliveries.update');

    // Invoice Management
    Route::resource('invoices', InvoiceController::class)->names([
        'index' => 'invoices.index',
        'create' => 'invoices.create',
        'store' => 'invoices.store',
        'show' => 'invoices.show',
        'edit' => 'invoices.edit',
        'update' => 'invoices.update',
        'destroy' => 'invoices.destroy',
    ]);
    Route::post('invoices/generate-monthly', [InvoiceController::class, 'generateMonthly'])->name('invoices.generate-monthly');
    Route::post('invoices/{invoice}/payments', [InvoiceController::class, 'recordPayment'])->name('invoices.payments.store');

    // Payment Management
    Route::resource('payments', PaymentController::class)->names([
        'index' => 'payments.index',
        'create' => 'payments.create',
        'store' => 'payments.store',
        'show' => 'payments.show',
        'edit' => 'payments.edit',
        'update' => 'payments.update',
        'destroy' => 'payments.destroy',
    ]);
    Route::post('payments/{payment}/refund', [PaymentController::class, 'refund'])->name('payments.refund');
});

// Update non-prefixed admin routes to use admin prefix for backwards compatibility
Route::middleware(['auth', 'verified', 'role:Admin'])->group(function () {
    // Redirect old routes to new admin prefix routes for backwards compatibility
    Route::get('/customers', fn() => redirect()->route('admin.customers.index'))->name('customers.index');
    Route::get('/customers/{customer}', fn($customer) => redirect()->route('admin.customers.show', $customer))->name('customers.show');
    Route::get('/customers/{customer}/edit', fn($customer) => redirect()->route('admin.customers.edit', $customer))->name('customers.edit');
    Route::get('/customers/create', fn() => redirect()->route('admin.customers.create'))->name('customers.create');
    
    Route::get('/packages', fn() => redirect()->route('admin.packages.index'))->name('packages.index');
    Route::get('/packages/{package}', fn($package) => redirect()->route('admin.packages.show', $package))->name('packages.show');
    Route::get('/packages/{package}/edit', fn($package) => redirect()->route('admin.packages.edit', $package))->name('packages.edit');
    Route::get('/packages/create', fn() => redirect()->route('admin.packages.create'))->name('packages.create');
    
    Route::get('/menu-items', fn() => redirect()->route('admin.menu-items.index'))->name('menu-items.index');
    Route::get('/menu-items/{menuItem}', fn($menuItem) => redirect()->route('admin.menu-items.show', $menuItem))->name('menu-items.show');
    Route::get('/menu-items/{menuItem}/edit', fn($menuItem) => redirect()->route('admin.menu-items.edit', $menuItem))->name('menu-items.edit');
    Route::get('/menu-items/create', fn() => redirect()->route('admin.menu-items.create'))->name('menu-items.create');
    
    Route::get('/orders', fn() => redirect()->route('admin.orders.index'))->name('orders.index');
    Route::get('/orders/{order}', fn($order) => redirect()->route('admin.orders.show', $order))->name('orders.show');
    Route::get('/orders/{order}/edit', fn($order) => redirect()->route('admin.orders.edit', $order))->name('orders.edit');
    Route::get('/orders/create', fn() => redirect()->route('admin.orders.create'))->name('orders.create');
    
    Route::get('/subscriptions', fn() => redirect()->route('admin.subscriptions.index'))->name('subscriptions.index');
    Route::get('/subscriptions/{subscription}', fn($subscription) => redirect()->route('admin.subscriptions.show', $subscription))->name('subscriptions.show');
    Route::get('/subscriptions/{subscription}/edit', fn($subscription) => redirect()->route('admin.subscriptions.edit', $subscription))->name('subscriptions.edit');
    Route::get('/subscriptions/create', fn() => redirect()->route('admin.subscriptions.create'))->name('subscriptions.create');
    
    Route::get('/invoices', fn() => redirect()->route('admin.invoices.index'))->name('invoices.index');
    Route::get('/invoices/{invoice}', fn($invoice) => redirect()->route('admin.invoices.show', $invoice))->name('invoices.show');
    Route::get('/invoices/create', fn() => redirect()->route('admin.invoices.create'))->name('invoices.create');
    
    Route::get('/payments', fn() => redirect()->route('admin.payments.index'))->name('payments.index');
    Route::get('/payments/{payment}', fn($payment) => redirect()->route('admin.payments.show', $payment))->name('payments.show');
    Route::get('/payments/{payment}/edit', fn($payment) => redirect()->route('admin.payments.edit', $payment))->name('payments.edit');
    Route::get('/payments/create', fn() => redirect()->route('admin.payments.create'))->name('payments.create');
});

require __DIR__.'/auth.php';
