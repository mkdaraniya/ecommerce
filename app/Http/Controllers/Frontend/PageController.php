<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\CmsPage;

class PageController extends Controller
{
    public function show($slug)
    {
        $page = CmsPage::active()->where('slug', $slug)->firstOrFail();
        return view('frontend.pages.cms-page', compact('page'));
    }
}
