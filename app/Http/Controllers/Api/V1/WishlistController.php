<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Wishlist;
use App\Models\Product;
use Illuminate\Http\Request;

class WishlistController extends Controller
{
    public function index()
    {
        $wishlists = auth()->user()->wishlistItems()->with('product.images')->latest()->get();
        return response()->json(['success' => true, 'data' => $wishlists]);
    }

    public function toggle($productId)
    {
        $product = Product::active()->visible()->findOrFail($productId);
        $existing = auth()->user()->wishlistItems()->where('product_id', $productId)->first();

        if ($existing) {
            $existing->delete();
            $message = 'Removed from wishlist';
        } else {
            Wishlist::create(['user_id' => auth()->id(), 'product_id' => $productId]);
            $message = 'Added to wishlist';
        }

        return response()->json(['success' => true, 'message' => $message]);
    }
}
