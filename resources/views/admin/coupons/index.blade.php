@extends('layouts.admin')

@section('title', 'Manage Coupons')

@section('content')
<div class="content-header d-flex justify-content-between align-items-center mb-3">
    <div>
        <h4 class="fw-bold mb-0">Coupons</h4>
        <small class="text-muted">Manage discount coupons</small>
    </div>
    <button type="button" class="btn btn-primary btn-sm" data-open-modal data-url="{{ route('admin.coupons.create') }}" data-title="Add Coupon">
        <i class="bi bi-plus-lg me-1"></i>Add Coupon
    </button>
</div>

<div class="card card-dashboard">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-admin data-table" id="coupons-table" data-url="{{ route('admin.coupons.index') }}">
                <thead>
                    <tr>
                        <th data-column="code" data-searchable="true">Code</th>
                        <th data-column="name" data-searchable="true">Name</th>
                        <th data-column="type">Type</th>
                        <th data-column="value_html">Value</th>
                        <th data-column="usage_html">Usage</th>
                        <th data-column="starts_at_html">Valid From</th>
                        <th data-column="expires_at_html">Valid To</th>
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
    if ($.fn.DataTable.isDataTable('#coupons-table')) {
        $('#coupons-table').DataTable().destroy();
    }
    initDataTable('coupons-table', '{{ route('admin.coupons.index') }}', [
        { data: 'code' },
        { data: 'name' },
        { data: 'type' },
        { data: 'value_html' },
        { data: 'usage_html' },
        { data: 'starts_at_html', defaultContent: '-' },
        { data: 'expires_at_html', defaultContent: '-' },
        { data: 'status_html' },
        { data: 'actions', orderable: false, searchable: false }
    ], { order: [[0, 'desc']] });
});
</script>
@endpush
