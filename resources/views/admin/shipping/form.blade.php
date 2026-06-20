@php
    $action = isset($method) ? route('admin.shipping.update', $method->id) : route('admin.shipping.store');
    $methodField = isset($method) ? 'PUT' : 'POST';
@endphp
<form action="{{ $action }}" method="POST" class="ajax-form" data-table="shipping-table">
    @csrf
    @method($methodField)
    <input type="hidden" name="_method" value="{{ $methodField }}">

    <div class="row g-3">
        <div class="col-md-6">
            <label class="form-label">Method Name <span class="text-danger">*</span></label>
            <input type="text" name="name" class="form-control" value="{{ old('name', $method->name ?? '') }}" required>
        </div>
        <div class="col-md-6">
            <label class="form-label">Carrier</label>
            <input type="text" name="carrier" class="form-control" value="{{ old('carrier', $method->carrier ?? '') }}">
        </div>
        <div class="col-md-4">
            <label class="form-label">Cost <span class="text-danger">*</span></label>
            <input type="number" step="0.01" name="cost" class="form-control" value="{{ old('cost', $method->cost ?? 0) }}" required>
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
                <option value="1" {{ !isset($method) || $method->is_active ? 'selected' : '' }}>Active</option>
                <option value="0" {{ isset($method) && !$method->is_active ? 'selected' : '' }}>Inactive</option>
            </select>
        </div>
        <div class="col-12">
            <label class="form-label">Description</label>
            <textarea name="description" class="form-control" rows="2">{{ old('description', $method->description ?? '') }}</textarea>
        </div>
    </div>

    <div class="mt-4 text-end">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
        <button type="submit" class="btn btn-primary">
            <i class="bi bi-check-lg"></i> {{ isset($method) ? 'Update' : 'Create' }} Method
        </button>
    </div>
</form>
