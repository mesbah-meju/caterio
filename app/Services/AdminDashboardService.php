<?php

namespace App\Services;

use App\Models\Customer;
use App\Models\Delivery;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Subscription;
use Carbon\CarbonImmutable;
use Carbon\CarbonPeriod;

class AdminDashboardService
{
    /**
     * @return array<string, mixed>
     */
    public function summary(): array
    {
        $now = CarbonImmutable::now();
        $monthStart = $now->startOfMonth();
        $monthEnd = $now->endOfMonth();

        $revenueByDay = Payment::query()
            ->where('status', Payment::STATUS_COMPLETED)
            ->whereNotNull('paid_at')
            ->whereBetween('paid_at', [$monthStart, $monthEnd])
            ->selectRaw('DATE(paid_at) as day, SUM(amount) as total')
            ->groupBy('day')
            ->pluck('total', 'day');

        $labels = [];
        $values = [];

        foreach (CarbonPeriod::create($monthStart, '1 day', $monthEnd) as $date) {
            $key = $date->format('Y-m-d');
            $labels[] = $date->format('M j');
            $values[] = (float) ($revenueByDay[$key] ?? 0);
        }

        return [
            'cards' => [
                [
                    'label' => 'Total customers',
                    'value' => Customer::query()->count(),
                    'abbr' => 'CU',
                    'tone' => 'primary',
                ],
                [
                    'label' => "Today's orders", 
                    'value' => Order::query()->whereDate('placed_at', $now->toDateString())->count(),
                    'abbr' => 'OD',
                    'tone' => 'success',
                ],
                [
                    'label' => 'Active subscriptions',
                    'value' => Subscription::query()->where('status', Subscription::STATUS_ACTIVE)->count(),
                    'abbr' => 'AS',
                    'tone' => 'info',
                ],
                [
                    'label' => 'Revenue this month',
                    'value' => Payment::query()
                        ->where('status', Payment::STATUS_COMPLETED)
                        ->whereNotNull('paid_at')
                        ->whereBetween('paid_at', [$monthStart, $monthEnd])
                        ->sum('amount'),
                    'abbr' => 'RV',
                    'tone' => 'warning',
                    'currency' => true,
                ],
                [
                    'label' => 'Pending deliveries',
                    'value' => Delivery::query()->where('status', Delivery::STATUS_PENDING)->count(),
                    'abbr' => 'PD',
                    'tone' => 'danger',
                ],
            ],
            'charts' => [
                'revenue' => [
                    'labels' => $labels,
                    'values' => $values,
                ],
                'operations' => [
                    'labels' => ['Customers', 'Orders today', 'Active subs', 'Pending deliveries'],
                    'values' => [
                        Customer::query()->count(),
                        Order::query()->whereDate('placed_at', $now->toDateString())->count(),
                        Subscription::query()->where('status', Subscription::STATUS_ACTIVE)->count(),
                        Delivery::query()->where('status', Delivery::STATUS_PENDING)->count(),
                    ],
                ],
            ],
            'updated_at' => $now->format('M j, Y g:i A'),
        ];
    }
}