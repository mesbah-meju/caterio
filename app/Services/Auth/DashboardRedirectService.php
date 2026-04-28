<?php

namespace App\Services\Auth;

use App\Models\User;

class DashboardRedirectService
{
    public function defaultRoleName(): string
    {
        return User::ROLE_INDIVIDUAL_CUSTOMER;
    }

    public function dashboardRouteNameFor(User $user): string
    {
        if ($user->hasRole(User::ROLE_ADMIN)) {
            return 'dashboard.admin';
        }

        if ($user->hasRole(User::ROLE_CORPORATE_CUSTOMER)) {
            return 'dashboard.corporate-customer';
        }

        if ($user->hasRole(User::ROLE_DELIVERY_STAFF)) {
            return 'dashboard.delivery-staff';
        }

        if ($user->hasRole(User::ROLE_KITCHEN_STAFF)) {
            return 'dashboard.kitchen-staff';
        }

        return 'dashboard.individual-customer';
    }

    /**
     * @return array{title:string, description:string, highlights:list<array{label:string, value:string}>}
     */
    public function dashboardDataForRole(string $role): array
    {
        return match ($role) {
            User::ROLE_ADMIN => [
                'title' => 'Admin Operations Center',
                'description' => 'Oversee users, roles, permissions, and system-wide operations from one place.',
                'highlights' => [
                    ['label' => 'Focus', 'value' => 'Access governance'],
                    ['label' => 'Priority', 'value' => 'Platform supervision'],
                    ['label' => 'Shortcut', 'value' => 'Audit, manage, approve'],
                ],
            ],
            User::ROLE_CORPORATE_CUSTOMER => [
                'title' => 'Corporate Customer Dashboard',
                'description' => 'Manage company ordering workflows, approvals, and account activity.',
                'highlights' => [
                    ['label' => 'Focus', 'value' => 'Team purchasing'],
                    ['label' => 'Priority', 'value' => 'Order approvals'],
                    ['label' => 'Shortcut', 'value' => 'Track invoices and requests'],
                ],
            ],
            User::ROLE_DELIVERY_STAFF => [
                'title' => 'Delivery Staff Dashboard',
                'description' => 'Keep delivery assignments, routing, and completion status in sync.',
                'highlights' => [
                    ['label' => 'Focus', 'value' => 'Dispatch readiness'],
                    ['label' => 'Priority', 'value' => 'Route execution'],
                    ['label' => 'Shortcut', 'value' => 'Update status quickly'],
                ],
            ],
            User::ROLE_KITCHEN_STAFF => [
                'title' => 'Kitchen Staff Dashboard',
                'description' => 'Follow incoming prep work, production queues, and order handoff timing.',
                'highlights' => [
                    ['label' => 'Focus', 'value' => 'Ticket flow'],
                    ['label' => 'Priority', 'value' => 'Prep queue'],
                    ['label' => 'Shortcut', 'value' => 'Mark orders ready'],
                ],
            ],
            default => [
                'title' => 'Individual Customer Dashboard',
                'description' => 'Browse your account activity, place orders, and review your recent history.',
                'highlights' => [
                    ['label' => 'Focus', 'value' => 'Personal orders'],
                    ['label' => 'Priority', 'value' => 'Recent activity'],
                    ['label' => 'Shortcut', 'value' => 'Reorder favorites'],
                ],
            ],
        };
    }
}