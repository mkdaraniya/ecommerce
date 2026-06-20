@extends('layouts.admin')

@section('title', 'Manage Users')

@section('content')
<div class="content-header d-flex justify-content-between align-items-center mb-3">
    <div>
        <h4 class="fw-bold mb-0">Users</h4>
        <small class="text-muted">Manage all registered users</small>
    </div>
    <button type="button" class="btn btn-primary btn-sm" data-open-modal data-url="{{ route('admin.users.create') }}" data-title="Add User">
        <i class="bi bi-plus-lg me-1"></i>Add User
    </button>
</div>

<div class="card card-dashboard">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-admin data-table" id="users-table">
                <thead>
                    <tr>
                        <th data-column="name" data-searchable="true">Name</th>
                        <th data-column="email" data-searchable="true">Email</th>
                        <th data-column="role">Role</th>
                        <th data-column="status">Status</th>
                        <th data-column="orders">Orders</th>
                        <th data-column="joined">Joined</th>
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
    initDataTable('users-table', '{{ route('admin.users.index') }}', [
        { data: 'name' },
        { data: 'email' },
        { data: 'role', defaultContent: '-' },
        { data: 'status' },
        { data: 'orders', defaultContent: '0' },
        { data: 'joined', defaultContent: '-' },
        { data: 'actions', orderable: false, searchable: false }
    ], { order: [[0, 'desc']] });
});
</script>
@endpush
