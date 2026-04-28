<?php

namespace App\Services;

use App\Models\DailyMealRequest;
use App\Models\Subscription;
use Carbon\Carbon;
use Illuminate\Database\QueryException;
use Illuminate\Support\Collection;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class DailyMealRequestService
{
    public function getCalendarMonth(?string $month = null): Carbon
    {
        return $month ? Carbon::createFromFormat('Y-m', $month)->startOfMonth() : now()->startOfMonth();
    }

    public function getSubscriptionsForActor($user): Collection
    {
        if ($user->hasRole('Admin')) {
            return Subscription::query()->with(['customer', 'package'])->latest()->get();
        }

        return Subscription::query()
            ->with(['customer', 'package'])
            ->whereHas('customer', fn ($query) => $query->where('user_id', $user->id))
            ->latest()
            ->get();
    }

    public function getSubscriptionByAccess($user, int $subscriptionId): Subscription
    {
        $subscription = Subscription::query()->with(['customer', 'package.menuItems'])->findOrFail($subscriptionId);

        if (! $user->hasRole('Admin') && (int) $subscription->customer?->user_id !== (int) $user->id) {
            abort(403);
        }

        return $subscription;
    }

    public function getRequestsForMonth(Subscription $subscription, Carbon $month): Collection
    {
        return DailyMealRequest::query()
            ->with(['menuItem'])
            ->where('subscription_id', $subscription->id)
            ->whereBetween('date', [$month->copy()->startOfMonth()->toDateString(), $month->copy()->endOfMonth()->toDateString()])
            ->orderBy('date')
            ->get()
            ->groupBy(fn (DailyMealRequest $request) => $request->date->format('Y-m-d'));
    }

    public function validateMonthlyPayload(array $payload): array
    {
        return Validator::make($payload, [
            'month' => ['required', 'date_format:Y-m'],
            'days' => ['required', 'array'],
            'days.*' => ['nullable', 'integer', 'min:0'],
        ])->validate();
    }

    public function validateSingleQuantityPayload(array $payload): array
    {
        return Validator::make($payload, [
            'quantity' => ['required', 'integer', 'min:0'],
        ])->validate();
    }

    public function saveMonthlyMealQuantities(Subscription $subscription, array $payload, bool $override = false): int
    {
        return DB::transaction(function () use ($subscription, $payload, $override) {
            $saved = 0;

            foreach (Arr::get($payload, 'days', []) as $date => $quantity) {
                $dateValue = Carbon::createFromFormat('Y-m-d', $date)->toDateString();
                $quantity = max(0, (int) $quantity);

                $existing = DailyMealRequest::query()
                    ->where('subscription_id', $subscription->id)
                    ->whereDate('date', $dateValue)
                    ->first();

                try {
                    DailyMealRequest::updateOrCreate(
                        [
                            'subscription_id' => $subscription->id,
                            'date' => $dateValue,
                        ],
                        [
                            'uuid' => $existing?->uuid ?? (string) Str::uuid(),
                            'customer_id' => $subscription->customer_id,
                            'meal_type' => $subscription->package->meal_type,
                            'menu_item_id' => null,
                            'quantity' => $quantity,
                            'status' => 'requested',
                            'notes' => [
                                'saved_by' => auth()->id(),
                                'override' => $override,
                            ],
                        ]
                    );
                    $saved++;
                } catch (QueryException $exception) {
                    if (! str_contains($exception->getMessage(), 'daily_meal_requests_subscription_id_date_unique')) {
                        throw $exception;
                    }

                    DailyMealRequest::query()
                        ->where('subscription_id', $subscription->id)
                        ->whereDate('date', $dateValue)
                        ->update([
                            'quantity' => $quantity,
                            'menu_item_id' => null,
                            'notes' => [
                                'saved_by' => auth()->id(),
                                'override' => $override,
                            ],
                        ]);

                    $saved++;
                }
            }

            return $saved;
        });
    }

    public function validateQuantityAccess($user, Subscription $subscription): void
    {
        if ($user->hasRole('Admin')) {
            return;
        }

        if ((int) $subscription->customer?->user_id !== (int) $user->id) {
            abort(403);
        }
    }
}