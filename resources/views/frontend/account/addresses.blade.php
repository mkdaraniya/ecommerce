@extends('layouts.frontend')

@section('title', 'My Addresses - '.config('app.name'))

@section('content')
    @include('frontend.partials.breadcrumb', ['items' => [
        ['label' => 'Dashboard', 'url' => route('frontend.account.dashboard')],
        ['label' => 'Addresses']
    ]])

    <section class="py-4">
        <div class="container">
            <div class="row">
                <div class="col-lg-3 mb-4">
                    <div class="card border-0 shadow-sm">
                        <div class="list-group list-group-flush">
                            <a href="{{ route('frontend.account.dashboard') }}" class="list-group-item list-group-item-action">Dashboard</a>
                            <a href="{{ route('frontend.order.index') }}" class="list-group-item list-group-item-action">My Orders</a>
                            <a href="{{ route('frontend.account.profile') }}" class="list-group-item list-group-item-action">My Profile</a>
                            <a href="{{ route('frontend.account.addresses') }}" class="list-group-item list-group-item-action active">Addresses</a>
                            <a href="{{ route('frontend.wishlist.index') }}" class="list-group-item list-group-item-action">Wishlist</a>
                        </div>
                    </div>
                </div>

                <div class="col-lg-9">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h4 class="fw-bold mb-0">My Addresses</h4>
                        <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addAddressModal">
                            <i class="fas fa-plus me-1"></i>Add New Address
                        </button>
                    </div>

                    @if(isset($addresses) && $addresses->count() > 0)
                        <div class="row g-3">
                            @foreach($addresses as $address)
                                <div class="col-md-6">
                                    <div class="card border-0 shadow-sm h-100">
                                        <div class="card-body">
                                            <div class="d-flex justify-content-between align-items-start mb-2">
                                                <h6 class="fw-bold mb-0">
                                                    {{ $address->label ?? 'Address' }}
                                                    @if($address->is_default)
                                                        <span class="badge bg-success ms-1">Default</span>
                                                    @endif
                                                </h6>
                                                <div class="dropdown">
                                                    <button class="btn btn-sm btn-link text-muted" data-bs-toggle="dropdown">
                                                        <i class="fas fa-ellipsis-v"></i>
                                                    </button>
                                                    <ul class="dropdown-menu dropdown-menu-end">
                                                        <li><button class="dropdown-item" data-bs-toggle="modal" data-bs-target="#editAddressModal{{ $address->id }}"><i class="fas fa-edit me-2"></i>Edit</button></li>
                                                        @if(!$address->is_default)
                                                            <li>
                                                                <form action="{{ route('frontend.account.addresses.default', $address->id) }}" method="POST" class="d-inline">
                                                                    @csrf
                                                                    <button type="submit" class="dropdown-item"><i class="fas fa-check-circle me-2"></i>Set as Default</button>
                                                                </form>
                                                            </li>
                                                        @endif
                                                        <li><hr class="dropdown-divider"></li>
                                                        <li>
                                                            <form action="{{ route('frontend.account.addresses.destroy', $address->id) }}" method="POST" class="d-inline">
                                                                @csrf
                                                                @method('DELETE')
                                                                <button type="submit" class="dropdown-item text-danger" onclick="return confirm('Delete this address?')">
                                                                    <i class="fas fa-trash me-2"></i>Delete
                                                                </button>
                                                            </form>
                                                        </li>
                                                    </ul>
                                                </div>
                                            </div>
                                            <p class="mb-1 small">{{ $address->address_line1 }}</p>
                                            @if($address->address_line2)
                                                <p class="mb-1 small">{{ $address->address_line2 }}</p>
                                            @endif
                                            <p class="mb-1 small">{{ $address->city }}, {{ $address->state }} {{ $address->zip }}</p>
                                            <p class="mb-0 small">{{ $address->country }}</p>
                                            <p class="mb-0 small text-muted"><i class="fas fa-phone me-1"></i>{{ $address->phone }}</p>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-5">
                            <i class="fas fa-address-book text-muted" style="font-size:4rem;"></i>
                            <h5 class="mt-3">No Addresses</h5>
                            <p class="text-muted">You haven't added any addresses yet.</p>
                            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addAddressModal">
                                <i class="fas fa-plus me-1"></i>Add Address
                            </button>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </section>

    <div class="modal fade" id="addAddressModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold">Add New Address</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST" action="{{ route('frontend.account.addresses.store') }}">
                    @csrf
                    <div class="modal-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label small">Address Label</label>
                                <input type="text" name="label" class="form-control" placeholder="Home, Work, etc.">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small">Phone Number</label>
                                <input type="tel" name="phone" class="form-control" required>
                            </div>
                            <div class="col-12">
                                <label class="form-label small">Address Line 1</label>
                                <input type="text" name="address_line1" class="form-control" required>
                            </div>
                            <div class="col-12">
                                <label class="form-label small">Address Line 2</label>
                                <input type="text" name="address_line2" class="form-control">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label small">City</label>
                                <input type="text" name="city" class="form-control" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label small">State</label>
                                <input type="text" name="state" class="form-control" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label small">ZIP Code</label>
                                <input type="text" name="zip" class="form-control" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small">Country</label>
                                <select name="country" class="form-select" required>
                                    <option value="">Select</option>
                                    <option value="US">United States</option>
                                    <option value="CA">Canada</option>
                                    <option value="UK">United Kingdom</option>
                                    <option value="IN">India</option>
                                    <option value="AU">Australia</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <div class="form-check mt-4">
                                    <input class="form-check-input" type="checkbox" name="is_default" id="isDefault">
                                    <label class="form-check-label small" for="isDefault">Set as default address</label>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Save Address</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
