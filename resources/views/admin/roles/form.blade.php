@extends('layouts.admin')

@section('title', isset($role) ? 'Edit Role' : 'Create Role')

@section('content')
<div class="content-header">
    <h4 class="fw-bold mb-0">{{ isset($role) ? 'Edit Role' : 'Create Role' }}</h4>
    <small class="text-muted">{{ isset($role) ? 'Update role details' : 'Add a new role' }}</small>
</div>

<div class="card card-dashboard">
    <div class="card-body">
        <form method="POST" action="{{ isset($role) ? route('admin.roles.update', $role->id) : route('admin.roles.store') }}">
            @csrf
            @if(isset($role))@method('PUT')@endif

            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Role Name <span class="text-danger">*</span></label>
                    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $role->name ?? '') }}" required>
                    @error('name')<span class="invalid-feedback">{{ $message }}</span>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label">Slug</label>
                    <input type="text" name="slug" class="form-control" value="{{ old('slug', $role->slug ?? '') }}" placeholder="Auto-generated if empty">
                </div>
                <div class="col-12">
                    <label class="fw-semibold mb-2">Permissions</label>
                    <div class="row g-2">
                        @foreach($permissions ?? [] as $permission)
                            <div class="col-md-4">
                                <div class="form-check">
                                    <input type="checkbox" name="permissions[]" class="form-check-input" value="{{ $permission->id }}"
                                        {{ isset($role) && $role->permissions->contains($permission->id) ? 'checked' : '' }}>
                                    <label class="form-check-label small">{{ $permission->name }}</label>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-primary px-4">
                    <i class="bi bi-save me-1"></i>{{ isset($role) ? 'Update Role' : 'Create Role' }}
                </button>
                <a href="{{ route('admin.roles.index') }}" class="btn btn-outline-secondary px-4">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
