<?php

namespace App\Services\Review;

use App\Models\Review;
use App\Models\Product;
use App\Models\Vendor;
use App\Services\Product\ProductService;
use Illuminate\Support\Facades\DB;

class ReviewService
{
    public function __construct(
        protected ProductService $productService
    ) {}

    public function create(array $data): Review
    {
        return DB::transaction(function () use ($data) {
            $review = Review::create([
                'user_id' => auth()->id(),
                'product_id' => $data['product_id'],
                'rating' => $data['rating'],
                'title' => $data['title'] ?? null,
                'body' => $data['body'] ?? null,
                'images' => $data['images'] ?? null,
                'status' => config('marketplace.auto_approve_reviews', false) ? 'approved' : 'pending',
            ]);

            if ($review->status === 'approved') {
                $this->updateProductRating($review->product);
            }

            return $review;
        });
    }

    public function approve(Review $review): Review
    {
        DB::transaction(function () use ($review) {
            $review->update(['status' => 'approved']);
            $this->updateProductRating($review->product);
        });

        return $review;
    }

    public function reject(Review $review, string $reason): Review
    {
        $review->update([
            'status' => 'rejected',
        ]);
        return $review;
    }

    public function getProductReviews(Product $product, array $filters = []): \Illuminate\Pagination\LengthAwarePaginator
    {
        $query = $product->reviews()->where('status', 'approved')->with('user');

        if (!empty($filters['rating'])) {
            $query->where('rating', $filters['rating']);
        }

        if (!empty($filters['sort'])) {
            $query->orderBy('created_at', $filters['sort'] === 'oldest' ? 'asc' : 'desc');
        } else {
            $query->latest();
        }

        $perPage = $filters['per_page'] ?? 10;
        return $query->paginate($perPage);
    }

    public function getVendorReviews(Vendor $vendor): \Illuminate\Pagination\LengthAwarePaginator
    {
        return Review::whereHas('product', function ($q) use ($vendor) {
            $q->where('vendor_id', $vendor->id);
        })
        ->where('status', 'approved')
        ->with('user', 'product')
        ->latest()
        ->paginate(20);
    }

    public function getRatingSummary(Product $product): array
    {
        $reviews = $product->reviews()->where('status', 'approved')->get();

        $distribution = [1 => 0, 2 => 0, 3 => 0, 4 => 0, 5 => 0];
        foreach ($reviews->groupBy('rating') as $rating => $group) {
            $distribution[(int) $rating] = $group->count();
        }

        return [
            'average' => round($reviews->avg('rating'), 1),
            'total' => $reviews->count(),
            'distribution' => $distribution,
            'percentage' => array_map(function ($count) use ($reviews) {
                return $reviews->count() > 0 ? round(($count / $reviews->count()) * 100, 1) : 0;
            }, $distribution),
        ];
    }

    public function getPendingReviews(): \Illuminate\Pagination\LengthAwarePaginator
    {
        return Review::where('status', 'pending')
            ->with('user', 'product')
            ->latest()
            ->paginate(20);
    }

    protected function updateProductRating($product): void
    {
        $this->productService->updateRating($product);
    }

    public function deleteReview(Review $review): void
    {
        $product = $review->product;
        $review->delete();
        $this->updateProductRating($product);
    }

    public function markHelpful(Review $review): void
    {
        $review->increment('likes_count');
    }
}
