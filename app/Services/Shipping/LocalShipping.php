<?php

namespace App\Services\Shipping;

use App\Models\Address;
use App\Models\Cart;
use App\Models\ShippingMethod;

class LocalShipping
{
    public function calculate(ShippingMethod $method, Address $address, Cart $cart): ?float
    {
        $serviceableCities = config('shipping.local_cities', []);
        $serviceablePincodes = config('shipping.local_pincodes', []);

        if (!empty($serviceableCities) && !in_array($address->city, $serviceableCities)) {
            return null;
        }

        if (!empty($serviceablePincodes) && !in_array($address->postal_code, $serviceablePincodes)) {
            return null;
        }

        $rate = (float) $method->base_rate;
        $distance = $this->estimateDistance($address);

        if ($distance > 0 && $method->rate_per_kg > 0) {
            $totalWeight = $cart->items->sum(function ($item) {
                return ($item->product->weight ?? 0) * $item->quantity;
            });
            $rate += ($distance * $totalWeight * $method->rate_per_kg) / 10;
        }

        return round($rate, 2);
    }

    protected function estimateDistance(Address $address): float
    {
        if ($address->latitude && $address->longitude) {
            $storeLat = config('shipping.store_latitude', 0);
            $storeLng = config('shipping.store_longitude', 0);

            return $this->haversineDistance(
                $storeLat, $storeLng,
                $address->latitude, $address->longitude
            );
        }

        return 5;
    }

    protected function haversineDistance(float $lat1, float $lng1, float $lat2, float $lng2): float
    {
        $earthRadius = 6371;
        $dLat = deg2rad($lat2 - $lat1);
        $dLng = deg2rad($lng2 - $lng1);
        $a = sin($dLat / 2) * sin($dLat / 2) +
             cos(deg2rad($lat1)) * cos(deg2rad($lat2)) *
             sin($dLng / 2) * sin($dLng / 2);
        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));
        return $earthRadius * $c;
    }
}
