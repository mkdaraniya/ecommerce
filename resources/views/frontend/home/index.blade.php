@extends('layouts.frontend')

@section('title', config('app.name').' - Best Multi-Vendor Marketplace')

@section('meta_description', 'Discover amazing products from trusted vendors at the best prices. Shop electronics, fashion, home goods and more.')

@section('og_tags')
    <meta property="og:title" content="{{ config('app.name') }} - Best Multi-Vendor Marketplace">
    <meta property="og:description" content="Discover amazing products from trusted vendors.">
    <meta property="og:image" content="{{ asset('images/og-home.jpg') }}">
    <meta property="og:type" content="website">
@endsection

@section('content')
    @if($sliders->count() > 0)
        <section class="hero-section bg-dark position-relative overflow-hidden">
            <div id="heroCarousel" class="carousel slide" data-bs-ride="carousel">
                <div class="carousel-indicators">
                    @foreach($sliders as $key => $slider)
                        <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="{{ $key }}" class="{{ $key == 0 ? 'active' : '' }}"></button>
                    @endforeach
                </div>
                <div class="carousel-inner">
                    @foreach($sliders as $key => $slider)
                        <div class="carousel-item {{ $key == 0 ? 'active' : '' }}">
                            <div class="container py-5" style="min-height:450px;">
                                <div class="row align-items-center">
                                    <div class="col-lg-6 text-white">
                                        @if($slider->subtitle)
                                            <span class="badge bg-primary mb-3">{{ $slider->subtitle }}</span>
                                        @endif
                                        <h1 class="display-4 fw-bold">{{ $slider->title }}</h1>
                                        @if($slider->description)
                                            <p class="lead">{{ $slider->description }}</p>
                                        @endif
                                        @if($slider->link)
                                            <a href="{{ $slider->link }}" class="btn btn-primary btn-lg px-4">{{ $slider->button_text ?? 'Shop Now' }}</a>
                                        @endif
                                    </div>
                                    @if($slider->image)
                                        <div class="col-lg-6 text-center d-none d-lg-block">
                                            <img src="{{ imageUrl($slider->image, 'banner') }}" alt="{{ $slider->title }}" class="img-fluid" style="max-height:350px;">
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
                @if($sliders->count() > 1)
                    <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
                        <span class="carousel-control-prev-icon"></span>
                    </button>
                    <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
                        <span class="carousel-control-next-icon"></span>
                    </button>
                @endif
            </div>
        </section>
    @endif

    @if($featuredCategories->count() > 0)
        <section class="py-5 bg-white">
            <div class="container">
                <div class="text-center mb-4">
                    <h2 class="fw-bold">Shop by Category</h2>
                    <p class="text-muted">Browse our wide selection of categories</p>
                </div>
                <div class="row g-3">
                    @foreach($featuredCategories as $category)
                        <div class="col-6 col-md-4 col-lg-2">
                            <a href="{{ route('categories.show', $category->slug) }}" class="text-decoration-none">
                                <div class="card border-0 shadow-sm text-center p-3 h-100 category-card">
                                    <div class="mb-2">
                                        <i class="{{ $category->icon ?? 'fas fa-tag' }} text-primary" style="font-size:2rem;"></i>
                                    </div>
                                    <h6 class="mb-0 small fw-semibold">{{ $category->name }}</h6>
                                    <small class="text-muted">{{ $category->products_count ?? 0 }} items</small>
                                </div>
                            </a>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    @if($bestSellers->count() > 0)
        <section class="py-5 bg-light">
            <div class="container">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h2 class="fw-bold mb-0">Best Selling Products</h2>
                        <p class="text-muted">Top products loved by customers</p>
                    </div>
                    <a href="{{ route('products.index') }}?sort=popular" class="btn btn-outline-primary btn-sm">View All</a>
                </div>
                <div class="row g-3">
                    @foreach($bestSellers as $product)
                        <div class="col-6 col-md-4 col-lg-3">
                            @include('frontend.partials.product-card', ['product' => $product])
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    @if($featuredProducts->count() > 0)
        <section class="py-5 bg-white">
            <div class="container">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h2 class="fw-bold mb-0">Featured Products</h2>
                        <p class="text-muted">Hand-picked products for you</p>
                    </div>
                    <a href="{{ route('products.index') }}?sort=rating" class="btn btn-outline-primary btn-sm">View All</a>
                </div>
                <div class="row g-3">
                    @foreach($featuredProducts as $product)
                        <div class="col-6 col-md-4 col-lg-3">
                            @include('frontend.partials.product-card', ['product' => $product])
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    @if($newArrivals->count() > 0)
        <section class="py-5 bg-light">
            <div class="container">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h2 class="fw-bold mb-0">New Arrivals</h2>
                        <p class="text-muted">Fresh products just added</p>
                    </div>
                    <a href="{{ route('products.index') }}?sort=newest" class="btn btn-outline-primary btn-sm">View All</a>
                </div>
                <div class="row g-3">
                    @foreach($newArrivals as $product)
                        <div class="col-6 col-md-4 col-lg-3">
                            @include('frontend.partials.product-card', ['product' => $product])
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <section class="py-5">
        <div class="container">
            <div class="row g-3">
                <div class="col-md-6">
                    <div class="card border-0 text-white overflow-hidden" style="background:linear-gradient(135deg,#667eea,#764ba2);">
                        <div class="card-body p-5">
                            <h3 class="fw-bold">Become a Vendor</h3>
                            <p>Start selling your products to thousands of customers. Join our marketplace today.</p>
                            <a href="{{ route('vendor.register') }}" class="btn btn-light btn-lg px-4">Register Now</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card border-0 text-white overflow-hidden" style="background:linear-gradient(135deg,#f093fb,#f5576c);">
                        <div class="card-body p-5">
                            <h3 class="fw-bold">Special Offers</h3>
                            <p>Get exclusive discounts and offers. Subscribe to our newsletter.</p>
                            <a href="{{ route('products.index') }}" class="btn btn-light btn-lg px-4">Shop Now</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    @if($brands->count() > 0)
        <section class="py-5 bg-light">
            <div class="container">
                <div class="text-center mb-4">
                    <h2 class="fw-bold">Shop by Brand</h2>
                    <p class="text-muted">Trusted brands we work with</p>
                </div>
                <div class="row g-3 align-items-center">
                    @foreach($brands as $brand)
                        <div class="col-4 col-md-2 text-center">
                            <a href="{{ route('brands.show', $brand->slug) }}" class="text-decoration-none">
                                <div class="p-3 bg-white rounded shadow-sm">
                                    <img src="{{ imageUrl($brand->logo, 'brand') }}" alt="{{ $brand->name }}" class="img-fluid" style="max-height:50px;filter:grayscale(100%);opacity:.6;transition:all .3s;">
                                    <small class="text-muted d-block mt-1">{{ $brand->name }}</small>
                                </div>
                            </a>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    @if($topVendors->count() > 0)
        <section class="py-5" id="vendors">
            <div class="container">
                <div class="text-center mb-4">
                    <h2 class="fw-bold">Top Vendors</h2>
                    <p class="text-muted">Our highest-rated sellers</p>
                </div>
                <div class="row g-3">
                    @foreach($topVendors as $vendor)
                        <div class="col-6 col-md-4 col-lg-2">
                            <div class="card border-0 shadow-sm text-center p-3 h-100">
                                <div class="mb-2">
                                    <div class="bg-primary text-white rounded-circle mx-auto d-flex align-items-center justify-content-center" style="width:60px;height:60px;font-size:1.5rem;">
                                        {{ substr($vendor->name, 0, 1) }}
                                    </div>
                                </div>
                                <h6 class="small fw-semibold mb-1">{{ $vendor->name }}</h6>
                                <small class="text-muted">{{ $vendor->products_count }} products</small>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    @if($blogPosts->count() > 0)
        <section class="py-5 bg-light">
            <div class="container">
                <div class="text-center mb-4">
                    <h2 class="fw-bold">From Our Blog</h2>
                    <p class="text-muted">Latest articles and updates</p>
                </div>
                <div class="row g-3">
                    @foreach($blogPosts as $post)
                        <div class="col-md-4">
                            <div class="card border-0 shadow-sm h-100">
                                @if($post->image)
                                    <img src="{{ imageUrl($post->image, 'blog') }}" alt="{{ $post->title }}" class="card-img-top">
                                @endif
                                <div class="card-body">
                                    <small class="text-muted">{{ $post->created_at->format('M d, Y') }}</small>
                                    <h5 class="fw-bold mt-1">{{ $post->title }}</h5>
                                    <p class="small text-muted">{{ Str::limit($post->excerpt ?? $post->content, 120) }}</p>
                                    <a href="{{ route('blog.show', $post->slug) }}" class="btn btn-sm btn-outline-primary">Read More</a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    @if($banners->count() > 0)
        <section class="py-5 bg-white">
            <div class="container">
                <div class="row g-3">
                    @foreach($banners as $banner)
                        <div class="col-md-6">
                            <div class="card border-0 overflow-hidden">
                                @if($banner->image)
                                    <img src="{{ imageUrl($banner->image, 'banner') }}" alt="{{ $banner->title }}" class="card-img">
                                @endif
                                @if($banner->link)
                                    <div class="card-img-overlay d-flex align-items-center">
                                        <div>
                                            <h3 class="fw-bold text-white">{{ $banner->title }}</h3>
                                            @if($banner->description)
                                                <p class="text-white-50">{{ $banner->description }}</p>
                                            @endif
                                            <a href="{{ $banner->link }}" class="btn btn-primary">{{ $banner->button_text ?? 'Shop Now' }}</a>
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif
@endsection

@section('styles')
    <style>
        .category-card {
            transition: transform .3s, box-shadow .3s;
            cursor: pointer;
        }
        .category-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 .5rem 1rem rgba(0,0,0,.1) !important;
        }
        .hero-section {
            background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
        }
    </style>
@endsection
