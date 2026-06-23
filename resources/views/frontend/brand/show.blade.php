@extends('layouts.frontend')

@section('title', $brand->name . ' - ' . config('app.name'))

@section('meta_description', $brand->meta_description ?? ('Browse ' . $brand->name . ' products at ' . config('app.name')))

@section('content')
    @include('frontend.partials.breadcrumb', ['items' => [['label' => 'Brands', 'url' => route('brands.index')], ['label' => $brand->name]]])

    <section class="py-4">
        <div class="container">
            <div class="row">
                <div class="col-lg-3 order-2 order-lg-1 mt-4 mt-lg-0">
                    @include('frontend.partials.sidebar-filter')
                </div>

                <div class="col-lg-9 order-1 order-lg-2">
                    <div class="d-flex align-items-center gap-3 mb-4">
                        @if($brand->logo)
                            <img src="{{ imageUrl($brand->logo, 'brand') }}" alt="{{ $brand->name }}" style="max-height:60px;">
                        @endif
                        <div>
                            <h3 class="fw-bold mb-0">{{ $brand->name }}</h3>
                            @if($brand->description)
                                <p class="text-muted mb-0 small">{{ Str::limit($brand->description, 200) }}</p>
                            @endif
                        </div>
                    </div>

                    @if(request()->has('categories') || request()->has('min_price') || request()->has('max_price') || request()->has('rating'))
                        <div class="d-flex flex-wrap gap-2 mb-3">
                            @if(request('categories'))
                                @foreach((array)request('categories') as $cat)
                                    <span class="badge bg-light text-dark border d-flex align-items-center gap-1 px-3 py-2">
                                        {{ $cat }}
                                        <a href="{{ url()->current() }}?{{ http_build_query(array_merge(request()->except('categories', 'page'), ['categories' => array_diff((array)request('categories'), [$cat])])) }}" class="text-muted ms-1"><i class="fas fa-times"></i></a>
                                    </span>
                                @endforeach
                            @endif
                            @if(request('min_price') || request('max_price'))
                                <span class="badge bg-light text-dark border d-flex align-items-center gap-1 px-3 py-2">
                                    Price: {{ request('min_price') ?? '0' }} - {{ request('max_price') ?? 'any' }}
                                    <a href="{{ url()->current() }}?{{ http_build_query(request()->except(['min_price', 'max_price', 'page'])) }}" class="text-muted ms-1"><i class="fas fa-times"></i></a>
                                </span>
                            @endif
                            <a href="{{ url()->current() }}" class="badge bg-danger text-white text-decoration-none px-3 py-2">
                                <i class="fas fa-times me-1"></i>Clear All
                            </a>
                        </div>
                    @endif

                    @if(isset($products) && $products->count() > 0)
                        <div class="row g-3" id="productGrid">
                            @foreach($products as $product)
                                <div class="col-6 col-md-4">
                                    @include('frontend.partials.product-card', ['product' => $product])
                                </div>
                            @endforeach
                        </div>

                        <div class="mt-4">
                            {{ $products->appends(request()->query())->links('frontend.partials.pagination') }}
                        </div>
                    @else
                        <div class="text-center py-5">
                            <i class="fas fa-box-open text-muted" style="font-size:4rem;"></i>
                            <h4 class="mt-3">No Products Found</h4>
                            <p class="text-muted">No products available for this brand.</p>
                            <a href="{{ route('brands.show', $brand->slug) }}" class="btn btn-primary">Clear Filters</a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </section>
@endsection
