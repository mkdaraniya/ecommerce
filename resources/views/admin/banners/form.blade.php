@php
    $action = isset($banner) ? route('admin.banners.update', $banner->id) : route('admin.banners.store');
    $method = isset($banner) ? 'PUT' : 'POST';
@endphp
<form action="{{ $action }}" method="POST" class="ajax-form" data-table="banners-table" enctype="multipart/form-data">
    @csrf
    @method($method)
    <input type="hidden" name="_method" value="{{ $method }}">

    <div class="row g-3">
        <div class="col-md-8">
            <label class="form-label">Title</label>
            <input type="text" name="title" class="form-control" value="{{ $banner->title ?? '' }}">
        </div>

        <div class="col-md-4">
            <label class="form-label">Position <span class="text-danger">*</span></label>
            <select name="position" class="form-select" required>
                <option value="">Select Position</option>
                @foreach($positions ?? [] as $pos)
                    <option value="{{ $pos }}" {{ isset($banner) && $banner->position == $pos ? 'selected' : '' }}>{{ ucfirst(str_replace('_', ' ', $pos)) }}</option>
                @endforeach
            </select>
        </div>

        <div class="col-md-6">
            <label class="form-label">Banner Image <span class="text-danger">*</span></label>
            <input type="file" name="image" class="form-control" {{ isset($banner) ? '' : 'required' }}>
            @if(isset($banner) && $banner->image)
                <small class="text-muted">Current: <a href="{{ asset('storage/' . $banner->image) }}" target="_blank">View</a></small>
            @endif
        </div>

        <div class="col-md-3">
            <label class="form-label">Sort Order</label>
            <input type="number" name="sort_order" class="form-control" value="{{ $banner->sort_order ?? 0 }}" min="0">
        </div>

        <div class="col-md-3">
            <label class="form-label">Status</label>
            <select name="is_active" class="form-select">
                <option value="1" {{ isset($banner) && $banner->is_active ? 'selected' : '' }}>Active</option>
                <option value="0" {{ isset($banner) && !$banner->is_active ? 'selected' : '' }}>Inactive</option>
            </select>
        </div>

        <div class="col-12">
            <label class="form-label">Subtitle</label>
            <input type="text" name="subtitle" class="form-control" value="{{ $banner->subtitle ?? '' }}">
        </div>

        <div class="col-12">
            <label class="form-label">Description</label>
            <textarea name="description" class="form-control" rows="2">{{ $banner->description ?? '' }}</textarea>
        </div>

        <div class="col-md-6">
            <label class="form-label">Link URL</label>
            <input type="url" name="link" class="form-control" value="{{ $banner->link ?? '' }}" placeholder="https://...">
        </div>

        <div class="col-md-6">
            <label class="form-label">Button Text</label>
            <input type="text" name="button_text" class="form-control" value="{{ $banner->button_text ?? '' }}">
        </div>

        <div class="col-md-6">
            <label class="form-label">Mobile Image</label>
            <input type="file" name="mobile_image" class="form-control">
            @if(isset($banner) && $banner->mobile_image)
                <small class="text-muted">Current: <a href="{{ asset('storage/' . $banner->mobile_image) }}" target="_blank">View</a></small>
            @endif
        </div>

        <div class="col-md-3">
            <label class="form-label">Starts At</label>
            <input type="datetime-local" name="starts_at" class="form-control" value="{{ isset($banner) && $banner->starts_at ? $banner->starts_at->format('Y-m-d\TH:i') : '' }}">
        </div>

        <div class="col-md-3">
            <label class="form-label">Expires At</label>
            <input type="datetime-local" name="expires_at" class="form-control" value="{{ isset($banner) && $banner->expires_at ? $banner->expires_at->format('Y-m-d\TH:i') : '' }}">
        </div>
    </div>

    <div class="mt-4 text-end">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
        <button type="submit" class="btn btn-primary">
            <i class="bi bi-check-lg"></i> {{ isset($banner) ? 'Update' : 'Create' }} Banner
        </button>
    </div>
</form>
