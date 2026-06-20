<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::active()->root()->with(['children' => function ($q) {
            $q->active()->orderBy('sort_order');
        }])->orderBy('sort_order')->paginate(20);

        return view('frontend.product.index', compact('categories'));
    }

    public function show($slug)
    {
        $category = Category::active()->where('slug', $slug)->firstOrFail();
        $childIds = $category->children()->active()->pluck('id')->toArray();
        $allIds = array_merge([$category->id], $childIds);

        $query = Product::active()->visible()->inStock()->with(['images', 'vendor'])->byCategory($category->id);

        if (request()->filled('min_price')) {
            $query->priceRange(request('min_price'), request('max_price', PHP_FLOAT_MAX));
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

        return view('frontend.category.show', compact('category', 'products'));
    }
}
