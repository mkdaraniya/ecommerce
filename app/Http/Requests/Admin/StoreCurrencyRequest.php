<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class StoreCurrencyRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'code' => 'required|string|size:3|unique:currencies,code',
            'symbol' => 'required|string|max:10',
            'exchange_rate' => 'required|numeric|min:0',
            'is_default' => 'nullable|boolean',
            'is_active' => 'nullable|boolean',
            'decimal_places' => 'nullable|integer|min:0|max:4',
            'thousands_separator' => 'nullable|string|max:1',
            'decimal_separator' => 'nullable|string|max:1',
            'symbol_position' => 'nullable|in:before,after',
        ];
    }
}
