<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use App\Models\Brand;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::active()->visible()->inStock()->with(['images', 'vendor', 'categories', 'brand']);

        if ($request->filled('category_id')) {
            $query->byCategory($request->category_id);
        }
        if ($request->filled('brand_id')) {
            $query->where('brand_id', $request->brand_id);
        }
        if ($request->filled('vendor_id')) {
            $query->where('vendor_id', $request->vendor_id);
        }
        if ($request->filled('min_price')) {
            $query->priceRange($request->min_price, $request->max_price ?? PHP_FLOAT_MAX);
        }
        if ($request->filled('search')) {
            $query->search($request->search);
        }
        if ($request->filled('sort')) {
            $query = match ($request->sort) {
                'price_asc' => $query->orderBy('price', 'asc'),
                'price_desc' => $query->orderBy('price', 'desc'),
                'newest' => $query->latest(),
                'bestseller' => $query->bestseller(),
                'rating' => $query->orderBy('rating', 'desc'),
                default => $query->latest(),
            };
        } else {
            $query->latest();
        }

        $products = $query->paginate(config('marketplace.pagination.api_per_page'));

        return response()->json([
            'success' => true,
            'data' => $products,
        ]);
    }

    public function show($id)
    {
        $product = Product::active()->visible()->with([
            'images', 'vendor', 'categories', 'brand', 'tags',
            'attributes.values', 'variants',
            'reviews' => fn($q) => $q->approved()->with('user')->latest()->take(10),
        ])->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => $product,
        ]);
    }

    public function featured()
    {
        $products = Product::active()->visible()->featured()->inStock()
            ->with(['images', 'vendor'])->latest()->take(12)->get();

        return response()->json(['success' => true, 'data' => $products]);
    }

    public function bestSellers()
    {
        $products = Product::active()->visible()->inStock()
            ->bestseller()->with(['images'])->take(8)->get();

        return response()->json(['success' => true, 'data' => $products]);
    }

    public function newArrivals()
    {
        $products = Product::active()->visible()->inStock()
            ->newArrivals()->with(['images'])->take(8)->get();

        return response()->json(['success' => true, 'data' => $products]);
    }

    public function related($id)
    {
        $product = Product::findOrFail($id);
        $categoryId = $product->categories->first()?->id;

        $products = Product::active()->visible()->inStock()
            ->where('id', '!=', $id)
            ->when($categoryId, fn($q) => $q->byCategory($categoryId))
            ->with(['images'])
            ->take(6)->get();

        return response()->json(['success' => true, 'data' => $products]);
    }
}
