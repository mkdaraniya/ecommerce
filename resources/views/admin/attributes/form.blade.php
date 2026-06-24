@php
    $action = isset($attribute) ? route('admin.attributes.update', $attribute->id) : route('admin.attributes.store');
    $method = isset($attribute) ? 'PUT' : 'POST';
@endphp
<form action="{{ $action }}" method="POST" class="ajax-form" data-table="attributes-table">
    @csrf
    @method($method)
    <input type="hidden" name="_method" value="{{ $method }}">

    <div class="row g-3">
        <div class="col-md-6">
            <label class="form-label">Attribute Name <span class="text-danger">*</span></label>
            <input type="text" name="name" class="form-control" value="{{ $attribute->name ?? '' }}" required>
        </div>
        <div class="col-md-6">
            <label class="form-label">Type</label>
            <select name="type" class="form-select">
                @foreach($types ?? ['text', 'select', 'color', 'image', 'number'] as $type)
                    <option value="{{ $type }}" {{ (isset($attribute) && $attribute->type == $type) ? 'selected' : '' }}>{{ ucfirst($type) }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-6">
            <label class="form-label">Status</label>
            <select name="status" class="form-select">
                <option value="1" {{ !isset($attribute) || $attribute->status ? 'selected' : '' }}>Active</option>
                <option value="0" {{ isset($attribute) && !$attribute->status ? 'selected' : '' }}>Inactive</option>
            </select>
        </div>
        <div class="col-md-6">
            <label class="form-label">Sort Order</label>
            <input type="number" name="sort_order" class="form-control" value="{{ $attribute->sort_order ?? 0 }}">
        </div>
        <div class="col-md-6 d-flex align-items-end">
            <div class="form-check mb-2">
                <input class="form-check-input" type="checkbox" name="is_filterable" id="isFilterable" value="1"
                    {{ isset($attribute) && $attribute->is_filterable ? 'checked' : '' }}>
                <label class="form-check-label" for="isFilterable">Show in shop filter sidebar</label>
            </div>
        </div>
        <div class="col-12">
            <label class="form-label">Attribute Values (one per line)</label>
            <textarea name="values" class="form-control" rows="4" placeholder="Red&#10;Blue&#10;Green">@if(isset($attribute)){{ $attribute->values->pluck('value')->implode("\n") }}@endif</textarea>
            <small class="text-muted">Enter each value on a new line</small>
        </div>
    </div>

    <div class="mt-4 text-end">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
        <button type="submit" class="btn btn-primary">
            <i class="bi bi-check-lg"></i> {{ isset($attribute) ? 'Update' : 'Create' }} Attribute
        </button>
    </div>
</form>
