<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class StoreShippingMethodRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:50|unique:shipping_methods,code',
            'type' => 'required|in:flat_rate,free,local,pickup,table_rate',
            'description' => 'nullable|string',
            'base_rate' => 'nullable|numeric|min:0',
            'rate_per_kg' => 'nullable|numeric|min:0',
            'free_shipping_threshold' => 'nullable|numeric|min:0',
            'estimated_days_min' => 'nullable|integer|min:0',
            'estimated_days_max' => 'nullable|integer|min:0',
            'countries' => 'nullable|array',
            'countries.*' => 'string|size:2',
            'status' => 'nullable|boolean',
            'sort_order' => 'nullable|integer|min:0',
        ];
    }
}
