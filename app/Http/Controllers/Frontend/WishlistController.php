<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Wishlist;
use App\Models\Product;
use Illuminate\Http\Request;

class WishlistController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $wishlists = auth()->user()->wishlistItems()->with('product.images')->latest()->get();
        return view('frontend.pages.wishlist', compact('wishlists'));
    }

    public function toggle($productId)
    {
        $product = Product::active()->visible()->findOrFail($productId);
        $existing = auth()->user()->wishlistItems()->where('product_id', $productId)->first();

        if ($existing) {
            $existing->delete();
            $message = 'Removed from wishlist';
        } else {
            Wishlist::create([
                'user_id' => auth()->id(),
                'product_id' => $productId,
            ]);
            $message = 'Added to wishlist';
        }

        if (request()->ajax()) {
            return response()->json(['success' => true, 'message' => $message, 'in_wishlist' => !$existing]);
        }

        return back()->with('success', $message);
    }
}
