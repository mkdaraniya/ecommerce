<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    public function index(Request $request)
    {
        $request->validate(['q' => 'required|string|min:2']);

        $query = Product::active()->visible()->inStock()
            ->with(['images', 'vendor', 'categories', 'brand'])
            ->search($request->q);

        if ($request->filled('category_id')) {
            $query->byCategory($request->category_id);
        }
        if ($request->filled('brand_id')) {
            $query->where('brand_id', $request->brand_id);
        }
        if ($request->filled('min_price')) {
            $query->priceRange($request->min_price, $request->max_price ?? PHP_FLOAT_MAX);
        }

        $products = $query->paginate(config('marketplace.pagination.api_per_page'));

        return response()->json([
            'success' => true,
            'data' => $products,
        ]);
    }
}
