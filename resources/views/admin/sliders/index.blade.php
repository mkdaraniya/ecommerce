@extends('layouts.admin')

@section('title', 'Manage Sliders')

@section('content')
<div class="content-header d-flex justify-content-between align-items-center">
    <div>
        <h4 class="fw-bold mb-0">Sliders</h4>
        <small class="text-muted">Manage homepage sliders</small>
    </div>
    <a href="{{ route('admin.sliders.create') }}" class="btn btn-primary btn-sm">
        <i class="bi bi-plus-lg me-1"></i>Add Slider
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
                        <th>Order</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($sliders ?? [] as $slider)
                        <tr>
                            <td>
                                <img src="{{ asset($slider->image ?? 'images/placeholder.png') }}" style="width:60px;height:40px;object-fit:cover;" class="rounded">
                            </td>
                            <td class="fw-semibold">{{ $slider->title ?? 'Untitled' }}</td>
                            <td>{{ $slider->sort_order ?? 0 }}</td>
                            <td>
                                <span class="badge bg-{{ $slider->is_active ? 'success' : 'secondary' }} badge-status">
                                    {{ $slider->is_active ? 'Active' : 'Inactive' }}
                                </span>
                            </td>
                            <td>
                                <div class="d-flex gap-1">
                                    <a href="{{ route('admin.sliders.edit', $slider->id) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                                    <button type="button" class="btn btn-sm btn-outline-danger" data-confirm-delete data-url="{{ route('admin.sliders.destroy', $slider->id) }}" data-message="Delete this slider?"><i class="bi bi-trash"></i></button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-center py-4 text-muted">No sliders found</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-3">{{ $sliders->links() ?? '' }}</div>
    </div>
</div>
@endsection
