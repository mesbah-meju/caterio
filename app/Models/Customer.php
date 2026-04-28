<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Customer extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'uuid',
        'customer_type',
        'user_id',
        'company_name',
        'contact_person',
        'email',
        'phone',
        'billing_address',
        'meta',
    ];

    protected function casts(): array
    {
        return [
            'meta' => 'array',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function scopeSearch($query, ?string $term)
    {
        if (blank($term)) {
            return $query;
        }

        return $query->where(function ($builder) use ($term) {
            $builder->where('company_name', 'like', '%' . $term . '%')
                ->orWhere('contact_person', 'like', '%' . $term . '%')
                ->orWhere('email', 'like', '%' . $term . '%')
                ->orWhere('phone', 'like', '%' . $term . '%');
        });
    }

    public function scopeType($query, ?string $type)
    {
        return blank($type) ? $query : $query->where('customer_type', $type);
    }

    public function getDisplayNameAttribute(): string
    {
        return $this->customer_type === 'corporate' && filled($this->company_name)
            ? $this->company_name
            : (string) $this->contact_person;
    }

    public function getTypeLabelAttribute(): string
    {
        return ucfirst($this->customer_type ?? 'individual');
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    public function subscriptions(): HasMany
    {
        return $this->hasMany(Subscription::class);
    }

    public function dailyMealRequests(): HasMany
    {
        return $this->hasMany(DailyMealRequest::class);
    }

    public function invoices(): HasMany
    {
        return $this->hasMany(Invoice::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }
}