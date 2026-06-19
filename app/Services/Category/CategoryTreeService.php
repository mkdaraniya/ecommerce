<?php

namespace App\Services\Category;

use App\Models\Category;
use Illuminate\Support\Collection;

class CategoryTreeService
{
    public function buildTree(array $categories, $parentId = null): array
    {
        $tree = [];

        foreach ($categories as $category) {
            if ($category['parent_id'] === $parentId) {
                $children = $this->buildTree($categories, $category['id']);
                if ($children) {
                    $category['children'] = $children;
                }
                $tree[] = $category;
            }
        }

        return $tree;
    }

    public function getBreadcrumbs(Category $category): array
    {
        $breadcrumbs = [];
        $current = $category;

        while ($current) {
            $breadcrumbs[] = [
                'id' => $current->id,
                'name' => $current->name,
                'slug' => $current->slug,
            ];
            $current = $current->parent;
        }

        return array_reverse($breadcrumbs);
    }

    public function getAncestors(Category $category): Collection
    {
        $ancestors = collect();
        $current = $category;

        while ($current->parent) {
            $ancestors->push($current->parent);
            $current = $current->parent;
        }

        return $ancestors->reverse();
    }

    public function getDescendants(Category $category): Collection
    {
        $descendants = collect();

        foreach ($category->children as $child) {
            $descendants->push($child);
            $descendants = $descendants->merge($this->getDescendants($child));
        }

        return $descendants;
    }

    public function getAllDescendantIds(Category $category): array
    {
        return $this->getDescendants($category)->pluck('id')->toArray();
    }

    public function flattenTree(Category $category, string $prefix = ''): array
    {
        $result = [];
        $result[] = [
            'id' => $category->id,
            'name' => $prefix . $category->name,
            'slug' => $category->slug,
            'depth' => substr_count($prefix, '—'),
        ];

        foreach ($category->children as $child) {
            $result = array_merge($result, $this->flattenTree($child, $prefix . '— '));
        }

        return $result;
    }

    public function buildNestedArray(Category $category): array
    {
        $data = $category->toArray();

        if ($category->children->isNotEmpty()) {
            $data['children'] = $category->children->map(function ($child) {
                return $this->buildNestedArray($child);
            })->toArray();
        }

        return $data;
    }

    public function getCategoryPath(Category $category): string
    {
        $breadcrumbs = $this->getBreadcrumbs($category);
        return implode(' > ', array_column($breadcrumbs, 'name'));
    }

    public function buildMenuTree(int $maxDepth = 3): Collection
    {
        return Category::whereNull('parent_id')
            ->active()
            ->where('is_visible', true)
            ->with(['children' => function ($q) {
                $q->active()->visible()->orderBy('display_order');
            }])
            ->orderBy('display_order')
            ->get()
            ->map(function ($category) use ($maxDepth) {
                return $this->formatForMenu($category, 1, $maxDepth);
            });
    }

    protected function formatForMenu(Category $category, int $depth, int $maxDepth): array
    {
        $item = [
            'id' => $category->id,
            'name' => $category->name,
            'slug' => $category->slug,
            'icon' => $category->icon,
            'image' => $category->image_url,
        ];

        if ($depth < $maxDepth && $category->children->isNotEmpty()) {
            $item['children'] = $category->children->map(function ($child) use ($depth, $maxDepth) {
                return $this->formatForMenu($child, $depth + 1, $maxDepth);
            })->toArray();
        }

        return $item;
    }
}
