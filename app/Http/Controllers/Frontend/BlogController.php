<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\BlogPost;
use App\Models\BlogCategory;

class BlogController extends Controller
{
    public function index()
    {
        $posts = BlogPost::published()->with(['author', 'category', 'tags'])
            ->when(request('category'), function ($q, $slug) {
                $q->whereHas('category', fn($q) => $q->where('slug', $slug));
            })
            ->latest('published_at')
            ->paginate(config('marketplace.pagination.per_page'));

        $categories = BlogCategory::active()->withCount(['posts' => fn($q) => $q->published()])->get();
        $featuredPosts = BlogPost::published()->featured()->take(3)->get();

        return view('pages.blog', compact('posts', 'categories', 'featuredPosts'));
    }

    public function show($slug)
    {
        $post = BlogPost::published()->where('slug', $slug)
            ->with(['author', 'category', 'tags'])
            ->firstOrFail();

        $relatedPosts = BlogPost::published()
            ->where('id', '!=', $post->id)
            ->where('category_id', $post->category_id)
            ->take(3)->get();

        return view('pages.blog-post', compact('post', 'relatedPosts'));
    }
}
