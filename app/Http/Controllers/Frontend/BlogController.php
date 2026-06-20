<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\BlogPost;
use App\Models\BlogCategory;

class BlogController extends Controller
{
    public function index()
    {
        $posts = BlogPost::published()->with(['author', 'categories', 'tags'])
            ->when(request('category'), function ($q, $slug) {
                $q->whereHas('categories', fn($q) => $q->where('slug', $slug));
            })
            ->latest('published_at')
            ->paginate(config('marketplace.pagination.per_page'));

        $categories = BlogCategory::active()->withCount(['posts' => fn($q) => $q->published()])->get();
        $featuredPosts = BlogPost::published()->featured()->take(3)->get();

        return view('frontend.blog.index', compact('posts', 'categories', 'featuredPosts'));
    }

    public function show($slug)
    {
        $post = BlogPost::published()->where('slug', $slug)
            ->with(['author', 'categories', 'tags'])
            ->firstOrFail();

        $previous = BlogPost::published()->where('id', '<', $post->id)->latest()->first();
        $next = BlogPost::published()->where('id', '>', $post->id)->oldest()->first();

        $relatedPosts = BlogPost::published()
            ->where('id', '!=', $post->id)
            ->whereHas('categories', fn($q) => $q->where('slug', $post->categories->first()?->slug))
            ->take(3)->get();

        return view('frontend.blog.show', compact('post', 'relatedPosts', 'previous', 'next'));
    }
}
