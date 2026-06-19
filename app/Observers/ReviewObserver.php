<?php

namespace App\Observers;

use App\Models\Review;
use App\Models\OrderItem;

class ReviewObserver
{
    public function creating(Review $review): void
    {
        if (config('marketplace.review.require_purchase')) {
            $hasPurchased = OrderItem::where('product_id', $review->product_id)
                ->whereHas('order', function ($q) use ($review) {
                    $q->where('user_id', $review->user_id)
                        ->whereIn('status', ['delivered', 'completed']);
                })->exists();

            $review->is_verified_purchase = $hasPurchased;
        }

        if (config('marketplace.review.auto_approve')) {
            $review->is_approved = true;
        }
    }
}
