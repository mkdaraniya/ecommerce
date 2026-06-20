@php
    $action = isset($role) ? route('admin.roles.update', $role->id) : route('admin.roles.store');
    $method = isset($role) ? 'PUT' : 'POST';
@endphp
<form action="{{ $action }}" method="POST" class="ajax-form" data-table="roles-table">
    @csrf
    @method($method)
    <input type="hidden" name="_method" value="{{ $method }}">

    <div class="row g-3">
        <div class="col-md-6">
            <label class="form-label">Role Name <span class="text-danger">*</span></label>
            <input type="text" name="name" class="form-control" value="{{ $role->name ?? '' }}" required>
        </div>

        <div class="col-md-6">
            <label class="form-label">Slug</label>
            <input type="text" name="slug" class="form-control" value="{{ $role->slug ?? '' }}" readonly>
            <small class="text-muted">Auto-generated from name</small>
        </div>

        <div class="col-12">
            <label class="form-label">Description</label>
            <textarea name="description" class="form-control" rows="2">{{ $role->description ?? '' }}</textarea>
        </div>
    </div>

    <hr class="my-3">
    <label class="fw-semibold mb-3">Permission Assignment</label>

    @if(isset($permissions) && count($permissions) > 0)
        @php $modules = $permissions->keys(); @endphp
        @foreach($modules->chunk(ceil(count($modules) / 3)) as $moduleChunk)
            <div class="row mb-3">
                @foreach($moduleChunk as $module)
                    <div class="col-md-4 mb-3">
                        <div class="card h-100">
                            <div class="card-header py-2 px-3 bg-light">
                                <div class="d-flex align-items-center justify-content-between">
                                    <strong class="small text-uppercase">{{ $module ?: 'General' }}</strong>
                                    <div class="form-check form-switch mb-0">
                                        <input type="checkbox" class="form-check-input module-toggle" data-module="{{ $module }}" id="toggle-{{ Str::slug($module) }}">
                                        <label class="form-check-label small" for="toggle-{{ Str::slug($module) }}">All</label>
                                    </div>
                                </div>
                            </div>
                            <div class="card-body py-2 px-3">
                                @foreach($permissions[$module] as $permission)
                                    <div class="form-check mb-1">
                                        <input type="checkbox" name="permissions[]" class="form-check-input permission-checkbox" value="{{ $permission->id }}" id="perm-{{ $permission->id }}"
                                            data-module="{{ $module }}"
                                            {{ isset($rolePermissions) && in_array($permission->id, $rolePermissions) ? 'checked' : '' }}>
                                        <label class="form-check-label small" for="perm-{{ $permission->id }}">
                                            {{ $permission->name }}
                                        </label>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endforeach
    @else
        <p class="text-muted">No permissions available. Create permissions first.</p>
    @endif

    <div class="mt-4 text-end">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
        <button type="submit" class="btn btn-primary">
            <i class="bi bi-check-lg"></i> {{ isset($role) ? 'Update' : 'Create' }} Role
        </button>
    </div>
</form>

<script>
$(function () {
    $('.module-toggle').on('change', function () {
        var module = $(this).data('module');
        var checked = $(this).is(':checked');
        $('.permission-checkbox[data-module="' + module + '"]').prop('checked', checked);
    });

    $('.permission-checkbox').on('change', function () {
        var module = $(this).data('module');
        var $checkboxes = $('.permission-checkbox[data-module="' + module + '"]');
        var allChecked = $checkboxes.length === $checkboxes.filter(':checked').length;
        $('.module-toggle[data-module="' + module + '"]').prop('checked', allChecked);
    });
});
</script>
