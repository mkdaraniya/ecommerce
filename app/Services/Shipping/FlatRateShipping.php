<?php

namespace App\Services\Shipping;

use App\Models\Address;
use App\Models\Cart;
use App\Models\ShippingMethod;

class FlatRateShipping
{
    public function calculate(ShippingMethod $method, Address $address, Cart $cart): ?float
    {
        $rate = (float) $method->base_rate;

        if ($method->free_shipping_threshold > 0) {
            $subtotal = $cart->items->sum(fn($i) => $i->price * $i->quantity);
            if ($subtotal >= $method->free_shipping_threshold) {
                return 0;
            }
        }

        if ($method->rate_per_kg > 0) {
            $totalWeight = $cart->items->sum(function ($item) {
                return ($item->product->weight ?? 0) * $item->quantity;
            });
            $rate += $totalWeight * $method->rate_per_kg;
        }

        if ($method->countries && !in_array($address->country, $method->countries)) {
            return null;
        }

        return round($rate, 2);
    }
}
