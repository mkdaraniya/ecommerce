<?php

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;

class CheckoutRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'address_id' => 'required|exists:addresses,id',
            'billing_address_id' => 'nullable|exists:addresses,id',
            'shipping_method_id' => 'nullable|exists:shipping_methods,id',
            'payment_method' => 'required|in:stripe,paypal,cod,bank_transfer,razorpay',
            'notes' => 'nullable|string|max:500',
            'coupon_code' => 'nullable|string|max:50|exists:coupons,code',
            'same_as_billing' => 'nullable|boolean',
        ];
    }
}
