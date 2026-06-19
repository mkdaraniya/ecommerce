<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Review;
use App\Events\ReviewSubmitted;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function index($productId)
    {
        $reviews = Review::approved()->where('product_id', $productId)
            ->with(['user'])
            ->latest()
            ->paginate(config('marketplace.pagination.api_per_page'));

        return response()->json(['success' => true, 'data' => $reviews]);
    }

    public function store(Request $request, $productId)
    {
        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'title' => 'nullable|string|max:255',
            'comment' => 'required|string|max:5000',
        ]);

        $existing = Review::where('user_id', auth()->id())
            ->where('product_id', $productId)
            ->first();

        if ($existing) {
            return response()->json(['success' => false, 'message' => 'You have already reviewed this product'], 422);
        }

        $product = \App\Models\Product::findOrFail($productId);

        $review = Review::create([
            'user_id' => auth()->id(),
            'product_id' => $productId,
            'vendor_id' => $product->vendor_id,
            'rating' => $request->rating,
            'title' => $request->title,
            'comment' => $request->comment,
            'is_approved' => config('marketplace.review.auto_approve', false),
        ]);

        $product->update([
            'rating' => $product->reviews()->approved()->avg('rating'),
            'rating_count' => $product->reviews()->approved()->count(),
        ]);

        event(new ReviewSubmitted($review));

        return response()->json([
            'success' => true,
            'message' => 'Review submitted successfully',
            'data' => $review,
        ], 201);
    }

    public function helpful(Request $request, $id)
    {
        $review = Review::findOrFail($id);

        $user = auth()->user();
        $pivotExists = $review->helpfulUsers()->where('user_id', $user->id)->exists();

        if ($pivotExists) {
            $review->helpfulUsers()->detach($user->id);
            $review->decrement('helpful_count');
            $message = 'Marked as not helpful';
        } else {
            $review->helpfulUsers()->attach($user->id);
            $review->increment('helpful_count');
            $message = 'Marked as helpful';
        }

        return response()->json(['success' => true, 'message' => $message]);
    }
}
