@extends('layouts.admin')

@section('title', 'Manage Brands')

@section('content')
<div class="content-header d-flex justify-content-between align-items-center">
    <div>
        <h4 class="fw-bold mb-0">Brands</h4>
        <small class="text-muted">Manage product brands</small>
    </div>
    <a href="{{ route('admin.brands.create') }}" class="btn btn-primary btn-sm">
        <i class="bi bi-plus-lg me-1"></i>Add Brand
    </a>
</div>

<div class="card card-dashboard">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-admin mb-0">
                <thead>
                    <tr>
                        <th style="width:50px;">Logo</th>
                        <th>Name</th>
                        <th>Slug</th>
                        <th>Products</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($brands ?? [] as $brand)
                        <tr>
                            <td>
                                @if($brand->logo)
                                    <img src="{{ asset($brand->logo) }}" style="width:32px;height:32px;object-fit:contain;" class="rounded">
                                @else
                                    <div class="bg-secondary text-white rounded-circle d-flex align-items-center justify-content-center" style="width:32px;height:32px;font-size:12px;">
                                        {{ substr($brand->name, 0, 1) }}
                                    </div>
                                @endif
                            </td>
                            <td class="fw-semibold">{{ $brand->name }}</td>
                            <td><small class="text-muted">{{ $brand->slug }}</small></td>
                            <td>{{ $brand->products_count ?? 0 }}</td>
                            <td>
                                <span class="badge bg-{{ $brand->status ? 'success' : 'secondary' }} badge-status">
                                    {{ $brand->status ? 'Active' : 'Inactive' }}
                                </span>
                            </td>
                            <td>
                                <div class="d-flex gap-1">
                                    <a href="{{ route('admin.brands.edit', $brand->id) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                                    <button type="button" class="btn btn-sm btn-outline-danger" data-confirm-delete data-url="{{ route('admin.brands.destroy', $brand->id) }}" data-message="Delete this brand?"><i class="bi bi-trash"></i></button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center py-4 text-muted">No brands found</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-3">{{ $brands->links() ?? '' }}</div>
    </div>
</div>
@endsection
