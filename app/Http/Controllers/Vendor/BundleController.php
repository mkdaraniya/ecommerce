<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Models\Bundle;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class BundleController extends Controller
{
    public function index()
    {
        $bundles = Bundle::whereHas('product', fn($q) => $q->where('vendor_id', auth()->user()->vendor->id))
            ->with(['product', 'items'])
            ->latest()
            ->paginate(config('marketplace.pagination.admin_per_page'));

        return view('vendor.bundles.index', compact('bundles'));
    }

    public function create()
    {
        $products = auth()->user()->vendor->products()->active()->get();
        return view('vendor.bundles.form', compact('products'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'discount_type' => 'required|in:percentage,fixed',
            'discount_value' => 'required|numeric|min:0',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after:start_date',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1',
        ]);

        $item = $request->items[0];
        $bundle = Bundle::create([
            'product_id' => $item['product_id'],
            'name' => $request->name,
            'slug' => generateUniqueSlug(Bundle::class, $request->name),
            'description' => $request->description,
            'discount_type' => $request->discount_type,
            'discount_value' => $request->discount_value,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'status' => $request->status ?? 'active',
        ]);

        foreach ($request->items as $item) {
            $bundle->items()->create([
                'product_id' => $item['product_id'],
                'quantity' => $item['quantity'] ?? 1,
            ]);
        }

        return redirect()->route('vendor.bundles.index')->with('success', 'Bundle created successfully');
    }

    public function edit($id)
    {
        $bundle = Bundle::with('items')->findOrFail($id);
        $products = auth()->user()->vendor->products()->active()->get();
        return view('vendor.bundles.form', compact('bundle', 'products'));
    }

    public function update(Request $request, $id)
    {
        $bundle = Bundle::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'discount_type' => 'required|in:percentage,fixed',
            'discount_value' => 'required|numeric|min:0',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after:start_date',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1',
        ]);

        $item = $request->items[0];
        $bundle->update([
            'product_id' => $item['product_id'],
            'name' => $request->name,
            'slug' => generateUniqueSlug(Bundle::class, $request->name, $id),
            'description' => $request->description,
            'discount_type' => $request->discount_type,
            'discount_value' => $request->discount_value,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'status' => $request->status ?? 'active',
        ]);

        $bundle->items()->delete();
        foreach ($request->items as $item) {
            $bundle->items()->create([
                'product_id' => $item['product_id'],
                'quantity' => $item['quantity'] ?? 1,
            ]);
        }

        return redirect()->route('vendor.bundles.index')->with('success', 'Bundle updated successfully');
    }

    public function destroy($id)
    {
        return $this->tryCatch(function () use ($id) {
            Bundle::findOrFail($id)->delete();
            return $this->successResponse(null, 'Bundle deleted successfully');
        });
    }
}
