<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BlogPost;
use App\Models\BlogCategory;
use App\Models\BlogTag;
use App\Traits\DataTableTrait;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class BlogPostController extends Controller
{
    use DataTableTrait;

    public function index(Request $request)
    {
        if ($request->ajax()) {
            return $this->getBlogDataTable(BlogPost::with(['author', 'categories'])->withCount('tags'), $request);
        }

        return view('admin.blog.index');
    }

    protected function getBlogDataTable($query, Request $request)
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
                  ->orWhere('slug', 'like', "%{$searchValue}%")
                  ->orWhere('excerpt', 'like', "%{$searchValue}%");
            });
        }

        if (!empty($order)) {
            foreach ($order as $o) {
                $columns = ['id', 'title', 'author_id', 'is_published', 'published_at', 'created_at'];
                $colIndex = $o['column'];
                $dir = $o['dir'] ?? 'desc';
                if (isset($columns[$colIndex]) && $columns[$colIndex]) {
                    $query->orderBy($columns[$colIndex], $dir);
                }
            }
        }

        $data = $query->skip($start)->take($length)->get()->map(function ($post) {
            $categories = $post->categories->pluck('name')->map(function ($name) {
                return '<span class="badge bg-info badge-status">' . e($name) . '</span>';
            })->implode(' ');

            $placeholder = asset('images/placeholders/blog.svg');
            $image = $post->featured_image
                ? '<img src="' . asset('storage/' . $post->featured_image) . '" style="width:40px;height:40px;object-fit:cover;" class="rounded" onerror="this.onerror=null;this.src=\'' . $placeholder . '\'">'
                : '<img src="' . $placeholder . '" style="width:40px;height:40px;object-fit:cover;" class="rounded">';

            return [
                'id' => $post->id,
                'image' => $image,
                'title' => '<span class="fw-semibold">' . e(Str::limit($post->title, 50)) . '</span>',
                'author' => '<small>' . e($post->author->name ?? 'N/A') . '</small>',
                'categories' => $categories ?: '<span class="badge bg-secondary badge-status">Uncategorized</span>',
                'is_published' => $post->is_published
                    ? '<span class="badge bg-success badge-status">Published</span>'
                    : '<span class="badge bg-secondary badge-status">Draft</span>',
                'published_at' => $this->formatDate($post->published_at ?: $post->created_at, 'M d, Y'),
                'actions' => $this->getActionButtons(
                    route('admin.blog.edit', $post->id),
                    route('admin.blog.destroy', $post->id)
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
            $categories = BlogCategory::active()->get();
            $tags = BlogTag::all();
            $html = view('admin.blog.form', compact('categories', 'tags'))->render();
            return $this->successResponse(compact('html'));
        });
    }

    public function store(Request $request)
    {
        return $this->tryCatch(function () use ($request) {
            $data = $request->validate([
                'category_id' => 'nullable|exists:blog_categories,id',
                'title' => 'required|string|max:255',
                'slug' => 'nullable|string|max:255|unique:blog_posts',
                'excerpt' => 'nullable|string|max:500',
                'content' => 'required|string',
                'featured_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
                'meta_title' => 'nullable|string|max:255',
                'meta_description' => 'nullable|string|max:500',
                'is_published' => 'boolean',
                'is_featured' => 'boolean',
                'published_at' => 'nullable|date',
                'tags' => 'nullable|array',
                'tags.*' => 'exists:blog_tags,id',
            ]);

            $postData = $request->except(['featured_image', 'tags', 'category_id']);
            $postData['slug'] = generateUniqueSlug(\App\Models\BlogPost::class, $request->slug ?? $request->title);
            $postData['author_id'] = auth()->id();

            if ($request->hasFile('featured_image')) {
                $postData['featured_image'] = $request->file('featured_image')->store('blog', 'public');
            }

            $post = BlogPost::create($postData);

            if ($request->filled('category_id')) {
                $post->categories()->sync([$request->category_id]);
            }

            if ($request->filled('tags')) {
                $post->tags()->sync($request->tags);
            }

            return $this->successResponse($post, 'Post created successfully');
        });
    }

    public function edit($id)
    {
        return $this->tryCatch(function () use ($id) {
            $post = BlogPost::with(['categories', 'tags'])->findOrFail($id);
            $categories = BlogCategory::active()->get();
            $tags = BlogTag::all();
            $html = view('admin.blog.form', compact('post', 'categories', 'tags'))->render();
            return $this->successResponse(compact('html'));
        });
    }

    public function update(Request $request, $id)
    {
        return $this->tryCatch(function () use ($request, $id) {
            $post = BlogPost::findOrFail($id);

            $data = $request->validate([
                'category_id' => 'nullable|exists:blog_categories,id',
                'title' => 'required|string|max:255',
                'slug' => 'nullable|string|max:255|unique:blog_posts,slug,' . $id,
                'excerpt' => 'nullable|string|max:500',
                'content' => 'required|string',
                'featured_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
                'meta_title' => 'nullable|string|max:255',
                'meta_description' => 'nullable|string|max:500',
                'is_published' => 'boolean',
                'is_featured' => 'boolean',
                'published_at' => 'nullable|date',
                'tags' => 'nullable|array',
                'tags.*' => 'exists:blog_tags,id',
            ]);

            $postData = $request->except(['featured_image', 'tags', 'category_id']);
            $postData['slug'] = generateUniqueSlug(\App\Models\BlogPost::class, $request->slug ?? $request->title, $id);

            if ($request->hasFile('featured_image')) {
                $postData['featured_image'] = $request->file('featured_image')->store('blog', 'public');
            }

            $post->update($postData);

            if ($request->has('category_id')) {
                $post->categories()->sync($request->category_id ? [$request->category_id] : []);
            }

            if ($request->has('tags')) {
                $post->tags()->sync($request->tags ?? []);
            }

            return $this->successResponse($post, 'Post updated successfully');
        });
    }

    public function destroy($id)
    {
        return $this->tryCatch(function () use ($id) {
            BlogPost::findOrFail($id)->delete();
            return $this->successResponse(null, 'Post deleted successfully');
        });
    }
}
