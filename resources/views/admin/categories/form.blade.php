@php
    $action = isset($category) ? route('admin.categories.update', $category->id) : route('admin.categories.store');
    $method = isset($category) ? 'PUT' : 'POST';
@endphp
<form action="{{ $action }}" method="POST" class="ajax-form" data-table="categories-table" enctype="multipart/form-data">
    @csrf
    @method($method)
    <input type="hidden" name="_method" value="{{ $method }}">

    <div class="row g-3">
        <div class="col-md-6">
            <label class="form-label">Name <span class="text-danger">*</span></label>
            <input type="text" name="name" class="form-control" value="{{ $category->name ?? '' }}" required>
        </div>

        <div class="col-md-6">
            <label class="form-label">Slug</label>
            <input type="text" name="slug" class="form-control" value="{{ $category->slug ?? '' }}">
            <small class="text-muted">Leave empty to auto-generate</small>
        </div>

        <div class="col-md-6">
            <label class="form-label">Parent Category</label>
            <select name="parent_id" class="form-select">
                <option value="">None (Root Category)</option>
                @foreach($parentCategories ?? [] as $parent)
                    <option value="{{ $parent->id }}" {{ isset($category) && $category->parent_id == $parent->id ? 'selected' : '' }}>
                        {{ $parent->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="col-md-3">
            <label class="form-label">Display Order</label>
            <input type="number" name="display_order" class="form-control" value="{{ $category->display_order ?? 0 }}" min="0">
        </div>

        <div class="col-md-3">
            <label class="form-label">Status</label>
            <select name="status" class="form-select">
                <option value="1" {{ isset($category) && $category->status ? 'selected' : '' }}>Active</option>
                <option value="0" {{ isset($category) && !$category->status ? 'selected' : '' }}>Inactive</option>
            </select>
        </div>

        <div class="col-12">
            <label class="form-label">Description</label>
            <textarea name="description" class="form-control" rows="3">{{ $category->description ?? '' }}</textarea>
        </div>

        <div class="col-md-6">
            <label class="form-label">Meta Title</label>
            <input type="text" name="meta_title" class="form-control" value="{{ $category->meta_title ?? '' }}">
        </div>

        <div class="col-md-6">
            <label class="form-label">Meta Description</label>
            <textarea name="meta_description" class="form-control" rows="2">{{ $category->meta_description ?? '' }}</textarea>
        </div>

        <div class="col-12">
            <div class="form-check form-switch">
                <input type="hidden" name="is_featured" value="0">
                <input type="checkbox" name="is_featured" class="form-check-input" value="1" {{ isset($category) && $category->is_featured ? 'checked' : '' }}>
                <label class="form-check-label">Featured Category</label>
            </div>
        </div>
    </div>

    <div class="mt-4 text-end">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
        <button type="submit" class="btn btn-primary">
            <i class="bi bi-check-lg"></i> {{ isset($category) ? 'Update' : 'Create' }} Category
        </button>
    </div>
</form>
