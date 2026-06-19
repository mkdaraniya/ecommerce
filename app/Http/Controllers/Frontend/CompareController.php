<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\CompareList;
use App\Models\Product;
use Illuminate\Http\Request;

class CompareController extends Controller
{
    public function index()
    {
        $products = collect();
        if (auth()->check()) {
            $productIds = CompareList::where('user_id', auth()->id())->pluck('product_id');
            $products = Product::active()->visible()->whereIn('id', $productIds)
                ->with('images', 'attributes.values', 'reviews')
                ->get();
        }
        return view('frontend.compare.index', compact('products'));
    }

    public function add($productId)
    {
        $product = Product::active()->visible()->findOrFail($productId);

        if (auth()->check()) {
            $exists = CompareList::where('user_id', auth()->id())
                ->where('product_id', $productId)->exists();
            if (!$exists) {
                CompareList::create([
                    'user_id' => auth()->id(),
                    'product_id' => $productId,
                ]);
            }
        }

        return back()->with('success', 'Product added to compare list');
    }

    public function remove($productId)
    {
        if (auth()->check()) {
            CompareList::where('user_id', auth()->id())
                ->where('product_id', $productId)->delete();
        }

        return back()->with('success', 'Product removed from compare list');
    }
}
