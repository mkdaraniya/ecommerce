<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ShippingMethod;
use App\Models\ShippingRate;
use Illuminate\Http\Request;

class ShippingMethodController extends Controller
{
    public function index()
    {
        $methods = ShippingMethod::withCount('rates')->latest()->paginate(config('marketplace.pagination.admin_per_page'));
        return view('admin.shipping.index', compact('methods'));
    }

    public function create()
    {
        return view('admin.shipping.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:shipping_methods',
            'description' => 'nullable|string',
            'provider' => 'nullable|string|max:255',
            'estimated_days_min' => 'nullable|integer|min:1',
            'estimated_days_max' => 'nullable|integer|min:1',
            'is_active' => 'boolean',
        ]);

        ShippingMethod::create($request->all());

        return redirect()->route('admin.shipping.index')->with('success', 'Shipping method created successfully');
    }

    public function edit($id)
    {
        $method = ShippingMethod::with('rates')->findOrFail($id);
        return view('admin.shipping.edit', compact('method'));
    }

    public function update(Request $request, $id)
    {
        $method = ShippingMethod::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:shipping_methods,slug,' . $id,
            'description' => 'nullable|string',
            'provider' => 'nullable|string|max:255',
            'estimated_days_min' => 'nullable|integer|min:1',
            'estimated_days_max' => 'nullable|integer|min:1',
            'is_active' => 'boolean',
        ]);

        $method->update($request->all());

        return redirect()->route('admin.shipping.index')->with('success', 'Shipping method updated successfully');
    }

    public function destroy($id)
    {
        $method = ShippingMethod::findOrFail($id);
        $method->rates()->delete();
        $method->delete();
        return redirect()->route('admin.shipping.index')->with('success', 'Shipping method deleted successfully');
    }
}
