@extends('layouts.admin')

@section('title', 'Manage Shipping Methods')

@section('content')
<div class="content-header d-flex justify-content-between align-items-center">
    <div>
        <h4 class="fw-bold mb-0">Shipping Methods</h4>
        <small class="text-muted">Manage shipping options</small>
    </div>
    <a href="{{ route('admin.shipping.create') }}" class="btn btn-primary btn-sm">
        <i class="bi bi-plus-lg me-1"></i>Add Method
    </a>
</div>

<div class="card card-dashboard">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-admin mb-0">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Carrier</th>
                        <th>Cost</th>
                        <th>Est. Delivery</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($methods ?? [] as $method)
                        <tr>
                            <td class="fw-semibold">{{ $method->name }}</td>
                            <td><small>{{ $method->carrier ?? 'N/A' }}</small></td>
                            <td>{{ number_format($method->cost, 2) }}</td>
                            <td><small>{{ $method->estimated_days ?? '-' }} days</small></td>
                            <td>
                                <span class="badge bg-{{ $method->is_active ? 'success' : 'secondary' }} badge-status">
                                    {{ $method->is_active ? 'Active' : 'Inactive' }}
                                </span>
                            </td>
                            <td>
                                <div class="d-flex gap-1">
                                    <a href="{{ route('admin.shipping.edit', $method->id) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                                    <button type="button" class="btn btn-sm btn-outline-danger" data-confirm-delete data-url="{{ route('admin.shipping.destroy', $method->id) }}" data-message="Delete this shipping method?"><i class="bi bi-trash"></i></button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center py-4 text-muted">No shipping methods found</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-3">{{ $methods->links() ?? '' }}</div>
    </div>
</div>
@endsection
