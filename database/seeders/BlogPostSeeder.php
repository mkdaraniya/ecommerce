<?php

namespace Database\Seeders;

use App\Models\BlogCategory;
use App\Models\BlogPost;
use App\Models\BlogTag;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class BlogPostSeeder extends Seeder
{
    public function run(): void
    {
        $author = User::first();
        if (!$author) {
            return;
        }

        $categories = [
            ['name' => 'Technology', 'slug' => 'technology', 'description' => 'Latest tech news, reviews, and insights'],
            ['name' => 'Fashion', 'slug' => 'fashion', 'description' => 'Fashion trends, style tips, and seasonal guides'],
            ['name' => 'Lifestyle', 'slug' => 'lifestyle', 'description' => 'Lifestyle tips, home ideas, and wellness advice'],
            ['name' => 'Shopping Guides', 'slug' => 'shopping-guides', 'description' => 'Buying guides, product comparisons, and recommendations'],
            ['name' => 'Vendor Stories', 'slug' => 'vendor-stories', 'description' => 'Success stories, interviews, and vendor spotlights'],
            ['name' => 'Deals & Offers', 'slug' => 'deals-offers', 'description' => 'Exclusive deals, seasonal sales, and discount alerts'],
        ];

        $categoryIds = [];
        foreach ($categories as $cat) {
            $blogCat = BlogCategory::firstOrCreate(['slug' => $cat['slug']], $cat);
            $categoryIds[$cat['slug']] = $blogCat->id;
        }

        $tags = [
            ['name' => 'New Arrivals', 'slug' => 'new-arrivals'],
            ['name' => 'Best Sellers', 'slug' => 'best-sellers'],
            ['name' => 'Trending', 'slug' => 'trending'],
            ['name' => 'Sale', 'slug' => 'sale'],
            ['name' => 'Tips', 'slug' => 'tips'],
            ['name' => 'Reviews', 'slug' => 'reviews'],
            ['name' => 'How To', 'slug' => 'how-to'],
            ['name' => 'Guide', 'slug' => 'guide'],
            ['name' => 'Featured', 'slug' => 'featured'],
            ['name' => 'Seasonal', 'slug' => 'seasonal'],
        ];

        $tagIds = [];
        foreach ($tags as $tag) {
            $blogTag = BlogTag::firstOrCreate(['slug' => $tag['slug']], $tag);
            $tagIds[$tag['slug']] = $blogTag->id;
        }

        $posts = [
            [
                'title' => 'Top 10 Smartphones of 2024: A Comprehensive Guide',
                'category_slug' => 'technology',
                'tag_slugs' => ['new-arrivals', 'best-sellers', 'guide', 'reviews'],
                'excerpt' => 'From the iPhone 15 Pro Max to the Samsung Galaxy S24 Ultra, we break down the best smartphones of 2024 to help you make the right choice.',
                'content' => '<h2>The Best Smartphones of 2024</h2><p>Choosing the right smartphone in 2024 can be overwhelming with so many great options available. We have tested and reviewed the top contenders to help you make an informed decision.</p><h3>1. iPhone 15 Pro Max</h3><p>Apple\'s flagship continues to impress with its A17 Pro chip, titanium design, and exceptional camera system. The 5x optical zoom on the Pro Max is a game-changer for photography enthusiasts.</p><h3>2. Samsung Galaxy S24 Ultra</h3><p>Samsung\'s Ultra model brings Galaxy AI to the forefront with innovative features like live translation, AI photo editing, and the reliable S Pen experience.</p><h3>3. Google Pixel 8 Pro</h3><p>Google\'s Pixel 8 Pro offers the best Android software experience with industry-leading computational photography and seven years of OS updates.</p><h3>Buying Tips</h3><ul><li>Consider your budget and prioritize features that matter most to you</li><li>Look for long-term software support (at least 3-4 years)</li><li>Check camera samples to ensure quality meets your expectations</li><li>Compare battery life and charging speeds</li></ul><p>Whether you are upgrading or switching platforms, 2024 offers incredible choices for every budget and preference.</p>',
                'is_featured' => true,
            ],
            [
                'title' => 'Spring Fashion Trends 2024: What to Wear This Season',
                'category_slug' => 'fashion',
                'tag_slugs' => ['trending', 'seasonal', 'tips'],
                'excerpt' => 'Discover the hottest spring fashion trends of 2024. From pastel colors to oversized blazers, update your wardrobe with these must-have pieces.',
                'content' => '<h2>Spring Fashion 2024</h2><p>Spring is here and it is time to refresh your wardrobe with the latest trends. This season is all about bold colors, comfortable silhouettes, and sustainable fashion choices.</p><h3>Key Trends</h3><ul><li><strong>Pastel Power:</strong> Soft pinks, lavender, mint green, and baby blue dominate this spring</li><li><strong>Oversized Blazers:</strong> Relaxed tailoring continues to reign supreme</li><li><strong>Wide-Leg Trousers:</strong> Comfort meets style with flowy, wide-leg pants</li><li><strong>Statement Accessories:</strong> Chunky jewelry, bold bags, and colorful scarves</li><li><strong>Sustainable Fashion:</strong> Eco-friendly materials and ethical brands are trending</li></ul><h3>Styling Tips</h3><p>Mix and match pastel pieces with neutral basics for a balanced look. Layer an oversized blazer over a simple tee and wide-leg trousers for an effortlessly chic outfit. Complete the look with minimalist accessories and comfortable sneakers or loafers.</p><p>Remember, the best fashion rule is to wear what makes you feel confident and comfortable!</p>',
                'is_featured' => true,
            ],
            [
                'title' => '5 Essential Kitchen Gadgets Every Home Chef Needs',
                'category_slug' => 'shopping-guides',
                'tag_slugs' => ['guide', 'best-sellers', 'how-to'],
                'excerpt' => 'Upgrade your kitchen with these must-have gadgets that will transform your cooking experience and save you time.',
                'content' => '<h2>Must-Have Kitchen Gadgets</h2><p>Whether you are a seasoned home chef or just starting your culinary journey, the right tools can make all the difference. Here are five essential kitchen gadgets we recommend.</p><h3>1. Instant Pot Duo Plus</h3><p>This 9-in-1 multi-cooker replaces a pressure cooker, slow cooker, rice cooker, steamer, and more. It is a true time-saver for busy households.</p><h3>2. KitchenAid Artisan Stand Mixer</h3><p>A classic that every baker dreams of. From mixing cookie dough to whipping cream, this mixer handles it all with ease and style.</p><h3>3. Air Fryer</h3><p>Enjoy crispy, golden food with up to 75% less oil. Perfect for french fries, chicken wings, vegetables, and even baked goods.</p><h3>4. High-Speed Blender</h3><p>From smoothies to soups to nut butters, a quality blender expands your cooking possibilities. Look for one with at least 1000 watts of power.</p><h3>5. Digital Kitchen Scale</h3><p>Precision matters in cooking and baking. A digital scale ensures accurate measurements for consistent results every time.</p>',
                'is_featured' => false,
            ],
            [
                'title' => 'How to Start Selling on Our Marketplace: A Vendor Guide',
                'category_slug' => 'vendor-stories',
                'tag_slugs' => ['guide', 'how-to', 'featured'],
                'excerpt' => 'Ready to start your online selling journey? Follow our step-by-step guide to become a successful vendor on our marketplace.',
                'content' => '<h2>Becoming a Vendor</h2><p>Selling on our marketplace is a great way to reach millions of customers. Here is everything you need to know to get started.</p><h3>Step 1: Create Your Account</h3><p>Sign up for a customer account first, then apply to become a vendor from your dashboard. Fill in your business details, including company name, tax information, and bank details for payouts.</p><h3>Step 2: Set Up Your Store</h3><p>Customize your store profile with your logo, banner, description, and contact information. A well-branded store attracts more customers.</p><h3>Step 3: Add Products</h3><p>Upload high-quality product images, write detailed descriptions, set competitive prices, and manage your inventory. Use relevant categories and tags to improve discoverability.</p><h3>Step 4: Manage Orders</h3><p>When orders come in, process them promptly. Communicate with customers, update order statuses, and arrange shipping.</p><h3>Tips for Success</h3><ul><li>Respond to customer inquiries within 24 hours</li><li>Maintain accurate inventory levels</li><li>Offer competitive shipping rates</li><li>Encourage reviews from satisfied customers</li><li>Use social media to promote your store</li></ul>',
                'is_featured' => true,
            ],
            [
                'title' => 'Summer Sale: Best Deals on Electronics and Gadgets',
                'category_slug' => 'deals-offers',
                'tag_slugs' => ['sale', 'seasonal', 'featured'],
                'excerpt' => 'Our biggest summer sale is here! Save up to 50% on top electronics brands including Apple, Samsung, Sony, and more.',
                'content' => '<h2>Summer Sale is Live!</h2><p>Our annual summer sale has arrived with incredible discounts on thousands of products. This is the perfect time to upgrade your tech setup or snag that gadget you have been eyeing.</p><h3>Featured Deals</h3><ul><li><strong>Apple Products:</strong> Up to 25% off select MacBooks, iPads, and AirPods</li><li><strong>Samsung TVs:</strong> Save up to $500 on QLED and OLED models</li><li><strong>Sony Headphones:</strong> WH-1000XM5 at 20% off</li><li><strong>Smart Home:</strong> Up to 40% off smart speakers, lights, and security cameras</li></ul><h3>Sale Highlights</h3><p>Use code SUMMER20 for an additional 20% off on orders over $100. Free shipping on all orders above $50. Limited stock available — shop before they are gone!</p><p>Sale ends August 31st. Don\'t miss out on these incredible deals!</p>',
                'is_featured' => false,
            ],
            [
                'title' => 'The Ultimate Guide to Wireless Headphones in 2024',
                'category_slug' => 'technology',
                'tag_slugs' => ['guide', 'reviews', 'best-sellers', 'trending'],
                'excerpt' => 'From noise-canceling to workout earbuds, we review the best wireless headphones of 2024 across every category and budget.',
                'content' => '<h2>Best Wireless Headphones 2024</h2><p>Whether you need noise cancellation for work, waterproof earbuds for workouts, or premium sound for music production, we have tested the top wireless headphones to find the best ones for you.</p><h3>Best Overall: Sony WH-1000XM5</h3><p>Sony continues to lead the noise-canceling category with the WH-1000XM5. Exceptional sound quality, best-in-class ANC, and 30-hour battery life make these the complete package.</p><h3>Best for Apple Users: AirPods Pro 2</h3><p>Seamless integration with Apple devices, excellent ANC, and spatial audio make the AirPods Pro 2 the go-to choice for iPhone users.</p><h3>Best for Fitness: Bose QuietComfort Ultra Earbuds</h3><p>Secure fit, IPX4 water resistance, and immersive audio make these perfect for workouts and outdoor activities.</p><h3>Budget Pick: Nothing Ear (2)</h3><p>Transparent design, good sound quality, and active noise cancellation at an affordable price point.</p><h3>Buying Guide</h3><p>Consider battery life, comfort, sound quality, noise cancellation, and connectivity when choosing your headphones. Try them on if possible to ensure a good fit.</p>',
                'is_featured' => true,
            ],
        ];

        foreach ($posts as $postData) {
            $tagSlugs = $postData['tag_slugs'] ?? [];
            $categorySlug = $postData['category_slug'] ?? null;
            unset($postData['tag_slugs'], $postData['category_slug']);

            $postData['slug'] = Str::slug($postData['title']);
            $postData['author_id'] = $author->id;
            $postData['is_published'] = true;
            $postData['published_at'] = now()->subDays(rand(1, 60));

            $post = BlogPost::firstOrCreate(['slug' => $postData['slug']], $postData);

            if ($categorySlug && isset($categoryIds[$categorySlug])) {
                $post->categories()->syncWithoutDetaching([$categoryIds[$categorySlug]]);
            }

            $postTags = [];
            foreach ($tagSlugs as $slug) {
                if (isset($tagIds[$slug])) {
                    $postTags[] = $tagIds[$slug];
                }
            }
            if (!empty($postTags)) {
                $post->tags()->syncWithoutDetaching($postTags);
            }
        }
    }
}
