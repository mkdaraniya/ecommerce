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
        $wishlistItems = auth()->user()->wishlist()->with('product.images')->latest()->get();
        return view('frontend.wishlist.index', compact('wishlistItems'));
    }

    public function toggle($productId)
    {
        $product = Product::active()->visible()->findOrFail($productId);
        $existing = auth()->user()->wishlist()->where('product_id', $productId)->first();

        if ($existing) {
            auth()->user()->wishlist()->where('product_id', $productId)->delete();
            $status = 'removed';
            $message = 'Removed from wishlist';
        } else {
            Wishlist::create([
                'user_id' => auth()->id(),
                'product_id' => $productId,
            ]);
            $status = 'added';
            $message = 'Added to wishlist';
        }

        if (request()->ajax()) {
            return response()->json([
                'success' => true,
                'status' => $status,
                'message' => $message,
                'wishlist_count' => auth()->user()->wishlist()->count(),
            ]);
        }

        return back()->with('success', $message);
    }
}
