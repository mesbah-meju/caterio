<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\AdminDashboardService;
use App\Services\Auth\DashboardRedirectService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __construct(
        private readonly DashboardRedirectService $dashboardRedirectService,
        private readonly AdminDashboardService $adminDashboardService,
    ) {
    }

    public function redirect(Request $request): RedirectResponse
    {
        return redirect()->route($this->dashboardRedirectService->dashboardRouteNameFor($request->user()));
    }

    public function show(Request $request, string $role): View
    {
        return view('dashboard', [
            'adminDashboard' => $role === User::ROLE_ADMIN ? $this->adminDashboardService->summary() : null,
            'dashboard' => $this->dashboardRedirectService->dashboardDataForRole($role),
            'role' => $role,
            'user' => $request->user(),
        ]);
    }
}