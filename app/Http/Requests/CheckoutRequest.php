<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CheckoutRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'customer_name' => ['required', 'string', 'max:100'],
            'customer_phone' => ['required', 'string', 'max:30'],
            'customer_address' => ['required', 'string', 'max:1000'],
            'shipping_zone' => ['required', Rule::in(['Jawa', 'Sumatera', 'Kalimantan', 'Sulawesi', 'Papua'])],
            'coupon_code' => ['nullable', 'string', 'max:50'],
        ];
    }

    public function messages(): array
    {
        return [
            'customer_name.required' => 'Nama lengkap wajib diisi.',
            'customer_phone.required' => 'Nomor telepon/WA wajib diisi.',
            'customer_address.required' => 'Alamat lengkap pengiriman wajib diisi.',
            'shipping_zone.in' => 'Zona pengiriman tidak valid.',
        ];
    }
}
