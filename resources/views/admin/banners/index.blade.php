@extends('layouts.admin')

@section('title', 'Manage Banners')

@section('content')
<div class="content-header d-flex justify-content-between align-items-center">
    <div>
        <h4 class="fw-bold mb-0">Banners</h4>
        <small class="text-muted">Manage promotional banners</small>
    </div>
    <a href="{{ route('admin.banners.create') }}" class="btn btn-primary btn-sm">
        <i class="bi bi-plus-lg me-1"></i>Add Banner
    </a>
</div>

<div class="card card-dashboard">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-admin mb-0">
                <thead>
                    <tr>
                        <th style="width:60px;">Image</th>
                        <th>Title</th>
                        <th>Position</th>
                        <th>Order</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($banners ?? [] as $banner)
                        <tr>
                            <td>
                                <img src="{{ asset($banner->image ?? 'images/placeholder.png') }}" style="width:60px;height:40px;object-fit:cover;" class="rounded">
                            </td>
                            <td class="fw-semibold">{{ $banner->title ?? 'Untitled' }}</td>
                            <td><span class="badge bg-info badge-status">{{ $banner->position ?? 'N/A' }}</span></td>
                            <td>{{ $banner->sort_order ?? 0 }}</td>
                            <td>
                                <span class="badge bg-{{ $banner->is_active ? 'success' : 'secondary' }} badge-status">
                                    {{ $banner->is_active ? 'Active' : 'Inactive' }}
                                </span>
                            </td>
                            <td>
                                <div class="d-flex gap-1">
                                    <a href="{{ route('admin.banners.edit', $banner->id) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                                    <button type="button" class="btn btn-sm btn-outline-danger" data-confirm-delete data-url="{{ route('admin.banners.destroy', $banner->id) }}" data-message="Delete this banner?"><i class="bi bi-trash"></i></button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center py-4 text-muted">No banners found</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-3">{{ $banners->links() ?? '' }}</div>
    </div>
</div>
@endsection
