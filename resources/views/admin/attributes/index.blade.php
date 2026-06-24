@extends('layouts.admin')

@section('title', 'Manage Attributes')

@section('content')
<div class="content-header d-flex justify-content-between align-items-center mb-3">
    <div>
        <h4 class="fw-bold mb-0">Attributes</h4>
        <small class="text-muted">Manage product attributes</small>
    </div>
    <button type="button" class="btn btn-primary btn-sm" data-open-modal data-url="{{ route('admin.attributes.create') }}" data-title="Add Attribute">
        <i class="bi bi-plus-lg me-1"></i>Add Attribute
    </button>
</div>

<div class="card card-dashboard">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-admin data-table" id="attributes-table" data-url="{{ route('admin.attributes.index') }}">
                <thead>
                    <tr>
                        <th data-column="name" data-searchable="true">Name</th>
                        <th data-column="type_html">Type</th>
                        <th data-column="values_count">Values</th>
                        <th data-column="display_order">Order</th>
                        <th data-column="status_html">Status</th>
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
    if ($.fn.DataTable.isDataTable('#attributes-table')) {
        $('#attributes-table').DataTable().destroy();
    }
    initDataTable('attributes-table', '{{ route('admin.attributes.index') }}', [
        { data: 'name' },
        { data: 'type_html' },
        { data: 'values_count', defaultContent: '0' },
        { data: 'display_order', defaultContent: '0' },
        { data: 'status_html' },
        { data: 'actions', orderable: false, searchable: false }
    ], { order: [[0, 'desc']] });
});
</script>
@endpush
