<?php

namespace App\Observers;

use App\Models\Category;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

class CategoryObserver
{
    public function creating(Category $category): void
    {
        if (empty($category->slug)) {
            $category->slug = Str::slug($category->name);
        }
    }

    public function saved(Category $category): void
    {
        Cache::forget('marketplace.categories');
        Cache::forget('marketplace.categories.tree');
    }

    public function deleted(Category $category): void
    {
        Category::where('parent_id', $category->id)->update(['parent_id' => $category->parent_id]);
        Cache::forget('marketplace.categories');
        Cache::forget('marketplace.categories.tree');
    }
}
