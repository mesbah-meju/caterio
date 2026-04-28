<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class MenuItem extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'menu_items';
    protected $fillable = [
        'uuid',
        'sku',
        'name',
        'description',
        'unit_price',
        'cost',
        'preparation_time_minutes',
        'image_url',
        'active',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'unit_price' => 'decimal:2',
            'cost' => 'decimal:2',
            'active' => 'boolean',
        ];
    }

    public function scopeSearch($query, ?string $term)
    {
        if (blank($term)) {
            return $query;
        }

        return $query->where(function ($builder) use ($term) {
            $builder->where('name', 'like', '%' . $term . '%')
                ->orWhere('sku', 'like', '%' . $term . '%');
        });
    }

    public function scopeActive($query)
    {
        return $query->where('active', true);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function packages(): BelongsToMany
    {
        return $this->belongsToMany(Package::class, 'package_menu_item')
            ->withPivot(['quantity', 'meta'])
            ->withTimestamps();
    }

    public function dailyMealRequests(): HasMany
    {
        return $this->hasMany(DailyMealRequest::class);
    }
}