@extends('layouts.admin')

@section('title', 'Manage Categories')

@section('content')
<div class="content-header d-flex justify-content-between align-items-center mb-3">
    <div>
        <h4 class="fw-bold mb-0">Categories</h4>
        <small class="text-muted">Organize product categories</small>
    </div>
    <button type="button" class="btn btn-primary btn-sm" data-open-modal data-url="{{ route('admin.categories.create') }}" data-title="Add Category">
        <i class="bi bi-plus-lg me-1"></i>Add Category
    </button>
</div>

<div class="card card-dashboard">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-admin data-table" id="categories-table" data-url="{{ route('admin.categories.index') }}">
                <thead>
                    <tr>
                        <th data-column="id" data-orderable="true">#</th>
                        <th data-column="name" data-searchable="true">Name</th>
                        <th data-column="parent_name">Parent</th>
                        <th data-column="products_count">Products</th>
                        <th data-column="status">Status</th>
                        <th data-column="is_featured">Featured</th>
                        <th data-column="display_order">Order</th>
                        <th data-column="actions" data-orderable="false" data-searchable="false" style="width:100px;">Actions</th>
                    </tr>
                </thead>
            </table>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
$(function () {
    var table = initDataTable('categories-table', '{{ route('admin.categories.index') }}', [
        { data: 'id' },
        { data: 'name' },
        { data: 'parent_name', defaultContent: '-' },
        { data: 'products_count', defaultContent: '0' },
        { data: 'status' },
        { data: 'is_featured' },
        { data: 'display_order', defaultContent: '0' },
        { data: 'actions', orderable: false, searchable: false }
    ], { order: [[6, 'asc']] });
});
</script>
@endsection
