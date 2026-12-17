<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CoffeeGeographicalIndication extends Model
{
    protected $fillable = [
        'idg_number',
        'product_name',
        'species',
        'district',
        'province',
        'registration_year',
        'atlas_status',
        'coffee_region_id',
    ];

    protected function casts(): array
    {
        return [
            'registration_year' => 'integer',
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
}
