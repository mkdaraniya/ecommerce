<?php

namespace App\Services\CMS;

use App\Models\CmsPage;
use Illuminate\Support\Str;

class CmsService
{
    public function create(array $data): CmsPage
    {
        $data['slug'] = $data['slug'] ?? Str::slug($data['title']);
        return CmsPage::create($data);
    }

    public function update(CmsPage $page, array $data): CmsPage
    {
        $page->update($data);
        return $page;
    }

    public function getBySlug(string $slug): ?CmsPage
    {
        return CmsPage::where('slug', $slug)
            ->where('status', 'published')
            ->first();
    }

    public function getVisiblePages(): \Illuminate\Database\Eloquent\Collection
    {
        return CmsPage::where('status', 'published')
            ->where('is_visible', true)
            ->orderBy('title')
            ->get();
    }

    public function delete(CmsPage $page): void
    {
        $page->delete();
    }

    public function getAllPages(array $filters = []): \Illuminate\Pagination\LengthAwarePaginator
    {
        $query = CmsPage::query();

        if (!empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (!empty($filters['search'])) {
            $query->where(function ($q) use ($filters) {
                $q->where('title', 'like', "%{$filters['search']}%")
                  ->orWhere('content', 'like', "%{$filters['search']}%");
            });
        }

        $perPage = $filters['per_page'] ?? 20;
        return $query->latest()->paginate($perPage);
    }

    public function toggleStatus(CmsPage $page): CmsPage
    {
        $page->update([
            'status' => $page->status === 'published' ? 'draft' : 'published',
        ]);
        return $page;
    }
}
