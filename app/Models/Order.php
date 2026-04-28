<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Order extends Model
{
    use HasFactory, SoftDeletes;

    public const STATUS_PENDING = 'pending';
    public const STATUS_APPROVED = 'approved';
    public const STATUS_DELIVERED = 'delivered';
    public const STATUS_CANCELLED = 'cancelled';

    protected $fillable = [
        'uuid',
        'customer_id',
        'placed_by',
        'package_id',
        'quantity',
        'event_date',
        'subtotal',
        'tax',
        'discount',
        'total',
        'status',
        'payment_status',
        'placed_at',
        'scheduled_for',
        'approved_at',
        'delivered_at',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'quantity' => 'integer',
            'subtotal' => 'decimal:2',
            'tax' => 'decimal:2',
            'discount' => 'decimal:2',
            'total' => 'decimal:2',
            'event_date' => 'date',
            'placed_at' => 'datetime',
            'scheduled_for' => 'datetime',
            'approved_at' => 'datetime',
            'delivered_at' => 'datetime',
            'notes' => 'array',
        ];
    }

    public function scopeSearch($query, ?string $term)
    {
        if (blank($term)) {
            return $query;
        }

        return $query->where(function ($builder) use ($term) {
            $builder->whereHas('customer', function ($customerQuery) use ($term) {
                $customerQuery->where('contact_person', 'like', '%' . $term . '%')
                    ->orWhere('company_name', 'like', '%' . $term . '%');
            })->orWhereHas('package', function ($packageQuery) use ($term) {
                $packageQuery->where('name', 'like', '%' . $term . '%');
            });
        });
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function placedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'placed_by');
    }

    public function package(): BelongsTo
    {
        return $this->belongsTo(Package::class);
    }

    public function invoiceLines(): MorphMany
    {
        return $this->morphMany(InvoiceLine::class, 'sourceable');
    }

    public function isPending(): bool
    {
        return $this->status === self::STATUS_PENDING;
    }

    public function isApproved(): bool
    {
        return $this->status === self::STATUS_APPROVED;
    }

    public function isDelivered(): bool
    {
        return $this->status === self::STATUS_DELIVERED;
    }

    public function invoices(): HasMany
    {
        return $this->hasMany(Invoice::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    public function deliveries(): HasMany
    {
        return $this->hasMany(Delivery::class);
    }

    public function currentDelivery(): HasOne
    {
        return $this->hasOne(Delivery::class);
    }
}