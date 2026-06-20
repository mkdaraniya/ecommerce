@extends('layouts.admin')

@section('title', 'Manage Products')

@section('content')
    <div class="content-header d-flex justify-content-between align-items-center">
        <div>
            <h4 class="fw-bold mb-0">Products</h4>
            <small class="text-muted">Manage all marketplace products</small>
        </div>
        <a href="{{ route('admin.products.create') }}" class="btn btn-primary btn-sm">
            <i class="bi bi-plus-lg me-1"></i>Add Product
        </a>
    </div>

    <div class="card card-dashboard">
        <div class="card-body">
            <form method="GET" class="row g-2 mb-3">
                <div class="col-md-3">
                    <input type="text" name="search" class="form-control form-control-sm" placeholder="Search products..." value="{{ request('search') }}">
                </div>
                <div class="col-md-2">
                    <select name="status" class="form-select form-select-sm">
                        <option value="">All Status</option>
                        <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
                        <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                        <option value="draft" {{ request('status') == 'draft' ? 'selected' : '' }}>Draft</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <select name="vendor" class="form-select form-select-sm">
                        <option value="">All Vendors</option>
                        @php $vendors = \App\Models\Vendor::active()->verified()->get(); @endphp
                        @foreach($vendors as $v)
                            <option value="{{ $v->id }}" {{ request('vendor') == $v->id ? 'selected' : '' }}>{{ $v->store_name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <select name="category" class="form-select form-select-sm">
                        <option value="">All Categories</option>
                        @php $categories = \App\Models\Category::active()->get(); @endphp
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ request('category') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-1">
                    <button type="submit" class="btn btn-primary btn-sm w-100"><i class="bi bi-search"></i></button>
                </div>
                <div class="col-md-2">
                    <a href="{{ route('admin.products.index') }}" class="btn btn-outline-secondary btn-sm w-100">Clear</a>
                </div>
            </form>

            <div class="table-responsive">
                <table class="table table-admin mb-0">
                    <thead>
                        <tr>
                            <th style="width:50px;"></th>
                            <th>Name</th>
                            <th>Vendor</th>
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
                                    @if($product->featured_image)
                                        <img src="{{ asset($product->featured_image) }}" style="width:40px;height:40px;object-fit:cover;" class="rounded">
                                    @else
                                        <div style="width:40px;height:40px;background:#e9ecef;border-radius:0.25rem;display:flex;align-items:center;justify-content:center"><i class="bi bi-image text-muted"></i></div>
                                    @endif
                                </td>
                                <td class="fw-semibold">
                                    <a href="{{ route('admin.products.edit', $product->id) }}" class="text-decoration-none">{{ $product->name }}</a>
                                    <br><small class="text-muted">SKU: {{ $product->sku ?? 'N/A' }}</small>
                                </td>
                                <td><small>{{ $product->vendor->store_name ?? 'Admin' }}</small></td>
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
                                        <a href="{{ route('admin.products.edit', $product->id) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                                        <button type="button" class="btn btn-sm btn-outline-danger" data-confirm-delete data-url="{{ route('admin.products.destroy', $product->id) }}" data-message="Delete this product?"><i class="bi bi-trash"></i></button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="8" class="text-center py-4 text-muted">No products found</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-3">{{ $products->appends(request()->query())->links() ?? '' }}</div>
        </div>
    </div>
@endsection
