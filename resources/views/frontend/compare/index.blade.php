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
                                        <button type="button" class="btn btn-sm btn-outline-danger float-end remove-compare" data-product-id="{{ $product->id }}"><i class="fas fa-times"></i></button>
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
                                            <img src="{{ imageUrl($product->featured_image, 'product') }}" alt="{{ $product->name }}" style="width:150px;height:150px;object-fit:cover;" class="rounded">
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
                                        <span class="fw-bold text-primary fs-5">{{ number_format($product->price, 2) }} {{ config('settings.currency', 'USD') }}</span>
                                        @if($product->compare_price > $product->price)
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
                                            <button type="button" class="btn btn-primary btn-sm w-100 add-to-cart" data-product-id="{{ $product->id }}">
                                                <i class="fas fa-shopping-cart me-1"></i>Add to Cart
                                            </button>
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
                <div class="text-center py-5" id="emptyCompare">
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

@push('scripts')
    <script>
        $(function () {
            function getCompareList() {
                return JSON.parse(localStorage.getItem('compare_list') || '[]');
            }

            function updateCompareCount() {
                var list = getCompareList();
                $('#compareCount').text(list.length).toggleClass('d-none', list.length === 0);
            }

            var urlParams = new URLSearchParams(window.location.search);
            if (!urlParams.has('ids')) {
                var list = getCompareList();
                if (list.length > 0) {
                    window.location.replace('{{ route("compare.index") }}?ids=' + list.join(','));
                    return;
                }
            }

            $(document).on('click', '.remove-compare', function () {
                var btn = $(this);
                var productId = parseInt(btn.data('product-id'));
                var colIndex = btn.closest('th').index();

                var list = getCompareList();
                var idx = list.indexOf(productId);
                if (idx > -1) {
                    list.splice(idx, 1);
                    setCompareList(list);
                }

                updateCompareCount();
                $('.table-compare tr').each(function () {
                    $(this).find('th, td').eq(colIndex).remove();
                });

                if ($('.table-compare thead th').length <= 1) {
                    $('.table-compare').closest('.table-responsive').remove();
                    $('#emptyCompare').show();
                }
            });
        });
    </script>
@endpush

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
