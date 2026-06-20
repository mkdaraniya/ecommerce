@extends('layouts.admin')

@section('title', isset($attribute) ? 'Edit Attribute' : 'Create Attribute')

@section('content')
<div class="content-header">
    <h4 class="fw-bold mb-0">{{ isset($attribute) ? 'Edit Attribute' : 'Create Attribute' }}</h4>
    <small class="text-muted">{{ isset($attribute) ? 'Update attribute details' : 'Add a new product attribute' }}</small>
</div>

<div class="card card-dashboard">
    <div class="card-body">
        <form method="POST" action="{{ isset($attribute) ? route('admin.attributes.update', $attribute->id) : route('admin.attributes.store') }}">
            @csrf
            @if(isset($attribute))@method('PUT')@endif

            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Attribute Name <span class="text-danger">*</span></label>
                    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $attribute->name ?? '') }}" required>
                    @error('name')<span class="invalid-feedback">{{ $message }}</span>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label">Type</label>
                    <select name="type" class="form-select">
                        @foreach($types ?? ['text', 'select', 'color', 'image'] as $type)
                            <option value="{{ $type }}" {{ (old('type', $attribute->type ?? '') == $type) ? 'selected' : '' }}>{{ ucfirst($type) }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Status</label>
                    <select name="is_active" class="form-select">
                        <option value="1" {{ (old('is_active', $attribute->is_active ?? 1) == 1) ? 'selected' : '' }}>Active</option>
                        <option value="0" {{ (old('is_active', $attribute->is_active ?? 1) == 0) ? 'selected' : '' }}>Inactive</option>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Sort Order</label>
                    <input type="number" name="sort_order" class="form-control" value="{{ old('sort_order', $attribute->sort_order ?? 0) }}">
                </div>
                <div class="col-12">
                    <label class="form-label">Attribute Values (one per line)</label>
                    <textarea name="values" class="form-control" rows="4" placeholder="Red&#10;Blue&#10;Green">@if(isset($attribute)){{ $attribute->values->pluck('value')->implode("\n") }}@endif</textarea>
                    <small class="text-muted">Enter each value on a new line</small>
                </div>
            </div>

            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-primary px-4">
                    <i class="bi bi-save me-1"></i>{{ isset($attribute) ? 'Update Attribute' : 'Create Attribute' }}
                </button>
                <a href="{{ route('admin.attributes.index') }}" class="btn btn-outline-secondary px-4">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
