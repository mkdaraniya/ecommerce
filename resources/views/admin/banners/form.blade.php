@extends('layouts.admin')

@section('title', isset($banner) ? 'Edit Banner' : 'Create Banner')

@section('content')
<div class="content-header">
    <h4 class="fw-bold mb-0">{{ isset($banner) ? 'Edit Banner' : 'Create Banner' }}</h4>
    <small class="text-muted">{{ isset($banner) ? 'Update banner details' : 'Add a new promotional banner' }}</small>
</div>

<div class="card card-dashboard">
    <div class="card-body">
        <form method="POST" action="{{ isset($banner) ? route('admin.banners.update', $banner->id) : route('admin.banners.store') }}" enctype="multipart/form-data">
            @csrf
            @if(isset($banner))@method('PUT')@endif

            <div class="row g-3">
                <div class="col-md-8">
                    <label class="form-label">Title</label>
                    <input type="text" name="title" class="form-control" value="{{ old('title', $banner->title ?? '') }}">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Position</label>
                    <select name="position" class="form-select">
                        @foreach($positions ?? [] as $pos)
                            <option value="{{ $pos }}" {{ (old('position', $banner->position ?? '') == $pos) ? 'selected' : '' }}>{{ ucfirst($pos) }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Banner Image <span class="text-danger">*</span></label>
                    <input type="file" name="image" class="form-control @error('image') is-invalid @enderror" {{ isset($banner) ? '' : 'required' }}>
                    @error('image')<span class="invalid-feedback">{{ $message }}</span>@enderror
                    @if(isset($banner) && $banner->image)
                        <small class="text-muted">Current: <a href="{{ asset($banner->image) }}" target="_blank">View</a></small>
                    @endif
                </div>
                <div class="col-md-3">
                    <label class="form-label">Sort Order</label>
                    <input type="number" name="sort_order" class="form-control" value="{{ old('sort_order', $banner->sort_order ?? 0) }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Status</label>
                    <select name="is_active" class="form-select">
                        <option value="1" {{ (old('is_active', $banner->is_active ?? 1) == 1) ? 'selected' : '' }}>Active</option>
                        <option value="0" {{ (old('is_active', $banner->is_active ?? 1) == 0) ? 'selected' : '' }}>Inactive</option>
                    </select>
                </div>
                <div class="col-12">
                    <label class="form-label">Link URL</label>
                    <input type="url" name="link_url" class="form-control" value="{{ old('link_url', $banner->link_url ?? '') }}" placeholder="https://...">
                </div>
            </div>

            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-primary px-4">
                    <i class="bi bi-save me-1"></i>{{ isset($banner) ? 'Update Banner' : 'Create Banner' }}
                </button>
                <a href="{{ route('admin.banners.index') }}" class="btn btn-outline-secondary px-4">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
