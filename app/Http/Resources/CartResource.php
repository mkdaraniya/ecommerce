<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CartResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $subtotal = $this->items->sum(fn($item) => $item->price * $item->quantity);
        $discount = $this->discount_amount ?? 0;
        $shipping = $this->shipping_amount ?? 0;
        $tax = $this->tax_amount ?? 0;
        $total = $subtotal - $discount + $shipping + $tax;

        return [
            'id' => $this->id,
            'items' => CartItemResource::collection($this->items),
            'coupon' => $this->when($this->coupon, function () {
                return [
                    'code' => $this->coupon->code,
                    'type' => $this->coupon->type,
                    'value' => $this->coupon->value,
                    'discount_amount' => (float) $this->discount_amount,
                ];
            }),
            'totals' => [
                'subtotal' => (float) $subtotal,
                'discount' => (float) $discount,
                'shipping' => (float) $shipping,
                'tax' => (float) $tax,
                'total' => (float) $total,
            ],
            'formatted_totals' => [
                'subtotal' => formatPrice($subtotal),
                'discount' => formatPrice($discount),
                'shipping' => formatPrice($shipping),
                'tax' => formatPrice($tax),
                'total' => formatPrice($total),
            ],
            'items_count' => $this->items->sum('quantity'),
            'unique_items_count' => $this->items->count(),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
