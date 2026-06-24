@extends('layouts.frontend')

@section('title', 'Vendors - '.config('app.name'))
@section('meta_description', 'Explore our marketplace vendors and find the best products from top sellers.')

@section('content')
    @include('frontend.partials.breadcrumb', ['items' => [['label' => 'Vendors']]])

    <section class="py-5">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="fw-bold">Our Vendors</h2>
                <p class="text-muted">Discover trusted sellers and explore their collections</p>
            </div>

            @if($vendors->count() > 0)
                <div class="row g-4">
                    @foreach($vendors as $vendor)
                        <div class="col-6 col-md-4 col-lg-3">
                            <div class="card border-0 shadow-sm h-100 text-center p-4">
                                <a href="{{ route('vendors.show', $vendor->slug) }}" class="text-decoration-none">
                                    <div class="mx-auto mb-3 rounded-circle overflow-hidden border" style="width:100px;height:100px;">
                                        <img src="{{ imageUrl($vendor->logo, 'vendor') }}" alt="{{ $vendor->store_name }}" class="w-100 h-100" style="object-fit:cover;">
                                    </div>
                                    <h6 class="fw-bold text-dark mb-1">{{ $vendor->store_name }}</h6>
                                </a>
                                @php $rating = round($vendor->reviews()->avg('rating') ?? 0); @endphp
                                <div class="mb-2">
                                    @for($i = 1; $i <= 5; $i++)
                                        <i class="fas fa-star {{ $i <= $rating ? 'text-warning' : 'text-muted' }}" style="font-size:11px;"></i>
                                    @endfor
                                    <small class="text-muted">({{ $vendor->reviews_count }})</small>
                                </div>
                                <div class="d-flex justify-content-center gap-3 small text-muted">
                                    <span><i class="fas fa-box me-1"></i>{{ $vendor->products_count }} products</span>
                                    <span><i class="fas fa-clock me-1"></i>{{ $vendor->created_at->format('Y') }}</span>
                                </div>
                                @if($vendor->description)
                                    <p class="small text-muted mt-2 mb-0 text-truncate">{{ $vendor->description }}</p>
                                @endif
                                <a href="{{ route('vendors.show', $vendor->slug) }}" class="btn btn-outline-primary btn-sm mt-3 w-100">
                                    Visit Store <i class="fas fa-arrow-right ms-1"></i>
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="mt-4">
                    {{ $vendors->links('frontend.partials.pagination') }}
                </div>
            @else
                <div class="text-center py-5">
                    <i class="fas fa-store text-muted" style="font-size:3rem;"></i>
                    <h5 class="fw-bold mt-3">No Vendors Yet</h5>
                    <p class="text-muted">Vendors will appear here once they join the marketplace.</p>
                </div>
            @endif
        </div>
    </section>
@endsection