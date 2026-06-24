<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\Review;
use App\Models\User;
use App\Models\Vendor;
use Illuminate\Database\Seeder;

class ReviewSeeder extends Seeder
{
    public function run(): void
    {
        $customer = User::where('email', 'customer@example.com')->first();
        if (!$customer) {
            return;
        }

        $products = Product::where('status', 'active')->take(12)->get();
        $vendors = Vendor::pluck('id', 'store_name');

        $reviews = [
            // Product 0 (iPhone 15 Pro Max)
            [
                'product_index' => 0,
                'rating' => 5,
                'title' => 'Absolutely amazing product!',
                'comment' => 'I have been using this for a week now and I am thoroughly impressed. The quality exceeds my expectations and the delivery was incredibly fast. Highly recommended to anyone looking for top-notch quality.',
                'is_verified_purchase' => true,
                'is_approved' => true,
                'vendor_reply' => 'Thank you for your wonderful review! We are thrilled you love the product. Our team works hard to ensure the best quality and service.',
                'replied_at' => null,
            ],
            [
                'product_index' => 0,
                'rating' => 4,
                'title' => 'Great value for the price',
                'comment' => 'Really good product considering the price point. A few minor things could be improved but overall very satisfied with my purchase. The build quality is solid and it works as advertised.',
                'is_verified_purchase' => true,
                'is_approved' => true,
                'vendor_reply' => 'We appreciate your feedback! We are constantly working on improvements and your input helps us greatly.',
                'replied_at' => null,
            ],
            [
                'product_index' => 0,
                'rating' => 2,
                'title' => 'Decent but overpriced',
                'comment' => 'The product works fine but I feel it is overpriced for what it offers. There are better alternatives available at a lower price point.',
                'is_verified_purchase' => true,
                'is_approved' => true,
                'vendor_reply' => 'We are sorry to hear that. Please reach out to our support team and we would be happy to help address your concerns.',
                'replied_at' => null,
            ],
            // Product 1 (Samsung Galaxy S24 Ultra)
            [
                'product_index' => 1,
                'rating' => 5,
                'title' => 'Best purchase this year',
                'comment' => 'I did extensive research before buying and this product exceeded all my expectations. The features are incredible and the performance is outstanding. Worth every penny!',
                'is_verified_purchase' => true,
                'is_approved' => true,
            ],
            [
                'product_index' => 1,
                'rating' => 3,
                'title' => 'Decent but room for improvement',
                'comment' => 'It is a good product overall but there are some areas that could be improved. The delivery took longer than expected. However, the product itself works fine and meets basic needs.',
                'is_verified_purchase' => true,
                'is_approved' => false,
            ],
            // Product 2 (MacBook Pro)
            [
                'product_index' => 2,
                'rating' => 5,
                'title' => 'Premium quality as expected',
                'comment' => 'This is my third product from this brand and they never disappoint. Premium build quality, excellent performance, and great customer service. Will definitely buy again.',
                'is_verified_purchase' => true,
                'is_approved' => true,
                'vendor_reply' => 'We are honored to have you as a returning customer! Thank you for your loyalty and kind words.',
                'replied_at' => null,
            ],
            [
                'product_index' => 2,
                'rating' => 4,
                'title' => 'Solid performer',
                'comment' => 'Does exactly what it promises. The setup was straightforward and it has been running smoothly since day one. The only reason I am not giving 5 stars is the price is a bit high.',
                'is_verified_purchase' => true,
                'is_approved' => true,
            ],
            // Product 3 (Nike Air Max) — FashionHub vendor, no reply
            [
                'product_index' => 3,
                'rating' => 5,
                'title' => 'Exceeded my expectations',
                'comment' => 'I was hesitant at first but this product proved me wrong. The quality is outstanding and the customer support team was very helpful when I had a question. Five stars!',
                'is_verified_purchase' => true,
                'is_approved' => true,
            ],
            [
                'product_index' => 3,
                'rating' => 2,
                'title' => 'Not what I expected',
                'comment' => 'Unfortunately this product did not meet my expectations. The quality is okay but there are some design flaws that make it less useful than I hoped. Might work for others but not for me.',
                'is_verified_purchase' => true,
                'is_approved' => false,
            ],
            // Product 4 (KitchenAid Mixer)
            [
                'product_index' => 4,
                'rating' => 4,
                'title' => 'Good quality, fast shipping',
                'comment' => 'The product arrived earlier than expected and was well-packaged. Quality is good for the price. I would recommend this to friends and family looking for a budget-friendly option.',
                'is_verified_purchase' => true,
                'is_approved' => true,
            ],
            [
                'product_index' => 4,
                'rating' => 5,
                'title' => 'Perfect gift idea',
                'comment' => 'Bought this as a gift and the recipient loved it! The packaging was beautiful and the product quality is excellent. Will definitely be buying more from this brand.',
                'is_verified_purchase' => false,
                'is_approved' => true,
                'vendor_reply' => 'What a wonderful choice for a gift! We are so glad the recipient loved it. Thank you for choosing us!',
                'replied_at' => null,
            ],
            // Product 5 (Sony WH-1000XM5)
            [
                'product_index' => 5,
                'rating' => 5,
                'title' => 'Best noise canceling headphones ever',
                'comment' => 'These headphones are incredible. The noise cancellation is top-notch and the sound quality is superb. Battery life is amazing too. Worth every cent!',
                'is_verified_purchase' => true,
                'is_approved' => true,
                'vendor_reply' => 'We are so glad you are enjoying the WH-1000XM5! They truly are industry leaders in noise cancellation.',
                'replied_at' => null,
            ],
            [
                'product_index' => 5,
                'rating' => 4,
                'title' => 'Great headphones, a bit pricey',
                'comment' => 'Sound quality is excellent and the noise cancellation works like a charm. The only downside is the price, but you get what you pay for.',
                'is_verified_purchase' => true,
                'is_approved' => true,
            ],
            // Product 6 (Samsung TV)
            [
                'product_index' => 6,
                'rating' => 5,
                'title' => 'Stunning picture quality',
                'comment' => 'The OLED display is absolutely gorgeous. Movies look incredible and gaming is a dream with the low input lag. Highly recommend!',
                'is_verified_purchase' => true,
                'is_approved' => true,
                'vendor_reply' => 'Thank you! The OLED technology really does make a difference. Happy viewing!',
                'replied_at' => null,
            ],
            // Product 7 (Levi\'s 501)
            [
                'product_index' => 7,
                'rating' => 5,
                'title' => 'Classic fit, perfect quality',
                'comment' => 'You can never go wrong with Levi\'s 501. The fit is perfect and the denim quality is excellent as always. True to size.',
                'is_verified_purchase' => true,
                'is_approved' => true,
            ],
            // Product 8 (Bose QuietComfort Ultra Earbuds)
            [
                'product_index' => 8,
                'rating' => 4,
                'title' => 'Great earbuds with amazing sound',
                'comment' => 'The immersive audio feature is fantastic. Noise cancellation is almost as good as the over-ear version. Battery could be better though.',
                'is_verified_purchase' => true,
                'is_approved' => true,
                'vendor_reply' => 'Thanks for the review! We are glad you are enjoying the immersive audio experience.',
                'replied_at' => null,
            ],
            // Product 9 (Dell XPS 15)
            [
                'product_index' => 9,
                'rating' => 4,
                'title' => 'Powerful laptop for creators',
                'comment' => 'The OLED display is stunning and the performance is fantastic for video editing. Gets a bit warm under load but overall an excellent machine.',
                'is_verified_purchase' => true,
                'is_approved' => true,
            ],
            // Product 10 (Under Armour Shirt)
            [
                'product_index' => 10,
                'rating' => 5,
                'title' => 'Perfect for workouts',
                'comment' => 'The compression fit is great and the fabric really does keep you cool during intense workouts. Highly recommend for gym enthusiasts.',
                'is_verified_purchase' => true,
                'is_approved' => true,
            ],
            [
                'product_index' => 10,
                'rating' => 3,
                'title' => 'Sizing runs small',
                'comment' => 'Quality is good but the sizing runs smaller than expected. I would recommend ordering one size up.',
                'is_verified_purchase' => true,
                'is_approved' => true,
            ],
            // Product 11 (Adidas Ultraboost)
            [
                'product_index' => 11,
                'rating' => 5,
                'title' => 'Most comfortable shoes ever',
                'comment' => 'These are by far the most comfortable running shoes I have ever worn. Light, responsive, and stylish. Worth every penny!',
                'is_verified_purchase' => true,
                'is_approved' => true,
                'vendor_reply' => 'We are thrilled you love the Ultraboost Light! They really are a game-changer for runners.',
                'replied_at' => null,
            ],
        ];

        foreach ($reviews as $review) {
            if (isset($products[$review['product_index']])) {
                $product = $products[$review['product_index']];
                $vendorReply = $review['vendor_reply'] ?? null;
                $repliedAt = $review['replied_at'] ?? null;

                Review::firstOrCreate(
                    [
                        'user_id' => $customer->id,
                        'product_id' => $product->id,
                        'title' => $review['title'],
                    ],
                    [
                        'rating' => $review['rating'],
                        'comment' => $review['comment'],
                        'vendor_id' => $product->vendor_id,
                        'is_verified_purchase' => $review['is_verified_purchase'],
                        'is_approved' => $review['is_approved'],
                        'helpful_count' => rand(0, 25),
                        'not_helpful_count' => rand(0, 5),
                        'vendor_reply' => $vendorReply,
                        'replied_at' => $vendorReply ? now() : null,
                    ]
                );
            }
        }
    }
}
