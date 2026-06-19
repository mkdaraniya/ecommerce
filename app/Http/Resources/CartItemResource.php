<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CartItemResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'product_id' => $this->product_id,
            'variant_id' => $this->variant_id,
            'name' => $this->product->name ?? null,
            'slug' => $this->product->slug ?? null,
            'sku' => $this->product->sku ?? null,
            'price' => (float) $this->price,
            'quantity' => $this->quantity,
            'total' => (float) ($this->price * $this->quantity),
            'formatted_price' => formatPrice($this->price),
            'formatted_total' => formatPrice($this->price * $this->quantity),
            'image' => $this->when($this->product->images->first(), function () {
                return $this->product->images->first()->url ?? null;
            }),
            'variant' => $this->when($this->variant, function () {
                return [
                    'id' => $this->variant->id,
                    'sku' => $this->variant->sku,
                    'price' => (float) $this->variant->price,
                    'stock_qty' => $this->variant->stock_qty,
                ];
            }),
            'is_available' => $this->product->is_stock_tracked
                ? ($this->variant ? $this->variant->stock_qty >= $this->quantity : $this->product->stock_qty >= $this->quantity)
                : true,
        ];
    }
}
