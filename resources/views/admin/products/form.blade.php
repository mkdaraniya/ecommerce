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
                                <input type="text" name="slug" class="form-control" value="{{ old('slug', $product->slug ?? '') }}" placeholder="e.g. my-product-name">
                                <small class="text-muted">Leave empty to auto-generate from product name</small>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">SKU</label>
                                <input type="text" name="sku" class="form-control" value="{{ old('sku', $product->sku ?? '') }}" placeholder="e.g. IPHN-15-BLK-256">
                                <small class="text-muted">Unique product identifier. Example: <code>IPHN-15-BLK-256</code></small>
                            </div>
                            <div class="col-12">
                                <label class="form-label">Short Description</label>
                                <textarea name="short_description" class="form-control" rows="2" placeholder="Brief product summary shown in listings (max 200 chars recommended)">{{ old('short_description', $product->short_description ?? '') }}</textarea>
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
                            <input type="file" name="featured_image" id="featuredImage" class="form-control">
                            @if(isset($product) && $product->default_image)
                                @php $featImg = $product->images()->where('is_default', true)->first(); @endphp
                                @if($featImg)
                                <div class="mt-2 d-flex align-items-start gap-2">
                                    <img src="{{ $product->default_image }}" class="rounded" style="max-height:100px;">
                                    <button type="button" class="btn btn-sm btn-outline-danger"
                                        data-confirm-delete
                                        data-url="{{ route('admin.products.image.delete', $featImg->id) }}"
                                        data-message="Delete this image?">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </div>
                                @endif
                            @endif
                        </div>
                        <div>
                            <label class="form-label">Additional Images</label>
                            <input type="file" name="images[]" id="additionalImages" class="form-control" multiple>
                            @if(isset($product) && $product->images->count() > 0)
                                <div class="d-flex gap-2 mt-2 flex-wrap">
                                    @foreach($product->images->where('is_default', false) as $img)
                                        <div class="position-relative">
                                            <img src="{{ $img->image_url }}" class="rounded border" style="width:60px;height:60px;object-fit:cover;">
                                            <button type="button" class="btn btn-sm btn-outline-danger rounded-circle p-0 position-absolute top-0 end-0"
                                                style="width:18px;height:18px;font-size:9px;line-height:18px;"
                                                data-confirm-delete
                                                data-url="{{ route('admin.products.image.delete', $img->id) }}"
                                                data-message="Delete this image?">
                                                <i class="bi bi-x"></i>
                                            </button>
                                        </div>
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
                                    <input type="number" step="0.01" name="price" class="form-control @error('price') is-invalid @enderror"
                                        value="{{ old('price', $product->price ?? '') }}" required>
                                </div>
                                @error('price')<span class="invalid-feedback">{{ $message }}</span>@enderror
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Compare Price</label>
                                <div class="input-group">
                                    <span class="input-group-text">{{ config('settings.currency', '$') }}</span>
                                    <input type="number" step="0.01" name="compare_price" class="form-control"
                                        value="{{ old('compare_price', $product->compare_price ?? '') }}">
                                </div>
                                <small class="text-muted">Original/retail price — shown with strikethrough to highlight discount</small>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Cost Price</label>
                                <div class="input-group">
                                    <span class="input-group-text">{{ config('settings.currency', '$') }}</span>
                                    <input type="number" step="0.01" name="cost_price" class="form-control"
                                        value="{{ old('cost_price', $product->cost_price ?? '') }}">
                                </div>
                                <small class="text-muted">Your purchase cost (not visible to customers). Used for profit calculation.</small>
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
                                <input type="number" name="stock_quantity" class="form-control" value="{{ old('stock_quantity', $product->stock_qty ?? 0) }}" placeholder="0">
                                <small class="text-muted">Current available stock count. Set to 0 for out-of-stock items.</small>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Low Stock Threshold</label>
                                <input type="number" name="low_stock_threshold" class="form-control" value="{{ old('low_stock_threshold', $product->low_stock_threshold ?? 5) }}" placeholder="5">
                                <small class="text-muted">Get notified when stock reaches or drops below this number</small>
                            </div>
                            <div class="col-md-4 d-flex align-items-end">
                                <div class="form-check">
                                    <input type="hidden" name="track_inventory" value="0">
                                    <input class="form-check-input" type="checkbox" name="track_inventory" id="trackStock" value="1"
                                        {{ old('track_inventory', $product->is_stock_tracked ?? true) ? 'checked' : '' }}>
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
                            <small class="text-muted d-block mb-2">Select product attributes from the global list. Managed in <a href="{{ route('admin.attributes.index') }}" target="_blank">Attributes</a>.</small>
                            @php
                                $globalAttributes = \App\Models\Attribute::active()->with('values')->orderBy('display_order')->get();
                                $productAttrIds = isset($product) ? $product->attributes->pluck('attribute_id')->toArray() : [];
                                $productAttrMap = isset($product) ? $product->attributes->keyBy('attribute_id') : collect();
                            @endphp
                            <div id="attributesContainer">
                                @foreach($globalAttributes as $globalAttr)
                                    @php
                                        $selectedIds = [];
                                        $usedForVariations = false;
                                        if ($pa = $productAttrMap->get($globalAttr->id)) {
                                            $selectedIds = $pa->values->pluck('attribute_value_id')->toArray();
                                            $usedForVariations = $pa->is_used_for_variations;
                                        }
                                    @endphp
                                    <div class="card mb-2 border">
                                        <div class="card-header bg-light py-2 d-flex justify-content-between align-items-center">
                                            <div class="form-check">
                                                <input class="form-check-input attribute-select" type="checkbox" name="selected_attributes[]" value="{{ $globalAttr->id }}"
                                                    id="attr_{{ $globalAttr->id }}" {{ in_array($globalAttr->id, $productAttrIds) ? 'checked' : '' }}>
                                                <label class="form-check-label fw-semibold small" for="attr_{{ $globalAttr->id }}">
                                                    {{ $globalAttr->name }}
                                                    @if($globalAttr->is_filterable)
                                                        <span class="badge bg-info ms-1">Filterable</span>
                                                    @endif
                                                </label>
                                            </div>
                                            <div class="form-check form-switch">
                                                <input class="form-check-input use-for-variations" type="checkbox" name="use_for_variations[{{ $globalAttr->id }}]" value="1"
                                                    id="variation_{{ $globalAttr->id }}" {{ $usedForVariations ? 'checked' : '' }}>
                                                <label class="form-check-label small text-muted" for="variation_{{ $globalAttr->id }}">Use for variants</label>
                                            </div>
                                        </div>
                                        <div class="card-body py-2 attribute-values {{ in_array($globalAttr->id, $productAttrIds) ? '' : 'd-none' }}" id="values_{{ $globalAttr->id }}">
                                            @foreach($globalAttr->values as $attrVal)
                                                <div class="form-check form-check-inline">
                                                    <input class="form-check-input" type="checkbox" name="attribute_values[{{ $globalAttr->id }}][]" value="{{ $attrVal->id }}"
                                                        id="val_{{ $globalAttr->id }}_{{ $attrVal->id }}"
                                                        {{ in_array($attrVal->id, $selectedIds) ? 'checked' : '' }}>
                                                    <label class="form-check-label small" for="val_{{ $globalAttr->id }}_{{ $attrVal->id }}">
                                                        @if($globalAttr->type === 'color' && $attrVal->color_code)
                                                            <span class="d-inline-block rounded-circle me-1" style="width:10px;height:10px;background:{{ $attrVal->color_code }};"></span>
                                                        @endif
                                                        {{ $attrVal->label ?: $attrVal->value }}
                                                    </label>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        @include('admin.partials.variant-builder')
                    </div>
                </div>

                <div class="card card-dashboard mb-3">
                    <div class="card-header bg-white"><h6 class="mb-0 fw-bold">SEO</h6></div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Meta Title</label>
                                <input type="text" name="meta_title" class="form-control" value="{{ old('meta_title', $product->meta_title ?? '') }}" placeholder="e.g. Buy iPhone 15 Pro Max - TechGadget Store">
                                <small class="text-muted">SEO title (60-70 chars recommended). Defaults to product name if empty.</small>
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
                            <input type="hidden" name="type" value="simple">
                            <div class="mb-3">
                                <label class="form-label">Tags</label>
                                <input type="text" name="tags" class="form-control" value="{{ old('tags', $product->relationLoaded('tags') ? $product->tags->pluck('name')->implode(', ') : '') }}" placeholder="e.g. electronics, sale, trending">
                                <small class="text-muted">Comma separated. Example: <code>electronics, sale, trending, new arrival</code></small>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card card-dashboard mb-3">
                    <div class="card-header bg-white"><h6 class="mb-0 fw-bold">Badges</h6></div>
                    <div class="card-body">
                        <div class="form-check mb-2">
                            <input type="hidden" name="is_featured" value="0">
                            <input class="form-check-input" type="checkbox" name="is_featured" id="isFeatured" value="1"
                                {{ old('is_featured', $product->is_featured ?? false) ? 'checked' : '' }}>
                            <label class="form-check-label" for="isFeatured">Featured Product</label>
                        </div>
                        <div class="form-check mb-2">
                            <input type="hidden" name="is_new" value="0">
                            <input class="form-check-input" type="checkbox" name="is_new" id="isNew" value="1"
                                {{ old('is_new', $product->is_new ?? false) ? 'checked' : '' }}>
                            <label class="form-check-label" for="isNew">New Product</label>
                        </div>
                        <div class="form-check mb-2">
                            <input type="hidden" name="is_bestseller" value="0">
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
                            <div class="col-12">
                                <label class="form-label small">Weight (kg)</label>
                                <input type="number" step="0.01" name="weight" class="form-control" value="{{ old('weight', $product->weight ?? '') }}">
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

