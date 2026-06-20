<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ShippingMethod;
use App\Models\ShippingRate;
use App\Traits\DataTableTrait;
use Illuminate\Http\Request;

class ShippingMethodController extends Controller
{
    use DataTableTrait;

    public function index(Request $request)
    {
        if ($request->ajax()) {
            return $this->getDataTableData(
                ShippingMethod::with('rates'),
                $request,
                ['id', 'name', 'carrier', 'estimated_delivery_min', 'is_active'],
                ['name', 'carrier'],
                function ($method) {
                    $method->provider_html = $method->carrier ?? '-';
                    $method->base_rate_html = $method->rates->min('base_rate')
                        ? '$' . number_format($method->rates->min('base_rate'), 2)
                        : '-';
                    $method->estimated_days_html = ($method->estimated_delivery_min ?? '-') . ' - ' . ($method->estimated_delivery_max ?? '-') . ' days';
                    $method->status_html = $method->is_active
                        ? '<span class="badge bg-success badge-status">Active</span>'
                        : '<span class="badge bg-secondary badge-status">Inactive</span>';
                    $method->actions = '<div class="d-flex gap-1">'
                        . '<button type="button" class="btn btn-sm btn-outline-primary" data-open-modal data-url="' . route('admin.shipping.edit', $method->id) . '" data-title="Edit Shipping Method"><i class="bi bi-pencil"></i></button>'
                        . '<button type="button" class="btn btn-sm btn-outline-danger" data-confirm-delete data-url="' . route('admin.shipping.destroy', $method->id) . '" data-table="shipping-table" data-message="Delete this shipping method?"><i class="bi bi-trash"></i></button>'
                        . '</div>';
                    return $method;
                }
            );
        }

        return view('admin.shipping.index');
    }

    public function create()
    {
        return $this->tryCatch(function () {
            $html = view('admin.shipping.form')->render();
            return $this->successResponse(compact('html'));
        });
    }

    public function store(Request $request)
    {
        return $this->tryCatch(function () use ($request) {
            $request->validate([
                'name' => 'required|string|max:255',
                'slug' => 'nullable|string|max:255|unique:shipping_methods',
                'description' => 'nullable|string',
                'carrier' => 'nullable|string|max:255',
                'cost' => 'nullable|numeric|min:0',
                'free_shipping_threshold' => 'nullable|numeric|min:0',
                'estimated_days' => 'nullable|string|max:50',
                'is_active' => 'boolean',
            ]);

            ShippingMethod::create($request->all());

            return $this->successResponse(null, 'Shipping method created successfully');
        });
    }

    public function edit($id)
    {
        return $this->tryCatch(function () use ($id) {
            $method = ShippingMethod::with('rates')->findOrFail($id);
            $html = view('admin.shipping.form', compact('method'))->render();
            return $this->successResponse(compact('html'));
        });
    }

    public function update(Request $request, $id)
    {
        return $this->tryCatch(function () use ($request, $id) {
            $method = ShippingMethod::findOrFail($id);

            $request->validate([
                'name' => 'required|string|max:255',
                'slug' => 'nullable|string|max:255|unique:shipping_methods,slug,' . $id,
                'description' => 'nullable|string',
                'carrier' => 'nullable|string|max:255',
                'cost' => 'nullable|numeric|min:0',
                'free_shipping_threshold' => 'nullable|numeric|min:0',
                'estimated_days' => 'nullable|string|max:50',
                'is_active' => 'boolean',
            ]);

            $method->update($request->all());

            return $this->successResponse(null, 'Shipping method updated successfully');
        });
    }

    public function destroy($id)
    {
        return $this->tryCatch(function () use ($id) {
            $method = ShippingMethod::findOrFail($id);
            $method->rates()->delete();
            $method->delete();
            return $this->successResponse(null, 'Shipping method deleted successfully');
        });
    }
}
