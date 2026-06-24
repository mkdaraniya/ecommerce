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
                    <select name="status" class="form-select">
                        <option value="active" {{ (old('status', $bundle->status ?? 'active') == 'active') ? 'selected' : '' }}>Active</option>
                        <option value="inactive" {{ (old('status', $bundle->status ?? 'active') == 'inactive') ? 'selected' : '' }}>Inactive</option>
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
                    <label class="form-label">Products in Bundle <span class="text-danger">*</span></label>
                    <div id="bundleItems">
                        @if(isset($bundle) && $bundle->items->count() > 0)
                            @foreach($bundle->items as $bi)
                                <div class="row g-2 mb-2 bundle-item">
                                    <div class="col-md-8">
                                        <select name="items[{{ $loop->index }}][product_id]" class="form-select" required>
                                            <option value="">Select Product</option>
                                            @foreach($products ?? [] as $product)
                                                <option value="{{ $product->id }}" {{ $bi->product_id == $product->id ? 'selected' : '' }}>{{ $product->name }} ({{ number_format($product->price, 2) }})</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-3">
                                        <input type="number" name="items[{{ $loop->index }}][quantity]" class="form-control" value="{{ $bi->quantity }}" min="1" placeholder="Qty">
                                    </div>
                                    <div class="col-md-1 d-flex align-items-center">
                                        <button type="button" class="btn btn-outline-danger btn-sm remove-item">&times;</button>
                                    </div>
                                </div>
                            @endforeach
                        @else
                            <div class="row g-2 mb-2 bundle-item">
                                <div class="col-md-8">
                                    <select name="items[0][product_id]" class="form-select" required>
                                        <option value="">Select Product</option>
                                        @foreach($products ?? [] as $product)
                                            <option value="{{ $product->id }}">{{ $product->name }} ({{ number_format($product->price, 2) }})</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <input type="number" name="items[0][quantity]" class="form-control" value="1" min="1" placeholder="Qty">
                                </div>
                                <div class="col-md-1 d-flex align-items-center">
                                    <button type="button" class="btn btn-outline-danger btn-sm remove-item">&times;</button>
                                </div>
                            </div>
                        @endif
                    </div>
                    <button type="button" class="btn btn-sm btn-outline-primary mt-1" id="addBundleItem">
                        <i class="bi bi-plus-circle me-1"></i>Add Product
                    </button>
                    @error('items')<span class="invalid-feedback d-block">{{ $message }}</span>@enderror
                    @error('items.*.product_id')<span class="invalid-feedback d-block">{{ $message }}</span>@enderror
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

@push('scripts')
<script>
    var productOptions = '<option value="">Select Product</option>';
    @foreach($products ?? [] as $product)
        productOptions += '<option value="{{ $product->id }}">{{ $product->name }} ({{ number_format($product->price, 2) }})<\/option>';
    @endforeach

    document.getElementById('addBundleItem')?.addEventListener('click', function() {
        var container = document.getElementById('bundleItems');
        var index = container.querySelectorAll('.bundle-item').length;
        var html = '<div class="row g-2 mb-2 bundle-item">' +
            '<div class="col-md-8">' +
            '<select name="items[' + index + '][product_id]" class="form-select" required>' + productOptions + '</select>' +
            '</div>' +
            '<div class="col-md-3">' +
            '<input type="number" name="items[' + index + '][quantity]" class="form-control" value="1" min="1" placeholder="Qty">' +
            '</div>' +
            '<div class="col-md-1 d-flex align-items-center">' +
            '<button type="button" class="btn btn-outline-danger btn-sm remove-item">&times;<\/button>' +
            '</div>' +
            '</div>';
        container.insertAdjacentHTML('beforeend', html);
    });

    document.addEventListener('click', function(e) {
        if (e.target.classList.contains('remove-item')) {
            var row = e.target.closest('.bundle-item');
            if (document.querySelectorAll('.bundle-item').length > 1) {
                row.remove();
            }
        }
    });
</script>
@endpush
