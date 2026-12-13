<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Coupon extends Model
{
    protected $fillable = [
        'code',
        'type',
        'value',
        'min_purchase',
        'description',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'value' => 'float',
            'min_purchase' => 'float',
            'is_active' => 'boolean',
        ];
    }

    public function calculateDiscount(float $subtotal): float
    {
        if (! $this->is_active || $subtotal < $this->min_purchase) {
            return 0.0;
        }

        if ($this->type === 'percentage') {
            return round($subtotal * ($this->value / 100), 2);
        }

        return min($subtotal, (float) $this->value);
    }
}
