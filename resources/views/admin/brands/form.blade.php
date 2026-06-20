@php
    $action = isset($brand) ? route('admin.brands.update', $brand->id) : route('admin.brands.store');
    $method = isset($brand) ? 'PUT' : 'POST';
@endphp
<form action="{{ $action }}" method="POST" class="ajax-form" data-table="brands-table" enctype="multipart/form-data">
    @csrf
    @method($method)
    <input type="hidden" name="_method" value="{{ $method }}">

    <div class="row g-3">
        <div class="col-md-6">
            <label class="form-label">Name <span class="text-danger">*</span></label>
            <input type="text" name="name" class="form-control" value="{{ $brand->name ?? '' }}" required>
        </div>
        <div class="col-md-6">
            <label class="form-label">Slug</label>
            <input type="text" name="slug" class="form-control" value="{{ $brand->slug ?? '' }}" placeholder="Auto-generated if empty">
        </div>
        <div class="col-md-6">
            <label class="form-label">Logo</label>
            <input type="file" name="logo" class="form-control">
            @if(isset($brand) && $brand->logo)
                <small class="text-muted">Current: <a href="{{ asset($brand->logo) }}" target="_blank">View</a></small>
            @endif
        </div>
        <div class="col-md-6">
            <label class="form-label">Status</label>
            <select name="status" class="form-select">
                <option value="1" {{ !isset($brand) || $brand->status ? 'selected' : '' }}>Active</option>
                <option value="0" {{ isset($brand) && !$brand->status ? 'selected' : '' }}>Inactive</option>
            </select>
        </div>
        <div class="col-12">
            <label class="form-label">Description</label>
            <textarea name="description" class="form-control" rows="3">{{ $brand->description ?? '' }}</textarea>
        </div>
    </div>

    <div class="mt-4 text-end">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
        <button type="submit" class="btn btn-primary">
            <i class="bi bi-check-lg"></i> {{ isset($brand) ? 'Update' : 'Create' }} Brand
        </button>
    </div>
</form>
