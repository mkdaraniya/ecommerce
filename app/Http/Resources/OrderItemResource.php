<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class OrderItemResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'product_id' => $this->product_id,
            'product_name' => $this->product_name ?? $this->product->name ?? null,
            'product_slug' => $this->product->slug ?? null,
            'sku' => $this->sku,
            'variant' => $this->variant,
            'price' => (float) $this->price,
            'quantity' => $this->quantity,
            'total' => (float) ($this->price * $this->quantity),
            'formatted_price' => formatPrice($this->price),
            'formatted_total' => formatPrice($this->price * $this->quantity),
            'image' => $this->image ? asset('storage/' . $this->image) : null,
            'status' => $this->status,
            'vendor' => new VendorResource($this->whenLoaded('vendor')),
        ];
    }
}
