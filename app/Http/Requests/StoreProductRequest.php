<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:150'],
            'batch_id' => ['nullable', 'exists:batches,id'],
            'coffee_region_id' => ['nullable', 'exists:coffee_regions,id'],
            'coffee_geographical_indication_id' => ['nullable', 'exists:coffee_geographical_indications,id'],
            'origin' => ['nullable', 'string', 'max:100'],
            'size_gram' => ['required', 'integer', 'min:50', 'max:10000'],
            'roast_level' => ['required', Rule::in(['Light', 'Medium', 'Dark'])],
            'price' => ['required', 'numeric', 'min:1000'],
            'stock' => ['required', 'integer', 'min:0', 'max:100000'],
            'category' => ['nullable', 'string', 'max:50'],
            'image' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:2000'],
        ];
    }
}
