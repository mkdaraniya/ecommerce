@extends('layouts.frontend')

@section('title', $vendor->store_name.' - '.config('app.name'))
@section('meta_description', Str::limit(strip_tags($vendor->description), 160))

@section('content')
    @include('frontend.partials.breadcrumb', ['items' => [
        ['label' => 'Vendors', 'url' => route('products.index')],
        ['label' => $vendor->store_name]
    ]])

    <section class="py-4">
        <div class="container">
            <div class="card border-0 shadow-sm overflow-hidden">
                <div class="vendor-banner" style="height:200px;background:linear-gradient(135deg,#667eea,#764ba2);">
                    @if($vendor->banner)
                        <img src="{{ asset($vendor->banner) }}" class="w-100 h-100" style="object-fit:cover;">
                    @endif
                </div>
                <div class="card-body p-4">
                    <div class="row align-items-center">
                        <div class="col-auto">
                            <div class="rounded-circle bg-white shadow-sm p-1" style="margin-top:-80px;">
                                <img src="{{ asset($vendor->logo ?? 'images/store-placeholder.png') }}" alt="{{ $vendor->store_name }}" class="rounded-circle" style="width:120px;height:120px;object-fit:cover;">
                            </div>
                        </div>
                        <div class="col">
                            <h3 class="fw-bold mb-1">{{ $vendor->store_name }}</h3>
                            <div class="d-flex align-items-center gap-3 mb-2">
                                <div>
                                    @php $rating = round($vendor->reviews()->avg('rating') ?? 0); @endphp
                                    @for($i = 1; $i <= 5; $i++)
                                        <i class="fas fa-star {{ $i <= $rating ? 'text-warning' : 'text-muted' }}" style="font-size:12px;"></i>
                                    @endfor
                                    <small class="text-muted">({{ $vendor->reviews()->count() }} reviews)</small>
                                </div>
                                <small class="text-muted"><i class="fas fa-box me-1"></i>{{ $vendor->products()->count() }} products</small>
                                <small class="text-muted"><i class="fas fa-clock me-1"></i>Member since {{ $vendor->created_at->format('Y') }}</small>
                            </div>
                            @if($vendor->description)
                                <p class="text-muted mb-0">{{ $vendor->description }}</p>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="py-4 bg-light">
        <div class="container">
            <ul class="nav nav-pills mb-4" id="vendorTabs">
                <li class="nav-item">
                    <button class="nav-link active" data-bs-toggle="pill" data-bs-target="#products">Products</button>
                </li>
                <li class="nav-item">
                    <button class="nav-link" data-bs-toggle="pill" data-bs-target="#reviews">Reviews</button>
                </li>
                <li class="nav-item">
                    <button class="nav-link" data-bs-toggle="pill" data-bs-target="#about">About</button>
                </li>
            </ul>

            <div class="tab-content">
                <div class="tab-pane fade show active" id="products">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="fw-bold mb-0">Products by {{ $vendor->store_name }}</h5>
                    </div>
                    @if($products->count() > 0)
                        <div class="row g-3">
                            @foreach($products as $product)
                                <div class="col-6 col-md-4 col-lg-3">
                                    @include('frontend.partials.product-card', ['product' => $product])
                                </div>
                            @endforeach
                        </div>
                        <div class="mt-4">
                            {{ $products->links('frontend.partials.pagination') }}
                        </div>
                    @else
                        <p class="text-muted text-center py-4">No products yet.</p>
                    @endif
                </div>

                <div class="tab-pane fade" id="reviews">
                    <h5 class="fw-bold mb-3">Vendor Reviews</h5>
                    @forelse($vendor->reviews()->latest()->get() as $review)
                        <div class="card border-0 shadow-sm mb-3">
                            <div class="card-body">
                                <div class="d-flex justify-content-between">
                                    <h6 class="mb-1">{{ $review->user->name ?? 'Anonymous' }}</h6>
                                    <div>
                                        @for($i = 1; $i <= 5; $i++)
                                            <i class="fas fa-star {{ $i <= ($review->rating ?? 0) ? 'text-warning' : 'text-muted' }}" style="font-size:10px;"></i>
                                        @endfor
                                    </div>
                                </div>
                                <p class="mb-0 small text-muted">{{ $review->created_at->format('M d, Y') }}</p>
                                <p class="mb-0 mt-1">{{ $review->comment }}</p>
                            </div>
                        </div>
                    @empty
                        <p class="text-muted text-center py-4">No reviews yet.</p>
                    @endforelse
                </div>

                <div class="tab-pane fade" id="about">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body">
                            <h5 class="fw-bold mb-3">About {{ $vendor->store_name }}</h5>
                            {!! $vendor->description ?? 'No description provided.' !!}
                            <hr>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <small class="text-muted d-block"><i class="fas fa-envelope me-2"></i>Email</small>
                                    <span>{{ $vendor->email ?? 'N/A' }}</span>
                                </div>
                                <div class="col-md-6">
                                    <small class="text-muted d-block"><i class="fas fa-phone me-2"></i>Phone</small>
                                    <span>{{ $vendor->phone ?? 'N/A' }}</span>
                                </div>
                                <div class="col-md-6">
                                    <small class="text-muted d-block"><i class="fas fa-map-marker-alt me-2"></i>Address</small>
                                    <span>{{ $vendor->address ?? 'N/A' }}</span>
                                </div>
                                <div class="col-md-6">
                                    <small class="text-muted d-block"><i class="fas fa-globe me-2"></i>Website</small>
                                    <span>{{ $vendor->website ?? 'N/A' }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
