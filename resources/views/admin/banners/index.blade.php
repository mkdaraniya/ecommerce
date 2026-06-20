@extends('layouts.admin')

@section('title', 'Manage Banners')

@section('content')
<div class="content-header d-flex justify-content-between align-items-center mb-3">
    <div>
        <h4 class="fw-bold mb-0">Banners</h4>
        <small class="text-muted">Manage promotional banners</small>
    </div>
    <button type="button" class="btn btn-primary btn-sm" data-open-modal data-url="{{ route('admin.banners.create') }}" data-title="Add Banner">
        <i class="bi bi-plus-lg me-1"></i>Add Banner
    </button>
</div>

<div class="card card-dashboard">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-admin data-table" id="banners-table">
                <thead>
                    <tr>
                        <th data-column="image" data-orderable="false" style="width:80px;">Image</th>
                        <th data-column="title" data-searchable="true">Title</th>
                        <th data-column="position" data-searchable="true">Position</th>
                        <th data-column="sort_order">Order</th>
                        <th data-column="is_active">Status</th>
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
    initDataTable('banners-table', '{{ route('admin.banners.index') }}', [
        { data: 'image', orderable: false, searchable: false },
        { data: 'title' },
        { data: 'position', defaultContent: '-' },
        { data: 'sort_order', defaultContent: '0' },
        { data: 'is_active' },
        { data: 'actions', orderable: false, searchable: false }
    ]);
});
</script>
@endpush
