<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use App\Models\Brand;

class ProductController extends Controller
{
    public function index()
    {
        $query = Product::active()->visible()->inStock()
            ->with(['images', 'vendor', 'categories'])
            ->withAvg('reviews as reviews_avg_rating', 'rating')
            ->withCount('reviews');

        if (request()->filled('category')) {
            $query->byCategory(request('category'));
        }

        if (request()->filled('brand')) {
            $query->whereIn('brand_id', (array) request('brand'));
        }

        if (request()->filled('min_price')) {
            $query->priceRange(request('min_price'), request('max_price', PHP_FLOAT_MAX));
        }

        if (request()->filled('search')) {
            $query->search(request('search'));
        }

        if (request()->filled('sort')) {
            $sort = request('sort');
            $query = match ($sort) {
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

        $products = $query->paginate(config('marketplace.pagination.per_page'));
        $categories = Category::active()->root()->with('children')->get();
        $brands = Brand::active()->get();

        return view('frontend.product.index', compact('products', 'categories', 'brands'));
    }

    public function show($slug)
    {
        $product = Product::active()->visible()->where('slug', $slug)
            ->with(['images', 'vendor', 'categories', 'tags', 'attributes.values', 'variants', 'reviews' => function ($q) {
                $q->approved()->with(['user', 'media'])->latest();
            }])
            ->firstOrFail();

        $relatedProducts = Product::active()->visible()->inStock()
            ->where('id', '!=', $product->id)
            ->byCategory($product->categories->first()?->id)
            ->with(['images'])
            ->take(6)->get();

        return view('frontend.product.show', compact('product', 'relatedProducts'));
    }

    public function getQuickView($id)
    {
        $product = Product::active()->visible()->with(['images', 'variants', 'vendor'])->findOrFail($id);
        return response()->json([
            'success' => true,
            'product' => $product,
            'html' => view('frontend.partials.quick-view', compact('product'))->render(),
        ]);
    }
}
