@extends('layouts.admin')

@section('title', 'Manage Bundles')

@section('content')
<div class="content-header d-flex justify-content-between align-items-center">
    <div>
        <h4 class="fw-bold mb-0">Product Bundles</h4>
        <small class="text-muted">Manage product bundles and deals</small>
    </div>
    <a href="{{ route('admin.bundles.create') }}" class="btn btn-primary btn-sm">
        <i class="bi bi-plus-lg me-1"></i>Add Bundle
    </a>
</div>

<div class="card card-dashboard">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-admin mb-0">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Products</th>
                        <th>Discount</th>
                        <th>Valid Until</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($bundles ?? [] as $bundle)
                        <tr>
                            <td class="fw-semibold">{{ $bundle->name }}</td>
                            <td>{{ $bundle->items_count ?? 0 }}</td>
                            <td>{{ $bundle->discount_type === 'percentage' ? $bundle->discount_value.'%' : number_format($bundle->discount_value, 2) }}</td>
                            <td><small>{{ $bundle->end_date ? $bundle->end_date->format('M d, Y') : '-' }}</small></td>
                            <td>
                                <span class="badge bg-{{ $bundle->is_active ? 'success' : 'secondary' }} badge-status">
                                    {{ $bundle->is_active ? 'Active' : 'Inactive' }}
                                </span>
                            </td>
                            <td>
                                <div class="d-flex gap-1">
                                    <a href="{{ route('admin.bundles.edit', $bundle->id) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                                    <button type="button" class="btn btn-sm btn-outline-danger" data-confirm-delete data-url="{{ route('admin.bundles.destroy', $bundle->id) }}" data-message="Delete this bundle?"><i class="bi bi-trash"></i></button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center py-4 text-muted">No bundles found</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-3">{{ $bundles->links() ?? '' }}</div>
    </div>
</div>
@endsection
