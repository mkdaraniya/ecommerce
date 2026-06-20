@extends('layouts.admin')

@section('title', isset($permission) ? 'Edit Permission' : 'Create Permission')

@section('content')
<div class="content-header">
    <h4 class="fw-bold mb-0">{{ isset($permission) ? 'Edit Permission' : 'Create Permission' }}</h4>
    <small class="text-muted">{{ isset($permission) ? 'Update permission details' : 'Add a new permission' }}</small>
</div>

<div class="card card-dashboard">
    <div class="card-body">
        <form method="POST" action="{{ isset($permission) ? route('admin.permissions.update', $permission->id) : route('admin.permissions.store') }}">
            @csrf
            @if(isset($permission))@method('PUT')@endif

            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Name <span class="text-danger">*</span></label>
                    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $permission->name ?? '') }}" required>
                    @error('name')<span class="invalid-feedback">{{ $message }}</span>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label">Slug</label>
                    <input type="text" name="slug" class="form-control" value="{{ old('slug', $permission->slug ?? '') }}" placeholder="Auto-generated if empty">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Module</label>
                    <select name="module" class="form-select">
                        @foreach($modules ?? ['General', 'Users', 'Products', 'Orders', 'Vendors', 'Content', 'System'] as $module)
                            <option value="{{ $module }}" {{ (old('module', $permission->module ?? '') == $module) ? 'selected' : '' }}>{{ $module }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-12">
                    <label class="form-label">Description</label>
                    <textarea name="description" class="form-control" rows="2">{{ old('description', $permission->description ?? '') }}</textarea>
                </div>
            </div>

            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-primary px-4">
                    <i class="bi bi-save me-1"></i>{{ isset($permission) ? 'Update Permission' : 'Create Permission' }}
                </button>
                <a href="{{ route('admin.permissions.index') }}" class="btn btn-outline-secondary px-4">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
