<?php

namespace App\Services;

use App\Models\Customer;
use App\Models\DailyMealRequest;
use App\Models\Package;
use App\Models\Subscription;
use Carbon\Carbon;
use InvalidArgumentException;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class SubscriptionService
{
    public function createSubscription(array $data): Subscription
    {
        return DB::transaction(function () use ($data) {
            $customer = Customer::query()->whereKey($data['customer_id'])->firstOrFail();
            if ($customer->customer_type !== 'corporate') {
                throw new InvalidArgumentException('Subscriptions are only available for corporate customers.');
            }

            $package = Package::query()->whereKey($data['package_id'])->firstOrFail();
            if ($package->status !== 'active') {
                throw new InvalidArgumentException('Only active packages can be subscribed to.');
            }

            $startDate = Carbon::parse($data['start_date'])->startOfDay();

            $subscription = Subscription::create([
                'uuid' => (string) Str::uuid(),
                'customer_id' => $data['customer_id'],
                'package_id' => $package->id,
                'start_date' => $startDate->toDateString(),
                'end_date' => Arr::get($data, 'end_date'),
                'status' => Subscription::STATUS_ACTIVE,
                'billing_cycle' => $data['billing_cycle'],
                'price' => $this->calculateBillingAmount($package->price, $data['billing_cycle']),
                'next_billing_date' => $this->calculateNextBillingDate($startDate, $data['billing_cycle'])->toDateString(),
                'meta' => Arr::get($data, 'meta'),
            ]);

            $this->generateDailyMealRequestsForSubscription($subscription, $startDate);

            return $subscription->refresh();
        });
    }

    public function updateSubscription(Subscription $subscription, array $data): Subscription
    {
        return DB::transaction(function () use ($subscription, $data) {
            $customer = Customer::query()->whereKey($data['customer_id'])->firstOrFail();
            if ($customer->customer_type !== 'corporate') {
                throw new InvalidArgumentException('Subscriptions are only available for corporate customers.');
            }

            $package = Package::query()->whereKey($data['package_id'])->firstOrFail();
            if ($package->status !== 'active') {
                throw new InvalidArgumentException('Only active packages can be subscribed to.');
            }

            $startDate = Carbon::parse($data['start_date'])->startOfDay();

            $subscription->update([
                'customer_id' => $data['customer_id'],
                'package_id' => $package->id,
                'start_date' => $startDate->toDateString(),
                'end_date' => Arr::get($data, 'end_date'),
                'billing_cycle' => $data['billing_cycle'],
                'price' => $this->calculateBillingAmount($package->price, $data['billing_cycle']),
                'next_billing_date' => $this->calculateNextBillingDate($startDate, $data['billing_cycle'])->toDateString(),
                'meta' => Arr::get($data, 'meta'),
            ]);

            return $subscription->refresh();
        });
    }

    public function pauseSubscription(Subscription $subscription): Subscription
    {
        if ($subscription->isPaused()) {
            return $subscription;
        }

        $subscription->update([
            'status' => Subscription::STATUS_PAUSED,
            'paused_at' => now(),
        ]);

        return $subscription->refresh();
    }

    public function resumeSubscription(Subscription $subscription): Subscription
    {
        if ($subscription->isActive()) {
            return $subscription;
        }

        $subscription->update([
            'status' => Subscription::STATUS_ACTIVE,
            'resumed_at' => now(),
            'next_billing_date' => $this->calculateNextBillingDate(now()->startOfDay(), $subscription->billing_cycle)->toDateString(),
        ]);

        return $subscription->refresh();
    }

    public function cancelSubscription(Subscription $subscription): Subscription
    {
        $subscription->update(['status' => Subscription::STATUS_CANCELLED]);

        return $subscription->refresh();
    }

    public function generateDailyMealRequestsForSubscription(Subscription $subscription, ?Carbon $date = null): array
    {
        $date = ($date ?? now())->startOfDay();

        $subscription->loadMissing(['package']);

        if (! $subscription->isActive()) {
            return [];
        }

        if ($subscription->end_date && $date->greaterThan(Carbon::parse($subscription->end_date)->endOfDay())) {
            return [];
        }

        return [DailyMealRequest::updateOrCreate(
            [
                'subscription_id' => $subscription->id,
                'date' => $date->toDateString(),
            ],
            [
                'uuid' => (string) Str::uuid(),
                'customer_id' => $subscription->customer_id,
                'meal_type' => $subscription->package->meal_type,
                'menu_item_id' => null,
                'quantity' => max(1, (int) ($subscription->meta['default_daily_quantity'] ?? 1)),
                'status' => 'requested',
                'notes' => [
                    'subscription_id' => $subscription->id,
                    'package_id' => $subscription->package_id,
                    'generated_by' => 'subscription-service',
                ],
            ]
        )];
    }

    public function generateDailyMealRequestsForDate(Carbon $date): int
    {
        $count = 0;

        Subscription::query()
            ->with(['package.menuItems'])
            ->where('status', Subscription::STATUS_ACTIVE)
            ->chunkById(100, function ($subscriptions) use ($date, &$count) {
                foreach ($subscriptions as $subscription) {
                    $count += count($this->generateDailyMealRequestsForSubscription($subscription, $date));
                }
            });

        return $count;
    }

    public function calculateBillingAmount(float $packagePrice, string $billingCycle): float
    {
        return match ($billingCycle) {
            'daily' => round($packagePrice, 2),
            'weekly' => round($packagePrice * 7, 2),
            'monthly' => round($packagePrice * 30, 2),
            default => round($packagePrice, 2),
        };
    }

    public function calculateNextBillingDate(Carbon $startDate, string $billingCycle): Carbon
    {
        return match ($billingCycle) {
            'daily' => $startDate->copy()->addDay(),
            'weekly' => $startDate->copy()->addWeek(),
            'monthly' => $startDate->copy()->addMonthNoOverflow(),
            default => $startDate->copy()->addMonthNoOverflow(),
        };
    }
}