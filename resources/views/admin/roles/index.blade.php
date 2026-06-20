@extends('layouts.admin')

@section('title', 'Manage Roles')

@section('content')
<div class="content-header d-flex justify-content-between align-items-center mb-3">
    <div>
        <h4 class="fw-bold mb-0">Roles</h4>
        <small class="text-muted">Manage user roles and permissions</small>
    </div>
    <button type="button" class="btn btn-primary btn-sm" data-open-modal data-url="{{ route('admin.roles.create') }}" data-title="Add Role">
        <i class="bi bi-plus-lg me-1"></i>Add Role
    </button>
</div>

<div class="card card-dashboard">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-admin data-table" id="roles-table">
                <thead>
                    <tr>
                        <th data-column="name" data-searchable="true">Name</th>
                        <th data-column="description" data-searchable="true">Description</th>
                        <th data-column="users_count">Users</th>
                        <th data-column="permissions_count">Permissions</th>
                        <th data-column="actions" data-orderable="false" data-searchable="false" style="width:100px;">Actions</th>
                    </tr>
                </thead>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(function () {
    initDataTable('roles-table', '{{ route('admin.roles.index') }}', [
        { data: 'name' },
        { data: 'description', defaultContent: '-' },
        { data: 'users_count', defaultContent: '0' },
        { data: 'permissions_count', defaultContent: '0' },
        { data: 'actions', orderable: false, searchable: false }
    ]);
});
</script>
@endpush
