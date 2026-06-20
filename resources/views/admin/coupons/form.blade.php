@extends('layouts.admin')

@section('title', isset($coupon) ? 'Edit Coupon' : 'Create Coupon')

@section('content')
<div class="content-header">
    <h4 class="fw-bold mb-0">{{ isset($coupon) ? 'Edit Coupon' : 'Create Coupon' }}</h4>
    <small class="text-muted">{{ isset($coupon) ? 'Update coupon details' : 'Add a new discount coupon' }}</small>
</div>

<div class="card card-dashboard">
    <div class="card-body">
        <form method="POST" action="{{ isset($coupon) ? route('admin.coupons.update', $coupon->id) : route('admin.coupons.store') }}">
            @csrf
            @if(isset($coupon))@method('PUT')@endif

            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label">Coupon Code <span class="text-danger">*</span></label>
                    <input type="text" name="code" class="form-control @error('code') is-invalid @enderror" value="{{ old('code', $coupon->code ?? '') }}" required>
                    @error('code')<span class="invalid-feedback">{{ $message }}</span>@enderror
                </div>
                <div class="col-md-4">
                    <label class="form-label">Type</label>
                    <select name="type" class="form-select">
                        <option value="fixed" {{ (old('type', $coupon->type ?? '') == 'fixed') ? 'selected' : '' }}>Fixed Amount</option>
                        <option value="percentage" {{ (old('type', $coupon->type ?? '') == 'percentage') ? 'selected' : '' }}>Percentage</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Value <span class="text-danger">*</span></label>
                    <input type="number" step="0.01" name="value" class="form-control @error('value') is-invalid @enderror" value="{{ old('value', $coupon->value ?? '') }}" required>
                    @error('value')<span class="invalid-feedback">{{ $message }}</span>@enderror
                </div>
                <div class="col-md-4">
                    <label class="form-label">Min Order Amount</label>
                    <input type="number" step="0.01" name="min_order_amount" class="form-control" value="{{ old('min_order_amount', $coupon->min_order_amount ?? '') }}">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Max Uses</label>
                    <input type="number" name="max_use" class="form-control" value="{{ old('max_use', $coupon->max_use ?? '') }}" placeholder="Unlimited">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Max Uses Per User</label>
                    <input type="number" name="max_use_per_user" class="form-control" value="{{ old('max_use_per_user', $coupon->max_use_per_user ?? '') }}" placeholder="Unlimited">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Start Date</label>
                    <input type="date" name="start_date" class="form-control" value="{{ old('start_date', isset($coupon) && $coupon->start_date ? $coupon->start_date->format('Y-m-d') : '') }}">
                </div>
                <div class="col-md-4">
                    <label class="form-label">End Date</label>
                    <input type="date" name="end_date" class="form-control" value="{{ old('end_date', isset($coupon) && $coupon->end_date ? $coupon->end_date->format('Y-m-d') : '') }}">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Status</label>
                    <select name="is_active" class="form-select">
                        <option value="1" {{ (old('is_active', $coupon->is_active ?? 1) == 1) ? 'selected' : '' }}>Active</option>
                        <option value="0" {{ (old('is_active', $coupon->is_active ?? 1) == 0) ? 'selected' : '' }}>Inactive</option>
                    </select>
                </div>
                <div class="col-12">
                    <label class="form-label">Applicable Products</label>
                    <select name="products[]" class="form-select" multiple>
                        @foreach($products ?? [] as $product)
                            <option value="{{ $product->id }}" {{ isset($coupon) && $coupon->products->contains($product->id) ? 'selected' : '' }}>
                                {{ $product->name }}
                            </option>
                        @endforeach
                    </select>
                    <small class="text-muted">Leave empty to apply to all products</small>
                </div>
                <div class="col-12">
                    <label class="form-label">Applicable Categories</label>
                    <select name="categories[]" class="form-select" multiple>
                        @foreach($categories ?? [] as $cat)
                            <option value="{{ $cat->id }}" {{ isset($coupon) && $coupon->categories->contains($cat->id) ? 'selected' : '' }}>
                                {{ $cat->name }}
                            </option>
                        @endforeach
                    </select>
                    <small class="text-muted">Leave empty to apply to all categories</small>
                </div>
            </div>

            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-primary px-4">
                    <i class="bi bi-save me-1"></i>{{ isset($coupon) ? 'Update Coupon' : 'Create Coupon' }}
                </button>
                <a href="{{ route('admin.coupons.index') }}" class="btn btn-outline-secondary px-4">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
