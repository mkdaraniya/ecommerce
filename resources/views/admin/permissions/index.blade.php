@extends('layouts.admin')

@section('title', 'Manage Permissions')

@section('content')
<div class="content-header d-flex justify-content-between align-items-center">
    <div>
        <h4 class="fw-bold mb-0">Permissions</h4>
        <small class="text-muted">Manage system permissions</small>
    </div>
    <a href="{{ route('admin.permissions.create') }}" class="btn btn-primary btn-sm">
        <i class="bi bi-plus-lg me-1"></i>Add Permission
    </a>
</div>

<div class="card card-dashboard">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-admin mb-0">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Slug</th>
                        <th>Module</th>
                        <th>Description</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($permissions ?? [] as $permission)
                        <tr>
                            <td class="fw-semibold">{{ $permission->name }}</td>
                            <td><small class="text-muted">{{ $permission->slug }}</small></td>
                            <td><span class="badge bg-primary badge-status">{{ $permission->module ?? 'General' }}</span></td>
                            <td><small>{{ Str::limit($permission->description, 60) }}</small></td>
                            <td>
                                <div class="d-flex gap-1">
                                    <a href="{{ route('admin.permissions.edit', $permission->id) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                                    <button type="button" class="btn btn-sm btn-outline-danger" data-confirm-delete data-url="{{ route('admin.permissions.destroy', $permission->id) }}" data-message="Delete this permission?"><i class="bi bi-trash"></i></button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-center py-4 text-muted">No permissions found</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-3">{{ $permissions->links() ?? '' }}</div>
    </div>
</div>
@endsection
