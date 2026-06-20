@extends('layouts.admin')

@section('title', isset($brand) ? 'Edit Brand' : 'Create Brand')

@section('content')
<div class="content-header">
    <h4 class="fw-bold mb-0">{{ isset($brand) ? 'Edit Brand' : 'Create Brand' }}</h4>
    <small class="text-muted">{{ isset($brand) ? 'Update brand information' : 'Add a new brand' }}</small>
</div>

<div class="card card-dashboard">
    <div class="card-body">
        <form method="POST" action="{{ isset($brand) ? route('admin.brands.update', $brand->id) : route('admin.brands.store') }}" enctype="multipart/form-data">
            @csrf
            @if(isset($brand))@method('PUT')@endif

            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Name <span class="text-danger">*</span></label>
                    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $brand->name ?? '') }}" required>
                    @error('name')<span class="invalid-feedback">{{ $message }}</span>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label">Slug</label>
                    <input type="text" name="slug" class="form-control" value="{{ old('slug', $brand->slug ?? '') }}" placeholder="Auto-generated if empty">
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
                        <option value="1" {{ (old('status', $brand->status ?? 1) == 1) ? 'selected' : '' }}>Active</option>
                        <option value="0" {{ (old('status', $brand->status ?? 1) == 0) ? 'selected' : '' }}>Inactive</option>
                    </select>
                </div>
                <div class="col-12">
                    <label class="form-label">Description</label>
                    <textarea name="description" class="form-control" rows="3">{{ old('description', $brand->description ?? '') }}</textarea>
                </div>
            </div>

            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-primary px-4">
                    <i class="bi bi-save me-1"></i>{{ isset($brand) ? 'Update Brand' : 'Create Brand' }}
                </button>
                <a href="{{ route('admin.brands.index') }}" class="btn btn-outline-secondary px-4">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
