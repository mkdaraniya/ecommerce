<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CouponResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'code' => $this->code,
            'type' => $this->type,
            'value' => (float) $this->value,
            'minimum_order_amount' => (float) $this->minimum_order_amount,
            'max_discount_amount' => (float) $this->max_discount_amount,
            'usage_limit' => $this->usage_limit,
            'usage_count' => $this->usage_count,
            'usage_limit_per_user' => $this->usage_limit_per_user,
            'is_first_order_only' => $this->is_first_order_only,
            'is_free_shipping' => $this->is_free_shipping,
            'starts_at' => $this->starts_at,
            'expires_at' => $this->expires_at,
            'status' => $this->status,
            'is_expired' => $this->expires_at ? now()->gt($this->expires_at) : false,
            'vendor_id' => $this->vendor_id,
            'vendor' => new VendorResource($this->whenLoaded('vendor')),
            'created_at' => $this->created_at,
        ];
    }
}
