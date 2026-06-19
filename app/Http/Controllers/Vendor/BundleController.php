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
        $bundles = auth()->user()->vendor->products()->first()?->bundles()
            ?? collect();

        $bundles = Bundle::whereHas('product', fn($q) => $q->where('vendor_id', auth()->user()->vendor_id))
            ->with(['product', 'items'])
            ->latest()
            ->paginate(config('marketplace.pagination.admin_per_page'));

        return view('vendor.bundles.index', compact('bundles'));
    }

    public function create()
    {
        $products = auth()->user()->vendor->products()->active()->get();
        return view('vendor.bundles.create', compact('products'));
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

        $bundle = Bundle::create([
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'description' => $request->description,
            'discount_type' => $request->discount_type,
            'discount_value' => $request->discount_value,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'is_active' => $request->boolean('is_active', true),
        ]);

        foreach ($request->items as $item) {
            $bundle->items()->create($item);
        }

        return redirect()->route('vendor.bundles.index')->with('success', 'Bundle created successfully');
    }

    public function edit($id)
    {
        $bundle = Bundle::with('items')->findOrFail($id);
        $products = auth()->user()->vendor->products()->active()->get();
        return view('vendor.bundles.edit', compact('bundle', 'products'));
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

        $bundle->update([
            'name' => $request->name,
            'description' => $request->description,
            'discount_type' => $request->discount_type,
            'discount_value' => $request->discount_value,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'is_active' => $request->boolean('is_active', true),
        ]);

        $bundle->items()->delete();
        foreach ($request->items as $item) {
            $bundle->items()->create($item);
        }

        return redirect()->route('vendor.bundles.index')->with('success', 'Bundle updated successfully');
    }

    public function destroy($id)
    {
        Bundle::findOrFail($id)->delete();
        return redirect()->route('vendor.bundles.index')->with('success', 'Bundle deleted successfully');
    }
}
