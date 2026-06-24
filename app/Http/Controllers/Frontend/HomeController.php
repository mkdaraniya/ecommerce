<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use App\Models\Banner;
use App\Models\Slider;
use App\Models\Vendor;
use App\Models\BlogPost;
use App\Models\Brand;

class HomeController extends Controller
{
    public function index()
    {
        $sliders = Slider::active()->orderBy('sort_order')->get();
        $banners = Banner::active()->orderBy('sort_order')->get();

        $featuredCategories = Category::active()->where('is_featured', true)->root()->withCount('products')->orderBy('display_order')->take(8)->get();
        if ($featuredCategories->isEmpty()) {
            $featuredCategories = Category::active()->root()->withCount('products')->orderBy('display_order')->take(8)->get();
        }

        $bestSellers = Product::active()->visible()->inStock()->bestseller()->with(['images'])->withAvg('reviews as reviews_avg_rating', 'rating')->withCount('reviews')->take(8)->get();
        $newArrivals = Product::active()->visible()->inStock()->with(['images'])->withAvg('reviews as reviews_avg_rating', 'rating')->withCount('reviews')->latest()->take(8)->get();
        $featuredProducts = Product::active()->visible()->featured()->inStock()->with(['images', 'vendor'])->withAvg('reviews as reviews_avg_rating', 'rating')->withCount('reviews')->latest()->take(12)->get();

        $brands = Brand::active()->take(12)->get();

        $topVendors = Vendor::active()->verified()
            ->where('is_featured', true)
            ->withCount('products')
            ->withAvg('reviews as rating', 'rating')
            ->orderBy('rating', 'desc')
            ->take(6)
            ->get();

        $blogPosts = BlogPost::published()->featured()->with(['author', 'categories'])->take(3)->get();

        return view('frontend.home.index', compact(
            'sliders', 'banners',
            'featuredCategories', 'bestSellers', 'newArrivals', 'featuredProducts',
            'brands', 'topVendors', 'blogPosts'
        ));
    }
}
