<?php

namespace Database\Seeders;

use App\Models\Attribute;
use App\Models\AttributeValue;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class AttributeSeeder extends Seeder
{
    public function run(): void
    {
        $attributes = [
            [
                'name' => 'Size',
                'type' => 'select',
                'is_global' => true,
                'is_filterable' => true,
                'display_order' => 1,
                'values' => [
                    ['value' => 'XS', 'label' => 'Extra Small', 'display_order' => 1],
                    ['value' => 'S', 'label' => 'Small', 'display_order' => 2],
                    ['value' => 'M', 'label' => 'Medium', 'display_order' => 3],
                    ['value' => 'L', 'label' => 'Large', 'display_order' => 4],
                    ['value' => 'XL', 'label' => 'Extra Large', 'display_order' => 5],
                    ['value' => 'XXL', 'label' => 'Double Extra Large', 'display_order' => 6],
                    ['value' => '3XL', 'label' => 'Triple Extra Large', 'display_order' => 7],
                ],
            ],
            [
                'name' => 'Color',
                'type' => 'color',
                'is_global' => true,
                'is_filterable' => true,
                'display_order' => 2,
                'values' => [
                    ['value' => 'black', 'label' => 'Black', 'color_code' => '#000000', 'display_order' => 1],
                    ['value' => 'white', 'label' => 'White', 'color_code' => '#FFFFFF', 'display_order' => 2],
                    ['value' => 'red', 'label' => 'Red', 'color_code' => '#FF0000', 'display_order' => 3],
                    ['value' => 'blue', 'label' => 'Blue', 'color_code' => '#0000FF', 'display_order' => 4],
                    ['value' => 'green', 'label' => 'Green', 'color_code' => '#00FF00', 'display_order' => 5],
                    ['value' => 'yellow', 'label' => 'Yellow', 'color_code' => '#FFFF00', 'display_order' => 6],
                    ['value' => 'purple', 'label' => 'Purple', 'color_code' => '#800080', 'display_order' => 7],
                    ['value' => 'orange', 'label' => 'Orange', 'color_code' => '#FFA500', 'display_order' => 8],
                    ['value' => 'pink', 'label' => 'Pink', 'color_code' => '#FFC0CB', 'display_order' => 9],
                    ['value' => 'gray', 'label' => 'Gray', 'color_code' => '#808080', 'display_order' => 10],
                    ['value' => 'navy', 'label' => 'Navy Blue', 'color_code' => '#000080', 'display_order' => 11],
                    ['value' => 'brown', 'label' => 'Brown', 'color_code' => '#A52A2A', 'display_order' => 12],
                    ['value' => 'silver', 'label' => 'Silver', 'color_code' => '#C0C0C0', 'display_order' => 13],
                    ['value' => 'gold', 'label' => 'Gold', 'color_code' => '#FFD700', 'display_order' => 14],
                    ['value' => 'natural_titanium', 'label' => 'Natural Titanium', 'color_code' => '#8B8682', 'display_order' => 15],
                ],
            ],
            [
                'name' => 'Material',
                'type' => 'select',
                'is_global' => true,
                'is_filterable' => true,
                'display_order' => 3,
                'values' => [
                    ['value' => 'cotton', 'label' => 'Cotton', 'display_order' => 1],
                    ['value' => 'polyester', 'label' => 'Polyester', 'display_order' => 2],
                    ['value' => 'leather', 'label' => 'Leather', 'display_order' => 3],
                    ['value' => 'wool', 'label' => 'Wool', 'display_order' => 4],
                    ['value' => 'silk', 'label' => 'Silk', 'display_order' => 5],
                    ['value' => 'denim', 'label' => 'Denim', 'display_order' => 6],
                    ['value' => 'nylon', 'label' => 'Nylon', 'display_order' => 7],
                    ['value' => 'rubber', 'label' => 'Rubber', 'display_order' => 8],
                    ['value' => 'metal', 'label' => 'Metal', 'display_order' => 9],
                    ['value' => 'plastic', 'label' => 'Plastic', 'display_order' => 10],
                    ['value' => 'wood', 'label' => 'Wood', 'display_order' => 11],
                    ['value' => 'glass', 'label' => 'Glass', 'display_order' => 12],
                ],
            ],
            [
                'name' => 'Storage Capacity',
                'type' => 'select',
                'is_global' => true,
                'is_filterable' => true,
                'display_order' => 4,
                'values' => [
                    ['value' => '16GB', 'label' => '16 GB', 'display_order' => 1],
                    ['value' => '32GB', 'label' => '32 GB', 'display_order' => 2],
                    ['value' => '64GB', 'label' => '64 GB', 'display_order' => 3],
                    ['value' => '128GB', 'label' => '128 GB', 'display_order' => 4],
                    ['value' => '256GB', 'label' => '256 GB', 'display_order' => 5],
                    ['value' => '512GB', 'label' => '512 GB', 'display_order' => 6],
                    ['value' => '1TB', 'label' => '1 TB', 'display_order' => 7],
                    ['value' => '2TB', 'label' => '2 TB', 'display_order' => 8],
                ],
            ],
            [
                'name' => 'RAM',
                'type' => 'select',
                'is_global' => true,
                'is_filterable' => true,
                'display_order' => 5,
                'values' => [
                    ['value' => '4GB', 'label' => '4 GB', 'display_order' => 1],
                    ['value' => '8GB', 'label' => '8 GB', 'display_order' => 2],
                    ['value' => '12GB', 'label' => '12 GB', 'display_order' => 3],
                    ['value' => '16GB', 'label' => '16 GB', 'display_order' => 4],
                    ['value' => '32GB', 'label' => '32 GB', 'display_order' => 5],
                    ['value' => '64GB', 'label' => '64 GB', 'display_order' => 6],
                ],
            ],
            [
                'name' => 'Processor',
                'type' => 'select',
                'is_global' => true,
                'is_filterable' => false,
                'display_order' => 6,
                'values' => [
                    ['value' => 'intel-i5', 'label' => 'Intel Core i5', 'display_order' => 1],
                    ['value' => 'intel-i7', 'label' => 'Intel Core i7', 'display_order' => 2],
                    ['value' => 'intel-i9', 'label' => 'Intel Core i9', 'display_order' => 3],
                    ['value' => 'ryzen-5', 'label' => 'AMD Ryzen 5', 'display_order' => 4],
                    ['value' => 'ryzen-7', 'label' => 'AMD Ryzen 7', 'display_order' => 5],
                    ['value' => 'ryzen-9', 'label' => 'AMD Ryzen 9', 'display_order' => 6],
                    ['value' => 'm1', 'label' => 'Apple M1', 'display_order' => 7],
                    ['value' => 'm2', 'label' => 'Apple M2', 'display_order' => 8],
                    ['value' => 'm3', 'label' => 'Apple M3', 'display_order' => 9],
                ],
            ],
            [
                'name' => 'Screen Size',
                'type' => 'select',
                'is_global' => true,
                'is_filterable' => true,
                'display_order' => 7,
                'values' => [
                    ['value' => '13-inch', 'label' => '13 inch', 'display_order' => 1],
                    ['value' => '14-inch', 'label' => '14 inch', 'display_order' => 2],
                    ['value' => '15-inch', 'label' => '15 inch', 'display_order' => 3],
                    ['value' => '16-inch', 'label' => '16 inch', 'display_order' => 4],
                    ['value' => '17-inch', 'label' => '17 inch', 'display_order' => 5],
                    ['value' => '24-inch', 'label' => '24 inch', 'display_order' => 6],
                    ['value' => '27-inch', 'label' => '27 inch', 'display_order' => 7],
                    ['value' => '32-inch', 'label' => '32 inch', 'display_order' => 8],
                ],
            ],
            [
                'name' => 'Operating System',
                'type' => 'select',
                'is_global' => true,
                'is_filterable' => true,
                'display_order' => 8,
                'values' => [
                    ['value' => 'ios', 'label' => 'iOS', 'display_order' => 1],
                    ['value' => 'android', 'label' => 'Android', 'display_order' => 2],
                    ['value' => 'windows', 'label' => 'Windows', 'display_order' => 3],
                    ['value' => 'macos', 'label' => 'macOS', 'display_order' => 4],
                    ['value' => 'linux', 'label' => 'Linux', 'display_order' => 5],
                    ['value' => 'chrome-os', 'label' => 'Chrome OS', 'display_order' => 6],
                ],
            ],
        ];

        foreach ($attributes as $attrData) {
            $values = $attrData['values'] ?? [];
            unset($attrData['values']);

            $attrData['slug'] = Str::slug($attrData['name']);
            $attribute = Attribute::firstOrCreate(['slug' => $attrData['slug']], $attrData);

            foreach ($values as $valData) {
                $valData['attribute_id'] = $attribute->id;
                $valData['slug'] = Str::slug($valData['value']);
                AttributeValue::firstOrCreate(
                    ['attribute_id' => $attribute->id, 'slug' => $valData['slug']],
                    $valData
                );
            }
        }
    }
}
