@php
    $action = isset($currency) ? route('admin.currencies.update', $currency->id) : route('admin.currencies.store');
    $methodField = isset($currency) ? 'PUT' : 'POST';
@endphp
<form action="{{ $action }}" method="POST" class="ajax-form" data-table="currencies-table">
    @csrf
    @method($methodField)
    <input type="hidden" name="_method" value="{{ $methodField }}">

    <div class="row g-3">
        <div class="col-md-6">
            <label class="form-label">Currency Name <span class="text-danger">*</span></label>
            <input type="text" name="name" class="form-control" value="{{ old('name', $currency->name ?? '') }}" required>
        </div>
        <div class="col-md-3">
            <label class="form-label">Code <span class="text-danger">*</span></label>
            <input type="text" name="code" class="form-control" value="{{ old('code', $currency->code ?? '') }}" required>
        </div>
        <div class="col-md-3">
            <label class="form-label">Symbol</label>
            <input type="text" name="symbol" class="form-control" value="{{ old('symbol', $currency->symbol ?? '') }}">
        </div>
        <div class="col-md-4">
            <label class="form-label">Exchange Rate <span class="text-danger">*</span></label>
            <input type="number" step="0.0001" name="exchange_rate" class="form-control" value="{{ old('exchange_rate', $currency->exchange_rate ?? 1) }}" required>
        </div>
        <div class="col-md-4">
            <label class="form-label">Status</label>
            <select name="is_active" class="form-select">
                <option value="1" {{ !isset($currency) || $currency->is_active ? 'selected' : '' }}>Active</option>
                <option value="0" {{ isset($currency) && !$currency->is_active ? 'selected' : '' }}>Inactive</option>
            </select>
        </div>
        <div class="col-md-4">
            <label class="form-label d-block">&nbsp;</label>
            <div class="form-check form-switch">
                <input type="hidden" name="is_default" value="0">
                <input type="checkbox" name="is_default" class="form-check-input" value="1" {{ (old('is_default', isset($currency) ? ($currency->is_base ? 1 : 0) : 0) == 1) ? 'checked' : '' }}>
                <label class="form-check-label">Set as Default</label>
            </div>
        </div>
    </div>

    <div class="mt-4 text-end">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
        <button type="submit" class="btn btn-primary">
            <i class="bi bi-check-lg"></i> {{ isset($currency) ? 'Update' : 'Create' }} Currency
        </button>
    </div>
</form>
