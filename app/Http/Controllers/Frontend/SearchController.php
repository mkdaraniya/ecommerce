<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use App\Models\Brand;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    public function suggestions(Request $request)
    {
        $keyword = $request->get('q', '');

        if (strlen($keyword) < 2) {
            return response()->json(['products' => [], 'categories' => []]);
        }

        $products = Product::active()->visible()->inStock()
            ->with('images')
            ->where(function ($q) use ($keyword) {
                $q->where('name', 'like', "%{$keyword}%")
                  ->orWhere('sku', 'like', "%{$keyword}%");
            })
            ->take(5)
            ->get()
            ->map(function ($p) {
                return [
                    'name' => $p->name,
                    'slug' => $p->slug,
                    'price' => $p->price,
                    'image' => $p->default_image ?: imageUrl(null, 'product'),
                    'url' => route('products.show', $p->slug),
                ];
            });

        $categories = Category::active()
            ->where('name', 'like', "%{$keyword}%")
            ->take(5)
            ->get()
            ->map(function ($c) {
                return [
                    'name' => $c->name,
                    'slug' => $c->slug,
                    'url' => route('category.show', $c->slug),
                ];
            });

        return response()->json(compact('products', 'categories'));
    }

    public function index($keyword = null)
    {
        $keyword = $keyword ?? request('q');
        if (!$keyword) {
            return redirect()->route('home');
        }

        $query = Product::active()->visible()->inStock()
            ->with(['images', 'vendor', 'categories'])
            ->withAvg('reviews as reviews_avg_rating', 'rating')
            ->withCount('reviews')
            ->search($keyword);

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

        $products = $query->paginate(config('marketplace.pagination.per_page'))
            ->appends(['q' => $keyword]);

        $categories = Category::active()->root()->with('children')->get();
        $brands = Brand::active()->get();

        return view('frontend.search.index', compact('products', 'keyword', 'categories', 'brands'));
    }
}
