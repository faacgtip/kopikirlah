<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    protected $fillable = [
        'code',
        'name',
        'origin',
        'coffee_region_id',
        'coffee_geographical_indication_id',
        'grade',
        'roast_level',
        'size_gram',
        'price',
        'description',
        'image',
        'batch_id',
        'stock',
        'category',
    ];

    protected function casts(): array
    {
        return [
            'size_gram' => 'integer',
            'price' => 'float',
            'stock' => 'integer',
        ];
    }

    public function batch(): BelongsTo
    {
        return $this->belongsTo(Batch::class);
    }

    public function coffeeRegion(): BelongsTo
    {
        return $this->belongsTo(CoffeeRegion::class);
    }

    public function geographicalIndication(): BelongsTo
    {
        return $this->belongsTo(CoffeeGeographicalIndication::class, 'coffee_geographical_indication_id');
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }
}
