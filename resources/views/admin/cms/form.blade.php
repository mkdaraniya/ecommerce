@php
    $action = isset($page) ? route('admin.cms.update', $page->id) : route('admin.cms.store');
    $method = isset($page) ? 'PUT' : 'POST';
@endphp
<form action="{{ $action }}" method="POST" class="ajax-form" data-table="cms-table">
    @csrf
    @method($method)
    <input type="hidden" name="_method" value="{{ $method }}">

    <div class="row g-3">
        <div class="col-md-8">
            <label class="form-label">Page Title <span class="text-danger">*</span></label>
            <input type="text" name="title" class="form-control" value="{{ $page->title ?? '' }}" required>
        </div>

        <div class="col-md-4">
            <label class="form-label">Slug</label>
            <input type="text" name="slug" class="form-control" value="{{ $page->slug ?? '' }}">
            <small class="text-muted">Leave empty to auto-generate</small>
        </div>

        <div class="col-md-6">
            <label class="form-label">Meta Title</label>
            <input type="text" name="meta_title" class="form-control" value="{{ $page->meta_title ?? '' }}">
        </div>

        <div class="col-md-3">
            <label class="form-label">Status</label>
            <select name="is_active" class="form-select">
                <option value="1" {{ isset($page) && $page->is_active ? 'selected' : '' }}>Active</option>
                <option value="0" {{ isset($page) && !$page->is_active ? 'selected' : '' }}>Inactive</option>
            </select>
        </div>

        <div class="col-md-3">
            <label class="form-label">Sort Order</label>
            <input type="number" name="sort_order" class="form-control" value="{{ $page->sort_order ?? 0 }}" min="0">
        </div>

        <div class="col-12">
            <label class="form-label">Content <span class="text-danger">*</span></label>
            <textarea name="content" class="form-control" rows="12">{{ $page->content ?? '' }}</textarea>
        </div>

        <div class="col-12">
            <label class="form-label">Meta Description</label>
            <textarea name="meta_description" class="form-control" rows="2">{{ $page->meta_description ?? '' }}</textarea>
        </div>

        <div class="col-12">
            <div class="form-check form-switch">
                <input type="hidden" name="is_visible_in_menu" value="0">
                <input type="checkbox" name="is_visible_in_menu" class="form-check-input" value="1" {{ isset($page) && $page->is_visible_in_menu ? 'checked' : '' }}>
                <label class="form-check-label">Visible in Menu</label>
            </div>
        </div>
    </div>

    <div class="mt-4 text-end">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
        <button type="submit" class="btn btn-primary">
            <i class="bi bi-check-lg"></i> {{ isset($page) ? 'Update' : 'Create' }} Page
        </button>
    </div>
</form>
