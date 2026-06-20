@extends('layouts.admin')

@section('title', isset($slider) ? 'Edit Slider' : 'Create Slider')

@section('content')
<div class="content-header">
    <h4 class="fw-bold mb-0">{{ isset($slider) ? 'Edit Slider' : 'Create Slider' }}</h4>
    <small class="text-muted">{{ isset($slider) ? 'Update slider details' : 'Add a new homepage slider' }}</small>
</div>

<div class="card card-dashboard">
    <div class="card-body">
        <form method="POST" action="{{ isset($slider) ? route('admin.sliders.update', $slider->id) : route('admin.sliders.store') }}" enctype="multipart/form-data">
            @csrf
            @if(isset($slider))@method('PUT')@endif

            <div class="row g-3">
                <div class="col-md-8">
                    <label class="form-label">Title</label>
                    <input type="text" name="title" class="form-control" value="{{ old('title', $slider->title ?? '') }}">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Sort Order</label>
                    <input type="number" name="sort_order" class="form-control" value="{{ old('sort_order', $slider->sort_order ?? 0) }}">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Slider Image <span class="text-danger">*</span></label>
                    <input type="file" name="image" class="form-control @error('image') is-invalid @enderror" {{ isset($slider) ? '' : 'required' }}>
                    @error('image')<span class="invalid-feedback">{{ $message }}</span>@enderror
                    @if(isset($slider) && $slider->image)
                        <small class="text-muted">Current: <a href="{{ asset($slider->image) }}" target="_blank">View</a></small>
                    @endif
                </div>
                <div class="col-md-3">
                    <label class="form-label">Status</label>
                    <select name="is_active" class="form-select">
                        <option value="1" {{ (old('is_active', $slider->is_active ?? 1) == 1) ? 'selected' : '' }}>Active</option>
                        <option value="0" {{ (old('is_active', $slider->is_active ?? 1) == 0) ? 'selected' : '' }}>Inactive</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Button Text</label>
                    <input type="text" name="button_text" class="form-control" value="{{ old('button_text', $slider->button_text ?? '') }}">
                </div>
                <div class="col-12">
                    <label class="form-label">Link URL</label>
                    <input type="url" name="link_url" class="form-control" value="{{ old('link_url', $slider->link_url ?? '') }}" placeholder="https://...">
                </div>
                <div class="col-12">
                    <label class="form-label">Subtitle</label>
                    <textarea name="subtitle" class="form-control" rows="2">{{ old('subtitle', $slider->subtitle ?? '') }}</textarea>
                </div>
            </div>

            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-primary px-4">
                    <i class="bi bi-save me-1"></i>{{ isset($slider) ? 'Update Slider' : 'Create Slider' }}
                </button>
                <a href="{{ route('admin.sliders.index') }}" class="btn btn-outline-secondary px-4">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
