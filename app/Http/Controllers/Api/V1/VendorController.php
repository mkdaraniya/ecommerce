<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Vendor;

class VendorController extends Controller
{
    public function index()
    {
        $vendors = Vendor::active()->verified()
            ->withCount(['products', 'orders'])
            ->withAvg('reviews as rating', 'rating')
            ->orderBy('rating', 'desc')
            ->paginate(config('marketplace.pagination.api_per_page'));

        return response()->json(['success' => true, 'data' => $vendors]);
    }

    public function show($id)
    {
        $vendor = Vendor::active()->verified()
            ->withCount(['products', 'orders'])
            ->findOrFail($id);

        return response()->json(['success' => true, 'data' => $vendor]);
    }

    public function products($id)
    {
        $vendor = Vendor::active()->verified()->findOrFail($id);

        $products = $vendor->products()
            ->active()->visible()->inStock()
            ->with(['images', 'brand'])
            ->latest()
            ->paginate(config('marketplace.pagination.api_per_page'));

        return response()->json(['success' => true, 'data' => $products]);
    }
}
