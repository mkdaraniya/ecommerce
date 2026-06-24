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

        $query = Product::active()->visible()->inStock()
            ->with(['images', 'vendor'])
            ->withAvg('reviews as reviews_avg_rating', 'rating')
            ->withCount('reviews')
            ->byCategory($category->id);

        if (request()->filled('attributes')) {
            foreach (request('attributes') as $attrSlug => $valueSlugs) {
                if (!empty($valueSlugs)) {
                    $query->whereHas('attributes.attribute', function ($q) use ($attrSlug, $valueSlugs) {
                        $q->where('slug', $attrSlug)->whereHas('values', function ($q) use ($valueSlugs) {
                            $q->whereHas('attributeValue', fn($q) => $q->whereIn('slug', (array) $valueSlugs));
                        });
                    });
                }
            }
        }

        if (request()->filled('min_price')) {
            $query->priceRange(request('min_price'), request('max_price', PHP_FLOAT_MAX));
        }

        if (request()->filled('rating')) {
            $query->having('reviews_avg_rating', '>=', (int) request('rating'));
        }

        if (request()->filled('sort')) {
            $sort = request('sort');
            $query = match ($sort) {
                'price_low' => $query->orderBy('price', 'asc'),
                'price_high' => $query->orderBy('price', 'desc'),
                'name_az' => $query->orderBy('name', 'asc'),
                'name_za' => $query->orderBy('name', 'desc'),
                'newest' => $query->latest(),
                'popular', 'bestseller' => $query->bestseller(),
                'rating' => $query->orderBy('reviews_avg_rating', 'desc'),
                default => $query->latest(),
            };
        } else {
            $query->latest();
        }

        $products = $query->paginate(config('marketplace.pagination.per_page'));

        return view('frontend.category.show', compact('category', 'products'));
    }
}
