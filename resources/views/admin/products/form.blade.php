@extends('layouts.admin')

@section('title', isset($product) ? 'Edit Product' : 'Create Product')

@section('content')
    <div class="content-header">
        <h4 class="fw-bold mb-0">{{ isset($product) ? 'Edit Product' : 'Create Product' }}</h4>
        <small class="text-muted">{{ isset($product) ? 'Update product details' : 'Add a new product to the marketplace' }}</small>
    </div>

    <form method="POST" action="{{ isset($product) ? route('admin.products.update', $product->id) : route('admin.products.store') }}"
          enctype="multipart/form-data" id="productForm">
        @csrf
        @if(isset($product))@method('PUT')@endif

        <div class="row g-3">
            <div class="col-lg-8">
                <div class="card card-dashboard mb-3">
                    <div class="card-header bg-white"><h6 class="mb-0 fw-bold">Basic Information</h6></div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-12">
                                <label class="form-label">Product Name</label>
                                <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                                    value="{{ old('name', $product->name ?? '') }}" required>
                                @error('name')<span class="invalid-feedback">{{ $message }}</span>@enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Slug</label>
                                <input type="text" name="slug" class="form-control" value="{{ old('slug', $product->slug ?? '') }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">SKU</label>
                                <input type="text" name="sku" class="form-control" value="{{ old('sku', $product->sku ?? '') }}">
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
                        </div>
                    </div>
                </div>

                <div class="card card-dashboard mb-3">
                    <div class="card-header bg-white"><h6 class="mb-0 fw-bold">Media</h6></div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label">Featured Image</label>
                            <input type="file" name="featured_image" class="form-control">
                            @if(isset($product) && $product->featured_image)
                                <div class="mt-2">
                                    <img src="{{ asset($product->featured_image) }}" class="rounded" style="max-height:100px;">
                                </div>
                            @endif
                        </div>
                        <div>
                            <label class="form-label">Additional Images</label>
                            <input type="file" name="images[]" class="form-control" multiple>
                            @if(isset($product) && $product->images->count() > 0)
                                <div class="d-flex gap-2 mt-2">
                                    @foreach($product->images as $img)
                                        <img src="{{ asset($img->path) }}" class="rounded" style="width:60px;height:60px;object-fit:cover;">
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="card card-dashboard mb-3">
                    <div class="card-header bg-white"><h6 class="mb-0 fw-bold">Pricing</h6></div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-4">
                                <label class="form-label">Selling Price</label>
                                <div class="input-group">
                                    <span class="input-group-text">{{ config('settings.currency', '$') }}</span>
                                    <input type="number" step="0.01" name="selling_price" class="form-control @error('selling_price') is-invalid @enderror"
                                        value="{{ old('selling_price', $product->selling_price ?? '') }}" required>
                                </div>
                                @error('selling_price')<span class="invalid-feedback">{{ $message }}</span>@enderror
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Compare Price</label>
                                <div class="input-group">
                                    <span class="input-group-text">{{ config('settings.currency', '$') }}</span>
                                    <input type="number" step="0.01" name="compare_price" class="form-control"
                                        value="{{ old('compare_price', $product->compare_price ?? '') }}">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Cost Price</label>
                                <div class="input-group">
                                    <span class="input-group-text">{{ config('settings.currency', '$') }}</span>
                                    <input type="number" step="0.01" name="cost_price" class="form-control"
                                        value="{{ old('cost_price', $product->cost_price ?? '') }}">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card card-dashboard mb-3">
                    <div class="card-header bg-white"><h6 class="mb-0 fw-bold">Inventory</h6></div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-4">
                                <label class="form-label">Stock Quantity</label>
                                <input type="number" name="stock" class="form-control" value="{{ old('stock', $product->stock ?? 0) }}">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Low Stock Threshold</label>
                                <input type="number" name="low_stock_threshold" class="form-control" value="{{ old('low_stock_threshold', $product->low_stock_threshold ?? 5) }}">
                            </div>
                            <div class="col-md-4 d-flex align-items-end">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="track_stock" id="trackStock" value="1"
                                        {{ old('track_stock', $product->track_stock ?? true) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="trackStock">Track Stock</label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card card-dashboard mb-3">
                    <div class="card-header bg-white"><h6 class="mb-0 fw-bold">Attributes & Variants</h6></div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label">Attributes</label>
                            <div id="attributesContainer">
                                @if(isset($product) && $product->attributes->count() > 0)
                                    @foreach($product->attributes->groupBy('name') as $attrName => $attrs)
                                        <div class="row g-2 mb-2 attribute-row">
                                            <div class="col-md-3">
                                                <input type="text" name="attribute_names[]" class="form-control form-control-sm" value="{{ $attrName }}" placeholder="Name (e.g. Size)">
                                            </div>
                                            <div class="col-md-7">
                                                <input type="text" name="attribute_values[]" class="form-control form-control-sm" value="{{ $attrs->pluck('value')->implode(', ') }}" placeholder="Values (comma separated)">
                                            </div>
                                            <div class="col-md-2">
                                                <button type="button" class="btn btn-sm btn-outline-danger remove-attribute"><i class="bi bi-trash"></i></button>
                                            </div>
                                        </div>
                                    @endforeach
                                @endif
                                <div class="row g-2 mb-2 attribute-row">
                                    <div class="col-md-3">
                                        <input type="text" name="attribute_names[]" class="form-control form-control-sm" placeholder="Name (e.g. Size)">
                                    </div>
                                    <div class="col-md-7">
                                        <input type="text" name="attribute_values[]" class="form-control form-control-sm" placeholder="Values (comma separated)">
                                    </div>
                                    <div class="col-md-2">
                                        <button type="button" class="btn btn-sm btn-outline-danger remove-attribute"><i class="bi bi-trash"></i></button>
                                    </div>
                                </div>
                            </div>
                            <button type="button" class="btn btn-sm btn-outline-primary mt-2" id="addAttribute">
                                <i class="bi bi-plus me-1"></i>Add Attribute
                            </button>
                        </div>

                        <hr>
                        <div class="form-check form-switch mb-3">
                            <input class="form-check-input" type="checkbox" name="has_variants" id="hasVariants" value="1"
                                {{ old('has_variants', $product->has_variants ?? false) ? 'checked' : '' }}>
                            <label class="form-check-label fw-semibold" for="hasVariants">This product has variants</label>
                        </div>

                        <div id="variantsSection" class="{{ (old('has_variants', $product->has_variants ?? false)) ? '' : 'd-none' }}">
                            <label class="form-label">Variants (JSON format with price, stock, sku)</label>
                            <textarea name="variants" class="form-control font-monospace" rows="4" placeholder='[{"name":"Red / S","price":29.99,"stock":10,"sku":"RED-S"}]'>{{ old('variants', $product->variants ?? '') }}</textarea>
                        </div>
                    </div>
                </div>

                <div class="card card-dashboard mb-3">
                    <div class="card-header bg-white"><h6 class="mb-0 fw-bold">SEO</h6></div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Meta Title</label>
                                <input type="text" name="meta_title" class="form-control" value="{{ old('meta_title', $product->meta_title ?? '') }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Meta Keywords</label>
                                <input type="text" name="meta_keywords" class="form-control" value="{{ old('meta_keywords', $product->meta_keywords ?? '') }}">
                            </div>
                            <div class="col-12">
                                <label class="form-label">Meta Description</label>
                                <textarea name="meta_description" class="form-control" rows="2">{{ old('meta_description', $product->meta_description ?? '') }}</textarea>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card card-dashboard mb-3">
                    <div class="card-header bg-white"><h6 class="mb-0 fw-bold">Status</h6></div>
                    <div class="card-body">
                        <select name="status" class="form-select">
                            <option value="draft" {{ old('status', $product->status ?? '') == 'draft' ? 'selected' : '' }}>Draft</option>
                            <option value="active" {{ old('status', $product->status ?? '') == 'active' ? 'selected' : '' }}>Active</option>
                            <option value="inactive" {{ old('status', $product->status ?? '') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                        </select>
                    </div>
                </div>

                <div class="card card-dashboard mb-3">
                    <div class="card-header bg-white"><h6 class="mb-0 fw-bold">Organization</h6></div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label">Category</label>
                            <select name="category_id" class="form-select @error('category_id') is-invalid @enderror">
                                <option value="">Select Category</option>
                                @foreach($categories ?? [] as $cat)
                                    <option value="{{ $cat->id }}" {{ old('category_id', $product->category_id ?? '') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Brand</label>
                            <select name="brand_id" class="form-select">
                                <option value="">Select Brand</option>
                                @foreach($brands ?? [] as $brand)
                                    <option value="{{ $brand->id }}" {{ old('brand_id', $product->brand_id ?? '') == $brand->id ? 'selected' : '' }}>{{ $brand->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Vendor</label>
                            <select name="vendor_id" class="form-select">
                                <option value="">Admin Product</option>
                                @foreach($vendors ?? [] as $vendor)
                                    <option value="{{ $vendor->id }}" {{ old('vendor_id', $product->vendor_id ?? '') == $vendor->id ? 'selected' : '' }}>{{ $vendor->store_name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Tags</label>
                            <input type="text" name="tags" class="form-control" value="{{ old('tags', $product->tags ?? '') }}" placeholder="Comma separated">
                        </div>
                    </div>
                </div>

                <div class="card card-dashboard mb-3">
                    <div class="card-header bg-white"><h6 class="mb-0 fw-bold">Badges</h6></div>
                    <div class="card-body">
                        <div class="form-check mb-2">
                            <input class="form-check-input" type="checkbox" name="is_featured" id="isFeatured" value="1"
                                {{ old('is_featured', $product->is_featured ?? false) ? 'checked' : '' }}>
                            <label class="form-check-label" for="isFeatured">Featured Product</label>
                        </div>
                        <div class="form-check mb-2">
                            <input class="form-check-input" type="checkbox" name="is_new" id="isNew" value="1"
                                {{ old('is_new', $product->is_new ?? false) ? 'checked' : '' }}>
                            <label class="form-check-label" for="isNew">New Product</label>
                        </div>
                        <div class="form-check mb-2">
                            <input class="form-check-input" type="checkbox" name="is_bestseller" id="isBestseller" value="1"
                                {{ old('is_bestseller', $product->is_bestseller ?? false) ? 'checked' : '' }}>
                            <label class="form-check-label" for="isBestseller">Best Seller</label>
                        </div>
                    </div>
                </div>

                <div class="card card-dashboard mb-3">
                    <div class="card-header bg-white"><h6 class="mb-0 fw-bold">Shipping</h6></div>
                    <div class="card-body">
                        <div class="row g-2">
                            <div class="col-6">
                                <label class="form-label small">Weight (kg)</label>
                                <input type="number" step="0.01" name="weight" class="form-control" value="{{ old('weight', $product->weight ?? '') }}">
                            </div>
                            <div class="col-6">
                                <label class="form-label small">Dimensions</label>
                                <input type="text" name="dimensions" class="form-control" value="{{ old('dimensions', $product->dimensions ?? '') }}" placeholder="LxWxH">
                            </div>
                        </div>
                    </div>
                </div>

                <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-primary btn-lg">
                        <i class="bi bi-save me-1"></i>{{ isset($product) ? 'Update Product' : 'Create Product' }}
                    </button>
                    <a href="{{ route('admin.products.index') }}" class="btn btn-outline-secondary">Cancel</a>
                </div>
            </div>
        </div>
    </form>
@endsection

@section('scripts')
    <script>
        document.getElementById('addAttribute')?.addEventListener('click', function() {
            let container = document.getElementById('attributesContainer');
            let row = document.createElement('div');
            row.className = 'row g-2 mb-2 attribute-row';
            row.innerHTML = `
                <div class="col-md-3">
                    <input type="text" name="attribute_names[]" class="form-control form-control-sm" placeholder="Name">
                </div>
                <div class="col-md-7">
                    <input type="text" name="attribute_values[]" class="form-control form-control-sm" placeholder="Values (comma separated)">
                </div>
                <div class="col-md-2">
                    <button type="button" class="btn btn-sm btn-outline-danger remove-attribute"><i class="bi bi-trash"></i></button>
                </div>`;
            container.appendChild(row);
            row.querySelector('.remove-attribute').addEventListener('click', function() { row.remove(); });
        });

        document.querySelectorAll('.remove-attribute').forEach(btn => {
            btn.addEventListener('click', function() { this.closest('.attribute-row').remove(); });
        });

        document.getElementById('hasVariants')?.addEventListener('change', function() {
            document.getElementById('variantsSection').classList.toggle('d-none', !this.checked);
        });
    </script>
@endsection
