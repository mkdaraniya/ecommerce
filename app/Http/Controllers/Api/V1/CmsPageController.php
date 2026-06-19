<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\CmsPage;

class CmsPageController extends Controller
{
    public function show($slug)
    {
        $page = CmsPage::active()->where('slug', $slug)->firstOrFail();
        return response()->json(['success' => true, 'data' => $page]);
    }
}
