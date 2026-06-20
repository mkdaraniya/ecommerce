<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use App\Models\Brand;

class SearchController extends Controller
{
    public function index($keyword = null)
    {
        $keyword = $keyword ?? request('q');
        if (!$keyword) {
            return redirect()->route('home');
        }

        $query = Product::active()->visible()->inStock()->with(['images', 'vendor', 'categories'])
            ->search($keyword);

        if (request()->filled('category')) {
            $query->byCategory(request('category'));
        }

        if (request()->filled('brand')) {
            $query->whereIn('brand_id', (array) request('brand'));
        }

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

        $products = $query->paginate(config('marketplace.pagination.per_page'))
            ->appends(['q' => $keyword]);

        $categories = Category::active()->root()->with('children')->get();
        $brands = Brand::active()->get();

        return view('frontend.search.index', compact('products', 'keyword', 'categories', 'brands'));
    }
}
