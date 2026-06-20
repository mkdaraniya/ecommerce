@php
    $action = isset($coupon) ? route('admin.coupons.update', $coupon->id) : route('admin.coupons.store');
    $method = isset($coupon) ? 'PUT' : 'POST';
@endphp
<form action="{{ $action }}" method="POST" class="ajax-form" data-table="coupons-table">
    @csrf
    @method($method)
    <input type="hidden" name="_method" value="{{ $method }}">

    <div class="row g-3">
        <div class="col-md-4">
            <label class="form-label">Coupon Code <span class="text-danger">*</span></label>
            <input type="text" name="code" class="form-control" value="{{ $coupon->code ?? '' }}" required>
        </div>
        <div class="col-md-4">
            <label class="form-label">Name</label>
            <input type="text" name="name" class="form-control" value="{{ $coupon->name ?? '' }}">
        </div>
        <div class="col-md-4">
            <label class="form-label">Type</label>
            <select name="type" class="form-select">
                <option value="fixed" {{ (isset($coupon) && $coupon->type == 'fixed') ? 'selected' : '' }}>Fixed Amount</option>
                <option value="percentage" {{ (isset($coupon) && $coupon->type == 'percentage') ? 'selected' : '' }}>Percentage</option>
            </select>
        </div>
        <div class="col-md-4">
            <label class="form-label">Value <span class="text-danger">*</span></label>
            <input type="number" step="0.01" name="value" class="form-control" value="{{ $coupon->value ?? '' }}" required>
        </div>
        <div class="col-md-4">
            <label class="form-label">Min Order Amount</label>
            <input type="number" step="0.01" name="minimum_order" class="form-control" value="{{ $coupon->minimum_order ?? '' }}">
        </div>
        <div class="col-md-4">
            <label class="form-label">Maximum Discount</label>
            <input type="number" step="0.01" name="maximum_discount" class="form-control" value="{{ $coupon->maximum_discount ?? '' }}">
        </div>
        <div class="col-md-4">
            <label class="form-label">Usage Limit</label>
            <input type="number" name="usage_limit" class="form-control" value="{{ $coupon->usage_limit ?? '' }}" placeholder="Unlimited">
        </div>
        <div class="col-md-4">
            <label class="form-label">Max Uses Per User</label>
            <input type="number" name="usage_limit_per_user" class="form-control" value="{{ $coupon->usage_limit_per_user ?? '' }}" placeholder="Unlimited">
        </div>
        <div class="col-md-4">
            <label class="form-label">Start Date</label>
            <input type="date" name="starts_at" class="form-control" value="{{ isset($coupon) && $coupon->starts_at ? $coupon->starts_at->format('Y-m-d') : '' }}">
        </div>
        <div class="col-md-4">
            <label class="form-label">End Date</label>
            <input type="date" name="expires_at" class="form-control" value="{{ isset($coupon) && $coupon->expires_at ? $coupon->expires_at->format('Y-m-d') : '' }}">
        </div>
        <div class="col-md-4">
            <label class="form-label">Status</label>
            <select name="is_active" class="form-select">
                <option value="1" {{ !isset($coupon) || $coupon->is_active ? 'selected' : '' }}>Active</option>
                <option value="0" {{ isset($coupon) && !$coupon->is_active ? 'selected' : '' }}>Inactive</option>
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

    <div class="mt-4 text-end">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
        <button type="submit" class="btn btn-primary">
            <i class="bi bi-check-lg"></i> {{ isset($coupon) ? 'Update' : 'Create' }} Coupon
        </button>
    </div>
</form>
