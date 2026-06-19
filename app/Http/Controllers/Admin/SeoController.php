<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;

class SeoController extends Controller
{
    public function index()
    {
        $seoSettings = Setting::byGroup('seo')->get()->keyBy(function ($item) {
            return $item->key;
        });
        $pages = ['home', 'products', 'categories', 'vendors', 'blog', 'contact', 'about', 'faq'];
        return view('admin.seo.index', compact('seoSettings', 'pages'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'seo' => 'required|array',
            'seo.*.page' => 'required|string',
            'seo.*.title' => 'nullable|string|max:255',
            'seo.*.description' => 'nullable|string|max:500',
            'seo.*.keywords' => 'nullable|string|max:500',
        ]);

        foreach ($request->seo as $item) {
            $key = 'seo_' . $item['page'] . '_title';
            Setting::updateOrCreate(
                ['key' => $key, 'group' => 'seo'],
                ['value' => json_encode([
                    'title' => $item['title'] ?? '',
                    'description' => $item['description'] ?? '',
                    'keywords' => $item['keywords'] ?? '',
                    'og_title' => $item['og_title'] ?? '',
                    'og_description' => $item['og_description'] ?? '',
                ]), 'type' => 'json', 'is_public' => true]
            );
        }

        return redirect()->route('admin.seo.index')->with('success', 'SEO settings updated successfully');
    }
}
