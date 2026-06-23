@extends('layouts.frontend')

@section('title', 'Brands - ' . config('app.name'))

@section('meta_description', 'Browse products by brand from our curated selection of trusted brands.')

@section('content')
    @include('frontend.partials.breadcrumb', ['items' => [['label' => 'Brands']]])

    <section class="py-4">
        <div class="container">
            <h3 class="fw-bold mb-4">Brands</h3>

            @if($brands->count() > 0)
                <div class="row g-4">
                    @foreach($brands as $brand)
                        <div class="col-6 col-md-4 col-lg-3">
                            <a href="{{ route('brands.show', $brand->slug) }}" class="text-decoration-none">
                                <div class="card border-0 shadow-sm h-100 text-center p-4">
                                    <div class="d-flex align-items-center justify-content-center" style="height:80px;">
                                        @if($brand->logo)
                                            <img src="{{ imageUrl($brand->logo, 'brand') }}" alt="{{ $brand->name }}" class="img-fluid" style="max-height:60px;">
                                        @else
                                            <span class="fw-bold text-primary fs-4">{{ $brand->name[0] }}</span>
                                        @endif
                                    </div>
                                    <hr>
                                    <h6 class="fw-semibold mb-1 text-dark">{{ $brand->name }}</h6>
                                    <small class="text-muted">{{ $brand->products_count ?? 0 }} products</small>
                                </div>
                            </a>
                        </div>
                    @endforeach
                </div>

                <div class="mt-4">
                    {{ $brands->links('frontend.partials.pagination') }}
                </div>
            @else
                <div class="text-center py-5">
                    <i class="fas fa-tag text-muted" style="font-size:4rem;"></i>
                    <h4 class="mt-3">No Brands Found</h4>
                    <p class="text-muted">Check back later for new brands.</p>
                    <a href="{{ route('products.index') }}" class="btn btn-primary">Browse Products</a>
                </div>
            @endif
        </div>
    </section>
@endsection
