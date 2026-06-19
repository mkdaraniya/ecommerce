<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Category;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::active()->root()
            ->with(['children' => fn($q) => $q->active()->orderBy('sort_order')])
            ->orderBy('sort_order')
            ->get();

        return response()->json(['success' => true, 'data' => $categories]);
    }

    public function show($id)
    {
        $category = Category::active()->with(['children'])->findOrFail($id);
        return response()->json(['success' => true, 'data' => $category]);
    }

    public function products($id)
    {
        $category = Category::active()->findOrFail($id);

        $products = $category->products()
            ->active()->visible()->inStock()
            ->with(['images', 'vendor'])
            ->paginate(config('marketplace.pagination.api_per_page'));

        return response()->json(['success' => true, 'data' => $products]);
    }
}
