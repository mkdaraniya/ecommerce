@extends('layouts.admin')

@section('title', 'Manage Permissions')

@section('content')
<div class="content-header d-flex justify-content-between align-items-center mb-3">
    <div>
        <h4 class="fw-bold mb-0">Permissions</h4>
        <small class="text-muted">Manage system permissions</small>
    </div>
    <button type="button" class="btn btn-primary btn-sm" data-open-modal data-url="{{ route('admin.permissions.create') }}" data-title="Add Permission">
        <i class="bi bi-plus-lg me-1"></i>Add Permission
    </button>
</div>

<div class="card card-dashboard">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-admin data-table" id="permissions-table" data-url="{{ route('admin.permissions.index') }}">
                <thead>
                    <tr>
                        <th data-column="name" data-searchable="true">Name</th>
                        <th data-column="slug" data-searchable="true">Slug</th>
                        <th data-column="module" data-searchable="true">Module</th>
                        <th data-column="description" data-searchable="true">Description</th>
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
    initDataTable('permissions-table', '{{ route('admin.permissions.index') }}', [
        { data: 'name' },
        { data: 'slug' },
        { data: 'module', defaultContent: 'General' },
        { data: 'description', defaultContent: '-' },
        { data: 'actions', orderable: false, searchable: false }
    ]);
});
</script>
@endpush
