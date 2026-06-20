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
        $excluded = ['_token', '_method'];
        foreach ($request->except($excluded) as $key => $value) {
            Setting::updateOrCreate(
                ['key' => $key, 'group' => 'seo'],
                [
                    'value' => is_array($value) ? json_encode($value) : ($value ?? ''),
                    'type' => is_array($value) ? 'json' : 'string',
                    'is_public' => true,
                ]
            );
        }

        return redirect()->route('admin.seo.index')->with('success', 'SEO settings updated successfully');
    }
}
