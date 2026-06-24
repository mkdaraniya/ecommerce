<?php

namespace Database\Seeders;

use App\Models\Brand;
use App\Models\Bundle;
use App\Models\BundleItem;
use App\Models\Category;
use App\Models\Inventory;
use App\Models\Product;
use App\Models\ProductAttribute;
use App\Models\ProductAttributeValue;
use App\Models\ProductImage;
use App\Models\ProductVariant;
use App\Models\ProductVariantAttribute;
use App\Models\Vendor;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    private array $vendorPriceModifiers = [];

    public function run(): void
    {
        $vendors = Vendor::all();
        if ($vendors->isEmpty()) {
            return;
        }

        $this->vendorPriceModifiers = [
            $vendors[0]->id => 1.0,
        ];
        if (isset($vendors[1])) {
            $this->vendorPriceModifiers[$vendors[1]->id] = 0.9;
        }
        if (isset($vendors[2])) {
            $this->vendorPriceModifiers[$vendors[2]->id] = 1.15;
        }

        $brands = Brand::pluck('id', 'slug');
        $categories = Category::pluck('id', 'slug');

        $productDefs = [
            // TechGadget Store (vendor index 0) - electronics
            [
                'vendor_index' => 0,
                'name' => 'iPhone 15 Pro Max',
                'type' => 'variable',
                'brand_slug' => 'apple',
                'category_slugs' => ['smartphones'],
                'short_description' => 'The most powerful iPhone ever with A17 Pro chip, titanium design, and pro camera system.',
                'description' => '<h2>iPhone 15 Pro Max</h2><p>Experience the power of the A17 Pro chip, a game-changing processor that delivers stunning graphics and performance. The aerospace-grade titanium design makes it both strong and light.</p><h3>Key Features:</h3><ul><li>A17 Pro chip with 6-core GPU</li><li>48MP Main camera with 3x or 5x Telephoto</li><li>All-day battery life</li><li>USB-C connector</li><li>Dynamic Island</li><li>Always-On display</li><li>ProMotion technology with 120Hz refresh rate</li></ul>',
                'price' => 1199.00,
                'compare_price' => 1299.00,
                'is_featured' => true,
                'is_bestseller' => true,
                'is_new' => true,
                'status' => 'active',
                'variants' => [
                    ['sku' => 'IP15PM-NAT-256', 'price' => 1199.00, 'compare_price' => 1299.00, 'stock_quantity' => 45, 'is_default' => true, 'attrs' => ['Color' => 'natural_titanium', 'Storage Capacity' => '256GB']],
                    ['sku' => 'IP15PM-NAT-512', 'price' => 1399.00, 'compare_price' => 1499.00, 'stock_quantity' => 30, 'is_default' => false, 'attrs' => ['Color' => 'natural_titanium', 'Storage Capacity' => '512GB']],
                    ['sku' => 'IP15PM-BLK-256', 'price' => 1199.00, 'compare_price' => 1299.00, 'stock_quantity' => 35, 'is_default' => false, 'attrs' => ['Color' => 'black', 'Storage Capacity' => '256GB']],
                    ['sku' => 'IP15PM-BLK-512', 'price' => 1399.00, 'compare_price' => 1499.00, 'stock_quantity' => 25, 'is_default' => false, 'attrs' => ['Color' => 'black', 'Storage Capacity' => '512GB']],
                ],
            ],
            [
                'vendor_index' => 0,
                'name' => 'Samsung Galaxy S24 Ultra',
                'type' => 'variable',
                'brand_slug' => 'samsung',
                'category_slugs' => ['smartphones'],
                'short_description' => 'Galaxy AI is here. The ultimate Galaxy smartphone with built-in AI, pro-grade camera, and S Pen.',
                'description' => '<h2>Samsung Galaxy S24 Ultra</h2><p>Meet Galaxy S24 Ultra with Galaxy AI — the ultimate smartphone experience. From live translation to smart photo editing, AI puts more power in your hands.</p><h3>Key Features:</h3><ul><li>Galaxy AI features</li><li>200MP camera system with AI processing</li><li>Built-in S Pen</li><li>Snapdragon 8 Gen 3 processor</li><li>Dynamic AMOLED 2X display</li><li>5000mAh battery</li><li>Titanium frame</li></ul>',
                'price' => 1299.99,
                'compare_price' => 1399.99,
                'is_featured' => true,
                'is_bestseller' => true,
                'is_new' => true,
                'status' => 'active',
                'variants' => [
                    ['sku' => 'S24U-TIT-256', 'price' => 1299.99, 'stock_quantity' => 50, 'is_default' => true, 'attrs' => ['Color' => 'gray', 'Storage Capacity' => '256GB']],
                    ['sku' => 'S24U-TIT-512', 'price' => 1419.99, 'stock_quantity' => 40, 'is_default' => false, 'attrs' => ['Color' => 'gray', 'Storage Capacity' => '512GB']],
                    ['sku' => 'S24U-BLK-256', 'price' => 1299.99, 'stock_quantity' => 35, 'is_default' => false, 'attrs' => ['Color' => 'black', 'Storage Capacity' => '256GB']],
                ],
            ],
            [
                'vendor_index' => 0,
                'name' => 'MacBook Pro 16-inch M3 Max',
                'type' => 'simple',
                'brand_slug' => 'apple',
                'category_slugs' => ['laptops'],
                'short_description' => 'Supercharged by M3 Max chip. Up to 128GB unified memory. Stunning 16-inch Liquid Retina XDR display.',
                'description' => '<h2>MacBook Pro 16-inch</h2><p>Supercharged by M3 Max or M3 Pro chip, MacBook Pro delivers exceptional performance with up to 128GB of unified memory, a stunning Liquid Retina XDR display, and all-day battery life.</p><h3>Key Features:</h3><ul><li>Apple M3 Max chip with 16-core CPU and 40-core GPU</li><li>128GB unified memory</li><li>1TB SSD storage</li><li>16-inch Liquid Retina XDR display</li><li>Up to 22 hours of battery life</li><li>Three Thunderbolt 4 ports</li><li>HDMI, SDXC, MagSafe 3</li></ul>',
                'price' => 3499.00,
                'compare_price' => 3699.00,
                'is_featured' => true,
                'is_bestseller' => false,
                'is_new' => true,
                'status' => 'active',
                'sku' => 'MBP-M3M-16-001',
                'stock_quantity' => 15,
            ],
            [
                'vendor_index' => 0,
                'name' => 'Sony WH-1000XM5 Wireless Headphones',
                'type' => 'simple',
                'brand_slug' => 'sony',
                'category_slugs' => ['headphones'],
                'short_description' => 'Industry-leading noise cancellation with Auto NC Optimizer. Crystal clear hands-free calling.',
                'description' => '<h2>Sony WH-1000XM5</h2><p>Experience the next level of silence with the Sony WH-1000XM5 wireless noise-canceling headphones. The Auto NC Optimizer automatically adjusts noise canceling to your environment.</p><h3>Key Features:</h3><ul><li>Industry-leading noise cancellation</li><li>Auto NC Optimizer</li><li>30-hour battery life</li><li>Quick charging (3 min = 3 hours)</li><li>Multipoint connection</li><li>Speak-to-Chat technology</li><li>Lightweight design at 250g</li></ul>',
                'price' => 349.99,
                'compare_price' => 399.99,
                'is_featured' => true,
                'is_bestseller' => true,
                'is_new' => false,
                'status' => 'active',
                'sku' => 'SONY-WH1000XM5-01',
                'stock_quantity' => 120,
            ],
            [
                'vendor_index' => 0,
                'name' => 'Samsung 65-inch OLED 4K Smart TV',
                'type' => 'simple',
                'brand_slug' => 'samsung',
                'category_slugs' => ['home & garden'],
                'short_description' => 'Stunning OLED 4K resolution with Neural Quantum Processor for lifelike picture quality.',
                'description' => '<h2>Samsung OLED 4K Smart TV</h2><p>Experience breathtaking picture quality with Samsung OLED 4K. The Neural Quantum Processor uses AI to analyze and optimize every scene for lifelike color and contrast.</p><h3>Key Features:</h3><ul><li>65-inch OLED 4K display</li><li>Neural Quantum Processor 4K</li><li>100% Color Volume with Quantum Dot</li><li>Dolby Atmos and Object Tracking Sound+</li><li>Samsung Gaming Hub</li><li>Slim design with Infinity One</li><li>Smart TV with built-in apps</li></ul>',
                'price' => 1799.99,
                'compare_price' => 2199.99,
                'is_featured' => true,
                'is_bestseller' => false,
                'is_new' => false,
                'status' => 'active',
                'sku' => 'SAM-OLED65-001',
                'stock_quantity' => 20,
            ],
            [
                'vendor_index' => 0,
                'name' => 'Canon EOS R5 Mirrorless Camera',
                'type' => 'simple',
                'brand_slug' => 'canon',
                'category_slugs' => ['cameras'],
                'short_description' => '45MP full-frame CMOS sensor with 8K video recording. The ultimate hybrid mirrorless camera.',
                'description' => '<h2>Canon EOS R5</h2><p>The Canon EOS R5 redefines what\'s possible in a mirrorless camera. Capture stunning 45MP stills and 8K video with groundbreaking autofocus and image stabilization.</p><h3>Key Features:</h3><ul><li>45MP full-frame CMOS sensor</li><li>8K 30p RAW video recording</li><li>5-axis in-body image stabilization</li><li>Dual Pixel CMOS AF II</li><li>12 fps mechanical / 20 fps electronic shutter</li><li>0.5-inch OLED EVF with 5.76M dots</li><li>Vari-angle touchscreen LCD</li></ul>',
                'price' => 3899.00,
                'compare_price' => 4299.00,
                'is_featured' => true,
                'is_bestseller' => false,
                'is_new' => false,
                'status' => 'active',
                'sku' => 'CAN-EOSR5-001',
                'stock_quantity' => 8,
            ],
            [
                'vendor_index' => 0,
                'name' => 'Dell XPS 15 Laptop',
                'type' => 'simple',
                'brand_slug' => 'dell',
                'category_slugs' => ['laptops'],
                'short_description' => 'Powerful 15.6-inch laptop with InfinityEdge display, 13th Gen Intel Core i9, and NVIDIA GeForce RTX.',
                'description' => '<h2>Dell XPS 15</h2><p>The Dell XPS 15 combines stunning design with powerful performance. Featuring the 13th Gen Intel Core i9 processor and NVIDIA GeForce RTX graphics, it\'s built for creators.</p><h3>Key Features:</h3><ul><li>13th Gen Intel Core i9-13900H</li><li>NVIDIA GeForce RTX 4070</li><li>32GB DDR5 RAM</li><li>1TB SSD</li><li>15.6-inch 3.5K OLED InfinityEdge display</li><li>Thunderbolt 4 ports</li><li>Windows 11 Pro</li></ul>',
                'price' => 2499.99,
                'compare_price' => 2799.99,
                'is_featured' => false,
                'is_bestseller' => false,
                'is_new' => false,
                'status' => 'active',
                'sku' => 'DELL-XPS15-001',
                'stock_quantity' => 12,
            ],
            [
                'vendor_index' => 0,
                'name' => 'Bose QuietComfort Ultra Earbuds',
                'type' => 'simple',
                'brand_slug' => 'bose',
                'category_slugs' => ['headphones'],
                'short_description' => 'World-class noise cancellation with Immersive Audio. Customize your sound with adjustable EQ.',
                'description' => '<h2>Bose QuietComfort Ultra Earbuds</h2><p>Immerse yourself in sound like never before with the Bose QuietComfort Ultra Earbuds. World-class noise cancellation meets spatial audio for a truly immersive experience.</p><h3>Key Features:</h3><ul><li>World-class noise cancellation</li><li>Bose Immersive Audio with head tracking</li><li>CustomTune technology for personalized sound</li><li>6 hours of battery life (24 with case)</li><li>IPX4 water resistant</li><li>Wireless charging case</li><li>Adjustable EQ</li></ul>',
                'price' => 299.99,
                'compare_price' => 329.99,
                'is_featured' => false,
                'is_bestseller' => true,
                'is_new' => true,
                'status' => 'active',
                'sku' => 'BOSE-QCULTRA-01',
                'stock_quantity' => 55,
            ],
            // FashionHub (vendor index 1) - fashion with 0.9x price modifier
            [
                'vendor_index' => 1,
                'name' => 'Nike Air Max 270 React',
                'type' => 'variable',
                'brand_slug' => 'nike',
                'category_slugs' => ['shoes', 'sportswear'],
                'short_description' => 'The Nike Air Max 270 React combines a large Air unit with React foam for all-day comfort.',
                'description' => '<h2>Nike Air Max 270 React</h2><p>The Nike Air Max 270 React delivers a smooth ride with its large Air unit and responsive React foam. The mesh upper provides breathability while the bold design turns heads.</p><h3>Features:</h3><ul><li>React foam midsole for smooth transitions</li><li>Large Air Max 270 unit for heel cushioning</li><li>Mesh upper for breathability</li><li>Rubber outsole for traction</li><li>Padded collar for comfort</li><li>Iconic Nike branding</li></ul>',
                'price' => 149.99,
                'compare_price' => 169.99,
                'is_featured' => true,
                'is_bestseller' => true,
                'is_new' => false,
                'status' => 'active',
                'variants' => [
                    ['sku' => 'NK-AM270-BLK-9', 'price' => 149.99, 'stock_quantity' => 75, 'is_default' => true, 'attrs' => ['Color' => 'black', 'Size' => 'L']],
                    ['sku' => 'NK-AM270-BLK-10', 'price' => 149.99, 'stock_quantity' => 60, 'is_default' => false, 'attrs' => ['Color' => 'black', 'Size' => 'XL']],
                    ['sku' => 'NK-AM270-WHT-9', 'price' => 149.99, 'stock_quantity' => 55, 'is_default' => false, 'attrs' => ['Color' => 'white', 'Size' => 'L']],
                    ['sku' => 'NK-AM270-WHT-10', 'price' => 149.99, 'stock_quantity' => 45, 'is_default' => false, 'attrs' => ['Color' => 'white', 'Size' => 'XL']],
                    ['sku' => 'NK-AM270-RED-9', 'price' => 159.99, 'stock_quantity' => 30, 'is_default' => false, 'attrs' => ['Color' => 'red', 'Size' => 'L']],
                ],
            ],
            [
                'vendor_index' => 1,
                'name' => 'Adidas Ultraboost Light',
                'type' => 'variable',
                'brand_slug' => 'adidas',
                'category_slugs' => ['shoes', 'sportswear'],
                'short_description' => 'The lightest Ultraboost ever with Light BOOST technology for ultimate energy return.',
                'description' => '<h2>Adidas Ultraboost Light</h2><p>Run lighter, feel lighter with the Adidas Ultraboost Light. Featuring the revolutionary Light BOOST midsole, it\'s the lightest Ultraboost we\'ve ever made.</p><h3>Features:</h3><ul><li>Light BOOST midsole for superior energy return</li><li>Primeknit+ upper for adaptive fit</li><li>Continental Rubber outsole for grip</li><li>Linear Energy Push system</li><li>Heel fit system for lockdown</li><li>Sock-like construction</li></ul>',
                'price' => 179.99,
                'compare_price' => 199.99,
                'is_featured' => true,
                'is_bestseller' => true,
                'is_new' => true,
                'status' => 'active',
                'variants' => [
                    ['sku' => 'AD-UBLIGHT-BLK-9', 'price' => 179.99, 'stock_quantity' => 40, 'is_default' => true, 'attrs' => ['Color' => 'black', 'Size' => 'L']],
                    ['sku' => 'AD-UBLIGHT-WHT-9', 'price' => 179.99, 'stock_quantity' => 35, 'is_default' => false, 'attrs' => ['Color' => 'white', 'Size' => 'L']],
                ],
            ],
            [
                'vendor_index' => 1,
                'name' => "Levi's 501 Original Fit Jeans",
                'type' => 'variable',
                'brand_slug' => "levi's",
                'category_slugs' => ["men's-clothing"],
                'short_description' => 'The original blue jean since 1873. Classic straight leg, button fly, and authentic fit.',
                'description' => '<h2>Levi\'s 501 Original Fit Jeans</h2><p>The Levi\'s 501 Original Fit Jeans are the original blue jean — an icon of American style for over 150 years. With a classic straight leg and button fly, they\'re timeless and versatile.</p><h3>Features:</h3><ul><li>Original straight leg fit</li><li>Button fly closure</li><li>5-pocket styling</li><li>100% cotton denim</li><li>Iconic Levi\'s branding</li><li>Machine washable</li></ul>',
                'price' => 69.99,
                'compare_price' => 89.99,
                'is_featured' => false,
                'is_bestseller' => true,
                'is_new' => false,
                'status' => 'active',
                'variants' => [
                    ['sku' => 'LEVI-501-BLK-30', 'price' => 69.99, 'stock_quantity' => 100, 'is_default' => true, 'attrs' => ['Color' => 'black', 'Size' => 'M']],
                    ['sku' => 'LEVI-501-BLK-32', 'price' => 69.99, 'stock_quantity' => 85, 'is_default' => false, 'attrs' => ['Color' => 'black', 'Size' => 'L']],
                    ['sku' => 'LEVI-501-BLU-30', 'price' => 69.99, 'stock_quantity' => 90, 'is_default' => false, 'attrs' => ['Color' => 'blue', 'Size' => 'M']],
                    ['sku' => 'LEVI-501-BLU-32', 'price' => 69.99, 'stock_quantity' => 80, 'is_default' => false, 'attrs' => ['Color' => 'blue', 'Size' => 'L']],
                ],
            ],
            [
                'vendor_index' => 1,
                'name' => 'Under Armour HeatGear Compression Shirt',
                'type' => 'variable',
                'brand_slug' => 'under-armour',
                'category_slugs' => ['sportswear', "men's-clothing"],
                'short_description' => 'UA HeatGear fabric keeps you cool, dry, and light. Ultra-tight compression fit for maximum performance.',
                'description' => '<h2>Under Armour HeatGear Compression Shirt</h2><p>The Under Armour HeatGear Compression Shirt is your ultimate base layer. HeatGear technology wicks sweat and regulates temperature for all-day comfort during intense activity.</p><h3>Features:</h3><ul><li>UA HeatGear fabric for cooling</li><li>Compression fit for muscle support</li><li>Moisture Transport System wicks sweat</li><li>Anti-odor technology</li><li>Flatlock seams for comfort</li><li>UPF 30+ sun protection</li></ul>',
                'price' => 34.99,
                'compare_price' => 39.99,
                'is_featured' => false,
                'is_bestseller' => true,
                'is_new' => false,
                'status' => 'active',
                'variants' => [
                    ['sku' => 'UA-HG-BLK-S', 'price' => 34.99, 'stock_quantity' => 120, 'is_default' => true, 'attrs' => ['Color' => 'black', 'Size' => 'S']],
                    ['sku' => 'UA-HG-BLK-M', 'price' => 34.99, 'stock_quantity' => 150, 'is_default' => false, 'attrs' => ['Color' => 'black', 'Size' => 'M']],
                    ['sku' => 'UA-HG-BLK-L', 'price' => 34.99, 'stock_quantity' => 130, 'is_default' => false, 'attrs' => ['Color' => 'black', 'Size' => 'L']],
                    ['sku' => 'UA-HG-WHT-M', 'price' => 34.99, 'stock_quantity' => 100, 'is_default' => false, 'attrs' => ['Color' => 'white', 'Size' => 'M']],
                    ['sku' => 'UA-HG-WHT-L', 'price' => 34.99, 'stock_quantity' => 90, 'is_default' => false, 'attrs' => ['Color' => 'white', 'Size' => 'L']],
                ],
            ],
            [
                'vendor_index' => 1,
                'name' => 'Puma RS-X3 Puzzle Sneakers',
                'type' => 'variable',
                'brand_slug' => 'puma',
                'category_slugs' => ['shoes'],
                'short_description' => 'Bold chunky sneakers with RS (Running System) cushioning for retro-inspired style and comfort.',
                'description' => '<h2>Puma RS-X3 Puzzle</h2><p>The Puma RS-X3 Puzzle Sneakers bring back the bold chunky silhouette of the 80s with modern comfort. The RS (Running System) cushioning provides all-day comfort.</p><h3>Features:</h3><ul><li>RS (Running System) cushioning</li><li>Mesh and leather upper</li><li>Chunky retro silhouette</li><li>Puma branding details</li><li>Rubber outsole</li><li>Padded collar and tongue</li></ul>',
                'price' => 109.99,
                'compare_price' => 129.99,
                'is_featured' => false,
                'is_bestseller' => false,
                'is_new' => true,
                'status' => 'active',
                'variants' => [
                    ['sku' => 'PUMA-RSX3-BLK-9', 'price' => 109.99, 'stock_quantity' => 45, 'is_default' => true, 'attrs' => ['Color' => 'black', 'Size' => 'L']],
                    ['sku' => 'PUMA-RSX3-WHT-9', 'price' => 109.99, 'stock_quantity' => 35, 'is_default' => false, 'attrs' => ['Color' => 'white', 'Size' => 'L']],
                ],
            ],
            // HomeStyle Living (vendor index 2) - home with 1.15x price modifier
            [
                'vendor_index' => 2,
                'name' => 'KitchenAid Artisan Stand Mixer',
                'type' => 'simple',
                'brand_slug' => 'kitchenaid',
                'category_slugs' => ['kitchen-appliances'],
                'short_description' => 'Iconic KitchenAid Artisan Series 5-Quart Stand Mixer with 10 speeds and tilt-head design.',
                'description' => '<h2>KitchenAid Artisan Stand Mixer</h2><p>The KitchenAid Artisan Series Stand Mixer is the ultimate countertop companion. With 10 speeds and a 5-quart stainless steel bowl, it handles everything from delicate batters to heavy doughs.</p><h3>Key Features:</h3><ul><li>5-quart stainless steel bowl</li><li>10 optimized speeds</li><li>Tilt-head design for easy access</li><li>325-watt motor</li><li>11 accessories included</li><li>Die-cast metal construction</li><li>Dishwasher-safe attachments</li></ul>',
                'price' => 449.99,
                'compare_price' => 499.99,
                'is_featured' => false,
                'is_bestseller' => true,
                'is_new' => true,
                'status' => 'active',
                'sku' => 'KA-ART5-001',
                'stock_quantity' => 65,
            ],
            [
                'vendor_index' => 2,
                'name' => 'LEGO Star Wars Millennium Falcon',
                'type' => 'simple',
                'brand_slug' => 'lego',
                'category_slugs' => ['building-sets', 'action-figures'],
                'short_description' => 'Build the most iconic ship in the galaxy with 7,541 pieces. The Ultimate Collector Series Millennium Falcon.',
                'description' => '<h2>LEGO Star Wars Millennium Falcon UCS</h2><p>Celebrate the greatest Star Wars ship with the LEGO Star Wars Millennium Falcon Ultimate Collector Series. With 7,541 pieces, this is the most detailed Falcon ever created.</p><h3>Features:</h3><ul><li>7,541 pieces for ages 16+</li><li>Measures over 21 inches long and 13 inches wide</li><li>Includes 4 minifigures</li><li>Detailed interior with cockpit, gunner station, and more</li><li>Removable hull panels</li><li>Display stand with information plaque</li><li>Authentic detailing and exterior markings</li></ul>',
                'price' => 849.99,
                'compare_price' => 899.99,
                'is_featured' => true,
                'is_bestseller' => false,
                'is_new' => false,
                'status' => 'active',
                'sku' => 'LEGO-SW-MF-001',
                'stock_quantity' => 10,
            ],
        ];

        $createdProducts = [];

        foreach ($productDefs as $prodData) {
            $vendorIndex = $prodData['vendor_index'];
            unset($prodData['vendor_index']);

            $vendor = $vendors[$vendorIndex] ?? $vendors[0];
            $priceModifier = $this->vendorPriceModifiers[$vendor->id] ?? 1.0;

            $product = $this->createProduct($prodData, $vendor, $brands, $categories, $priceModifier);
            $createdProducts[] = $product;
        }

        // Create attribute-only products (simple products with attributes assigned for filtering)
        $this->createAttributeProducts($vendors[0], $brands, $categories);

        // Create a bundle product
        $this->createBundleProduct($vendors[0], $createdProducts);
    }

    private function createProduct(array $prodData, Vendor $vendor, $brands, $categories, float $priceModifier): Product
    {
        $variants = $prodData['variants'] ?? [];
        $categorySlugs = $prodData['category_slugs'] ?? [];
        $brandSlug = $prodData['brand_slug'] ?? null;
        $sku = $prodData['sku'] ?? null;
        $stockQty = $prodData['stock_quantity'] ?? null;

        unset($prodData['variants'], $prodData['category_slugs'], $prodData['brand_slug']);

        if (isset($prodData['stock_quantity'])) {
            unset($prodData['stock_quantity']);
        }
        if (isset($prodData['sku'])) {
            unset($prodData['sku']);
        }

        $prodData['slug'] = Str::slug($prodData['name']) . '-' . Str::random(4);
        $prodData['vendor_id'] = $vendor->id;

        // Apply per-vendor price modifier
        if (isset($prodData['price'])) {
            $prodData['price'] = round($prodData['price'] * $priceModifier, 2);
        }
        if (isset($prodData['compare_price'])) {
            $prodData['compare_price'] = round($prodData['compare_price'] * $priceModifier, 2);
        }

        $prodData['short_description'] = $prodData['short_description'] ?? '';
        $prodData['description'] = $prodData['description'] ?? '';
        $prodData['sku'] = $sku;
        if ($stockQty !== null) {
            $prodData['stock_qty'] = $stockQty;
        } else {
            $prodData['stock_qty'] = 100;
        }
        $prodData['visibility'] = 'visible';
        $prodData['published_at'] = now();

        if ($brandSlug && isset($brands[$brandSlug])) {
            $prodData['brand_id'] = $brands[$brandSlug];
        }

        if (empty($prodData['type'])) {
            $prodData['type'] = 'simple';
        }

        $product = Product::create($prodData);

        $categoryIds = [];
        foreach ($categorySlugs as $slug) {
            if (isset($categories[$slug])) {
                $categoryIds[] = $categories[$slug];
            }
        }
        if (!empty($categoryIds)) {
            $product->categories()->sync($categoryIds);
        }

        if (!empty($variants)) {
            $this->createVariants($product, $variants, $priceModifier);
        } else {
            Inventory::create([
                'product_id' => $product->id,
                'vendor_id' => $vendor->id,
                'stock_qty' => $stockQty ?? 100,
                'reserved_qty' => 0,
                'low_stock_threshold' => 10,
            ]);
        }

        $this->createProductImages($product);

        return $product;
    }

    private function createAttributeProducts(Vendor $vendor, $brands, $categories): void
    {
        $attrProducts = [
            [
                'name' => 'Premium HDMI Cable 6ft',
                'type' => 'simple',
                'brand_slug' => null,
                'category_slugs' => ['home & garden'],
                'short_description' => 'High-speed HDMI 2.1 cable with 48Gbps bandwidth. Supports 4K@120Hz, 8K@60Hz, eARC, and HDR10+.',
                'description' => '<p>Premium HDMI 2.1 cable for the ultimate audiovisual experience. Gold-plated connectors and braided nylon jacket for durability.</p>',
                'price' => 29.99,
                'compare_price' => 39.99,
                'is_featured' => false,
                'is_bestseller' => false,
                'is_new' => true,
                'status' => 'active',
                'sku' => 'HDMI-PREM-6FT-001',
                'stock_quantity' => 200,
                'attributes' => [
                    'Color' => ['black'],
                    'Material' => ['metal', 'plastic'],
                ],
            ],
            [
                'name' => 'Wireless Charging Pad',
                'type' => 'simple',
                'brand_slug' => null,
                'category_slugs' => ['smartphones'],
                'short_description' => '15W fast wireless charging pad compatible with all Qi-enabled devices. Slim and sleek design.',
                'description' => '<p>Charge your devices effortlessly with this 15W fast wireless charging pad. Compatible with iPhone, Samsung Galaxy, and all Qi-enabled devices.</p>',
                'price' => 24.99,
                'compare_price' => 34.99,
                'is_featured' => false,
                'is_bestseller' => false,
                'is_new' => true,
                'status' => 'active',
                'sku' => 'WCHR-QI-15W-001',
                'stock_quantity' => 150,
                'attributes' => [
                    'Color' => ['black', 'white'],
                    'Material' => ['plastic'],
                ],
            ],
        ];

        foreach ($attrProducts as $prodData) {
            $attributes = $prodData['attributes'] ?? [];
            unset($prodData['attributes']);

            $product = $this->createProduct($prodData, $vendor, $brands, $categories, 1.0);

            foreach ($attributes as $attrName => $attrValues) {
                $attr = \App\Models\Attribute::where('name', $attrName)->first();
                if (!$attr) {
                    continue;
                }

                $productAttr = ProductAttribute::firstOrCreate([
                    'product_id' => $product->id,
                    'attribute_id' => $attr->id,
                ], [
                    'is_visible_on_product_page' => true,
                    'is_used_for_variations' => true,
                    'display_order' => $attr->display_order ?? 0,
                ]);

                foreach ($attrValues as $attrValue) {
                    $val = \App\Models\AttributeValue::where('attribute_id', $attr->id)
                        ->where('value', $attrValue)->first();
                    if ($val) {
                        ProductAttributeValue::firstOrCreate([
                            'product_attribute_id' => $productAttr->id,
                            'attribute_value_id' => $val->id,
                            'product_id' => $product->id,
                        ]);
                    }
                }
            }
        }
    }

    private function createBundleProduct(Vendor $vendor, array $createdProducts): void
    {
        // Find the Sony WH-1000XM5 and Bose QuietComfort Ultra Earbuds
        $mainProduct = null;
        $extraProduct = null;
        $hdmiProduct = null;

        foreach ($createdProducts as $p) {
            if (str_contains($p->sku ?? '', 'SONY-WH1000XM5')) {
                $mainProduct = $p;
            } elseif (str_contains($p->sku ?? '', 'BOSE-QCULTRA')) {
                $extraProduct = $p;
            } elseif (str_contains($p->name ?? '', 'HDMI')) {
                $hdmiProduct = $p;
            }
        }

        // Also check for attribute products by name
        if (!$hdmiProduct) {
            $hdmiProduct = Product::where('name', 'Premium HDMI Cable 6ft')->first();
        }

        if (!$mainProduct) {
            return;
        }

        $bundle = Bundle::create([
            'product_id' => $mainProduct->id,
            'name' => 'Premium Audio Bundle',
            'slug' => Str::slug('Premium Audio Bundle') . '-' . Str::random(4),
            'description' => 'Get the Sony WH-1000XM5 wireless headphones together with the Bose QuietComfort Ultra Earbuds for a complete audio experience. Save big with this bundle!',
            'discount_type' => 'percentage',
            'discount_value' => 10.00,
            'start_date' => now(),
            'end_date' => now()->addMonths(3),
            'status' => 'active',
            'max_purchase_qty' => 3,
        ]);

        // Main product is already linked via product_id, but we also add it as an item
        BundleItem::create([
            'bundle_id' => $bundle->id,
            'product_id' => $mainProduct->id,
            'quantity' => 1,
            'sort_order' => 0,
        ]);

        if ($extraProduct) {
            BundleItem::create([
                'bundle_id' => $bundle->id,
                'product_id' => $extraProduct->id,
                'quantity' => 1,
                'sort_order' => 1,
            ]);
        }
    }

    private function createVariants(Product $product, array $variants, float $priceModifier): void
    {
        $productAttributeIds = [];
        foreach ($variants as $variant) {
            foreach ($variant['attrs'] as $attrName => $attrValue) {
                $attr = \App\Models\Attribute::where('name', $attrName)->first();
                if ($attr) {
                    $attrVal = \App\Models\AttributeValue::where('attribute_id', $attr->id)
                        ->where('value', $attrValue)->first();
                    if ($attrVal) {
                        $key = $attr->id;
                        if (!isset($productAttributeIds[$key])) {
                            $productAttribute = ProductAttribute::firstOrCreate([
                                'product_id' => $product->id,
                                'attribute_id' => $attr->id,
                            ], [
                                'is_visible_on_product_page' => true,
                                'is_used_for_variations' => true,
                                'display_order' => $attr->display_order ?? 0,
                            ]);
                            $productAttributeIds[$key] = $productAttribute->id;
                        }
                    }
                }
            }
        }

        foreach ($variants as $variant) {
            $attrs = $variant['attrs'];
            unset($variant['attrs']);

            $variant['product_id'] = $product->id;
            $variant['is_active'] = true;
            $variant['stock_qty'] = $variant['stock_quantity'] ?? 0;
            unset($variant['stock_quantity']);

            if (isset($variant['price'])) {
                $variant['price'] = round($variant['price'] * $priceModifier, 2);
            }
            if (isset($variant['compare_price'])) {
                $variant['compare_price'] = round($variant['compare_price'] * $priceModifier, 2);
            }

            $variantObj = ProductVariant::create($variant);

            Inventory::create([
                'product_id' => $product->id,
                'variant_id' => $variantObj->id,
                'vendor_id' => $product->vendor_id,
                'stock_qty' => $variant['stock_qty'],
                'reserved_qty' => 0,
                'low_stock_threshold' => 5,
            ]);

            foreach ($attrs as $attrName => $attrValue) {
                $attr = \App\Models\Attribute::where('name', $attrName)->first();
                if ($attr) {
                    $attrVal = \App\Models\AttributeValue::where('attribute_id', $attr->id)
                        ->where('value', $attrValue)->first();
                    if ($attrVal) {
                        ProductVariantAttribute::create([
                            'variant_id' => $variantObj->id,
                            'attribute_id' => $attr->id,
                            'attribute_value_id' => $attrVal->id,
                        ]);

                        $paId = $productAttributeIds[$attr->id] ?? null;
                        if ($paId) {
                            ProductAttributeValue::firstOrCreate([
                                'product_attribute_id' => $paId,
                                'attribute_value_id' => $attrVal->id,
                                'product_id' => $product->id,
                            ]);
                        }
                    }
                }
            }
        }
    }

    private function createProductImages(Product $product): void
    {
        $placeholderPath = 'images/placeholders/product.svg';

        ProductImage::create([
            'product_id' => $product->id,
            'image' => $placeholderPath,
            'display_order' => 0,
            'is_default' => true,
            'alt_text' => $product->name,
            'title' => $product->name,
        ]);
    }
}