@push('scripts')
    <script>
        document.querySelectorAll('.attribute-select').forEach(function(cb) {
            cb.addEventListener('change', function() {
                var valuesDiv = document.getElementById('values_' + this.value);
                if (valuesDiv) {
                    valuesDiv.classList.toggle('d-none', !this.checked);
                }
            });
        });

        document.getElementById('featuredImage')?.addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(ev) {
                    let preview = document.getElementById('featuredPreview');
                    if (!preview) {
                        preview = document.createElement('img');
                        preview.id = 'featuredPreview';
                        preview.className = 'rounded mt-2';
                        preview.style.maxHeight = '100px';
                        document.getElementById('featuredImage').parentNode.appendChild(preview);
                    }
                    preview.src = ev.target.result;
                };
                reader.readAsDataURL(file);
            }
        });

        document.getElementById('additionalImages')?.addEventListener('change', function(e) {
            const container = document.getElementById('additionalPreviews') || (() => {
                const c = document.createElement('div');
                c.id = 'additionalPreviews';
                c.className = 'd-flex gap-2 mt-2 flex-wrap';
                document.getElementById('additionalImages').parentNode.appendChild(c);
                return c;
            })();
            container.innerHTML = '';
            Array.from(e.target.files).forEach(file => {
                const reader = new FileReader();
                reader.onload = function(ev) {
                    const img = document.createElement('img');
                    img.src = ev.target.result;
                    img.style.cssText = 'width:60px;height:60px;object-fit:cover;';
                    img.className = 'rounded border';
                    container.appendChild(img);
                };
                reader.readAsDataURL(file);
            });
        });
    </script>
@endpush
