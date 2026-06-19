<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Models\ShippingMethod;
use App\Models\ShippingRate;

class ShippingController extends Controller
{
    public function index()
    {
        $methods = ShippingMethod::active()->with('rates')->get();
        return view('vendor.shipping.index', compact('methods'));
    }

    public function update($id)
    {
        $method = ShippingMethod::findOrFail($id);
        $vendorId = auth()->user()->vendor->id;

        $vendor = auth()->user()->vendor;
        $enabledMethods = json_decode($vendor->shipping_methods ?? '[]', true);

        if (in_array($id, $enabledMethods)) {
            $enabledMethods = array_diff($enabledMethods, [$id]);
        } else {
            $enabledMethods[] = $id;
        }

        $vendor->update(['shipping_methods' => json_encode(array_values($enabledMethods))]);

        return back()->with('success', 'Shipping method updated');
    }
}
