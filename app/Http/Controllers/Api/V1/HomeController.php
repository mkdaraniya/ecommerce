<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use App\Models\Banner;
use App\Models\Slider;
use App\Models\Vendor;

class HomeController extends Controller
{
    public function data()
    {
        $featuredProducts = Product::active()->visible()->featured()->inStock()
            ->with(['images', 'vendor'])->latest()->take(12)->get();

        $categories = Category::active()->root()
            ->with(['children' => fn($q) => $q->active()->orderBy('sort_order')])
            ->orderBy('sort_order')->take(8)->get();

        $sliders = Slider::active()->orderBy('sort_order')->get();
        $banners = Banner::active()->orderBy('sort_order')->get();

        $newArrivals = Product::active()->visible()->inStock()
            ->with(['images'])->latest()->take(8)->get();

        $bestSellers = Product::active()->visible()->inStock()
            ->bestseller()->with(['images'])->take(8)->get();

        $topVendors = Vendor::active()->verified()->featured()
            ->withCount('products')
            ->withAvg('reviews as rating', 'rating')
            ->orderBy('rating', 'desc')
            ->take(6)
            ->get();

        return response()->json([
            'success' => true,
            'data' => compact('featuredProducts', 'categories', 'sliders', 'banners', 'newArrivals', 'bestSellers', 'topVendors'),
        ]);
    }
}
