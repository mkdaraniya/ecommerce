<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class OrderResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'order_number' => $this->order_number,
            'user_id' => $this->user_id,
            'vendor_id' => $this->vendor_id,
            'status' => $this->status,
            'subtotal' => (float) $this->subtotal,
            'discount_amount' => (float) $this->discount_amount,
            'shipping_amount' => (float) $this->shipping_amount,
            'tax_amount' => (float) $this->tax_amount,
            'total' => (float) $this->total,
            'paid_amount' => (float) $this->paid_amount,
            'due_amount' => (float) ($this->total - $this->paid_amount),
            'formatted_totals' => [
                'subtotal' => formatPrice($this->subtotal),
                'discount' => formatPrice($this->discount_amount),
                'shipping' => formatPrice($this->shipping_amount),
                'tax' => formatPrice($this->tax_amount),
                'total' => formatPrice($this->total),
            ],
            'currency' => $this->currency,
            'payment_method' => $this->payment_method,
            'payment_status' => $this->payment_status,
            'shipping_method' => $this->shipping_method,
            'shipping_status' => $this->shipping_status,
            'notes' => $this->notes,
            'items' => OrderItemResource::collection($this->whenLoaded('items')),
            'statuses' => OrderStatusResource::collection($this->whenLoaded('statuses')),
            'payments' => PaymentResource::collection($this->whenLoaded('payments')),
            'shipping_address' => new AddressResource($this->whenLoaded('shippingAddress')),
            'billing_address' => new AddressResource($this->whenLoaded('billingAddress')),
            'user' => new UserResource($this->whenLoaded('user')),
            'vendor' => new VendorResource($this->whenLoaded('vendor')),
            'coupon' => $this->when($this->coupon_code, $this->coupon_code),
            'placed_at' => $this->created_at,
            'confirmed_at' => $this->confirmed_at,
            'shipped_at' => $this->shipped_at,
            'delivered_at' => $this->delivered_at,
            'cancelled_at' => $this->cancelled_at,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
