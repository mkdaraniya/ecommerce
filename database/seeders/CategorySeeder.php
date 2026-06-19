<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Electronics',
                'description' => 'Latest gadgets, devices, and electronic accessories including smartphones, laptops, cameras, audio equipment, and smart home devices.',
                'icon' => 'fas fa-laptop',
                'is_featured' => true,
                'display_order' => 1,
                'children' => [
                    ['name' => 'Smartphones', 'description' => 'Latest smartphones and mobile phones from top brands', 'icon' => 'fas fa-mobile-alt', 'display_order' => 1],
                    ['name' => 'Laptops', 'description' => 'Notebooks, ultrabooks, gaming laptops, and business laptops', 'icon' => 'fas fa-laptop', 'display_order' => 2],
                    ['name' => 'Tablets', 'description' => 'iPads, Android tablets, and 2-in-1 devices', 'icon' => 'fas fa-tablet-alt', 'display_order' => 3],
                    ['name' => 'Headphones', 'description' => 'Wireless earbuds, over-ear headphones, and audio accessories', 'icon' => 'fas fa-headphones', 'display_order' => 4],
                    ['name' => 'Cameras', 'description' => 'DSLR, mirrorless, point-and-shoot cameras, and accessories', 'icon' => 'fas fa-camera', 'display_order' => 5],
                    ['name' => 'Smart Watches', 'description' => 'Wearable technology and smartwatches for fitness and connectivity', 'icon' => 'fas fa-clock', 'display_order' => 6],
                ],
            ],
            [
                'name' => 'Fashion',
                'description' => 'Trendy clothing, footwear, and accessories for men, women, and children from top fashion brands.',
                'icon' => 'fas fa-tshirt',
                'is_featured' => true,
                'display_order' => 2,
                'children' => [
                    ['name' => "Men's Clothing", 'description' => 'Shirts, pants, suits, jackets, and casual wear for men', 'icon' => 'fas fa-male', 'display_order' => 1],
                    ['name' => "Women's Clothing", 'description' => 'Dresses, tops, skirts, jeans, and designer wear for women', 'icon' => 'fas fa-female', 'display_order' => 2],
                    ['name' => "Kids' Fashion", 'description' => 'Stylish and comfortable clothing for children of all ages', 'icon' => 'fas fa-child', 'display_order' => 3],
                    ['name' => 'Shoes', 'description' => 'Sneakers, formal shoes, boots, sandals, and athletic footwear', 'icon' => 'fas fa-shoe-prints', 'display_order' => 4],
                    ['name' => 'Accessories', 'description' => 'Bags, belts, wallets, watches, jewelry, and fashion accessories', 'icon' => 'fas fa-gem', 'display_order' => 5],
                    ['name' => 'Sportswear', 'description' => 'Activewear, gym clothes, yoga pants, and sports uniforms', 'icon' => 'fas fa-running', 'display_order' => 6],
                ],
            ],
            [
                'name' => 'Home & Garden',
                'description' => 'Everything for your home including furniture, décor, kitchen appliances, gardening tools, and outdoor living essentials.',
                'icon' => 'fas fa-home',
                'is_featured' => true,
                'display_order' => 3,
                'children' => [
                    ['name' => 'Furniture', 'description' => 'Sofas, beds, tables, chairs, and home office furniture', 'icon' => 'fas fa-couch', 'display_order' => 1],
                    ['name' => 'Kitchen Appliances', 'description' => 'Refrigerators, ovens, blenders, cookware, and kitchen gadgets', 'icon' => 'fas fa-utensils', 'display_order' => 2],
                    ['name' => 'Home Decor', 'description' => 'Wall art, lighting, rugs, curtains, and decorative accessories', 'icon' => 'fas fa-paint-roller', 'display_order' => 3],
                    ['name' => 'Bedding & Bath', 'description' => 'Bed sheets, towels, comforters, pillows, and bathroom accessories', 'icon' => 'fas fa-bed', 'display_order' => 4],
                    ['name' => 'Gardening', 'description' => 'Plants, seeds, garden tools, planters, and outdoor décor', 'icon' => 'fas fa-seedling', 'display_order' => 5],
                    ['name' => 'Tools & Hardware', 'description' => 'Power tools, hand tools, hardware, and home improvement supplies', 'icon' => 'fas fa-tools', 'display_order' => 6],
                ],
            ],
            [
                'name' => 'Books',
                'description' => 'Millions of books across all genres including fiction, non-fiction, textbooks, children\'s books, and bestsellers.',
                'icon' => 'fas fa-book',
                'is_featured' => true,
                'display_order' => 4,
                'children' => [
                    ['name' => 'Fiction', 'description' => 'Novels, short stories, literary fiction, and genre fiction', 'icon' => 'fas fa-book-open', 'display_order' => 1],
                    ['name' => 'Non-Fiction', 'description' => 'Biographies, history, science, self-help, and true stories', 'icon' => 'fas fa-book-reader', 'display_order' => 2],
                    ['name' => 'Educational', 'description' => 'Textbooks, academic books, reference materials, and study guides', 'icon' => 'fas fa-graduation-cap', 'display_order' => 3],
                    ['name' => "Children's Books", 'description' => 'Picture books, early readers, chapter books, and young adult novels', 'icon' => 'fas fa-child', 'display_order' => 4],
                    ['name' => 'Comics & Graphic Novels', 'description' => 'Comic books, manga, graphic novels, and illustrated stories', 'icon' => 'fas fa-paint-brush', 'display_order' => 5],
                    ['name' => 'E-Books', 'description' => 'Digital books and audiobooks for all devices', 'icon' => 'fas fa-tablet', 'display_order' => 6],
                ],
            ],
            [
                'name' => 'Sports & Outdoors',
                'description' => 'Sports equipment, activewear, camping gear, fitness accessories, and outdoor recreation products.',
                'icon' => 'fas fa-futbol',
                'is_featured' => false,
                'display_order' => 5,
                'children' => [
                    ['name' => 'Exercise & Fitness', 'description' => 'Home gym equipment, yoga mats, weights, and fitness trackers', 'icon' => 'fas fa-dumbbell', 'display_order' => 1],
                    ['name' => 'Camping & Hiking', 'description' => 'Tents, sleeping bags, backpacks, hiking boots, and camping gear', 'icon' => 'fas fa-campground', 'display_order' => 2],
                    ['name' => 'Team Sports', 'description' => 'Soccer, basketball, football, baseball, and volleyball equipment', 'icon' => 'fas fa-futbol', 'display_order' => 3],
                    ['name' => 'Cycling', 'description' => 'Bicycles, bike accessories, helmets, and cycling apparel', 'icon' => 'fas fa-bicycle', 'display_order' => 4],
                    ['name' => 'Water Sports', 'description' => 'Swimming gear, snorkeling equipment, kayaks, and paddleboards', 'icon' => 'fas fa-swimmer', 'display_order' => 5],
                    ['name' => 'Winter Sports', 'description' => 'Skiing, snowboarding, ice skating equipment, and winter gear', 'icon' => 'fas fa-snowflake', 'display_order' => 6],
                ],
            ],
            [
                'name' => 'Beauty & Personal Care',
                'description' => 'Premium beauty products, skincare, makeup, haircare, fragrances, and personal grooming essentials.',
                'icon' => 'fas fa-spa',
                'is_featured' => false,
                'display_order' => 6,
                'children' => [
                    ['name' => 'Skincare', 'description' => 'Moisturizers, serums, cleansers, sunscreens, and face masks', 'icon' => 'fas fa-hand-sparkles', 'display_order' => 1],
                    ['name' => 'Makeup', 'description' => 'Foundation, lipstick, eyeshadow, mascara, and makeup brushes', 'icon' => 'fas fa-paint-brush', 'display_order' => 2],
                    ['name' => 'Haircare', 'description' => 'Shampoos, conditioners, hair treatments, styling tools, and brushes', 'icon' => 'fas fa-cut', 'display_order' => 3],
                    ['name' => 'Fragrances', 'description' => 'Perfumes, colognes, body sprays, and scented oils for men and women', 'icon' => 'fas fa-spray-can', 'display_order' => 4],
                    ['name' => 'Personal Care', 'description' => 'Oral care, bath products, deodorants, and grooming essentials', 'icon' => 'fas fa-bath', 'display_order' => 5],
                    ['name' => 'Men\'s Grooming', 'description' => 'Beard care, shaving products, face washes, and grooming kits', 'icon' => 'fas fa-user', 'display_order' => 6],
                ],
            ],
            [
                'name' => 'Toys & Games',
                'description' => 'Fun and educational toys, board games, video games, puzzles, and collectibles for all ages.',
                'icon' => 'fas fa-gamepad',
                'is_featured' => false,
                'display_order' => 7,
                'children' => [
                    ['name' => 'Action Figures', 'description' => 'Superhero figures, collectible statues, and character toys', 'icon' => 'fas fa-user', 'display_order' => 1],
                    ['name' => 'Board Games', 'description' => 'Classic board games, strategy games, card games, and family games', 'icon' => 'fas fa-chess-board', 'display_order' => 2],
                    ['name' => 'Video Games', 'description' => 'Games for PlayStation, Xbox, Nintendo Switch, and PC', 'icon' => 'fas fa-gamepad', 'display_order' => 3],
                    ['name' => 'Educational Toys', 'description' => 'STEM toys, learning kits, puzzles, and brain teasers', 'icon' => 'fas fa-puzzle-piece', 'display_order' => 4],
                    ['name' => 'Outdoor Play', 'description' => 'Playhouses, trampolines, swings, sports toys, and ride-ons', 'icon' => 'fas fa-tree', 'display_order' => 5],
                    ['name' => 'Building Sets', 'description' => 'LEGO, building blocks, construction sets, and model kits', 'icon' => 'fas fa-cubes', 'display_order' => 6],
                ],
            ],
            [
                'name' => 'Automotive',
                'description' => 'Car parts, accessories, tools, fluids, and maintenance products for vehicles of all makes and models.',
                'icon' => 'fas fa-car',
                'is_featured' => false,
                'display_order' => 8,
                'children' => [
                    ['name' => 'Car Parts', 'description' => 'Engine parts, brakes, suspension, electrical components, and batteries', 'icon' => 'fas fa-cogs', 'display_order' => 1],
                    ['name' => 'Car Accessories', 'description' => 'Floor mats, seat covers, phone mounts, dash cams, and organizers', 'icon' => 'fas fa-chair', 'display_order' => 2],
                    ['name' => 'Tires & Wheels', 'description' => 'All-season tires, performance tires, rims, and wheel accessories', 'icon' => 'fas fa-circle', 'display_order' => 3],
                    ['name' => 'Car Care', 'description' => 'Waxes, cleaners, polishes, car covers, and detailing supplies', 'icon' => 'fas fa-soap', 'display_order' => 4],
                    ['name' => 'Motorcycle Gear', 'description' => 'Helmets, jackets, gloves, motorcycle parts, and riding accessories', 'icon' => 'fas fa-motorcycle', 'display_order' => 5],
                    ['name' => 'Tools & Equipment', 'description' => 'Auto repair tools, jacks, diagnostic scanners, and garage equipment', 'icon' => 'fas fa-tools', 'display_order' => 6],
                ],
            ],
        ];

        foreach ($categories as $catData) {
            $children = $catData['children'] ?? [];
            unset($catData['children']);

            $catData['slug'] = Str::slug($catData['name']);
            $parent = Category::firstOrCreate(['slug' => $catData['slug']], $catData);

            foreach ($children as $child) {
                $child['slug'] = Str::slug($child['name']);
                $child['parent_id'] = $parent->id;
                Category::firstOrCreate(['slug' => $child['slug']], $child);
            }
        }
    }
}
