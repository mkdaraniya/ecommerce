<?php

namespace App\Listeners;

use App\Events\ReviewSubmitted;
use App\Models\Notification;

class SendReviewNotification
{
    public function handle(ReviewSubmitted $event): void
    {
        $product = $event->review->product;
        $vendor = $product->vendor;

        if ($vendor && $vendor->user) {
            Notification::create([
                'user_id' => $vendor->user->id,
                'type' => 'new_review',
                'title' => 'New Review Received',
                'message' => "{$event->review->user->name} reviewed your product {$product->name} with {$event->review->rating} stars.",
                'data' => [
                    'review_id' => $event->review->id,
                    'product_id' => $product->id,
                    'rating' => $event->review->rating,
                ],
                'reference_type' => 'review',
                'reference_id' => $event->review->id,
            ]);
        }
    }
}
