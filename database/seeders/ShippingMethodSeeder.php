<?php

namespace Database\Seeders;

use App\Models\ShippingMethod;
use Illuminate\Database\Seeder;

class ShippingMethodSeeder extends Seeder
{
    public function run(): void
    {
        $methods = [
            [
                'name' => 'Flat Rate',
                'slug' => 'flat-rate',
                'description' => 'Standard flat rate shipping for all orders.',
                'type' => 'flat',
                'carrier' => 'Standard Delivery Co.',
                'estimated_delivery_min' => 3,
                'estimated_delivery_max' => 7,
                'is_active' => true,
                'display_order' => 1,
            ],
            [
                'name' => 'Free Shipping',
                'slug' => 'free-shipping',
                'description' => 'Free shipping on orders above $50.',
                'type' => 'free',
                'carrier' => 'Economy Delivery Co.',
                'estimated_delivery_min' => 5,
                'estimated_delivery_max' => 10,
                'is_active' => true,
                'display_order' => 2,
            ],
            [
                'name' => 'Local Pickup',
                'slug' => 'local-pickup',
                'description' => 'Pick up your order from our local store.',
                'type' => 'local',
                'carrier' => null,
                'estimated_delivery_min' => 0,
                'estimated_delivery_max' => 1,
                'is_active' => true,
                'display_order' => 3,
            ],
            [
                'name' => 'Express Delivery',
                'slug' => 'express-delivery',
                'description' => 'Get your order within 1-2 business days.',
                'type' => 'flat',
                'carrier' => 'Express Logistics Inc.',
                'estimated_delivery_min' => 1,
                'estimated_delivery_max' => 2,
                'is_active' => true,
                'display_order' => 4,
            ],
            [
                'name' => 'Overnight Shipping',
                'slug' => 'overnight-shipping',
                'description' => 'Next business day delivery for urgent orders.',
                'type' => 'flat',
                'carrier' => 'Priority Express',
                'estimated_delivery_min' => 0,
                'estimated_delivery_max' => 1,
                'is_active' => true,
                'display_order' => 5,
            ],
        ];

        foreach ($methods as $method) {
            ShippingMethod::firstOrCreate(['slug' => $method['slug']], $method);
        }
    }
}
