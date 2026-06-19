<?php

namespace App\Http\Requests\Vendor;

use Illuminate\Foundation\Http\FormRequest;

class StoreInventoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer',
            'type' => 'required|in:addition,subtraction,correction',
            'reason' => 'nullable|string|max:500',
            'reference_type' => 'nullable|string|max:255',
            'reference_id' => 'nullable|integer',
        ];
    }

    public function messages(): array
    {
        return [
            'type.required' => 'Movement type is required (addition, subtraction, or correction).',
        ];
    }
}
