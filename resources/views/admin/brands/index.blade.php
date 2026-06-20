@extends('layouts.admin')

@section('title', 'Manage Brands')

@section('content')
<div class="content-header d-flex justify-content-between align-items-center mb-3">
    <div>
        <h4 class="fw-bold mb-0">Brands</h4>
        <small class="text-muted">Manage product brands</small>
    </div>
    <button type="button" class="btn btn-primary btn-sm" data-open-modal data-url="{{ route('admin.brands.create') }}" data-title="Add Brand">
        <i class="bi bi-plus-lg me-1"></i>Add Brand
    </button>
</div>

<div class="card card-dashboard">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-admin data-table" id="brands-table" data-url="{{ route('admin.brands.index') }}">
                <thead>
                    <tr>
                        <th data-column="name" data-searchable="true">Name</th>
                        <th data-column="slug">Slug</th>
                        <th data-column="status_html">Status</th>
                        <th data-column="products_count">Products</th>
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
    if ($.fn.DataTable.isDataTable('#brands-table')) {
        $('#brands-table').DataTable().destroy();
    }
    initDataTable('brands-table', '{{ route('admin.brands.index') }}', [
        { data: 'name' },
        { data: 'slug' },
        { data: 'status_html' },
        { data: 'products_count', defaultContent: '0' },
        { data: 'actions', orderable: false, searchable: false }
    ], { order: [[0, 'desc']] });
});
</script>
@endpush
