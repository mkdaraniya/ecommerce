@extends('layouts.vendor')

@section('title', 'My Products')

@section('content')
<div class="content-header d-flex justify-content-between align-items-center">
    <div>
        <h4 class="fw-bold mb-0">My Products</h4>
        <small class="text-muted">Manage your product catalog</small>
    </div>
    <a href="{{ route('vendor.products.create') }}" class="btn btn-primary btn-sm">
        <i class="bi bi-plus-lg me-1"></i>Add Product
    </a>
</div>

<div class="card card-vendor">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-admin mb-0">
                <thead>
                    <tr>
                        <th style="width:50px;"></th>
                        <th>Name</th>
                        <th>SKU</th>
                        <th>Price</th>
                        <th>Stock</th>
                        <th>Sold</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($products ?? [] as $product)
                        <tr>
                            <td>
                                <img src="{{ asset($product->featured_image ?? 'images/placeholder.png') }}" style="width:40px;height:40px;object-fit:cover;" class="rounded">
                            </td>
                            <td class="fw-semibold">{{ $product->name }}</td>
                            <td><small class="text-muted">{{ $product->sku ?? 'N/A' }}</small></td>
                            <td class="fw-semibold">{{ number_format($product->price, 2) }}</td>
                            <td>
                                @if($product->stock > 0)
                                    <span class="text-success">{{ $product->stock }}</span>
                                @else
                                    <span class="text-danger">Out of Stock</span>
                                @endif
                            </td>
                            <td>{{ $product->sold_count ?? 0 }}</td>
                            <td>
                                <span class="badge bg-{{ $product->status === 'active' ? 'success' : ($product->status === 'draft' ? 'secondary' : 'warning') }} badge-status">
                                    {{ ucfirst($product->status) }}
                                </span>
                            </td>
                            <td>
                                <div class="d-flex gap-1">
                                    <a href="{{ route('vendor.products.edit', $product->id) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                                    <button type="button" class="btn btn-sm btn-outline-danger" data-confirm-delete data-url="{{ route('vendor.products.destroy', $product->id) }}" data-message="Delete this product?"><i class="bi bi-trash"></i></button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="text-center py-4 text-muted">No products found. <a href="{{ route('vendor.products.create') }}">Add your first product</a></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-3">{{ $products->links() ?? '' }}</div>
    </div>
</div>
@endsection
