@php $address = $address ?? null; @endphp
<div class="row g-3">
    <div class="col-md-6">
        <label class="form-label small">Label <span class="text-muted">(e.g. Home, Office)</span></label>
        <input type="text" name="label" class="form-control" value="{{ old('label', $address->label ?? '') }}">
    </div>
    <div class="col-md-6">
        <label class="form-label small">Phone</label>
        <input type="tel" name="phone" class="form-control" value="{{ old('phone', $address->phone ?? '') }}">
    </div>
    <div class="col-md-6">
        <label class="form-label small">First Name <span class="text-danger">*</span></label>
        <input type="text" name="first_name" class="form-control" value="{{ old('first_name', $address->first_name ?? '') }}" required>
    </div>
    <div class="col-md-6">
        <label class="form-label small">Last Name</label>
        <input type="text" name="last_name" class="form-control" value="{{ old('last_name', $address->last_name ?? '') }}">
    </div>
    <div class="col-12">
        <label class="form-label small">Address Line 1 <span class="text-danger">*</span></label>
        <input type="text" name="address_line1" class="form-control" value="{{ old('address_line1', $address->address_line1 ?? '') }}" required>
    </div>
    <div class="col-12">
        <label class="form-label small">Address Line 2</label>
        <input type="text" name="address_line2" class="form-control" value="{{ old('address_line2', $address->address_line2 ?? '') }}">
    </div>
    <div class="col-md-4">
        <label class="form-label small">City <span class="text-danger">*</span></label>
        <input type="text" name="city" class="form-control" value="{{ old('city', $address->city ?? '') }}" required>
    </div>
    <div class="col-md-4">
        <label class="form-label small">State</label>
        <input type="text" name="state" class="form-control" value="{{ old('state', $address->state ?? '') }}">
    </div>
    <div class="col-md-4">
        <label class="form-label small">Postal Code</label>
        <input type="text" name="postal_code" class="form-control" value="{{ old('postal_code', $address->postal_code ?? '') }}">
    </div>
    <div class="col-md-6">
        <label class="form-label small">Country <span class="text-danger">*</span></label>
        <select name="country" class="form-select" required>
            <option value="">Select Country</option>
            <option value="US" {{ old('country', $address->country ?? '') == 'US' ? 'selected' : '' }}>United States</option>
            <option value="CA" {{ old('country', $address->country ?? '') == 'CA' ? 'selected' : '' }}>Canada</option>
            <option value="UK" {{ old('country', $address->country ?? '') == 'UK' ? 'selected' : '' }}>United Kingdom</option>
            <option value="IN" {{ old('country', $address->country ?? '') == 'IN' ? 'selected' : '' }}>India</option>
            <option value="AU" {{ old('country', $address->country ?? '') == 'AU' ? 'selected' : '' }}>Australia</option>
        </select>
    </div>
    <div class="col-md-6 d-flex align-items-end">
        <div class="form-check">
            <input class="form-check-input" type="checkbox" name="is_default" id="isDefault" value="1"
                {{ old('is_default', $address->is_default ?? false) ? 'checked' : '' }}>
            <label class="form-check-label small" for="isDefault">Set as default address</label>
        </div>
    </div>
</div>
