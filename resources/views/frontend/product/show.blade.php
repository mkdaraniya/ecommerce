@extends('layouts.frontend')

@section('title', $product->name.' - '.config('app.name'))

@section('meta_description', Str::limit(strip_tags($product->description), 160))

@section('og_tags')
    <meta property="og:title" content="{{ $product->name }}">
    <meta property="og:description" content="{{ Str::limit(strip_tags($product->description), 160) }}">
    <meta property="og:image" content="{{ $product->default_image ?: imageUrl(null, 'product') }}">
    <meta property="og:type" content="product">
    <meta property="product:price:amount" content="{{ $product->price }}">
    <meta property="product:price:currency" content="{{ config('settings.currency', 'USD') }}">
@endsection

@section('content')
    @include('frontend.partials.breadcrumb', ['items' => [
        ['label' => 'Shop', 'url' => route('products.index')],
        ['label' => $product->categories->first()->name ?? 'Product', 'url' => $product->categories->first() ? route('categories.show', $product->categories->first()->slug) : null],
        ['label' => $product->name]
    ]])

    <section class="py-4">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-6">
                    <div class="position-relative">
                        <img src="{{ $product->default_image ?: imageUrl(null, 'product') }}"
                             class="img-fluid rounded-3 w-100" alt="{{ $product->name }}"
                             id="mainProductImage" style="max-height:500px;object-fit:cover;">
                        @if($product->is_featured)
                            <span class="badge bg-warning text-dark position-absolute top-0 start-0 m-3">Featured</span>
                        @endif
                    </div>
                    @if($product->images->count() > 0)
                        <div class="d-flex gap-2 mt-3">
                            <img src="{{ $product->default_image ?: imageUrl(null, 'product') }}"
                                 class="img-thumbnail product-thumb active" style="width:80px;height:80px;object-fit:cover;cursor:pointer;"
                                 onclick="changeImage(this.src)">
                            @foreach($product->images as $image)
                                <img src="{{ $image->image_url ?: imageUrl(null, 'product') }}"
                                     class="img-thumbnail product-thumb" style="width:80px;height:80px;object-fit:cover;cursor:pointer;"
                                     onclick="changeImage(this.src)">
                            @endforeach
                        </div>
                    @endif
                </div>

                <div class="col-lg-6">
                    @if($product->vendor)
                        <small class="text-muted">
                            <i class="fas fa-store me-1"></i>Sold by:
                            <a href="{{ route('vendors.show', $product->vendor->slug) }}" class="text-decoration-none">{{ $product->vendor->store_name }}</a>
                        </small>
                    @endif

                    <h1 class="fw-bold mb-2">{{ $product->name }}</h1>

                    <div class="d-flex align-items-center gap-3 mb-3">
                        <div>
                            @php $reviews = $product->relationLoaded('reviews') ? $product->reviews : collect(); $avgRating = round($reviews->avg('rating') ?? 0); @endphp
                            @for($i = 1; $i <= 5; $i++)
                                <i class="fas fa-star {{ $i <= $avgRating ? 'text-warning' : 'text-muted' }}"></i>
                            @endfor
                            <small class="text-muted ms-1">({{ $reviews->count() }} reviews)</small>
                        </div>
                        <small class="text-muted">
                            <i class="fas fa-shopping-bag me-1"></i>{{ $product->orderItems()->sum('quantity') ?? 0 }} sold
                        </small>
                    </div>

                    <div class="mb-3">
                        <span class="fw-bold text-primary fs-3">{{ number_format($product->price, 2) }} {{ config('settings.currency', 'USD') }}</span>
                        @if($product->compare_price && $product->compare_price > $product->price)
                            <span class="text-muted text-decoration-line-through ms-2 fs-5">{{ number_format($product->compare_price, 2) }} {{ config('settings.currency', 'USD') }}</span>
                            <span class="badge bg-danger ms-2">{{ round((($product->compare_price - $product->price) / $product->compare_price) * 100) }}% OFF</span>
                        @endif
                    </div>

                    @if($product->relationLoaded('bundle') && $product->bundle)
                        <div class="alert alert-info py-2 px-3 mb-3">
                            <strong><i class="fas fa-tags me-1"></i>Bundle Offer</strong>
                            @if($product->bundle->discount_type === 'percentage')
                                <span class="badge bg-success ms-2">{{ $product->bundle->discount_value }}% off</span>
                            @else
                                <span class="badge bg-success ms-2">{{ number_format($product->bundle->discount_value, 2) }} {{ config('settings.currency', 'USD') }} off</span>
                            @endif
                            @if($product->bundle->relationLoaded('items') && $product->bundle->items->count() > 0)
                                <div class="mt-1 small">
                                    <span class="text-muted">Includes:</span>
                                    @foreach($product->bundle->items as $bi)
                                        <span class="badge bg-light text-dark me-1">{{ $bi->product?->name ?? 'Product' }} x{{ $bi->quantity }}</span>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    @endif

                    <div class="mb-3">
                        <p class="mb-0">{!! Str::limit(strip_tags($product->short_description ?? $product->description), 200) !!}</p>
                    </div>

                    <hr>

                    <form id="addToCartForm" action="{{ route('cart.add') }}" method="POST">
                        @csrf
                        <input type="hidden" name="product_id" value="{{ $product->id }}">
                        <input type="hidden" name="variant_id" id="selectedVariantId" value="">

                        @php
                            $visibleAttributes = $product->attributes->filter(fn($a) => $a->is_visible_on_product_page);
                            $hasVariants = $product->variants->count() > 0;
                            $variantMap = [];
                            if ($hasVariants) {
                                foreach ($product->variants as $v) {
                                    $v->load('attributes.attribute', 'attributes.attributeValue');
                                    $keyParts = [];
                                    foreach ($v->attributes as $va) {
                                        $keyParts[] = $va->attribute->name . '=' . $va->attributeValue->value;
                                    }
                                    sort($keyParts);
                                    $key = implode('|||', $keyParts);
                                    $variantMap[$key] = [
                                        'id' => $v->id,
                                        'price' => (float)($v->price ?? $product->price),
                                        'compare_price' => (float)($v->compare_price ?? 0),
                                        'stock' => $v->stock_qty ?? 0,
                                        'sku' => $v->sku ?? '',
                                    ];
                                }
                            }
                        @endphp

                        @if($visibleAttributes->count() > 0)
                            @foreach($visibleAttributes as $attr)
                                @php $attrValues = $attr->values->filter(fn($v) => $v->attributeValue); @endphp
                                @if($attrValues->count() > 0)
                                    <div class="mb-3">
                                        <label class="form-label fw-semibold">{{ $attr->attribute->name }}</label>
                                        <div class="d-flex flex-wrap gap-2">
                                            @foreach($attrValues as $value)
                                                <label class="variant-option btn btn-outline-secondary btn-sm {{ $loop->first ? 'active' : '' }}">
                                                    <input type="radio" name="attributes[{{ $attr->attribute->name }}]" value="{{ $value->attributeValue->value }}"
                                                           class="d-none" {{ $loop->first ? 'checked' : '' }}>
                                                    {{ $value->attributeValue->value }}
                                                </label>
                                            @endforeach
                                        </div>
                                    </div>
                                @endif
                            @endforeach
                        @endif

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Quantity</label>
                            <div class="input-group" style="max-width:150px;">
                                <button type="button" class="btn btn-outline-secondary" onclick="decrementQty()">-</button>
                                <input type="number" name="quantity" id="quantity" class="form-control text-center" value="1" min="1" max="999">
                                <button type="button" class="btn btn-outline-secondary" onclick="incrementQty()">+</button>
                            </div>
                            <small class="text-muted" id="stockDisplay">{{ $product->stock_qty ?? 0 }} items available</small>
                        </div>

                        <div class="mb-3" id="variantPriceDisplay" style="display:none;">
                            <span class="fw-bold text-primary fs-3" id="variantPrice"></span>
                            <span class="text-muted text-decoration-line-through ms-2 fs-5" id="variantComparePrice" style="display:none;"></span>
                        </div>

                        <div class="d-flex gap-2 mb-3" id="addToCartButtons">
                            <button type="submit" class="btn btn-primary btn-lg flex-grow-1 add-to-cart-btn">
                                <i class="fas fa-shopping-cart me-2"></i>Add to Cart
                            </button>
                            <button type="button" class="btn btn-success btn-lg flex-grow-1 buy-now-btn">
                                <i class="fas fa-bolt me-2"></i>Buy Now
                            </button>
                        </div>
                    </form>

                    <div class="d-flex gap-3">
                        <button class="btn btn-outline-danger btn-sm add-to-wishlist" data-product-id="{{ $product->id }}">
                            <i class="far fa-heart me-1"></i>Add to Wishlist
                        </button>
                        <button class="btn btn-outline-secondary btn-sm add-to-compare" data-product-id="{{ $product->id }}">
                            <i class="fas fa-sync-alt me-1"></i>Compare
                        </button>
                        <button class="btn btn-outline-secondary btn-sm" onclick="shareProduct()">
                            <i class="fas fa-share-alt me-1"></i>Share
                        </button>
                    </div>

                    <hr>
                    <div class="small text-muted">
                        <i class="fas fa-tag me-1"></i>SKU: {{ $product->sku ?? 'N/A' }}<br>
                        <i class="fas fa-box me-1"></i>Category: <a href="{{ $product->categories->first() ? route('categories.show', $product->categories->first()->slug) : '#' }}" class="text-decoration-none">{{ $product->categories->first()->name ?? 'N/A' }}</a><br>
                        @if($product->brand)
                            <i class="fas fa-registered me-1"></i>Brand: <a href="{{ route('brands.show', $product->brand->slug) }}" class="text-decoration-none">{{ $product->brand->name }}</a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="py-4 bg-light">
        <div class="container">
            <ul class="nav nav-tabs" id="productTabs" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="description-tab" data-bs-toggle="tab" data-bs-target="#description" type="button">Description</button>
                </li>
                @if($product->attributes->count() > 0)
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="additional-tab" data-bs-toggle="tab" data-bs-target="#additional" type="button">Additional Information</button>
                    </li>
                @endif
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="reviews-tab" data-bs-toggle="tab" data-bs-target="#reviews" type="button">Reviews ({{ $reviews->count() }})</button>
                </li>
            </ul>
            <div class="tab-content p-4 bg-white border border-top-0 rounded-bottom" id="productTabsContent">
                <div class="tab-pane fade show active" id="description" role="tabpanel">
                    <div class="ck-content">
                        {!! $product->description !!}
                    </div>
                </div>
                @php $visibleAttributes = $product->attributes->filter(fn($a) => $a->is_visible_on_product_page); @endphp
                @if($visibleAttributes->count() > 0)
                    <div class="tab-pane fade" id="additional" role="tabpanel">
                        <table class="table table-bordered">
                            <tbody>
                                @foreach($visibleAttributes as $attr)
                                    @php $attrValues = $attr->values->filter(fn($v) => $v->attributeValue)->pluck('attributeValue.value')->implode(', '); @endphp
                                    @if($attrValues)
                                        <tr>
                                            <th class="bg-light" style="width:200px;">{{ $attr->attribute->name }}</th>
                                            <td>{{ $attrValues }}</td>
                                        </tr>
                                    @endif
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
                <div class="tab-pane fade" id="reviews" role="tabpanel">
                    @php
                        $approvedReviews = $reviews->where('is_approved', true);
                        $avgRating = round($approvedReviews->avg('rating') ?? 0, 1);
                        $reviewCount = $approvedReviews->count();
                        $ratingDistribution = [];
                        for($i = 5; $i >= 1; $i--) {
                            $ratingDistribution[$i] = $approvedReviews->where('rating', $i)->count();
                        }
                    @endphp
                    <div class="row">
                        <div class="col-md-4 text-center border-end">
                            <h1 class="display-3 fw-bold">{{ $avgRating }}</h1>
                            <div class="mb-2">
                                @for($i = 1; $i <= 5; $i++)
                                    <i class="fas fa-star {{ $i <= round($avgRating) ? 'text-warning' : 'text-muted' }}"></i>
                                @endfor
                            </div>
                            <p class="text-muted">{{ $reviewCount }} reviews</p>
                        </div>
                        <div class="col-md-8">
                            @for($i = 5; $i >= 1; $i--)
                                <div class="d-flex align-items-center gap-2 mb-2">
                                    <span class="small" style="min-width:30px;">{{ $i }} <i class="fas fa-star text-warning" style="font-size:10px;"></i></span>
                                    <div class="progress flex-grow-1" style="height:8px;">
                                        <div class="progress-bar bg-warning" style="width: {{ $reviewCount > 0 ? ($ratingDistribution[$i] / $reviewCount) * 100 : 0 }}%"></div>
                                    </div>
                                    <span class="small text-muted">{{ $ratingDistribution[$i] }}</span>
                                </div>
                            @endfor
                        </div>
                    </div>
                    <hr>
                    @forelse($product->reviews as $review)
                        <div class="d-flex gap-3 mb-4">
                            <div class="flex-shrink-0">
                                <div class="bg-light rounded-circle d-flex align-items-center justify-content-center" style="width:50px;height:50px;">
                                    <i class="fas fa-user text-muted"></i>
                                </div>
                            </div>
                            <div class="flex-grow-1">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div>
                                        <h6 class="mb-0">{{ $review->user->name ?? 'Anonymous' }}</h6>
                                        <small class="text-muted">{{ $review->created_at->format('M d, Y') }}</small>
                                    </div>
                                    <div>
                                        @for($j = 1; $j <= 5; $j++)
                                            <i class="fas fa-star {{ $j <= ($review->rating ?? 5) ? 'text-warning' : 'text-muted' }}" style="font-size:10px;"></i>
                                        @endfor
                                    </div>
                                </div>
                                <p class="mb-0 mt-1">{{ $review->comment }}</p>
                                @if($review->reply)
                                    <div class="bg-light rounded p-2 mt-2 ms-4 border-start border-3 border-primary">
                                        <small class="fw-semibold text-primary"><i class="fas fa-store me-1"></i>Seller's response:</small>
                                        <p class="mb-0 small">{{ $review->reply }}</p>
                                    </div>
                                @endif
                                @if($review->media && $review->media->count() > 0)
                                    <div class="d-flex gap-2 mt-2">
                                        @foreach($review->media as $img)
                                            <img src="{{ imageUrl($img->path ?? $img->image, 'review') }}" class="rounded" style="width:60px;height:60px;object-fit:cover;">
                                        @endforeach
                                    </div>
                                @endif
                            </div>
                        </div>
                    @empty
                        <p class="text-muted text-center">No reviews yet. Be the first to review this product!</p>
                    @endforelse

                    @auth
                        <hr>
                        <h5>Write a Review</h5>
                        <form action="{{ route('review.store', $product->id) }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label">Rating</label>
                                <div class="star-rating">
                                    @for($i = 5; $i >= 1; $i--)
                                        <input type="radio" name="rating" value="{{ $i }}" id="star{{ $i }}" {{ $i == 5 ? 'checked' : '' }}>
                                        <label for="star{{ $i }}" class="fas fa-star text-muted"></label>
                                    @endfor
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Your Review</label>
                                <textarea name="comment" class="form-control" rows="4" required></textarea>
                            </div>
                            <button type="submit" class="btn btn-primary">Submit Review</button>
                        </form>
                    @else
                        <p class="text-muted text-center mt-3">
                            <a href="{{ route('login') }}">Login</a> to write a review.
                        </p>
                    @endauth
                </div>
            </div>
        </div>
    </section>

    @php
        $categoryIds = $product->categories->pluck('id')->toArray();
        $relatedProducts = collect();
        if (!empty($categoryIds)) {
            $relatedProducts = \App\Models\Product::whereHas('categories', function ($q) use ($categoryIds) {
                $q->whereIn('categories.id', $categoryIds);
            })
            ->where('id', '!=', $product->id)
            ->where('status', 'active')
            ->take(4)
            ->get();
        }
    @endphp
    @if($relatedProducts->count() > 0)
        <section class="py-5">
            <div class="container">
                <h3 class="fw-bold mb-4">Related Products</h3>
                <div class="row g-3">
                    @foreach($relatedProducts as $related)
                        <div class="col-6 col-md-3">
                            @include('frontend.partials.product-card', ['product' => $related])
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif
@endsection

