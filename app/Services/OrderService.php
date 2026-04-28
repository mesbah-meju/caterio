<?php

namespace App\Services;

use App\Models\Customer;
use App\Models\Order;
use App\Models\Package;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class OrderService
{
    public function createOneTimeOrder(array $data): Order
    {
        return DB::transaction(function () use ($data) {
            $package = Package::query()->whereKey($data['package_id'])->firstOrFail();

            $quantity = (int) $data['quantity'];
            $subtotal = $this->calculateSubtotal($package, $quantity);
            $tax = $this->calculateTax($subtotal);
            $total = $this->calculateTotal($subtotal, $tax, 0);

            return Order::create([
                'uuid' => (string) Str::uuid(),
                'customer_id' => $data['customer_id'],
                'placed_by' => auth()->id(),
                'package_id' => $package->id,
                'quantity' => $quantity,
                'event_date' => $data['event_date'],
                'subtotal' => $subtotal,
                'tax' => $tax,
                'discount' => 0,
                'total' => $total,
                'status' => Order::STATUS_PENDING,
                'payment_status' => 'unpaid',
                'placed_at' => now(),
                'scheduled_for' => $data['event_date'],
                'notes' => filled($data['notes'] ?? null) ? ['text' => $data['notes']] : null,
            ]);
        });
    }

    public function approveOrder(Order $order): Order
    {
        if (! $order->isPending()) {
            return $order;
        }

        $order->update([
            'status' => Order::STATUS_APPROVED,
            'approved_at' => now(),
        ]);

        return $order->refresh();
    }

    public function markDelivered(Order $order): Order
    {
        if (! $order->isApproved()) {
            return $order;
        }

        $order->update([
            'status' => Order::STATUS_DELIVERED,
            'delivered_at' => now(),
        ]);

        return $order->refresh();
    }

    public function cancelOrder(Order $order): Order
    {
        if ($order->isDelivered()) {
            return $order;
        }

        $order->update([
            'status' => Order::STATUS_CANCELLED,
        ]);

        return $order->refresh();
    }

    public function calculateSubtotal(Package $package, int $quantity): float
    {
        return round(((float) $package->price) * $quantity, 2);
    }

    public function calculateTax(float $subtotal): float
    {
        return round($subtotal * 0.10, 2);
    }

    public function calculateTotal(float $subtotal, float $tax, float $discount): float
    {
        return round(max(0, $subtotal + $tax - $discount), 2);
    }
}