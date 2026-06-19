<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\Review;
use App\Models\User;
use Illuminate\Database\Seeder;

class ReviewSeeder extends Seeder
{
    public function run(): void
    {
        $customer = User::where('email', 'customer@example.com')->first();
        if (!$customer) {
            return;
        }

        $products = Product::take(5)->get();

        $reviews = [
            [
                'product_index' => 0,
                'rating' => 5,
                'title' => 'Absolutely amazing product!',
                'comment' => 'I have been using this for a week now and I am thoroughly impressed. The quality exceeds my expectations and the delivery was incredibly fast. Highly recommended to anyone looking for top-notch quality.',
                'is_verified_purchase' => true,
                'is_approved' => true,
            ],
            [
                'product_index' => 0,
                'rating' => 4,
                'title' => 'Great value for the price',
                'comment' => 'Really good product considering the price point. A few minor things could be improved but overall very satisfied with my purchase. The build quality is solid and it works as advertised.',
                'is_verified_purchase' => true,
                'is_approved' => true,
            ],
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
            [
                'product_index' => 2,
                'rating' => 5,
                'title' => 'Premium quality as expected',
                'comment' => 'This is my third product from this brand and they never disappoint. Premium build quality, excellent performance, and great customer service. Will definitely buy again.',
                'is_verified_purchase' => true,
                'is_approved' => true,
            ],
            [
                'product_index' => 2,
                'rating' => 4,
                'title' => 'Solid performer',
                'comment' => 'Does exactly what it promises. The setup was straightforward and it has been running smoothly since day one. The only reason I am not giving 5 stars is the price is a bit high.',
                'is_verified_purchase' => true,
                'is_approved' => true,
            ],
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
            ],
        ];

        foreach ($reviews as $review) {
            if (isset($products[$review['product_index']])) {
                Review::firstOrCreate(
                    [
                        'user_id' => $customer->id,
                        'product_id' => $products[$review['product_index']]->id,
                        'title' => $review['title'],
                    ],
                    [
                        'rating' => $review['rating'],
                        'comment' => $review['comment'],
                        'is_verified_purchase' => $review['is_verified_purchase'],
                        'is_approved' => $review['is_approved'],
                        'helpful_count' => rand(0, 25),
                        'not_helpful_count' => rand(0, 5),
                    ]
                );
            }
        }
    }
}
