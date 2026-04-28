<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class DailyMealRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'uuid',
        'subscription_id',
        'customer_id',
        'date',
        'meal_type',
        'menu_item_id',
        'quantity',
        'status',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'date' => 'date',
            'notes' => 'array',
        ];
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function subscription(): BelongsTo
    {
        return $this->belongsTo(Subscription::class);
    }

    public function menuItem(): BelongsTo
    {
        return $this->belongsTo(MenuItem::class);
    }

    public function invoiceLines(): MorphMany
    {
        return $this->morphMany(InvoiceLine::class, 'sourceable');
    }
}