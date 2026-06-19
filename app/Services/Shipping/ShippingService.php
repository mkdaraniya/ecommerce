<?php

namespace App\Services\Shipping;

use App\Models\Address;
use App\Models\Cart;
use App\Models\Order;
use App\Models\ShippingMethod;
use App\Models\Shipment;

class ShippingService
{
    protected array $providers = [];

    public function __construct()
    {
        $this->providers = [
            'flat_rate' => app(FlatRateShipping::class),
            'free' => app(FreeShipping::class),
            'local' => app(LocalShipping::class),
        ];
    }

    public function calculateRates(Address $address, Cart $cart): array
    {
        $methods = ShippingMethod::where('status', true)->orderBy('sort_order')->get();
        $rates = [];

        foreach ($methods as $method) {
            $provider = $this->providers[$method->type] ?? null;
            if ($provider) {
                $rate = $provider->calculate($method, $address, $cart);
                if ($rate !== null) {
                    $rates[$method->code] = [
                        'id' => $method->id,
                        'name' => $method->name,
                        'code' => $method->code,
                        'rate' => $rate,
                        'formatted_rate' => formatPrice($rate),
                        'estimated_days' => $method->estimated_days_min && $method->estimated_days_max
                            ? "{$method->estimated_days_min}-{$method->estimated_days_max} days"
                            : null,
                    ];
                }
            } else {
                $rates[$method->code] = [
                    'id' => $method->id,
                    'name' => $method->name,
                    'code' => $method->code,
                    'rate' => (float) $method->base_rate,
                    'formatted_rate' => formatPrice($method->base_rate),
                    'estimated_days' => $method->estimated_days_min && $method->estimated_days_max
                        ? "{$method->estimated_days_min}-{$method->estimated_days_max} days"
                        : null,
                ];
            }
        }

        return $rates;
    }

    public function getAvailableMethods(): \Illuminate\Database\Eloquent\Collection
    {
        return ShippingMethod::where('status', true)->orderBy('sort_order')->get();
    }

    public function getMethodById(int $methodId): ?ShippingMethod
    {
        return ShippingMethod::find($methodId);
    }

    public function createShipment(Order $order, $method): Shipment
    {
        $shippingMethod = $method instanceof ShippingMethod ? $method : ShippingMethod::findOrFail($method);

        return Shipment::create([
            'order_id' => $order->id,
            'shipping_method_id' => $shippingMethod->id,
            'tracking_number' => null,
            'status' => 'pending',
            'shipping_cost' => $order->shipping_amount,
            'estimated_delivery' => $shippingMethod->estimated_days_max
                ? now()->addDays($shippingMethod->estimated_days_max)
                : null,
        ]);
    }

    public function updateTracking(Shipment $shipment, string $trackingNumber): Shipment
    {
        $shipment->update([
            'tracking_number' => $trackingNumber,
            'status' => 'shipped',
            'shipped_at' => now(),
        ]);

        return $shipment;
    }

    public function getShippingStatus(Shipment $shipment): array
    {
        return [
            'tracking_number' => $shipment->tracking_number,
            'status' => $shipment->status,
            'shipped_at' => $shipment->shipped_at,
            'estimated_delivery' => $shipment->estimated_delivery,
            'delivered_at' => $shipment->delivered_at,
            'carrier' => $shipment->carrier,
        ];
    }

    public function markAsDelivered(Shipment $shipment): Shipment
    {
        $shipment->update([
            'status' => 'delivered',
            'delivered_at' => now(),
        ]);

        return $shipment;
    }

    public function getBestRate(Address $address, Cart $cart): ?array
    {
        $rates = $this->calculateRates($address, $cart);

        if (empty($rates)) {
            return null;
        }

        return collect($rates)->sortBy('rate')->first();
    }
}
