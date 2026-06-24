<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Vendor;

class VendorController extends Controller
{
    public function index()
    {
        $vendors = Vendor::active()
            ->withCount(['products', 'reviews', 'orders'])
            ->latest()
            ->paginate(config('marketplace.pagination.per_page'));

        return view('frontend.vendor.index', compact('vendors'));
    }

    public function show($slug)
    {
        $vendor = Vendor::active()->where('slug', $slug)
            ->withCount(['products', 'reviews', 'orders'])
            ->firstOrFail();

        $products = $vendor->products()
            ->active()->visible()
            ->with(['images'])
            ->withAvg('reviews as reviews_avg_rating', 'rating')
            ->withCount('reviews')
            ->latest()
            ->paginate(config('marketplace.pagination.per_page'));

        return view('frontend.vendor.show', compact('vendor', 'products'));
    }
}
