<?php

namespace Database\Seeders;

use App\Models\Banner;
use Illuminate\Database\Seeder;

class BannerSeeder extends Seeder
{
    public function run(): void
    {
        $banners = [
            [
                'title' => 'Summer Sale Extravaganza',
                'subtitle' => 'Up to 50% Off',
                'description' => 'Shop the biggest summer sale with incredible discounts on electronics, fashion, home goods, and more. Limited time offer!',
                'image' => 'banners/summer-sale-banner.jpg',
                'link' => '/category/electronics',
                'button_text' => 'Shop Now',
                'position' => 'hero',
                'sort_order' => 1,
                'is_active' => true,
                'starts_at' => now()->subDays(5),
                'expires_at' => now()->addMonths(2),
            ],
            [
                'title' => 'New Tech Arrivals',
                'subtitle' => 'Latest Gadgets & Gear',
                'description' => 'Be the first to own the latest smartphones, laptops, and smart devices from top brands. Explore our newest collection.',
                'image' => 'banners/tech-arrivals-banner.jpg',
                'link' => '/category/electronics',
                'button_text' => 'Discover Tech',
                'position' => 'hero',
                'sort_order' => 2,
                'is_active' => true,
                'starts_at' => now()->subDays(10),
                'expires_at' => now()->addMonths(3),
            ],
            [
                'title' => 'Vendor Spotlight: Handcrafted Collection',
                'subtitle' => 'Unique & Artisanal',
                'description' => 'Discover unique handcrafted items from our talented vendors. Each piece tells a story of craftsmanship and passion.',
                'image' => 'banners/handcrafted-banner.jpg',
                'link' => '/category/home-garden',
                'button_text' => 'Shop Handcrafted',
                'position' => 'hero',
                'sort_order' => 3,
                'is_active' => true,
                'starts_at' => now()->subDays(3),
                'expires_at' => now()->addMonths(1),
            ],
            [
                'title' => 'Free Shipping Weekend',
                'subtitle' => 'No Minimum Order',
                'description' => 'Enjoy free shipping on all orders this weekend. No coupon code needed — automatically applied at checkout.',
                'image' => 'banners/free-shipping-banner.jpg',
                'link' => '/',
                'button_text' => 'Shop Free Shipping',
                'position' => 'promo',
                'sort_order' => 1,
                'is_active' => true,
                'starts_at' => now()->subDays(2),
                'expires_at' => now()->addDays(5),
            ],
            [
                'title' => 'Fashion Flash Sale',
                'subtitle' => 'Extra 30% Off',
                'description' => 'Flash sale on fashion items. Use code FASHION40 at checkout for an extra 30% off already reduced prices.',
                'image' => 'banners/fashion-flash-banner.jpg',
                'link' => '/category/fashion',
                'button_text' => 'Grab the Deal',
                'position' => 'sidebar',
                'sort_order' => 1,
                'is_active' => true,
                'starts_at' => now()->subDays(1),
                'expires_at' => now()->addDays(10),
            ],
            [
                'title' => 'Become a Vendor',
                'subtitle' => 'Start Selling Today',
                'description' => 'Join our marketplace and reach millions of customers. Easy setup, low fees, and powerful tools to grow your business.',
                'image' => 'banners/become-vendor-banner.jpg',
                'link' => '/vendor/register',
                'button_text' => 'Register Now',
                'position' => 'sidebar',
                'sort_order' => 2,
                'is_active' => true,
                'starts_at' => null,
                'expires_at' => null,
            ],
            [
                'title' => 'Back to School Sale',
                'subtitle' => 'Save on Essentials',
                'description' => 'Get ready for the school year with discounts on laptops, backpacks, stationery, and more.',
                'image' => 'banners/back-to-school-banner.jpg',
                'link' => '/category/books',
                'button_text' => 'Shop Now',
                'position' => 'promo',
                'sort_order' => 2,
                'is_active' => true,
                'starts_at' => now()->addMonths(1),
                'expires_at' => now()->addMonths(3),
            ],
        ];

        foreach ($banners as $banner) {
            Banner::create($banner);
        }
    }
}
