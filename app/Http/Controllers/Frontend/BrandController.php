<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\Product;
use App\Models\Category;

class BrandController extends Controller
{
    public function index()
    {
        $brands = Brand::active()->withCount('products')->orderBy('name')->paginate(24);

        return view('frontend.brand.index', compact('brands'));
    }

    public function show($slug)
    {
        $brand = Brand::active()->where('slug', $slug)->firstOrFail();

        $query = Product::active()->visible()->inStock()
            ->where('brand_id', $brand->id)
            ->with(['images', 'vendor', 'categories'])
            ->withAvg('reviews as reviews_avg_rating', 'rating')
            ->withCount('reviews');

        if (request()->filled('categories')) {
            $slugs = (array) request('categories');
            $query->whereHas('categories', fn($q) => $q->whereIn('slug', $slugs));
        }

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
        $categories = Category::active()->root()->with('children')->get();

        return view('frontend.brand.show', compact('brand', 'products', 'categories'));
    }
}
