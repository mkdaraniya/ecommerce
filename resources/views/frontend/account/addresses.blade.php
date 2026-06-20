@extends('layouts.frontend')

@section('title', 'My Addresses - '.config('app.name'))

@section('content')
    @include('frontend.partials.breadcrumb', ['items' => [
        ['label' => 'Dashboard', 'url' => route('customer.dashboard')],
        ['label' => 'Addresses']
    ]])

    <section class="py-4">
        <div class="container">
            <div class="row">
                <div class="col-lg-3 mb-4">
                    @include('frontend.account.sidebar')
                </div>

                <div class="col-lg-9">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h4 class="fw-bold mb-0">My Addresses</h4>
                        <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#addAddressForm">
                            <i class="fas fa-plus me-1"></i>Add Address
                        </button>
                    </div>

                    <div class="collapse mb-4" id="addAddressForm">
                        <div class="card border-0 shadow-sm">
                            <div class="card-header bg-white">
                                <h6 class="mb-0 fw-bold">New Address</h6>
                            </div>
                            <div class="card-body">
                                <form action="{{ route('customer.addresses.store') }}" method="POST">
                                    @csrf
                                    @include('frontend.account.address-form', ['address' => null])
                                    <button type="submit" class="btn btn-primary mt-3">Save Address</button>
                                </form>
                            </div>
                        </div>
                    </div>

                    @if($addresses->count() > 0)
                        <div class="row g-3">
                            @foreach($addresses as $address)
                                <div class="col-md-6">
                                    <div class="card border-0 shadow-sm h-100">
                                        <div class="card-body">
                                            <div class="d-flex justify-content-between align-items-start mb-2">
                                                <h6 class="mb-0 fw-bold">
                                                    {{ $address->label ?? 'Address' }}
                                                    @if($address->is_default)
                                                        <span class="badge bg-success ms-1">Default</span>
                                                    @endif
                                                </h6>
                                                <div class="dropdown">
                                                    <button class="btn btn-sm btn-outline-secondary" data-bs-toggle="dropdown"><i class="fas fa-ellipsis-v"></i></button>
                                                    <ul class="dropdown-menu">
                                                        <li><button class="dropdown-item" onclick="editAddress({{ $address->id }})"><i class="fas fa-edit me-2"></i>Edit</button></li>
                                                        <li>
                                                            <form action="{{ route('customer.addresses.delete', $address->id) }}" method="POST">
                                                                @csrf
                                                                @method('DELETE')
                                                                <button type="button" class="dropdown-item text-danger" onclick="confirmDialog('Delete this address permanently?', 'Confirm Delete', 'Yes, delete').then((result) => { if(result.isConfirmed) { this.closest('form').submit(); } })"><i class="fas fa-trash me-2"></i>Delete</button>
                                                            </form>
                                                        </li>
                                                    </ul>
                                                </div>
                                            </div>
                                            <p class="mb-1 small">{{ $address->address_line1 }}</p>
                                            @if($address->address_line2)<p class="mb-1 small">{{ $address->address_line2 }}</p>@endif
                                            <p class="mb-1 small">{{ $address->city }}{{ $address->state ? ', '.$address->state : '' }}{{ $address->postal_code ? ' - '.$address->postal_code : '' }}</p>
                                            <p class="mb-1 small">{{ $address->country }}</p>
                                            @if($address->phone)<p class="mb-0 small text-muted"><i class="fas fa-phone me-1"></i>{{ $address->phone }}</p>@endif
                                        </div>
                                    </div>

                                    <div class="collapse" id="editAddress{{ $address->id }}">
                                        <div class="card border-0 shadow-sm mt-2">
                                            <div class="card-body">
                                                <form action="{{ route('customer.addresses.update', $address->id) }}" method="POST">
                                                    @csrf
                                                    @include('frontend.account.address-form', ['address' => $address])
                                                    <button type="submit" class="btn btn-primary mt-3">Update</button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-5">
                            <i class="fas fa-address-book text-muted" style="font-size:4rem;"></i>
                            <h5 class="mt-3">No Addresses Saved</h5>
                            <p class="text-muted">Add an address to make checkout faster.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </section>
@endsection

@section('scripts')
<script>
function editAddress(id) {
    let el = document.getElementById('editAddress' + id);
    document.querySelectorAll('[id^="editAddress"]').forEach(e => {
        if (e.id !== 'editAddress' + id) e.classList.add('collapse');
    });
    el.classList.toggle('collapse');
}
</script>
@endsection
