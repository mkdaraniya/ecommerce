<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Vendor;

class VendorController extends Controller
{
    public function show($slug)
    {
        $vendor = Vendor::active()->verified()->where('slug', $slug)
            ->withCount(['products', 'orders'])
            ->firstOrFail();

        $products = $vendor->products()
            ->active()->visible()->inStock()
            ->with(['images'])
            ->latest()
            ->paginate(config('marketplace.pagination.per_page'));

        return view('frontend.pages.vendor-store', compact('vendor', 'products'));
    }
}
