@extends('layouts.frontend')

@section('title', 'Compare Products - '.config('app.name'))

@section('content')
    @include('frontend.partials.breadcrumb', ['items' => [['label' => 'Compare Products']]])

    <section class="py-4">
        <div class="container">
            <h4 class="fw-bold mb-4">Compare Products</h4>

            @if(isset($products) && $products->count() > 1)
                <div class="table-responsive">
                    <table class="table table-bordered table-compare align-middle">
                        <thead class="bg-light">
                            <tr>
                                <th style="width:150px;min-width:150px;">Features</th>
                                @foreach($products as $product)
                                    <th class="text-center" style="min-width:220px;">
                                        <form action="{{ route('compare.remove', $product->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-outline-danger float-end"><i class="fas fa-times"></i></button>
                                        </form>
                                    </th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <th class="bg-light">Image</th>
                                @foreach($products as $product)
                                    <td class="text-center">
                                        <a href="{{ route('products.show', $product->slug) }}">
                                            <img src="{{ asset($product->featured_image ?? 'images/placeholder.png') }}" alt="{{ $product->name }}" style="width:150px;height:150px;object-fit:cover;" class="rounded">
                                        </a>
                                    </td>
                                @endforeach
                            </tr>
                            <tr>
                                <th class="bg-light">Name</th>
                                @foreach($products as $product)
                                    <td class="text-center fw-semibold">
                                        <a href="{{ route('products.show', $product->slug) }}" class="text-decoration-none text-dark">{{ $product->name }}</a>
                                    </td>
                                @endforeach
                            </tr>
                            <tr>
                                <th class="bg-light">Price</th>
                                @foreach($products as $product)
                                    <td class="text-center">
                                        <span class="fw-bold text-primary fs-5">{{ number_format($product->selling_price, 2) }} {{ config('settings.currency', 'USD') }}</span>
                                        @if($product->compare_price > $product->selling_price)
                                            <br><span class="text-muted text-decoration-line-through small">{{ number_format($product->compare_price, 2) }} {{ config('settings.currency', 'USD') }}</span>
                                        @endif
                                    </td>
                                @endforeach
                            </tr>
                            <tr>
                                <th class="bg-light">Rating</th>
                                @foreach($products as $product)
                                    <td class="text-center">
                                        @php $rating = round($product->reviews_avg_rating ?? 0); @endphp
                                        @for($i = 1; $i <= 5; $i++)
                                            <i class="fas fa-star {{ $i <= $rating ? 'text-warning' : 'text-muted' }}"></i>
                                        @endfor
                                        <br><small class="text-muted">({{ $product->reviews_count ?? 0 }})</small>
                                    </td>
                                @endforeach
                            </tr>
                            <tr>
                                <th class="bg-light">Description</th>
                                @foreach($products as $product)
                                    <td class="text-center small">
                                        {{ Str::limit(strip_tags($product->description), 150) }}
                                    </td>
                                @endforeach
                            </tr>
                            <tr>
                                <th class="bg-light">SKU</th>
                                @foreach($products as $product)
                                    <td class="text-center">{{ $product->sku ?? 'N/A' }}</td>
                                @endforeach
                            </tr>
                            @if($products->first()->attributes->count() > 0)
                                @foreach($products->first()->attributes->groupBy('name') as $attrName => $attrs)
                                    <tr>
                                        <th class="bg-light">{{ $attrName }}</th>
                                        @foreach($products as $product)
                                            <td class="text-center">
                                                {{ $product->attributes->where('name', $attrName)->pluck('value')->implode(', ') ?: 'N/A' }}
                                            </td>
                                        @endforeach
                                    </tr>
                                @endforeach
                            @endif
                            <tr>
                                <th class="bg-light">Availability</th>
                                @foreach($products as $product)
                                    <td class="text-center">
                                        @if($product->stock > 0)
                                            <span class="badge bg-success">In Stock ({{ $product->stock }})</span>
                                        @else
                                            <span class="badge bg-danger">Out of Stock</span>
                                        @endif
                                    </td>
                                @endforeach
                            </tr>
                            <tr>
                                <th class="bg-light">Action</th>
                                @foreach($products as $product)
                                    <td class="text-center">
                                        @if($product->stock > 0)
                                            <form action="{{ route('cart.add') }}" method="POST">
                                                @csrf
                                                <input type="hidden" name="product_id" value="{{ $product->id }}">
                                                <input type="hidden" name="quantity" value="1">
                                                <button type="submit" class="btn btn-primary btn-sm w-100">
                                                    <i class="fas fa-shopping-cart me-1"></i>Add to Cart
                                                </button>
                                            </form>
                                        @else
                                            <button class="btn btn-secondary btn-sm w-100" disabled>Out of Stock</button>
                                        @endif
                                    </td>
                                @endforeach
                            </tr>
                        </tbody>
                    </table>
                </div>
            @else
                <div class="text-center py-5">
                    <i class="fas fa-sync-alt text-muted" style="font-size:4rem;"></i>
                    <h5 class="mt-3">No Products to Compare</h5>
                    <p class="text-muted">Add at least two products to compare them side by side.</p>
                    <a href="{{ route('products.index') }}" class="btn btn-primary">
                        <i class="fas fa-shopping-bag me-2"></i>Browse Products
                    </a>
                </div>
            @endif
        </div>
    </section>
@endsection

@section('styles')
    <style>
        .table-compare th {
            background-color: #f8f9fa;
            font-weight: 600;
            vertical-align: middle;
        }
        .table-compare td {
            vertical-align: middle;
        }
    </style>
@endsection
