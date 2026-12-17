<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CoffeeRegion extends Model
{
    protected $fillable = [
        'region_number',
        'kawasan',
        'name',
        'coffee_type',
        'harvest_area',
        'province',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'region_number' => 'integer',
        ];
    }

    public function geographicalIndications(): HasMany
    {
        return $this->hasMany(CoffeeGeographicalIndication::class);
    }

    public function batches(): HasMany
    {
        return $this->hasMany(Batch::class);
    }

    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }
}
