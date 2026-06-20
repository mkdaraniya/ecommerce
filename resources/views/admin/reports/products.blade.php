@extends('layouts.admin')

@section('title', 'Product Report')

@section('content')
<div class="content-header">
    <h4 class="fw-bold mb-0">Product Report</h4>
    <small class="text-muted">Product performance overview</small>
</div>

<div class="card card-dashboard">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-admin mb-0">
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>Vendor</th>
                        <th>Price</th>
                        <th>Sold</th>
                        <th>Revenue</th>
                        <th>Stock</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($products ?? [] as $product)
                        <tr>
                            <td class="fw-semibold">{{ $product->name }}</td>
                            <td><small>{{ $product->vendor->store_name ?? 'N/A' }}</small></td>
                            <td>{{ number_format($product->price, 2) }}</td>
                            <td>{{ $product->sold_count ?? 0 }}</td>
                            <td class="fw-semibold">{{ number_format(($product->sold_count ?? 0) * $product->price, 2) }}</td>
                            <td>{{ $product->stock ?? 0 }}</td>
                            <td>
                                <span class="badge bg-{{ $product->status === 'active' ? 'success' : 'secondary' }} badge-status">{{ ucfirst($product->status) }}</span>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="text-center py-4 text-muted">No products found</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
