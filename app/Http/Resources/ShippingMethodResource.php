<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ShippingMethodResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'code' => $this->code,
            'type' => $this->type,
            'description' => $this->description,
            'base_rate' => (float) $this->base_rate,
            'rate_per_kg' => (float) $this->rate_per_kg,
            'free_shipping_threshold' => (float) $this->free_shipping_threshold,
            'estimated_days' => $this->estimated_days_min && $this->estimated_days_max
                ? $this->estimated_days_min . '-' . $this->estimated_days_max
                : null,
            'status' => $this->status,
            'sort_order' => $this->sort_order,
            'created_at' => $this->created_at,
        ];
    }
}
