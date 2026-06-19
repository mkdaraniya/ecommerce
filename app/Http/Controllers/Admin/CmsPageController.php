<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CmsPage;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CmsPageController extends Controller
{
    public function index()
    {
        $pages = CmsPage::latest()->paginate(config('marketplace.pagination.admin_per_page'));
        return view('admin.cms.index', compact('pages'));
    }

    public function create()
    {
        return view('admin.cms.create');
    }

    public function store(Request $request)
    {
        $request->validate([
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

        $data = $request->all();
        $data['slug'] = $request->slug ?? Str::slug($request->title);

        CmsPage::create($data);

        return redirect()->route('admin.cms.index')->with('success', 'Page created successfully');
    }

    public function edit($id)
    {
        $page = CmsPage::findOrFail($id);
        return view('admin.cms.edit', compact('page'));
    }

    public function update(Request $request, $id)
    {
        $page = CmsPage::findOrFail($id);

        $request->validate([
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

        $data = $request->all();
        $data['slug'] = $request->slug ?? Str::slug($request->title);
        $page->update($data);

        return redirect()->route('admin.cms.index')->with('success', 'Page updated successfully');
    }

    public function destroy($id)
    {
        CmsPage::findOrFail($id)->delete();
        return redirect()->route('admin.cms.index')->with('success', 'Page deleted successfully');
    }
}
