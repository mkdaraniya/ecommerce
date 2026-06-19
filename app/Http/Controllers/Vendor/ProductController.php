<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use App\Models\Brand;
use App\Models\Attribute;
use App\Events\ProductCreated;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        $products = auth()->user()->vendor->products()
            ->with(['categories', 'brand', 'images'])
            ->latest()
            ->paginate(config('marketplace.pagination.admin_per_page'));

        return view('vendor.products.index', compact('products'));
    }

    public function create()
    {
        $categories = Category::active()->get();
        $brands = Brand::active()->get();
        $attributes = Attribute::active()->with('values')->get();
        return view('vendor.products.create', compact('categories', 'brands', 'attributes'));
    }

    public function store(Request $request)
    {
        $vendor = auth()->user()->vendor;

        $request->validate([
            'brand_id' => 'nullable|exists:brands,id',
            'name' => 'required|string|max:255',
            'short_description' => 'nullable|string',
            'description' => 'nullable|string',
            'sku' => 'required|string|max:100|unique:products',
            'price' => 'required|numeric|min:0',
            'compare_price' => 'nullable|numeric|min:0',
            'stock_quantity' => 'required|integer|min:0',
            'type' => 'required|in:simple,variable,bundle,virtual,downloadable',
            'categories' => 'nullable|array',
            'categories.*' => 'exists:categories,id',
            'images' => 'nullable|array',
            'images.*' => 'image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'is_visible' => 'boolean',
            'track_inventory' => 'boolean',
        ]);

        $data = $request->except(['categories', 'images']);
        $data['vendor_id'] = $vendor->id;
        $data['status'] = false;
        $data['is_visible'] = $request->boolean('is_visible', false);

        $product = Product::create($data);

        if ($request->filled('categories')) {
            $product->categories()->sync($request->categories);
        }

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $index => $image) {
                $path = $image->store('products', 'public');
                $product->images()->create([
                    'image' => $path,
                    'sort_order' => $index,
                    'is_default' => $index === 0,
                ]);
            }
        }

        event(new ProductCreated($product));

        return redirect()->route('vendor.products.index')->with('success', 'Product created successfully');
    }

    public function edit($id)
    {
        $product = auth()->user()->vendor->products()
            ->with(['categories', 'images', 'variants', 'attributes.values'])
            ->findOrFail($id);

        $categories = Category::active()->get();
        $brands = Brand::active()->get();
        $attributes = Attribute::active()->with('values')->get();

        return view('vendor.products.edit', compact('product', 'categories', 'brands', 'attributes'));
    }

    public function update(Request $request, $id)
    {
        $product = auth()->user()->vendor->products()->findOrFail($id);

        $request->validate([
            'brand_id' => 'nullable|exists:brands,id',
            'name' => 'required|string|max:255',
            'short_description' => 'nullable|string',
            'description' => 'nullable|string',
            'sku' => 'required|string|max:100|unique:products,sku,' . $id,
            'price' => 'required|numeric|min:0',
            'compare_price' => 'nullable|numeric|min:0',
            'stock_quantity' => 'required|integer|min:0',
            'type' => 'required|in:simple,variable,bundle,virtual,downloadable',
            'categories' => 'nullable|array',
            'categories.*' => 'exists:categories,id',
            'images' => 'nullable|array',
            'images.*' => 'image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'is_visible' => 'boolean',
            'track_inventory' => 'boolean',
        ]);

        $product->update($request->except(['categories', 'images']));

        if ($request->has('categories')) {
            $product->categories()->sync($request->categories);
        }

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $index => $image) {
                $path = $image->store('products', 'public');
                $product->images()->create([
                    'image' => $path,
                    'sort_order' => $product->images()->count() + $index,
                ]);
            }
        }

        return redirect()->route('vendor.products.index')->with('success', 'Product updated successfully');
    }

    public function destroy($id)
    {
        $product = auth()->user()->vendor->products()->findOrFail($id);
        $product->delete();
        return redirect()->route('vendor.products.index')->with('success', 'Product deleted successfully');
    }
}
