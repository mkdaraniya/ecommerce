<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CmsPage;
use App\Traits\DataTableTrait;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CmsPageController extends Controller
{
    use DataTableTrait;

    public function index(Request $request)
    {
        if ($request->ajax()) {
            return $this->getCmsDataTable(CmsPage::query(), $request);
        }

        return view('admin.cms.index');
    }

    protected function getCmsDataTable($query, Request $request)
    {
        $draw = $request->get('draw', 1);
        $start = $request->get('start', 0);
        $length = $request->get('length', 25);
        $order = $request->get('order', []);
        $search = $request->get('search', []);
        $searchValue = $search['value'] ?? '';

        $recordsTotal = $query->count();

        if ($searchValue) {
            $query->where(function ($q) use ($searchValue) {
                $q->where('title', 'like', "%{$searchValue}%")
                  ->orWhere('slug', 'like', "%{$searchValue}%");
            });
        }

        if (!empty($order)) {
            foreach ($order as $o) {
                $columns = ['id', 'title', 'slug', 'is_active', 'sort_order', 'updated_at'];
                $colIndex = $o['column'];
                $dir = $o['dir'] ?? 'desc';
                if (isset($columns[$colIndex]) && $columns[$colIndex]) {
                    $query->orderBy($columns[$colIndex], $dir);
                }
            }
        }

        $data = $query->skip($start)->take($length)->get()->map(function ($page) {
            return [
                'id' => $page->id,
                'title' => '<span class="fw-semibold">' . e($page->title) . '</span>',
                'slug' => '<small class="text-muted">' . e($page->slug) . '</small>',
                'is_active' => $this->getBooleanBadge($page->is_active),
                'sort_order' => $page->sort_order ?? 0,
                'updated_at' => $this->formatDate($page->updated_at),
                'actions' => $this->getActionButtons(
                    route('admin.cms.edit', $page->id),
                    route('admin.cms.destroy', $page->id)
                ),
            ];
        });

        return response()->json([
            'draw' => (int) $draw,
            'recordsTotal' => $recordsTotal,
            'recordsFiltered' => $recordsTotal,
            'data' => $data,
        ]);
    }

    public function create()
    {
        return $this->tryCatch(function () {
            $html = view('admin.cms.form')->render();
            return $this->successResponse(compact('html'));
        });
    }

    public function store(Request $request)
    {
        return $this->tryCatch(function () use ($request) {
            $data = $request->validate([
                'title' => 'required|string|max:255',
                'slug' => 'nullable|string|max:255|unique:cms_pages',
                'content' => 'required|string',
                'meta_title' => 'nullable|string|max:255',
                'meta_description' => 'nullable|string|max:500',
                'layout' => 'nullable|string|max:100',
                'is_active' => 'boolean',
                'is_visible_in_menu' => 'boolean',
                'sort_order' => 'nullable|integer|min:0',
            ]);

            $data['slug'] = $request->slug ?? Str::slug($request->title);

            $page = CmsPage::create($data);

            return $this->successResponse($page, 'Page created successfully');
        });
    }

    public function edit($id)
    {
        return $this->tryCatch(function () use ($id) {
            $page = CmsPage::findOrFail($id);
            $html = view('admin.cms.form', compact('page'))->render();
            return $this->successResponse(compact('html'));
        });
    }

    public function update(Request $request, $id)
    {
        return $this->tryCatch(function () use ($request, $id) {
            $page = CmsPage::findOrFail($id);

            $data = $request->validate([
                'title' => 'required|string|max:255',
                'slug' => 'nullable|string|max:255|unique:cms_pages,slug,' . $id,
                'content' => 'required|string',
                'meta_title' => 'nullable|string|max:255',
                'meta_description' => 'nullable|string|max:500',
                'layout' => 'nullable|string|max:100',
                'is_active' => 'boolean',
                'is_visible_in_menu' => 'boolean',
                'sort_order' => 'nullable|integer|min:0',
            ]);

            $data['slug'] = $request->slug ?? Str::slug($request->title);
            $page->update($data);

            return $this->successResponse($page, 'Page updated successfully');
        });
    }

    public function destroy($id)
    {
        return $this->tryCatch(function () use ($id) {
            CmsPage::findOrFail($id)->delete();
            return $this->successResponse(null, 'Page deleted successfully');
        });
    }
}
