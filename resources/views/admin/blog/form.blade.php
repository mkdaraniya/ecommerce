@extends('layouts.admin')

@section('title', isset($post) ? 'Edit Post' : 'Create Post')

@section('content')
<div class="content-header">
    <h4 class="fw-bold mb-0">{{ isset($post) ? 'Edit Post' : 'Create Post' }}</h4>
    <small class="text-muted">{{ isset($post) ? 'Update blog post' : 'Write a new blog post' }}</small>
</div>

<div class="card card-dashboard">
    <div class="card-body">
        <form method="POST" action="{{ isset($post) ? route('admin.blog.update', $post->id) : route('admin.blog.store') }}" enctype="multipart/form-data">
            @csrf
            @if(isset($post))@method('PUT')@endif

            <div class="row g-3">
                <div class="col-12">
                    <label class="form-label">Title <span class="text-danger">*</span></label>
                    <input type="text" name="title" class="form-control @error('title') is-invalid @enderror" value="{{ old('title', $post->title ?? '') }}" required>
                    @error('title')<span class="invalid-feedback">{{ $message }}</span>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label">Slug</label>
                    <input type="text" name="slug" class="form-control" value="{{ old('slug', $post->slug ?? '') }}" placeholder="Auto-generated if empty">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Category</label>
                    <select name="category_id" class="form-select">
                        <option value="">Select Category</option>
                        @foreach($categories ?? [] as $cat)
                            <option value="{{ $cat->id }}" {{ (old('category_id', $post->category_id ?? '') == $cat->id) ? 'selected' : '' }}>{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select">
                        <option value="draft" {{ (old('status', $post->status ?? 'draft') == 'draft') ? 'selected' : '' }}>Draft</option>
                        <option value="published" {{ (old('status', $post->status ?? '') == 'published') ? 'selected' : '' }}>Published</option>
                        <option value="archived" {{ (old('status', $post->status ?? '') == 'archived') ? 'selected' : '' }}>Archived</option>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Featured Image</label>
                    <input type="file" name="featured_image" class="form-control">
                    @if(isset($post) && $post->featured_image)
                        <small class="text-muted">Current: <a href="{{ asset($post->featured_image) }}" target="_blank">View</a></small>
                    @endif
                </div>
                <div class="col-md-6">
                    <label class="form-label">Tags (comma separated)</label>
                    <input type="text" name="tags" class="form-control" value="{{ old('tags', isset($post) ? $post->tags->pluck('name')->implode(', ') : '') }}" placeholder="tag1, tag2, tag3">
                </div>
                <div class="col-12">
                    <label class="form-label">Content <span class="text-danger">*</span></label>
                    <textarea name="content" class="form-control @error('content') is-invalid @enderror" rows="12">{{ old('content', $post->content ?? '') }}</textarea>
                    @error('content')<span class="invalid-feedback">{{ $message }}</span>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label">Meta Title</label>
                    <input type="text" name="meta_title" class="form-control" value="{{ old('meta_title', $post->meta_title ?? '') }}">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Meta Description</label>
                    <textarea name="meta_description" class="form-control" rows="2">{{ old('meta_description', $post->meta_description ?? '') }}</textarea>
                </div>
            </div>

            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-primary px-4">
                    <i class="bi bi-save me-1"></i>{{ isset($post) ? 'Update Post' : 'Create Post' }}
                </button>
                <a href="{{ route('admin.blog.index') }}" class="btn btn-outline-secondary px-4">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
