<?php

namespace App\Http\Requests\Vendor;

use Illuminate\Foundation\Http\FormRequest;

class StoreDocumentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'type' => 'required|string|in:business_license,tax_certificate,identity_proof,address_proof,other',
            'file' => 'required|file|mimes:pdf,jpeg,png,jpg,gif,doc,docx|max:10240',
        ];
    }
}
