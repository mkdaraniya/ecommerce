<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use App\Models\Banner;
use App\Models\Slider;
use App\Models\Vendor;
use App\Models\BlogPost;

class HomeController extends Controller
{
    public function index()
    {
        $featuredProducts = Product::active()->visible()->featured()->inStock()->with(['images', 'vendor'])->latest()->take(12)->get();
        $categories = Category::active()->root()->with(['children'])->orderBy('created_at')->take(8)->get();
        $sliders = Slider::active()->orderBy('sort_order')->get();
        $banners = Banner::active()->orderBy('sort_order')->get();
        $newArrivals = Product::active()->visible()->inStock()->with(['images'])->latest()->take(8)->get();
        $bestSellers = Product::active()->visible()->inStock()->bestseller()->with(['images'])->take(8)->get();
        $topVendors = Vendor::active()->verified()
            ->where('is_featured', true)
            ->withCount('products')
            ->withAvg('reviews as rating', 'rating')
            ->orderBy('rating', 'desc')
            ->take(6)
            ->get();
        $blogPosts = BlogPost::published()->featured()->with(['author', 'categories'])->take(3)->get();

        return view('frontend.home.index', compact(
            'featuredProducts', 'categories', 'sliders', 'banners',
            'newArrivals', 'bestSellers', 'topVendors', 'blogPosts'
        ));
    }
}
