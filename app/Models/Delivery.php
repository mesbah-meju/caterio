<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletes;

class Delivery extends Model
{
    use HasFactory, SoftDeletes;

    public const STATUS_PENDING = 'pending';
    public const STATUS_ASSIGNED = 'assigned';
    public const STATUS_ON_THE_WAY = 'on_the_way';
    public const STATUS_DELIVERED = 'delivered';

    protected $fillable = [
        'uuid',
        'order_id',
        'driver_id',
        'vehicle_info',
        'assigned_at',
        'on_the_way_at',
        'delivered_at',
        'pickup_time',
        'estimated_delivery_time',
        'actual_delivery_time',
        'status',
        'tracking_info',
        'meta',
    ];

    protected function casts(): array
    {
        return [
            'assigned_at' => 'datetime',
            'on_the_way_at' => 'datetime',
            'delivered_at' => 'datetime',
            'pickup_time' => 'datetime',
            'estimated_delivery_time' => 'datetime',
            'actual_delivery_time' => 'datetime',
            'tracking_info' => 'array',
            'meta' => 'array',
        ];
    }

    public function scopeSearch(Builder $query, ?string $term): Builder
    {
        if (blank($term)) {
            return $query;
        }

        return $query->whereHas('order.customer', function (Builder $customerQuery) use ($term) {
            $customerQuery->where('company_name', 'like', '%' . $term . '%')
                ->orWhere('contact_person', 'like', '%' . $term . '%');
        })->orWhereHas('driver', function (Builder $driverQuery) use ($term) {
            $driverQuery->where('name', 'like', '%' . $term . '%');
        });
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function driver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'driver_id');
    }

    public function orderInvoice(): HasOne
    {
        return $this->hasOne(Invoice::class, 'order_id', 'order_id');
    }

    public function isPending(): bool
    {
        return $this->status === self::STATUS_PENDING;
    }

    public function isAssigned(): bool
    {
        return $this->status === self::STATUS_ASSIGNED;
    }

    public function isOnTheWay(): bool
    {
        return $this->status === self::STATUS_ON_THE_WAY;
    }

    public function isDelivered(): bool
    {
        return $this->status === self::STATUS_DELIVERED;
    }
}