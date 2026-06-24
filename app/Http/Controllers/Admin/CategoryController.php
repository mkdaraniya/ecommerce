<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Traits\DataTableTrait;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    use DataTableTrait;

    public function index(Request $request)
    {
        if ($request->ajax()) {
            return $this->getDataTableData(
                Category::with('parent')->withCount('products'),
                $request,
                ['id', 'name', 'slug', 'display_order', 'status', 'is_featured'],
                ['name', 'slug'],
                function ($category) {
                    $category->parent_name = $category->parent?->name ?? '-';
                    $category->products_count = $category->products_count ?? 0;
                    $category->status = $category->status === 'active'
                        ? '<span class="badge bg-success badge-status">Active</span>'
                        : '<span class="badge bg-secondary badge-status">Inactive</span>';
                    $category->is_featured = $category->is_featured
                        ? '<span class="badge bg-info badge-status">Featured</span>'
                        : '<span class="badge bg-light text-muted badge-status">No</span>';
                    $category->actions = '<div class="d-flex gap-1">'
                        . '<button type="button" class="btn btn-sm btn-outline-primary" data-open-modal data-url="' . route('admin.categories.edit', $category->id) . '" data-title="Edit Category"><i class="bi bi-pencil"></i></button>'
                        . '<button type="button" class="btn btn-sm btn-outline-danger" data-confirm-delete data-url="' . route('admin.categories.destroy', $category->id) . '" data-table="categories-table" data-message="Delete this category?"><i class="bi bi-trash"></i></button>'
                        . '</div>';
                    return $category;
                }
            );
        }

        $categories = Category::with('parent')->withCount('products')->orderBy('display_order')->paginate(25);
        return view('admin.categories.index', compact('categories'));
    }

    public function create()
    {
        return $this->tryCatch(function () {
            $parentCategories = Category::active()->root()->get();
            $html = view('admin.categories.form', compact('parentCategories'))->render();
            return $this->successResponse(compact('html'));
        });
    }

    public function store(Request $request)
    {
        return $this->tryCatch(function () use ($request) {
            $data = $request->validate([
                'name' => 'required|string|max:255',
                'slug' => 'nullable|string|max:255|unique:categories',
                'parent_id' => 'nullable|exists:categories,id',
                'description' => 'nullable|string',
                'meta_title' => 'nullable|string|max:255',
                'meta_description' => 'nullable|string|max:500',
                'display_order' => 'nullable|integer|min:0',
                'status' => 'boolean',
                'is_featured' => 'boolean',
                'icon' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp,svg|max:2048',
                'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            ]);

            $data['slug'] = generateUniqueSlug(Category::class, $request->slug ?? $request->name);
            $data['status'] = $request->boolean('status');
            $data['is_featured'] = $request->boolean('is_featured');

            $category = Category::create($data);

            return $this->successResponse($category, 'Category created successfully');
        });
    }

    public function edit($id)
    {
        return $this->tryCatch(function () use ($id) {
            $category = Category::findOrFail($id);
            $parentCategories = Category::active()->root()->where('id', '!=', $id)->get();
            $html = view('admin.categories.form', compact('category', 'parentCategories'))->render();
            return $this->successResponse(compact('html'));
        });
    }

    public function update(Request $request, $id)
    {
        return $this->tryCatch(function () use ($request, $id) {
            $category = Category::findOrFail($id);

            $data = $request->validate([
                'name' => 'required|string|max:255',
                'slug' => 'nullable|string|max:255|unique:categories,slug,' . $id,
                'parent_id' => 'nullable|exists:categories,id',
                'description' => 'nullable|string',
                'meta_title' => 'nullable|string|max:255',
                'meta_description' => 'nullable|string|max:500',
                'display_order' => 'nullable|integer|min:0',
                'status' => 'boolean',
                'is_featured' => 'boolean',
                'icon' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp,svg|max:2048',
                'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            ]);

            $data['slug'] = generateUniqueSlug(Category::class, $request->slug ?? $request->name, $id);
            $data['status'] = $request->boolean('status');
            $data['is_featured'] = $request->boolean('is_featured');

            $category->update($data);

            return $this->successResponse($category, 'Category updated successfully');
        });
    }

    public function destroy($id)
    {
        return $this->tryCatch(function () use ($id) {
            $category = Category::findOrFail($id);

            if ($category->children()->count() > 0) {
                return $this->errorResponse('Cannot delete category with subcategories', 400);
            }

            $category->delete();
            return $this->successResponse(null, 'Category deleted successfully');
        });
    }

    public function reorder(Request $request)
    {
        return $this->tryCatch(function () use ($request) {
            $request->validate([
                'items' => 'required|array',
                'items.*.id' => 'exists:categories,id',
                'items.*.display_order' => 'integer|min:0',
            ]);

            foreach ($request->items as $item) {
                Category::where('id', $item['id'])->update(['display_order' => $item['display_order']]);
            }

            return $this->successResponse(null, 'Reordered successfully');
        });
    }
}
