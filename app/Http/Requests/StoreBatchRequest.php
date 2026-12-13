<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreBatchRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    public function rules(): array
    {
        return [
            'origin' => ['required', 'string', 'max:100'],
            'coffee_region_id' => ['nullable', 'exists:coffee_regions,id'],
            'green_kg' => ['required', 'numeric', 'min:0.1', 'max:100000'],
            'harvest_date' => ['required', 'date'],
            'buy_price_per_kg' => ['required', 'numeric', 'min:1000'],
            'roast_level' => ['required', Rule::in(['Light', 'Medium', 'Dark'])],
            'roast_loss_pct' => ['required', 'numeric', 'min:0', 'max:60'],
            'cupping_aroma' => ['required', 'numeric', 'min:0', 'max:10'],
            'cupping_flavor' => ['required', 'numeric', 'min:0', 'max:10'],
            'cupping_aftertaste' => ['required', 'numeric', 'min:0', 'max:10'],
            'cupping_acidity' => ['required', 'numeric', 'min:0', 'max:10'],
            'cupping_body' => ['required', 'numeric', 'min:0', 'max:10'],
            'cupping_balance' => ['required', 'numeric', 'min:0', 'max:10'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ];
    }
}
