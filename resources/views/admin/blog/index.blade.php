@extends('layouts.admin')

@section('title', 'Manage Blog Posts')

@section('content')
<div class="content-header d-flex justify-content-between align-items-center">
    <div>
        <h4 class="fw-bold mb-0">Blog Posts</h4>
        <small class="text-muted">Manage blog content</small>
    </div>
    <a href="{{ route('admin.blog.create') }}" class="btn btn-primary btn-sm">
        <i class="bi bi-plus-lg me-1"></i>Add Post
    </a>
</div>

<div class="card card-dashboard">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-admin mb-0">
                <thead>
                    <tr>
                        <th style="width:50px;">Image</th>
                        <th>Title</th>
                        <th>Author</th>
                        <th>Category</th>
                        <th>Status</th>
                        <th>Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($posts ?? [] as $post)
                        <tr>
                            <td>
                                <img src="{{ asset($post->featured_image ?? 'images/placeholder.png') }}" style="width:40px;height:40px;object-fit:cover;" class="rounded">
                            </td>
                            <td class="fw-semibold">
                                <a href="{{ route('admin.blog.edit', $post->id) }}" class="text-decoration-none">{{ Str::limit($post->title, 50) }}</a>
                            </td>
                            <td><small>{{ $post->author->name ?? 'N/A' }}</small></td>
                            <td><span class="badge bg-info badge-status">{{ $post->category->name ?? 'Uncategorized' }}</span></td>
                            <td>
                                <span class="badge bg-{{ $post->status === 'published' ? 'success' : ($post->status === 'draft' ? 'secondary' : 'warning') }} badge-status">
                                    {{ ucfirst($post->status) }}
                                </span>
                            </td>
                            <td><small>{{ $post->published_at ? $post->published_at->format('M d, Y') : $post->created_at->format('M d, Y') }}</small></td>
                            <td>
                                <div class="d-flex gap-1">
                                    <a href="{{ route('admin.blog.edit', $post->id) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                                    <button type="button" class="btn btn-sm btn-outline-danger" data-confirm-delete data-url="{{ route('admin.blog.destroy', $post->id) }}" data-message="Delete this post?"><i class="bi bi-trash"></i></button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="text-center py-4 text-muted">No blog posts found</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-3">{{ $posts->links() ?? '' }}</div>
    </div>
</div>
@endsection
