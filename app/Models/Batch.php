<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Batch extends Model
{
    protected $fillable = [
        'code',
        'origin',
        'coffee_region_id',
        'green_kg',
        'harvest_date',
        'buy_price_per_kg',
        'cupping_aroma',
        'cupping_flavor',
        'cupping_aftertaste',
        'cupping_acidity',
        'cupping_body',
        'cupping_balance',
        'cupping_score',
        'grade',
        'roast_level',
        'roast_loss_pct',
        'roasted_kg',
        'remaining_kg',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'harvest_date' => 'date',
            'green_kg' => 'float',
            'buy_price_per_kg' => 'float',
            'cupping_aroma' => 'float',
            'cupping_flavor' => 'float',
            'cupping_aftertaste' => 'float',
            'cupping_acidity' => 'float',
            'cupping_body' => 'float',
            'cupping_balance' => 'float',
            'cupping_score' => 'float',
            'roast_loss_pct' => 'float',
            'roasted_kg' => 'float',
            'remaining_kg' => 'float',
        ];
    }

    public function coffeeRegion(): BelongsTo
    {
        return $this->belongsTo(CoffeeRegion::class);
    }

    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }

    public function orderAllocations(): HasMany
    {
        return $this->hasMany(OrderAllocation::class);
    }
}
