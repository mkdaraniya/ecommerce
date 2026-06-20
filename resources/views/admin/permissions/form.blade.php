@php
    $action = isset($permission) ? route('admin.permissions.update', $permission->id) : route('admin.permissions.store');
    $method = isset($permission) ? 'PUT' : 'POST';
@endphp
<form action="{{ $action }}" method="POST" class="ajax-form" data-table="permissions-table">
    @csrf
    @method($method)
    <input type="hidden" name="_method" value="{{ $method }}">

    <div class="row g-3">
        <div class="col-md-6">
            <label class="form-label">Name <span class="text-danger">*</span></label>
            <input type="text" name="name" class="form-control" value="{{ $permission->name ?? '' }}" required>
        </div>

        <div class="col-md-6">
            <label class="form-label">Slug</label>
            <input type="text" name="slug" class="form-control" value="{{ $permission->slug ?? '' }}" readonly>
            <small class="text-muted">Auto-generated from name</small>
        </div>

        <div class="col-md-6">
            <label class="form-label">Module</label>
            <select name="module" class="form-select">
                <option value="">Select Module</option>
                @foreach($modules ?? [] as $module)
                    <option value="{{ $module }}" {{ isset($permission) && $permission->module == $module ? 'selected' : '' }}>{{ $module }}</option>
                @endforeach
                <option value="General" {{ isset($permission) && $permission->module == 'General' ? 'selected' : '' }}>General</option>
                <option value="Users" {{ isset($permission) && $permission->module == 'Users' ? 'selected' : '' }}>Users</option>
                <option value="Products" {{ isset($permission) && $permission->module == 'Products' ? 'selected' : '' }}>Products</option>
                <option value="Orders" {{ isset($permission) && $permission->module == 'Orders' ? 'selected' : '' }}>Orders</option>
                <option value="Vendors" {{ isset($permission) && $permission->module == 'Vendors' ? 'selected' : '' }}>Vendors</option>
                <option value="Content" {{ isset($permission) && $permission->module == 'Content' ? 'selected' : '' }}>Content</option>
                <option value="System" {{ isset($permission) && $permission->module == 'System' ? 'selected' : '' }}>System</option>
            </select>
        </div>

        <div class="col-12">
            <label class="form-label">Description</label>
            <textarea name="description" class="form-control" rows="2">{{ $permission->description ?? '' }}</textarea>
        </div>
    </div>

    <div class="mt-4 text-end">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
        <button type="submit" class="btn btn-primary">
            <i class="bi bi-check-lg"></i> {{ isset($permission) ? 'Update' : 'Create' }} Permission
        </button>
    </div>
</form>
