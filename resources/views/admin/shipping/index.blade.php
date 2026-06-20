@extends('layouts.admin')

@section('title', 'Manage Shipping Methods')

@section('content')
<div class="content-header d-flex justify-content-between align-items-center mb-3">
    <div>
        <h4 class="fw-bold mb-0">Shipping Methods</h4>
        <small class="text-muted">Manage shipping options</small>
    </div>
    <button type="button" class="btn btn-primary btn-sm" data-open-modal data-url="{{ route('admin.shipping.create') }}" data-title="Add Shipping Method">
        <i class="bi bi-plus-lg me-1"></i>Add Method
    </button>
</div>

<div class="card card-dashboard">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-admin data-table" id="shipping-table" data-url="{{ route('admin.shipping.index') }}">
                <thead>
                    <tr>
                        <th data-column="name" data-searchable="true">Name</th>
                        <th data-column="provider_html">Provider</th>
                        <th data-column="base_rate_html">Base Rate</th>
                        <th data-column="estimated_days_html">Est. Delivery</th>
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
    if ($.fn.DataTable.isDataTable('#shipping-table')) {
        $('#shipping-table').DataTable().destroy();
    }
    initDataTable('shipping-table', '{{ route('admin.shipping.index') }}', [
        { data: 'name' },
        { data: 'provider_html' },
        { data: 'base_rate_html' },
        { data: 'estimated_days_html' },
        { data: 'status_html' },
        { data: 'actions', orderable: false, searchable: false }
    ], { order: [[0, 'desc']] });
});
</script>
@endpush
