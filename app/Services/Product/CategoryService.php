<?php

namespace App\Services\Product;

use App\Models\Category;
use App\Services\Category\CategoryTreeService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Pagination\LengthAwarePaginator;

class CategoryService
{
    public function __construct(
        protected CategoryTreeService $categoryTreeService
    ) {}

    public function create(array $data): Category
    {
        $data['slug'] = $data['slug'] ?? Str::slug($data['name']);

        if (isset($data['image'])) {
            $data['image'] = $data['image']->store('categories', 'public');
        }

        return Category::create($data);
    }

    public function update(Category $category, array $data): Category
    {
        if (isset($data['image'])) {
            if ($category->image) {
                Storage::disk('public')->delete($category->image);
            }
            $data['image'] = $data['image']->store('categories', 'public');
        }

        $category->update($data);
        return $category;
    }

    public function delete(Category $category): void
    {
        DB::transaction(function () use ($category) {
            Category::where('parent_id', $category->id)->update(['parent_id' => null]);

            if ($category->image) {
                Storage::disk('public')->delete($category->image);
            }

            $category->products()->detach();
            $category->delete();
        });
    }

    public function getTree(): array
    {
        $categories = Category::whereNull('parent_id')
            ->with('children.children')
            ->active()
            ->orderBy('display_order')
            ->get()
            ->toArray();

        return $this->categoryTreeService->buildTree($categories);
    }

    public function getBreadcrumbs(Category $category): array
    {
        return $this->categoryTreeService->getBreadcrumbs($category);
    }

    public function getChildren(Category $category): \Illuminate\Database\Eloquent\Collection
    {
        return Category::where('parent_id', $category->id)
            ->active()
            ->orderBy('display_order')
            ->get();
    }

    public function getProducts(Category $category, array $filters = []): LengthAwarePaginator
    {
        $perPage = $filters['per_page'] ?? 12;

        $query = $category->products()
            ->where('status', 'published')
            ->where('visibility', 'visible')
            ->with('images', 'brand', 'vendor');

        $categoryIds = $this->categoryTreeService->getAllDescendantIds($category);
        $categoryIds[] = $category->id;

        $query = \App\Models\Product::whereIn('id', function ($q) use ($categoryIds) {
            $q->select('product_id')
              ->from('product_categories')
              ->whereIn('category_id', $categoryIds);
        })->where('status', 'published')->where('visibility', 'visible');

        if (isset($filters['price_min'])) {
            $query->where('price', '>=', $filters['price_min']);
        }

        if (isset($filters['price_max'])) {
            $query->where('price', '<=', $filters['price_max']);
        }

        if (!empty($filters['brand'])) {
            $query->whereHas('brand', function ($q) use ($filters) {
                $q->where('slug', $filters['brand']);
            });
        }

        $sortOptions = [
            'newest' => ['created_at', 'desc'],
            'price_asc' => ['price', 'asc'],
            'price_desc' => ['price', 'desc'],
            'name_asc' => ['name', 'asc'],
        ];

        $sort = $filters['sort'] ?? 'newest';
        if (isset($sortOptions[$sort])) {
            $query->orderBy($sortOptions[$sort][0], $sortOptions[$sort][1]);
        } else {
            $query->latest();
        }

        return $query->paginate($perPage);
    }

    public function getActiveCategories(): \Illuminate\Database\Eloquent\Collection
    {
        return Category::active()
            ->where('is_visible', true)
            ->orderBy('display_order')
            ->with('children')
            ->get();
    }

    public function reorder(array $items): void
    {
        DB::transaction(function () use ($items) {
            foreach ($items as $item) {
                Category::where('id', $item['id'])
                    ->update([
                        'display_order' => $item['display_order'] ?? 0,
                        'parent_id' => $item['parent_id'] ?? null,
                    ]);
            }
        });
    }
}
