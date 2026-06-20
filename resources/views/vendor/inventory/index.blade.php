@extends('layouts.vendor')

@section('title', 'Inventory')

@section('content')
<div class="content-header">
    <h4 class="fw-bold mb-0">Inventory</h4>
    <small class="text-muted">Manage your product stock</small>
</div>

<div class="card card-vendor">
    <div class="card-body">
        <form method="POST" action="{{ route('vendor.inventory.bulk-update') }}" id="inventoryForm">
            @csrf
            <div class="table-responsive">
                <table class="table table-admin mb-0">
                    <thead>
                        <tr>
                            <th style="width:50px;"></th>
                            <th>Product</th>
                            <th>SKU</th>
                            <th>Current Stock</th>
                            <th>Low Stock Alert</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($inventory ?? [] as $item)
                            <tr>
                                <td>
                                    <img src="{{ asset($item->product->featured_image ?? 'images/placeholder.png') }}" style="width:40px;height:40px;object-fit:cover;" class="rounded">
                                </td>
                                <td class="fw-semibold">{{ $item->product->name ?? 'N/A' }}</td>
                                <td><small class="text-muted">{{ $item->product->sku ?? 'N/A' }}</small></td>
                                <td>
                                    <input type="number" name="stock[{{ $item->id }}]" class="form-control form-control-sm" style="width:100px;" value="{{ $item->stock ?? 0 }}" min="0">
                                </td>
                                <td>
                                    <input type="number" name="low_stock_threshold[{{ $item->id }}]" class="form-control form-control-sm" style="width:100px;" value="{{ $item->low_stock_threshold ?? 5 }}" min="0">
                                </td>
                                <td>
                                    <span class="badge bg-{{ ($item->stock ?? 0) > ($item->low_stock_threshold ?? 5) ? 'success' : 'danger' }} badge-status">
                                        {{ ($item->stock ?? 0) > ($item->low_stock_threshold ?? 5) ? 'In Stock' : 'Low Stock' }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="text-center py-4 text-muted">No inventory items found</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-4">
                <button type="submit" class="btn btn-primary px-4"><i class="bi bi-save me-1"></i>Update Inventory</button>
            </div>
        </form>
    </div>
</div>
@endsection
