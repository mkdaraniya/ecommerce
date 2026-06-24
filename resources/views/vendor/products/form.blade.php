@extends('layouts.vendor')

@section('title', isset($product) ? 'Edit Product' : 'Add Product')

@section('content')
<div class="content-header">
    <h4 class="fw-bold mb-0">{{ isset($product) ? 'Edit Product' : 'Add Product' }}</h4>
    <small class="text-muted">{{ isset($product) ? 'Update your product details' : 'Add a new product to your catalog' }}</small>
</div>

<form method="POST" action="{{ isset($product) ? route('vendor.products.update', $product->id) : route('vendor.products.store') }}"
      enctype="multipart/form-data" id="productForm">
    @csrf
    @if(isset($product))@method('PUT')@endif

    @if($errors->any())
        <div class="alert alert-danger d-flex align-items-center gap-2">
            <i class="fas fa-exclamation-triangle"></i>
            <div>
                <strong>Please fix the following errors:</strong>
                <ul class="mb-0 ps-3">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    <div class="row g-3">
        <div class="col-lg-8">
            <div class="card card-vendor mb-3">
                <div class="card-header bg-white"><h6 class="mb-0 fw-bold">Basic Information</h6></div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label">Product Name <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $product->name ?? '') }}" required>
                            @error('name')<span class="invalid-feedback">{{ $message }}</span>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Slug</label>
                            <input type="text" name="slug" class="form-control" value="{{ old('slug', $product->slug ?? '') }}" placeholder="e.g. my-product-name">
                            <small class="text-muted">Leave empty to auto-generate from product name</small>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">SKU <span class="text-danger">*</span></label>
                            <input type="text" name="sku" class="form-control @error('sku') is-invalid @enderror" value="{{ old('sku', $product->sku ?? '') }}" placeholder="e.g. IPHN-15-BLK-256" required>
                            <small class="text-muted">Unique product identifier. Example: <code>IPHN-15-BLK-256</code></small>
                            @error('sku')<span class="invalid-feedback">{{ $message }}</span>@enderror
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

            <div class="card card-vendor mb-3">
                <div class="card-header bg-white"><h6 class="mb-0 fw-bold">Media</h6></div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label">Featured Image</label>
                        <input type="file" name="featured_image" id="featuredImage" class="form-control @error('featured_image') is-invalid @enderror">
                        <small class="text-muted">Max 2MB. First image shown on product listings.</small>
                        @error('featured_image')<span class="invalid-feedback">{{ $message }}</span>@enderror
                        @if(isset($product) && $product->default_image)
                            @php $featImg = $product->images()->where('is_default', true)->first(); @endphp
                            @if($featImg)
                                <div class="mt-2 d-flex align-items-start gap-2">
                                    <img src="{{ $product->default_image }}" class="rounded" style="max-height:100px;">
                                    <button type="button" class="btn btn-sm btn-outline-danger"
                                        data-confirm-delete
                                        data-url="{{ route('vendor.products.image.delete', $featImg->id) }}"
                                        data-message="Delete this image?">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </div>
                            @endif
                        @endif
                    </div>
                    <div>
                        <label class="form-label">Additional Images (max {{ config('marketplace.product.max_images', 5) }}, 2MB each)</label>
                        <input type="file" name="images[]" id="additionalImages" class="form-control @error('images') is-invalid @enderror @error('images.*') is-invalid @enderror" multiple>
                        @error('images')<span class="invalid-feedback">{{ $message }}</span>@enderror
                        @error('images.*')<span class="invalid-feedback">{{ $message }}</span>@enderror
                        @if(isset($product) && $product->images->where('is_default', false)->count() > 0)
                            <div class="d-flex gap-2 mt-2 flex-wrap">
                                @foreach($product->images->where('is_default', false) as $img)
                                    <div class="position-relative">
                                        <img src="{{ $img->image_url }}" class="rounded border" style="width:60px;height:60px;object-fit:cover;">
                                        <button type="button" class="btn btn-sm btn-outline-danger rounded-circle p-0 position-absolute top-0 end-0"
                                            style="width:18px;height:18px;font-size:9px;line-height:18px;"
                                            data-confirm-delete
                                            data-url="{{ route('vendor.products.image.delete', $img->id) }}"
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

            <div class="card card-vendor mb-3">
                <div class="card-header bg-white"><h6 class="mb-0 fw-bold">Pricing</h6></div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label">Selling Price <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text">{{ config('settings.currency', '$') }}</span>
                                <input type="number" step="0.01" name="price" class="form-control @error('price') is-invalid @enderror" value="{{ old('price', $product->price ?? '') }}" required>
                            </div>
                            @error('price')<span class="invalid-feedback">{{ $message }}</span>@enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Compare Price</label>
                            <div class="input-group">
                                <span class="input-group-text">{{ config('settings.currency', '$') }}</span>
                                <input type="number" step="0.01" name="compare_price" class="form-control" value="{{ old('compare_price', $product->compare_price ?? '') }}">
                            </div>
                            <small class="text-muted">Original/retail price — shown with strikethrough to highlight discount</small>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Cost Price</label>
                            <div class="input-group">
                                <span class="input-group-text">{{ config('settings.currency', '$') }}</span>
                                <input type="number" step="0.01" name="cost_price" class="form-control" value="{{ old('cost_price', $product->cost_price ?? '') }}">
                            </div>
                            <small class="text-muted">Your purchase cost (not visible to customers). Used for profit calculation.</small>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card card-vendor mb-3">
                <div class="card-header bg-white"><h6 class="mb-0 fw-bold">Inventory</h6></div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label">Stock Quantity <span class="text-danger">*</span></label>
                            <input type="number" name="stock_quantity" class="form-control @error('stock_quantity') is-invalid @enderror" value="{{ old('stock_quantity', $product->stock_quantity ?? 0) }}" placeholder="0" required>
                            <small class="text-muted">Current available stock count. Set to 0 for out-of-stock items.</small>
                            @error('stock_quantity')<span class="invalid-feedback">{{ $message }}</span>@enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Low Stock Threshold</label>
                            <input type="number" name="low_stock_threshold" class="form-control" value="{{ old('low_stock_threshold', $product->low_stock_threshold ?? 5) }}" placeholder="5">
                            <small class="text-muted">Get notified when stock reaches or drops below this number</small>
                        </div>
                        <div class="col-md-4 d-flex align-items-end">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="track_inventory" id="trackInventory" value="1"
                                    {{ old('track_inventory', $product->is_stock_tracked ?? true) ? 'checked' : '' }}>
                                <label class="form-check-label" for="trackInventory">Track Stock</label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card card-vendor mb-3">
                <div class="card-header bg-white"><h6 class="mb-0 fw-bold">Attributes & Variants</h6></div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label">Attributes</label>
                        <small class="text-muted d-block mb-2">Define product options like Color, Size, Material. Enter attribute name and comma-separated values. Example: <code>Color</code> → <code>Red, Blue, Green</code></small>
                        <div id="attributesContainer">
                            @if(isset($product) && $product->relationLoaded('attributes') && $product->attributes->count() > 0)
                                @foreach($product->attributes->groupBy(fn($pa) => $pa->attribute?->name ?? '') as $attrName => $attrs)
                                    <div class="row g-2 mb-2 attribute-row">
                                        <div class="col-md-3">
                                            <input type="text" name="attribute_names[]" class="form-control form-control-sm" value="{{ $attrName }}" placeholder="Name (e.g. Size)">
                                        </div>
                                        <div class="col-md-7">
                                            <input type="text" name="attribute_values[]" class="form-control form-control-sm" value="{{ $attrs->flatMap(fn($pa) => $pa->values->pluck('attributeValue.value'))->implode(', ') }}" placeholder="Values (comma separated)">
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

                    @include('admin.partials.variant-builder')
                </div>
            </div>

            <div class="card card-vendor mb-3">
                <div class="card-header bg-white"><h6 class="mb-0 fw-bold">SEO</h6></div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Meta Title</label>
                            <input type="text" name="meta_title" class="form-control" value="{{ old('meta_title', $product->meta_title ?? '') }}" placeholder="e.g. Buy iPhone 15 Pro Max - TechGadget Store">
                            <small class="text-muted">SEO title (60-70 chars recommended). Defaults to product name if empty.</small>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Meta Keywords</label>
                            <input type="text" name="meta_keywords" class="form-control" value="{{ old('meta_keywords', $product->meta_keywords ?? '') }}" placeholder="e.g. iphone, apple, smartphone, 5g">
                            <small class="text-muted">Comma separated keywords. Example: <code>iphone, apple, smartphone, 5g</code></small>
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
            <div class="card card-vendor mb-3">
                <div class="card-header bg-white"><h6 class="mb-0 fw-bold">Status</h6></div>
                <div class="card-body">
                    <select name="status" class="form-select @error('status') is-invalid @enderror">
                        <option value="draft" {{ old('status', $product->status ?? '') == 'draft' ? 'selected' : '' }}>Draft</option>
                        <option value="active" {{ old('status', $product->status ?? 'active') == 'active' ? 'selected' : '' }}>Active</option>
                        <option value="inactive" {{ old('status', $product->status ?? '') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                    </select>
                    @error('status')<span class="invalid-feedback">{{ $message }}</span>@enderror
                </div>
            </div>

            <div class="card card-vendor mb-3">
                <div class="card-header bg-white"><h6 class="mb-0 fw-bold">Organization</h6></div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label">Category</label>
                        <select name="categories[]" class="form-select @error('categories') is-invalid @enderror">
                            <option value="">Select Category</option>
                            @foreach($categories ?? [] as $cat)
                                <option value="{{ $cat->id }}" {{ in_array($cat->id, old('categories', isset($product) ? $product->categories->pluck('id')->toArray() : [])) ? 'selected' : '' }}>{{ $cat->name }}</option>
                            @endforeach
                        </select>
                        @error('categories')<span class="invalid-feedback">{{ $message }}</span>@enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Brand</label>
                        <select name="brand_id" class="form-select @error('brand_id') is-invalid @enderror">
                            <option value="">Select Brand</option>
                            @foreach($brands ?? [] as $brand)
                                <option value="{{ $brand->id }}" {{ (old('brand_id', $product->brand_id ?? '') == $brand->id) ? 'selected' : '' }}>{{ $brand->name }}</option>
                            @endforeach
                        </select>
                        @error('brand_id')<span class="invalid-feedback">{{ $message }}</span>@enderror
                    </div>
                    <input type="hidden" name="type" value="simple">
                </div>
            </div>

            <div class="card card-vendor mb-3">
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

            <div class="card card-vendor mb-3">
                <div class="card-header bg-white"><h6 class="mb-0 fw-bold">Shipping</h6></div>
                <div class="card-body">
                    <div class="row g-2">
                        <div class="col-6">
                            <label class="form-label small">Weight (kg)</label>
                            <input type="number" step="0.01" name="weight" class="form-control" value="{{ old('weight', $product->weight ?? '') }}">
                        </div>
                        <div class="col-6">
                            <label class="form-label small">Dimensions (cm)</label>
                            <input type="text" name="dimensions" class="form-control" value="{{ old('dimensions', $product->dimensions ?? '') }}" placeholder="e.g. 30x20x10">
                            <small class="text-muted">Format: <code>LxWxH</code> in cm. Example: <code>30x20x10</code></small>
                        </div>
                    </div>
                </div>
            </div>

            <div class="d-grid gap-2">
                <button type="submit" class="btn btn-primary px-4">
                    <i class="bi bi-save me-1"></i>{{ isset($product) ? 'Update Product' : 'Create Product' }}
                </button>
                <a href="{{ route('vendor.products.index') }}" class="btn btn-outline-secondary px-4">Cancel</a>
            </div>
        </div>
    </div>
</form>
@endsection

@push('scripts')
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
