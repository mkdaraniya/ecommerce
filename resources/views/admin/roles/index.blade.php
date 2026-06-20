@extends('layouts.admin')

@section('title', 'Manage Roles')

@section('content')
<div class="content-header d-flex justify-content-between align-items-center">
    <div>
        <h4 class="fw-bold mb-0">Roles</h4>
        <small class="text-muted">Manage user roles and permissions</small>
    </div>
    <a href="{{ route('admin.roles.create') }}" class="btn btn-primary btn-sm">
        <i class="bi bi-plus-lg me-1"></i>Add Role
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
                        <th>Users</th>
                        <th>Permissions</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($roles ?? [] as $role)
                        <tr>
                            <td class="fw-semibold">{{ $role->name }}</td>
                            <td><small class="text-muted">{{ $role->slug }}</small></td>
                            <td>{{ $role->users_count ?? 0 }}</td>
                            <td>{{ $role->permissions_count ?? 0 }}</td>
                            <td>
                                <div class="d-flex gap-1">
                                    <a href="{{ route('admin.roles.edit', $role->id) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                                    <button type="button" class="btn btn-sm btn-outline-danger" data-confirm-delete data-url="{{ route('admin.roles.destroy', $role->id) }}" data-message="Delete this role?"><i class="bi bi-trash"></i></button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-center py-4 text-muted">No roles found</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-3">{{ $roles->links() ?? '' }}</div>
    </div>
</div>
@endsection
