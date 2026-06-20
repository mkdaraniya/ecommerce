@extends('layouts.admin')

@section('title', isset($bundle) ? 'Edit Bundle' : 'Create Bundle')

@section('content')
<div class="content-header">
    <h4 class="fw-bold mb-0">{{ isset($bundle) ? 'Edit Bundle' : 'Create Bundle' }}</h4>
    <small class="text-muted">{{ isset($bundle) ? 'Update bundle details' : 'Create a new product bundle' }}</small>
</div>

<div class="card card-dashboard">
    <div class="card-body">
        <form method="POST" action="{{ isset($bundle) ? route('admin.bundles.update', $bundle->id) : route('admin.bundles.store') }}">
            @csrf
            @if(isset($bundle))@method('PUT')@endif

            <div class="row g-3">
                <div class="col-md-8">
                    <label class="form-label">Bundle Name <span class="text-danger">*</span></label>
                    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $bundle->name ?? '') }}" required>
                    @error('name')<span class="invalid-feedback">{{ $message }}</span>@enderror
                </div>
                <div class="col-md-4">
                    <label class="form-label">Status</label>
                    <select name="is_active" class="form-select">
                        <option value="1" {{ (old('is_active', $bundle->is_active ?? 1) == 1) ? 'selected' : '' }}>Active</option>
                        <option value="0" {{ (old('is_active', $bundle->is_active ?? 1) == 0) ? 'selected' : '' }}>Inactive</option>
                    </select>
                </div>
                <div class="col-12">
                    <label class="form-label">Description</label>
                    <textarea name="description" class="form-control" rows="3">{{ old('description', $bundle->description ?? '') }}</textarea>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Discount Type</label>
                    <select name="discount_type" class="form-select">
                        <option value="percentage" {{ (old('discount_type', $bundle->discount_type ?? 'percentage') == 'percentage') ? 'selected' : '' }}>Percentage</option>
                        <option value="fixed" {{ (old('discount_type', $bundle->discount_type ?? '') == 'fixed') ? 'selected' : '' }}>Fixed Amount</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Discount Value <span class="text-danger">*</span></label>
                    <input type="number" step="0.01" name="discount_value" class="form-control @error('discount_value') is-invalid @enderror" value="{{ old('discount_value', $bundle->discount_value ?? '') }}" required>
                    @error('discount_value')<span class="invalid-feedback">{{ $message }}</span>@enderror
                </div>
                <div class="col-md-4">
                    <label class="form-label">End Date</label>
                    <input type="date" name="end_date" class="form-control" value="{{ old('end_date', isset($bundle) && $bundle->end_date ? $bundle->end_date->format('Y-m-d') : '') }}">
                </div>
                <div class="col-12">
                    <label class="form-label">Products in Bundle</label>
                    <select name="products[]" class="form-select" multiple size="8">
                        @foreach($products ?? [] as $product)
                            <option value="{{ $product->id }}" {{ isset($bundle) && $bundle->items->contains('product_id', $product->id) ? 'selected' : '' }}>
                                {{ $product->name }} ({{ number_format($product->price, 2) }})
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-primary px-4">
                    <i class="bi bi-save me-1"></i>{{ isset($bundle) ? 'Update Bundle' : 'Create Bundle' }}
                </button>
                <a href="{{ route('admin.bundles.index') }}" class="btn btn-outline-secondary px-4">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
