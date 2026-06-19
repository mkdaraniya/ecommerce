<?php

namespace Database\Seeders;

use App\Models\Brand;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class BrandSeeder extends Seeder
{
    public function run(): void
    {
        $brands = [
            ['name' => 'Apple', 'description' => 'Premium consumer electronics, smartphones, computers, and wearable technology known for innovative design and ecosystem integration.', 'website' => 'https://www.apple.com', 'is_featured' => true, 'display_order' => 1],
            ['name' => 'Samsung', 'description' => 'Global leader in electronics, smartphones, home appliances, and semiconductor technology.', 'website' => 'https://www.samsung.com', 'is_featured' => true, 'display_order' => 2],
            ['name' => 'Nike', 'description' => 'World\'s leading athletic footwear, apparel, and sports equipment brand.', 'website' => 'https://www.nike.com', 'is_featured' => true, 'display_order' => 3],
            ['name' => 'Adidas', 'description' => 'German multinational corporation designing and manufacturing shoes, clothing, and accessories for sports.', 'website' => 'https://www.adidas.com', 'is_featured' => true, 'display_order' => 4],
            ['name' => 'Sony', 'description' => 'Japanese multinational conglomerate specializing in electronics, gaming, entertainment, and financial services.', 'website' => 'https://www.sony.com', 'is_featured' => true, 'display_order' => 5],
            ['name' => 'LG', 'description' => 'South Korean multinational electronics company manufacturing home appliances, TVs, and mobile devices.', 'website' => 'https://www.lg.com', 'is_featured' => false, 'display_order' => 6],
            ['name' => 'Microsoft', 'description' => 'Technology company developing software, hardware, gaming consoles, and cloud computing solutions.', 'website' => 'https://www.microsoft.com', 'is_featured' => false, 'display_order' => 7],
            ['name' => 'Dell', 'description' => 'American computer technology company manufacturing desktops, laptops, servers, and peripherals.', 'website' => 'https://www.dell.com', 'is_featured' => false, 'display_order' => 8],
            ['name' => 'HP', 'description' => 'American IT company providing personal computers, printers, and related accessories and services.', 'website' => 'https://www.hp.com', 'is_featured' => false, 'display_order' => 9],
            ['name' => 'Canon', 'description' => 'Japanese multinational specializing in imaging and optical products including cameras, printers, and medical equipment.', 'website' => 'https://www.canon.com', 'is_featured' => false, 'display_order' => 10],
            ['name' => 'Bose', 'description' => 'American audio equipment company known for high-quality speakers, headphones, and audio solutions.', 'website' => 'https://www.bose.com', 'is_featured' => false, 'display_order' => 11],
            ['name' => 'Levi\'s', 'description' => 'American clothing company known for denim jeans, jackets, and casual apparel since 1853.', 'website' => 'https://www.levi.com', 'is_featured' => false, 'display_order' => 12],
            ['name' => 'Puma', 'description' => 'German multinational corporation designing athletic and casual footwear, apparel, and accessories.', 'website' => 'https://www.puma.com', 'is_featured' => false, 'display_order' => 13],
            ['name' => 'Under Armour', 'description' => 'American sports equipment company manufacturing footwear, sports apparel, and accessories.', 'website' => 'https://www.underarmour.com', 'is_featured' => false, 'display_order' => 14],
            ['name' => 'KitchenAid', 'description' => 'American home appliance brand known for stand mixers, kitchen appliances, and cookware.', 'website' => 'https://www.kitchenaid.com', 'is_featured' => false, 'display_order' => 15],
            ['name' => 'LEGO', 'description' => 'Danish toy company famous for interlocking plastic bricks, building sets, and educational toys.', 'website' => 'https://www.lego.com', 'is_featured' => false, 'display_order' => 16],
        ];

        foreach ($brands as $brand) {
            $brand['slug'] = Str::slug($brand['name']);
            Brand::firstOrCreate(['slug' => $brand['slug']], $brand);
        }
    }
}
