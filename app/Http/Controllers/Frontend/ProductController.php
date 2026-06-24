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

        if (request()->filled('categories')) {
            $slugs = (array) request('categories');
            $query->whereHas('categories', fn($q) => $q->whereIn('slug', $slugs));
        }

        if (request()->filled('brands')) {
            $query->whereIn('brand_id', Brand::whereIn('slug', (array) request('brands'))->pluck('id'));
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

        if (request()->filled('search')) {
            $query->search(request('search'));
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
        $brands = Brand::active()->get();

        return view('frontend.product.index', compact('products', 'categories', 'brands'));
    }

    public function show($slug)
    {
        $product = Product::active()->visible()->where('slug', $slug)
            ->with(['images', 'vendor', 'categories', 'tags', 'attributes.attribute', 'attributes.values.attributeValue', 'variants.attributes.attribute', 'variants.attributes.attributeValue', 'bundle.items.product', 'reviews' => function ($q) {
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
