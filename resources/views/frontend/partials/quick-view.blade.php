<div class="row">
    <div class="col-md-6">
        <img src="{{ asset($product->featured_image ?? 'images/placeholder.png') }}" class="img-fluid rounded" alt="{{ $product->name }}">
    </div>
    <div class="col-md-6">
        <h4 class="fw-bold">{{ $product->name }}</h4>
        <p class="text-muted small">{{ $product->short_description }}</p>
        <h3 class="text-primary fw-bold">{{ number_format($product->price, 2) }}</h3>
        @if($product->stock_qty > 0)
            <span class="badge bg-success">In Stock</span>
        @else
            <span class="badge bg-danger">Out of Stock</span>
        @endif
        <hr>
        <a href="{{ route('products.show', $product->slug) }}" class="btn btn-primary">View Details</a>
    </div>
</div>
