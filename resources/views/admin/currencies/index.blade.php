@extends('layouts.admin')

@section('title', 'Manage Currencies')

@section('content')
<div class="content-header d-flex justify-content-between align-items-center mb-3">
    <div>
        <h4 class="fw-bold mb-0">Currencies</h4>
        <small class="text-muted">Manage supported currencies</small>
    </div>
    <div class="d-flex gap-2">
        <button type="button" class="btn btn-primary btn-sm" data-open-modal data-url="{{ route('admin.currencies.create') }}" data-title="Add Currency">
            <i class="bi bi-plus-lg me-1"></i>Add Currency
        </button>
        <form action="{{ route('admin.currencies.update-rates') }}" method="POST" class="d-inline">
            @csrf
            <button type="submit" class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-arrow-repeat me-1"></i>Update Rates
            </button>
        </form>
    </div>
</div>

<div class="card card-dashboard">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-admin data-table" id="currencies-table" data-url="{{ route('admin.currencies.index') }}">
                <thead>
                    <tr>
                        <th data-column="name" data-searchable="true">Name</th>
                        <th data-column="code">Code</th>
                        <th data-column="symbol">Symbol</th>
                        <th data-column="exchange_rate">Exchange Rate</th>
                        <th data-column="is_default_html">Default</th>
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
    if ($.fn.DataTable.isDataTable('#currencies-table')) {
        $('#currencies-table').DataTable().destroy();
    }
    initDataTable('currencies-table', '{{ route('admin.currencies.index') }}', [
        { data: 'name' },
        { data: 'code' },
        { data: 'symbol' },
        { data: 'exchange_rate', render: function(data) { return parseFloat(data).toFixed(4); } },
        { data: 'is_default_html' },
        { data: 'status_html' },
        { data: 'actions', orderable: false, searchable: false }
    ], { order: [[0, 'desc']] });
});
</script>
@endpush
