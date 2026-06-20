@extends('layouts.vendor')

@section('title', isset($product) ? 'Edit Product' : 'Add Product')

@section('content')
<div class="content-header">
    <h4 class="fw-bold mb-0">{{ isset($product) ? 'Edit Product' : 'Add Product' }}</h4>
    <small class="text-muted">{{ isset($product) ? 'Update your product details' : 'Add a new product to your catalog' }}</small>
</div>

<div class="card card-vendor">
    <div class="card-body">
        <form method="POST" action="{{ isset($product) ? route('vendor.products.update', $product->id) : route('vendor.products.store') }}" enctype="multipart/form-data">
            @csrf
            @if(isset($product))@method('PUT')@endif

            <div class="row g-3">
                <div class="col-12">
                    <label class="form-label">Product Name <span class="text-danger">*</span></label>
                    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $product->name ?? '') }}" required>
                    @error('name')<span class="invalid-feedback">{{ $message }}</span>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label">SKU</label>
                    <input type="text" name="sku" class="form-control" value="{{ old('sku', $product->sku ?? '') }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Price <span class="text-danger">*</span></label>
                    <input type="number" step="0.01" name="price" class="form-control @error('price') is-invalid @enderror" value="{{ old('price', $product->price ?? '') }}" required>
                    @error('price')<span class="invalid-feedback">{{ $message }}</span>@enderror
                </div>
                <div class="col-md-3">
                    <label class="form-label">Compare Price</label>
                    <input type="number" step="0.01" name="compare_price" class="form-control" value="{{ old('compare_price', $product->compare_price ?? '') }}">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Category</label>
                    <select name="category_id" class="form-select">
                        <option value="">Select Category</option>
                        @foreach($categories ?? [] as $cat)
                            <option value="{{ $cat->id }}" {{ (old('category_id', $product->category_id ?? '') == $cat->id) ? 'selected' : '' }}>{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Brand</label>
                    <select name="brand_id" class="form-select">
                        <option value="">Select Brand</option>
                        @foreach($brands ?? [] as $brand)
                            <option value="{{ $brand->id }}" {{ (old('brand_id', $product->brand_id ?? '') == $brand->id) ? 'selected' : '' }}>{{ $brand->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Stock Quantity</label>
                    <input type="number" name="stock" class="form-control" value="{{ old('stock', $product->stock ?? 0) }}">
                </div>
                <div class="col-12">
                    <label class="form-label">Short Description</label>
                    <textarea name="short_description" class="form-control" rows="2">{{ old('short_description', $product->short_description ?? '') }}</textarea>
                </div>
                <div class="col-12">
                    <label class="form-label">Description</label>
                    <textarea name="description" class="form-control @error('description') is-invalid @enderror" rows="6">{{ old('description', $product->description ?? '') }}</textarea>
                    @error('description')<span class="invalid-feedback">{{ $message }}</span>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label">Featured Image</label>
                    <input type="file" name="featured_image" class="form-control">
                    @if(isset($product) && $product->featured_image)
                        <small class="text-muted">Current: <a href="{{ asset($product->featured_image) }}" target="_blank">View</a></small>
                    @endif
                </div>
                <div class="col-md-3">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select">
                        <option value="draft" {{ (old('status', $product->status ?? 'draft') == 'draft') ? 'selected' : '' }}>Draft</option>
                        <option value="active" {{ (old('status', $product->status ?? '') == 'active') ? 'selected' : '' }}>Active</option>
                        <option value="inactive" {{ (old('status', $product->status ?? '') == 'inactive') ? 'selected' : '' }}>Inactive</option>
                    </select>
                </div>
            </div>

            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-primary px-4">
                    <i class="bi bi-save me-1"></i>{{ isset($product) ? 'Update Product' : 'Create Product' }}
                </button>
                <a href="{{ route('vendor.products.index') }}" class="btn btn-outline-secondary px-4">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
