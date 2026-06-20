@props(['product' => null])
@php
    $product = $product ?? $product ?? null;
@endphp
<div class="product-card card border-0 shadow-sm h-100 position-relative">
    @if($product->is_featured)
        <span class="badge bg-warning text-dark position-absolute top-0 start-0 m-2 z-1">Featured</span>
    @endif
    @if($product->is_new)
        <span class="badge bg-success position-absolute top-0 end-0 m-2 z-1">New</span>
    @endif
    @if($product->is_bestseller)
        <span class="badge bg-danger position-absolute top-0 start-0 m-2 z-1">Best Seller</span>
    @endif

    <div class="product-image position-relative overflow-hidden">
        <a href="{{ route('products.show', $product->slug) }}">
            <img src="{{ asset($product->featured_image ?? 'images/placeholder.png') }}"
                 class="card-img-top"
                 alt="{{ $product->name }}"
                 style="height:250px;object-fit:cover;transition:transform .3s;">
        </a>
        <div class="product-actions position-absolute top-50 end-0 translate-middle-y d-flex flex-column gap-1 pe-2 opacity-0" style="transition:opacity .3s;">
            <button class="btn btn-light btn-sm rounded-circle shadow add-to-wishlist" data-product-id="{{ $product->id }}" style="width:36px;height:36px;" data-bs-toggle="tooltip" title="Add to Wishlist">
                <i class="far fa-heart"></i>
            </button>
            <button class="btn btn-light btn-sm rounded-circle shadow" style="width:36px;height:36px;" data-bs-toggle="tooltip" title="Quick View">
                <i class="fas fa-eye"></i>
            </button>
            <button class="btn btn-light btn-sm rounded-circle shadow add-to-compare" data-product-id="{{ $product->id }}" style="width:36px;height:36px;" data-bs-toggle="tooltip" title="Compare">
                <i class="fas fa-sync-alt"></i>
            </button>
        </div>
    </div>

    <div class="card-body d-flex flex-column">
        @if($product->categories->first())
            <small class="text-muted text-uppercase small mb-1">{{ $product->categories->first()->name }}</small>
        @endif
        <h6 class="card-title mb-1">
            <a href="{{ route('products.show', $product->slug) }}" class="text-dark text-decoration-none stretched-link">
                {{ $product->name }}
            </a>
        </h6>

        <div class="mb-2">
            <div class="d-flex align-items-center small">
                @php $rating = round($product->reviews_avg_rating ?? 0); @endphp
                @for($i = 1; $i <= 5; $i++)
                    <i class="fas fa-star {{ $i <= $rating ? 'text-warning' : 'text-muted' }}" style="font-size:10px;"></i>
                @endfor
                <span class="text-muted ms-1">({{ $product->reviews_count ?? 0 }})</span>
            </div>
        </div>

        <div class="mt-auto d-flex align-items-center justify-content-between">
            <div>
                <span class="fw-bold text-primary fs-5">{{ number_format($product->price, 2) }} {{ config('settings.currency', 'USD') }}</span>
                @if($product->compare_price && $product->compare_price > $product->price)
                    <span class="text-muted text-decoration-line-through small ms-1">{{ number_format($product->compare_price, 2) }} {{ config('settings.currency', 'USD') }}</span>
                @endif
            </div>
        </div>

        <div class="mt-2 d-flex gap-2">
            <button class="btn btn-primary btn-sm flex-grow-1 add-to-cart" data-product-id="{{ $product->id }}">
                <i class="fas fa-shopping-cart me-1"></i>Add to Cart
            </button>
        </div>
    </div>
</div>

<style>
    .product-card:hover .product-image img {
        transform: scale(1.05);
    }
    .product-card:hover .product-actions {
        opacity: 1 !important;
    }
    .product-card .card-img-top {
        transition: transform .3s;
    }
    .product-actions .btn:hover i {
        color: #0d9488;
    }
    .product-card {
        transition: box-shadow .3s;
    }
    .product-card:hover {
        box-shadow: 0 .5rem 1rem rgba(0,0,0,.1) !important;
    }
</style>