@push('scripts')
    <script>
        var variantMap = {!! json_encode($variantMap) !!};

        function changeImage(src) {
            document.getElementById('mainProductImage').src = src;
            document.querySelectorAll('.product-thumb').forEach(t => t.classList.remove('active'));
            event.target.classList.add('active');
        }

        function decrementQty() {
            let qty = document.getElementById('quantity');
            if (parseInt(qty.value) > 1) qty.value = parseInt(qty.value) - 1;
        }

        function incrementQty() {
            let qty = document.getElementById('quantity');
            let max = parseInt(qty.getAttribute('max'));
            if (parseInt(qty.value) < max) qty.value = parseInt(qty.value) + 1;
        }

        function shareProduct() {
            if (navigator.share) {
                navigator.share({
                    title: '{{ $product->name }}',
                    url: window.location.href
                });
            } else {
                navigator.clipboard.writeText(window.location.href);
                toastSuccess('Link copied to clipboard!');
            }
        }

        function resolveVariant() {
            var radios = document.querySelectorAll('#addToCartForm input[type="radio"][name^="attributes["]');
            var selected = {};
            radios.forEach(function(r) {
                if (r.checked) {
                    var match = r.name.match(/attributes\[(.+)\]/);
                    if (match) selected[match[1]] = r.value;
                }
            });

            var keys = Object.keys(selected).sort().map(function(k) { return k + '=' + selected[k]; });
            var key = keys.join('|||');

            var variant = variantMap[key];
            var variantIdInput = document.getElementById('selectedVariantId');
            var priceDisplay = document.getElementById('variantPriceDisplay');
            var priceEl = document.getElementById('variantPrice');
            var compareEl = document.getElementById('variantComparePrice');
            var stockDisplay = document.getElementById('stockDisplay');
            var qtyInput = document.getElementById('quantity');
            var addToCartBtns = document.getElementById('addToCartButtons');

            if (variant) {
                variantIdInput.value = variant.id;
                priceDisplay.style.display = 'block';
                priceEl.textContent = parseFloat(variant.price).toFixed(2) + ' {{ config("settings.currency", "USD") }}';
                if (variant.compare_price > 0) {
                    compareEl.style.display = 'inline';
                    compareEl.textContent = parseFloat(variant.compare_price).toFixed(2) + ' {{ config("settings.currency", "USD") }}';
                } else {
                    compareEl.style.display = 'none';
                }
                stockDisplay.textContent = variant.stock + ' items available';
                qtyInput.max = variant.stock > 0 ? variant.stock : 999;
                if (qtyInput.value > qtyInput.max) qtyInput.value = qtyInput.max;
                addToCartBtns.style.display = variant.stock > 0 ? 'flex' : 'none';
            } else {
                variantIdInput.value = '';
                priceDisplay.style.display = 'none';
                stockDisplay.textContent = '{{ $product->stock_qty ?? 0 }} items available';
                qtyInput.max = '{{ $product->stock_qty ?? 999 }}';
                addToCartBtns.style.display = 'flex';
            }
        }

        $(document).on('click', '.buy-now-btn', function (e) {
            e.preventDefault();
            var form = $('#addToCartForm');
            $.ajax({
                url: form.attr('action'),
                method: 'POST',
                data: form.serialize(),
                success: function (res) {
                    if (res.session_id) {
                        localStorage.setItem('cart_session_id', res.session_id);
                    }
                    window.location.href = '{{ route("checkout.index") }}';
                },
                error: function (xhr) {
                    toastError(xhr.responseJSON?.message || 'Something went wrong');
                }
            });
        });

        $(document).on('click', '.add-to-cart-btn', function (e) {
            e.preventDefault();
            var form = $('#addToCartForm');
            $.ajax({
                url: form.attr('action'),
                method: 'POST',
                data: form.serialize(),
                success: function (res) {
                    if (res.cart_count !== undefined) {
                        if (typeof updateCartBadge === 'function') {
                            updateCartBadge(res.cart_count);
                        } else {
                            $('#cartCount').text(res.cart_count).toggleClass('d-none', res.cart_count === 0);
                        }
                    }
                    if (res.session_id) {
                        localStorage.setItem('cart_session_id', res.session_id);
                    }
                    toastSuccess(res.message || 'Item added to cart');
                },
                error: function (xhr) {
                    toastError(xhr.responseJSON?.message || 'Something went wrong');
                }
            });
        });

        document.querySelectorAll('.variant-option').forEach(function(option) {
            option.addEventListener('click', function() {
                var parent = this.closest('.mb-3');
                parent.querySelectorAll('.variant-option').forEach(function(o) {
                    o.classList.remove('active', 'btn-primary');
                    o.classList.add('btn-outline-secondary');
                });
                this.classList.add('active', 'btn-primary');
                this.classList.remove('btn-outline-secondary');
                this.querySelector('input[type="radio"]').checked = true;
                resolveVariant();
            });
        });

        resolveVariant();
    </script>

    <style>
        .star-rating {
            display: flex;
            flex-direction: row-reverse;
            justify-content: flex-end;
            gap: 4px;
        }
        .star-rating input { display: none; }
        .star-rating label { cursor: pointer; font-size: 1.5rem; }
        .star-rating input:checked ~ label,
        .star-rating label:hover,
        .star-rating label:hover ~ label {
            color: #ffc107 !important;
        }
        .product-thumb.active {
            border-color: #0d9488;
            box-shadow: 0 0 0 2px rgba(13,148,136,.25);
        }
    </style>
@endpush
