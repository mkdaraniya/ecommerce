<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class StoreAttributeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:attributes,slug',
            'type' => 'required|in:text,select,multiselect,color,image,checkbox,radio',
            'is_global' => 'nullable|boolean',
            'is_filterable' => 'nullable|boolean',
            'is_required' => 'nullable|boolean',
            'display_order' => 'nullable|integer|min:0',
            'values' => 'nullable|array',
            'values.*.value' => 'required_with:values|string|max:255',
            'values.*.color_code' => 'nullable|string|max:20',
            'values.*.image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'values.*.display_order' => 'nullable|integer|min:0',
        ];
    }
}
