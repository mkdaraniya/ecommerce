<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Traits\DataTableTrait;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class BrandController extends Controller
{
    use DataTableTrait;

    public function index(Request $request)
    {
        if ($request->ajax()) {
            return $this->getDataTableData(
                Brand::withCount('products'),
                $request,
                ['id', 'name', 'slug', 'status', 'products_count'],
                ['name', 'slug'],
                function ($brand) {
                    $brand->status_html = $brand->status
                        ? '<span class="badge bg-success badge-status">Active</span>'
                        : '<span class="badge bg-secondary badge-status">Inactive</span>';
                    $brand->actions = '<div class="d-flex gap-1">'
                        . '<button type="button" class="btn btn-sm btn-outline-primary" data-open-modal data-url="' . route('admin.brands.edit', $brand->id) . '" data-title="Edit Brand"><i class="bi bi-pencil"></i></button>'
                        . '<button type="button" class="btn btn-sm btn-outline-danger" data-confirm-delete data-url="' . route('admin.brands.destroy', $brand->id) . '" data-table="brands-table" data-message="Delete this brand?"><i class="bi bi-trash"></i></button>'
                        . '</div>';
                    return $brand;
                }
            );
        }

        return view('admin.brands.index');
    }

    public function create()
    {
        return $this->tryCatch(function () {
            $html = view('admin.brands.form')->render();
            return $this->successResponse(compact('html'));
        });
    }

    public function store(Request $request)
    {
        return $this->tryCatch(function () use ($request) {
            $request->validate([
                'name' => 'required|string|max:255|unique:brands',
                'slug' => 'nullable|string|max:255|unique:brands',
                'description' => 'nullable|string',
                'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
                'website' => 'nullable|url|max:255',
                'sort_order' => 'nullable|integer|min:0',
                'status' => 'boolean',
                'featured' => 'boolean',
            ]);

            $data = $request->except(['logo']);
            $data['slug'] = $request->slug ?? Str::slug($request->name);

            if ($request->hasFile('logo')) {
                $data['logo'] = $request->file('logo')->store('brands', 'public');
            }

            $brand = Brand::create($data);

            return $this->successResponse($brand, 'Brand created successfully');
        });
    }

    public function edit($id)
    {
        return $this->tryCatch(function () use ($id) {
            $brand = Brand::findOrFail($id);
            $html = view('admin.brands.form', compact('brand'))->render();
            return $this->successResponse(compact('html'));
        });
    }

    public function update(Request $request, $id)
    {
        return $this->tryCatch(function () use ($request, $id) {
            $brand = Brand::findOrFail($id);

            $request->validate([
                'name' => 'required|string|max:255|unique:brands,name,' . $id,
                'slug' => 'nullable|string|max:255|unique:brands,slug,' . $id,
                'description' => 'nullable|string',
                'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
                'website' => 'nullable|url|max:255',
                'sort_order' => 'nullable|integer|min:0',
                'status' => 'boolean',
                'featured' => 'boolean',
            ]);

            $data = $request->except(['logo']);
            $data['slug'] = $request->slug ?? Str::slug($request->name);

            if ($request->hasFile('logo')) {
                $data['logo'] = $request->file('logo')->store('brands', 'public');
            }

            $brand->update($data);

            return $this->successResponse($brand, 'Brand updated successfully');
        });
    }

    public function destroy($id)
    {
        return $this->tryCatch(function () use ($id) {
            $brand = Brand::findOrFail($id);

            if ($brand->products()->exists()) {
                return $this->errorResponse('Cannot delete brand with associated products', 400);
            }

            $brand->delete();
            return $this->successResponse(null, 'Brand deleted successfully');
        });
    }
}
