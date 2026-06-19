<?php

namespace App\Services\Shipping;

use App\Models\Address;
use App\Models\Cart;
use App\Models\ShippingMethod;

class FreeShipping
{
    public function calculate(ShippingMethod $method, Address $address, Cart $cart): ?float
    {
        $subtotal = $cart->items->sum(fn($i) => $i->price * $i->quantity);

        if ($method->free_shipping_threshold > 0 && $subtotal < $method->free_shipping_threshold) {
            return null;
        }

        return 0;
    }
}
