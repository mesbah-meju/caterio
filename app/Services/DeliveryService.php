<?php

namespace App\Services;

use App\Models\Delivery;
use App\Models\Order;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use InvalidArgumentException;

class DeliveryService
{
    public function listDeliveriesForUser(User $user, array $filters = []): EloquentCollection
    {
        $query = Delivery::query()->with(['order.customer', 'driver'])->latest();

        if (! $user->hasRole('Admin')) {
            $query->where('driver_id', $user->id);
        }

        if (! empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (! empty($filters['search'])) {
            $query->where(function ($searchQuery) use ($filters) {
                $searchQuery->search($filters['search']);
            });
        }

        return $query->get();
    }

    public function getAssignableOrders(): EloquentCollection
    {
        return Order::query()
            ->with(['customer', 'package'])
            ->where('status', Order::STATUS_APPROVED)
            ->whereDoesntHave('deliveries')
            ->latest('event_date')
            ->get();
    }

    public function getDeliveryDrivers(): EloquentCollection
    {
        return User::query()
            ->role('Delivery Staff')
            ->orderBy('name')
            ->get();
    }

    public function createAssignment(array $data): Delivery
    {
        return DB::transaction(function () use ($data) {
            $order = Order::query()->with('deliveries')->findOrFail($data['order_id']);
            $driver = User::query()->findOrFail($data['driver_id']);

            if ($order->status !== Order::STATUS_APPROVED) {
                throw new InvalidArgumentException('Only approved orders can be assigned to delivery staff.');
            }

            if ($order->deliveries()->exists()) {
                throw new InvalidArgumentException('This order already has a delivery assignment.');
            }

            if (! $driver->hasRole('Delivery Staff')) {
                throw new InvalidArgumentException('The selected driver must have the Delivery Staff role.');
            }

            return Delivery::create([
                'uuid' => (string) Str::uuid(),
                'order_id' => $order->id,
                'driver_id' => $driver->id,
                'vehicle_info' => Arr::get($data, 'vehicle_info'),
                'assigned_at' => now(),
                'status' => Delivery::STATUS_ASSIGNED,
                'tracking_info' => [
                    'assigned_by' => auth()->id(),
                ],
                'meta' => Arr::get($data, 'meta'),
            ])->load(['order.customer', 'driver']);
        });
    }

    public function updateAssignment(Delivery $delivery, array $data): Delivery
    {
        if ($delivery->isDelivered()) {
            throw new InvalidArgumentException('Delivered assignments cannot be changed.');
        }

        $driver = User::query()->findOrFail($data['driver_id']);

        if (! $driver->hasRole('Delivery Staff')) {
            throw new InvalidArgumentException('The selected driver must have the Delivery Staff role.');
        }

        $delivery->update([
            'driver_id' => $driver->id,
            'vehicle_info' => Arr::get($data, 'vehicle_info'),
            'meta' => Arr::get($data, 'meta'),
        ]);

        return $delivery->refresh()->load(['order.customer', 'driver']);
    }

    public function markOnTheWay(Delivery $delivery): Delivery
    {
        $this->assertCanTransition($delivery, Delivery::STATUS_ON_THE_WAY);

        $delivery->update([
            'status' => Delivery::STATUS_ON_THE_WAY,
            'on_the_way_at' => now(),
            'tracking_info' => array_merge($delivery->tracking_info ?? [], ['on_the_way_at' => now()->toDateTimeString()]),
        ]);

        return $delivery->refresh()->load(['order.customer', 'driver']);
    }

    public function markDelivered(Delivery $delivery): Delivery
    {
        $this->assertCanTransition($delivery, Delivery::STATUS_DELIVERED);

        return DB::transaction(function () use ($delivery) {
            $delivery->update([
                'status' => Delivery::STATUS_DELIVERED,
                'delivered_at' => now(),
                'actual_delivery_time' => now(),
                'tracking_info' => array_merge($delivery->tracking_info ?? [], ['delivered_at' => now()->toDateTimeString()]),
            ]);

            $delivery->order()->update([
                'status' => Order::STATUS_DELIVERED,
                'delivered_at' => now(),
            ]);

            return $delivery->refresh()->load(['order.customer', 'driver']);
        });
    }

    public function assignToDriver(User $actor, Delivery $delivery): void
    {
        if (! $actor->hasRole('Admin') && (int) $delivery->driver_id !== (int) $actor->id) {
            throw new InvalidArgumentException('You are not allowed to update this delivery.');
        }
    }

    public function assertCanTransition(Delivery $delivery, string $targetStatus): void
    {
        if ($delivery->isDelivered()) {
            throw new InvalidArgumentException('Delivered deliveries cannot be changed.');
        }

        if ($targetStatus === Delivery::STATUS_ON_THE_WAY && ! $delivery->isAssigned()) {
            throw new InvalidArgumentException('Delivery must be assigned before it can move on the way.');
        }

        if ($targetStatus === Delivery::STATUS_DELIVERED && ! in_array($delivery->status, [Delivery::STATUS_ASSIGNED, Delivery::STATUS_ON_THE_WAY], true)) {
            throw new InvalidArgumentException('Delivery must be assigned or on the way before it can be marked delivered.');
        }
    }
}