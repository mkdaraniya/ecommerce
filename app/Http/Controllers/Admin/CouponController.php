<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Coupon;
use App\Models\Product;
use App\Models\Category;
use App\Traits\DataTableTrait;
use Illuminate\Http\Request;

class CouponController extends Controller
{
    use DataTableTrait;

    public function index(Request $request)
    {
        if ($request->ajax()) {
            return $this->getDataTableData(
                Coupon::query(),
                $request,
                ['id', 'code', 'name', 'type', 'value', 'usage_limit', 'total_used', 'starts_at', 'expires_at', 'is_active'],
                ['code', 'name'],
                function ($coupon) {
                    $now = now();
                    if (!$coupon->is_active) {
                        $statusHtml = '<span class="badge bg-secondary badge-status">Inactive</span>';
                    } elseif ($coupon->starts_at && $now < $coupon->starts_at) {
                        $statusHtml = '<span class="badge bg-warning badge-status">Scheduled</span>';
                    } elseif ($coupon->expires_at && $now > $coupon->expires_at) {
                        $statusHtml = '<span class="badge bg-danger badge-status">Expired</span>';
                    } else {
                        $statusHtml = '<span class="badge bg-success badge-status">Active</span>';
                    }

                    $valueDisplay = $coupon->type === 'percentage'
                        ? $coupon->value . '%'
                        : number_format($coupon->value, 2);

                    $usageDisplay = $coupon->total_used . ' / ' . ($coupon->usage_limit ?? '&#8734;');
                    $startDisplay = $coupon->starts_at ? $coupon->starts_at->format('M d, Y') : '-';
                    $endDisplay = $coupon->expires_at ? $coupon->expires_at->format('M d, Y') : '-';

                    $coupon->value_html = $valueDisplay;
                    $coupon->usage_html = $usageDisplay;
                    $coupon->starts_at_html = $startDisplay;
                    $coupon->expires_at_html = $endDisplay;
                    $coupon->status_html = $statusHtml;
                    $coupon->actions = '<div class="d-flex gap-1">'
                        . '<button type="button" class="btn btn-sm btn-outline-primary" data-open-modal data-url="' . route('admin.coupons.edit', $coupon->id) . '" data-title="Edit Coupon"><i class="bi bi-pencil"></i></button>'
                        . '<button type="button" class="btn btn-sm btn-outline-danger" data-confirm-delete data-url="' . route('admin.coupons.destroy', $coupon->id) . '" data-table="coupons-table" data-message="Delete this coupon?"><i class="bi bi-trash"></i></button>'
                        . '</div>';
                    return $coupon;
                }
            );
        }

        return view('admin.coupons.index');
    }

    public function create()
    {
        return $this->tryCatch(function () {
            $products = Product::active()->get();
            $categories = Category::active()->get();
            $html = view('admin.coupons.form', compact('products', 'categories'))->render();
            return $this->successResponse(compact('html'));
        });
    }

    public function store(Request $request)
    {
        return $this->tryCatch(function () use ($request) {
            $request->validate([
                'code' => 'required|string|max:50|unique:coupons',
                'name' => 'required|string|max:255',
                'description' => 'nullable|string',
                'type' => 'required|in:percentage,fixed',
                'value' => 'required|numeric|min:0',
                'minimum_order' => 'nullable|numeric|min:0',
                'maximum_discount' => 'nullable|numeric|min:0',
                'usage_limit' => 'nullable|integer|min:0',
                'usage_limit_per_user' => 'nullable|integer|min:0',
                'is_public' => 'boolean',
                'is_active' => 'boolean',
                'starts_at' => 'nullable|date',
                'expires_at' => 'nullable|date|after:starts_at',
                'products' => 'nullable|array',
                'products.*' => 'exists:products,id',
                'categories' => 'nullable|array',
                'categories.*' => 'exists:categories,id',
            ]);

            $coupon = Coupon::create($request->except(['products', 'categories']));

            if ($request->filled('products')) {
                $coupon->products()->sync($request->products);
            }
            if ($request->filled('categories')) {
                $coupon->categories()->sync($request->categories);
            }

            return $this->successResponse($coupon, 'Coupon created successfully');
        });
    }

    public function edit($id)
    {
        return $this->tryCatch(function () use ($id) {
            $coupon = Coupon::with(['products', 'categories'])->findOrFail($id);
            $products = Product::active()->get();
            $categories = Category::active()->get();
            $html = view('admin.coupons.form', compact('coupon', 'products', 'categories'))->render();
            return $this->successResponse(compact('html'));
        });
    }

    public function update(Request $request, $id)
    {
        return $this->tryCatch(function () use ($request, $id) {
            $coupon = Coupon::findOrFail($id);

            $request->validate([
                'code' => 'required|string|max:50|unique:coupons,code,' . $id,
                'name' => 'required|string|max:255',
                'description' => 'nullable|string',
                'type' => 'required|in:percentage,fixed',
                'value' => 'required|numeric|min:0',
                'minimum_order' => 'nullable|numeric|min:0',
                'maximum_discount' => 'nullable|numeric|min:0',
                'usage_limit' => 'nullable|integer|min:0',
                'usage_limit_per_user' => 'nullable|integer|min:0',
                'is_public' => 'boolean',
                'is_active' => 'boolean',
                'starts_at' => 'nullable|date',
                'expires_at' => 'nullable|date|after:starts_at',
                'products' => 'nullable|array',
                'products.*' => 'exists:products,id',
                'categories' => 'nullable|array',
                'categories.*' => 'exists:categories,id',
            ]);

            $coupon->update($request->except(['products', 'categories']));

            if ($request->has('products')) {
                $coupon->products()->sync($request->products);
            }
            if ($request->has('categories')) {
                $coupon->categories()->sync($request->categories);
            }

            return $this->successResponse($coupon, 'Coupon updated successfully');
        });
    }

    public function destroy($id)
    {
        return $this->tryCatch(function () use ($id) {
            Coupon::findOrFail($id)->delete();
            return $this->successResponse(null, 'Coupon deleted successfully');
        });
    }
}
