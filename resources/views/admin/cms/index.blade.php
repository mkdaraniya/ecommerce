@extends('layouts.admin')

@section('title', 'Manage CMS Pages')

@section('content')
<div class="content-header d-flex justify-content-between align-items-center mb-3">
    <div>
        <h4 class="fw-bold mb-0">CMS Pages</h4>
        <small class="text-muted">Manage static pages</small>
    </div>
    <button type="button" class="btn btn-primary btn-sm" data-open-modal data-url="{{ route('admin.cms.create') }}" data-title="Add Page">
        <i class="bi bi-plus-lg me-1"></i>Add Page
    </button>
</div>

<div class="card card-dashboard">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-admin data-table" id="cms-table">
                <thead>
                    <tr>
                        <th data-column="title" data-searchable="true">Title</th>
                        <th data-column="slug" data-searchable="true">Slug</th>
                        <th data-column="is_active">Status</th>
                        <th data-column="sort_order">Order</th>
                        <th data-column="updated_at">Updated</th>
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
    initDataTable('cms-table', '{{ route('admin.cms.index') }}', [
        { data: 'title' },
        { data: 'slug' },
        { data: 'is_active' },
        { data: 'sort_order', defaultContent: '0' },
        { data: 'updated_at', defaultContent: '-' },
        { data: 'actions', orderable: false, searchable: false }
    ]);
});
</script>
@endpush
