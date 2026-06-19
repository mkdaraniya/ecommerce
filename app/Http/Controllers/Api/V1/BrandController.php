<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Brand;

class BrandController extends Controller
{
    public function index()
    {
        $brands = Brand::active()->withCount('products')->orderBy('name')->get();
        return response()->json(['success' => true, 'data' => $brands]);
    }

    public function show($id)
    {
        $brand = Brand::active()->withCount('products')->findOrFail($id);
        return response()->json(['success' => true, 'data' => $brand]);
    }
}
