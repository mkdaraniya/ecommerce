@extends('layouts.admin')

@section('title', 'Manage Vendors')

@section('content')
<div class="content-header d-flex justify-content-between align-items-center mb-3">
    <div>
        <h4 class="fw-bold mb-0">Vendors</h4>
        <small class="text-muted">Manage vendor registrations and stores</small>
    </div>
    <button type="button" class="btn btn-primary btn-sm" data-open-modal data-url="{{ route('admin.vendors.create') }}" data-title="Add Vendor">
        <i class="bi bi-plus-lg me-1"></i>Add Vendor
    </button>
</div>

<div class="card card-dashboard">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-admin data-table" id="vendors-table">
                <thead>
                    <tr>
                        <th data-column="store" data-searchable="true">Store</th>
                        <th data-column="owner">Owner</th>
                        <th data-column="email" data-searchable="true">Email</th>
                        <th data-column="products">Products</th>
                        <th data-column="orders">Orders</th>
                        <th data-column="status">Status</th>
                        <th data-column="joined">Joined</th>
                        <th data-column="actions" data-orderable="false" data-searchable="false" style="width:140px;">Actions</th>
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
    initDataTable('vendors-table', '{{ route('admin.vendors.index') }}', [
        { data: 'store' },
        { data: 'owner', defaultContent: 'N/A' },
        { data: 'email' },
        { data: 'products', defaultContent: '0' },
        { data: 'orders', defaultContent: '0' },
        { data: 'status' },
        { data: 'joined', defaultContent: '-' },
        { data: 'actions', orderable: false, searchable: false }
    ], { order: [[0, 'desc']] });
});
</script>
@endpush
