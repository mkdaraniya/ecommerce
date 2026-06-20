@extends('layouts.admin')

@section('title', isset($method) ? 'Edit Shipping Method' : 'Create Shipping Method')

@section('content')
<div class="content-header">
    <h4 class="fw-bold mb-0">{{ isset($method) ? 'Edit Shipping Method' : 'Create Shipping Method' }}</h4>
    <small class="text-muted">{{ isset($method) ? 'Update shipping method' : 'Add a new shipping method' }}</small>
</div>

<div class="card card-dashboard">
    <div class="card-body">
        <form method="POST" action="{{ isset($method) ? route('admin.shipping.update', $method->id) : route('admin.shipping.store') }}">
            @csrf
            @if(isset($method))@method('PUT')@endif

            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Method Name <span class="text-danger">*</span></label>
                    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $method->name ?? '') }}" required>
                    @error('name')<span class="invalid-feedback">{{ $message }}</span>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label">Carrier</label>
                    <input type="text" name="carrier" class="form-control" value="{{ old('carrier', $method->carrier ?? '') }}">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Cost <span class="text-danger">*</span></label>
                    <input type="number" step="0.01" name="cost" class="form-control @error('cost') is-invalid @enderror" value="{{ old('cost', $method->cost ?? 0) }}" required>
                    @error('cost')<span class="invalid-feedback">{{ $message }}</span>@enderror
                </div>
                <div class="col-md-4">
                    <label class="form-label">Free Shipping Above</label>
                    <input type="number" step="0.01" name="free_shipping_threshold" class="form-control" value="{{ old('free_shipping_threshold', $method->free_shipping_threshold ?? '') }}">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Est. Delivery (days)</label>
                    <input type="text" name="estimated_days" class="form-control" value="{{ old('estimated_days', $method->estimated_days ?? '') }}" placeholder="e.g. 3-5">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Status</label>
                    <select name="is_active" class="form-select">
                        <option value="1" {{ (old('is_active', $method->is_active ?? 1) == 1) ? 'selected' : '' }}>Active</option>
                        <option value="0" {{ (old('is_active', $method->is_active ?? 1) == 0) ? 'selected' : '' }}>Inactive</option>
                    </select>
                </div>
                <div class="col-12">
                    <label class="form-label">Description</label>
                    <textarea name="description" class="form-control" rows="2">{{ old('description', $method->description ?? '') }}</textarea>
                </div>
            </div>

            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-primary px-4">
                    <i class="bi bi-save me-1"></i>{{ isset($method) ? 'Update Method' : 'Create Method' }}
                </button>
                <a href="{{ route('admin.shipping.index') }}" class="btn btn-outline-secondary px-4">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
