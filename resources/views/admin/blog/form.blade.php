@php
    $action = isset($post) ? route('admin.blog.update', $post->id) : route('admin.blog.store');
    $method = isset($post) ? 'PUT' : 'POST';
@endphp
<form action="{{ $action }}" method="POST" class="ajax-form" data-table="blog-table" enctype="multipart/form-data">
    @csrf
    @method($method)
    <input type="hidden" name="_method" value="{{ $method }}">

    <div class="row g-3">
        <div class="col-12">
            <label class="form-label">Title <span class="text-danger">*</span></label>
            <input type="text" name="title" class="form-control" value="{{ $post->title ?? '' }}" required>
        </div>

        <div class="col-md-6">
            <label class="form-label">Slug</label>
            <input type="text" name="slug" class="form-control" value="{{ $post->slug ?? '' }}">
            <small class="text-muted">Leave empty to auto-generate</small>
        </div>

        <div class="col-md-3">
            <label class="form-label">Category</label>
            <select name="category_id" class="form-select">
                <option value="">Select Category</option>
                @foreach($categories ?? [] as $cat)
                    <option value="{{ $cat->id }}" {{ isset($post) && $post->categories->contains($cat->id) ? 'selected' : '' }}>{{ $cat->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="col-md-3">
            <label class="form-label">Status</label>
            <select name="is_published" class="form-select">
                <option value="1" {{ isset($post) && $post->is_published ? 'selected' : '' }}>Published</option>
                <option value="0" {{ isset($post) && !$post->is_published ? 'selected' : '' }}>Draft</option>
            </select>
        </div>

        <div class="col-md-6">
            <label class="form-label">Featured Image</label>
            <input type="file" name="featured_image" class="form-control">
            @if(isset($post) && $post->featured_image)
                <small class="text-muted">Current: <a href="{{ asset('storage/' . $post->featured_image) }}" target="_blank">View</a></small>
            @endif
        </div>

        <div class="col-md-6">
            <label class="form-label">Tags</label>
            <select name="tags[]" class="form-select" multiple>
                @foreach($tags ?? [] as $tag)
                    <option value="{{ $tag->id }}" {{ isset($post) && $post->tags->contains($tag->id) ? 'selected' : '' }}>{{ $tag->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="col-12">
            <label class="form-label">Excerpt</label>
            <textarea name="excerpt" class="form-control" rows="2">{{ $post->excerpt ?? '' }}</textarea>
        </div>

        <div class="col-12">
            <label class="form-label">Content <span class="text-danger">*</span></label>
            <textarea name="content" class="form-control" rows="12">{{ $post->content ?? '' }}</textarea>
        </div>

        <div class="col-md-6">
            <label class="form-label">Meta Title</label>
            <input type="text" name="meta_title" class="form-control" value="{{ $post->meta_title ?? '' }}">
        </div>

        <div class="col-md-6">
            <label class="form-label">Meta Description</label>
            <textarea name="meta_description" class="form-control" rows="2">{{ $post->meta_description ?? '' }}</textarea>
        </div>

        <div class="col-12">
            <div class="form-check form-switch">
                <input type="hidden" name="is_featured" value="0">
                <input type="checkbox" name="is_featured" class="form-check-input" value="1" {{ isset($post) && $post->is_featured ? 'checked' : '' }}>
                <label class="form-check-label">Featured Post</label>
            </div>
        </div>
    </div>

    <div class="mt-4 text-end">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
        <button type="submit" class="btn btn-primary">
            <i class="bi bi-check-lg"></i> {{ isset($post) ? 'Update' : 'Create' }} Post
        </button>
    </div>
</form>
