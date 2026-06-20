@extends('layouts.vendor')

@section('title', 'Reports')

@section('content')
<div class="content-header">
    <h4 class="fw-bold mb-0">Reports</h4>
    <small class="text-muted">View your store performance</small>
</div>

<div class="row g-3">
    <div class="col-md-4">
        <div class="card card-vendor text-center p-4">
            <i class="bi bi-graph-up fs-1 text-primary"></i>
            <h5 class="mt-2">Sales Report</h5>
            <p class="text-muted small">View your sales performance over time</p>
            <a href="{{ route('vendor.reports.sales') }}" class="btn btn-primary btn-sm">View Report</a>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card card-vendor text-center p-4">
            <i class="bi bi-box fs-1 text-success"></i>
            <h5 class="mt-2">Product Report</h5>
            <p class="text-muted small">See which products are performing best</p>
            <a href="{{ route('vendor.reports.products') }}" class="btn btn-success btn-sm">View Report</a>
        </div>
    </div>
</div>
@endsection
