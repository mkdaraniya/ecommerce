@php
    $action = isset($slider) ? route('admin.sliders.update', $slider->id) : route('admin.sliders.store');
    $method = isset($slider) ? 'PUT' : 'POST';
@endphp
<form action="{{ $action }}" method="POST" class="ajax-form" data-table="sliders-table" enctype="multipart/form-data">
    @csrf
    @method($method)
    <input type="hidden" name="_method" value="{{ $method }}">

    <div class="row g-3">
        <div class="col-md-8">
            <label class="form-label">Title</label>
            <input type="text" name="title" class="form-control" value="{{ $slider->title ?? '' }}">
        </div>

        <div class="col-md-4">
            <label class="form-label">Sort Order</label>
            <input type="number" name="sort_order" class="form-control" value="{{ $slider->sort_order ?? 0 }}" min="0">
        </div>

        <div class="col-md-6">
            <label class="form-label">Slider Image <span class="text-danger">*</span></label>
            <input type="file" name="image" class="form-control" {{ isset($slider) ? '' : 'required' }}>
            @if(isset($slider) && $slider->image)
                <small class="text-muted">Current: <a href="{{ asset('storage/' . $slider->image) }}" target="_blank">View</a></small>
            @endif
        </div>

        <div class="col-md-3">
            <label class="form-label">Status</label>
            <select name="is_active" class="form-select">
                <option value="1" {{ isset($slider) && $slider->is_active ? 'selected' : '' }}>Active</option>
                <option value="0" {{ isset($slider) && !$slider->is_active ? 'selected' : '' }}>Inactive</option>
            </select>
        </div>

        <div class="col-md-3">
            <label class="form-label">Button Text</label>
            <input type="text" name="button_text" class="form-control" value="{{ $slider->button_text ?? '' }}">
        </div>

        <div class="col-12">
            <label class="form-label">Subtitle</label>
            <textarea name="subtitle" class="form-control" rows="2">{{ $slider->subtitle ?? '' }}</textarea>
        </div>

        <div class="col-12">
            <label class="form-label">Description</label>
            <textarea name="description" class="form-control" rows="2">{{ $slider->description ?? '' }}</textarea>
        </div>

        <div class="col-md-6">
            <label class="form-label">Link URL</label>
            <input type="url" name="link" class="form-control" value="{{ $slider->link ?? '' }}" placeholder="https://...">
        </div>

        <div class="col-md-6">
            <label class="form-label">Video URL</label>
            <input type="url" name="video_url" class="form-control" value="{{ $slider->video_url ?? '' }}" placeholder="https://...">
        </div>

        <div class="col-md-6">
            <label class="form-label">Mobile Image</label>
            <input type="file" name="mobile_image" class="form-control">
            @if(isset($slider) && $slider->mobile_image)
                <small class="text-muted">Current: <a href="{{ asset('storage/' . $slider->mobile_image) }}" target="_blank">View</a></small>
            @endif
        </div>

        <div class="col-md-3">
            <label class="form-label">Starts At</label>
            <input type="datetime-local" name="starts_at" class="form-control" value="{{ isset($slider) && $slider->starts_at ? $slider->starts_at->format('Y-m-d\TH:i') : '' }}">
        </div>

        <div class="col-md-3">
            <label class="form-label">Expires At</label>
            <input type="datetime-local" name="expires_at" class="form-control" value="{{ isset($slider) && $slider->expires_at ? $slider->expires_at->format('Y-m-d\TH:i') : '' }}">
        </div>
    </div>

    <div class="mt-4 text-end">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
        <button type="submit" class="btn btn-primary">
            <i class="bi bi-check-lg"></i> {{ isset($slider) ? 'Update' : 'Create' }} Slider
        </button>
    </div>
</form>
