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

    {{-- Edit Address Modal --}}
    <div class="modal fade" id="editAddressModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold">Edit Address</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body" id="editAddressBody">
                    <div class="text-center py-4">
                        <div class="spinner-border" style="color:#0d9488;" role="status"></div>
                        <p class="mt-2 text-muted small">Loading...</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
function editAddress(id) {
    var modal = new bootstrap.Modal(document.getElementById('editAddressModal'));
    var body = document.getElementById('editAddressBody');
    body.innerHTML =
        '<div class="text-center py-4">' +
        '<div class="spinner-border" style="color:#0d9488;" role="status"></div>' +
        '<p class="mt-2 text-muted small">Loading...</p>' +
        '</div>';
    modal.show();

    var address = @json($addresses->keyBy('id'));

    if (address[id]) {
        var a = address[id];
        body.innerHTML =
            '<form action="{{ route('customer.addresses.update', '') }}/' + id + '" method="POST">' +
            '@csrf' +
            '<div class="row g-3">' +
            '<div class="col-md-6">' +
            '<label class="form-label small">Label <span class="text-muted">(e.g. Home, Office)</span></label>' +
            '<input type="text" name="label" class="form-control" value="' + (a.label || '') + '">' +
            '</div>' +
            '<div class="col-md-6">' +
            '<label class="form-label small">Phone</label>' +
            '<input type="tel" name="phone" class="form-control" value="' + (a.phone || '') + '">' +
            '</div>' +
            '<div class="col-md-6">' +
            '<label class="form-label small">First Name <span class="text-danger">*</span></label>' +
            '<input type="text" name="first_name" class="form-control" value="' + (a.first_name || '') + '" required>' +
            '</div>' +
            '<div class="col-md-6">' +
            '<label class="form-label small">Last Name</label>' +
            '<input type="text" name="last_name" class="form-control" value="' + (a.last_name || '') + '">' +
            '</div>' +
            '<div class="col-12">' +
            '<label class="form-label small">Address Line 1 <span class="text-danger">*</span></label>' +
            '<input type="text" name="address_line1" class="form-control" value="' + (a.address_line1 || '') + '" required>' +
            '</div>' +
            '<div class="col-12">' +
            '<label class="form-label small">Address Line 2</label>' +
            '<input type="text" name="address_line2" class="form-control" value="' + (a.address_line2 || '') + '">' +
            '</div>' +
            '<div class="col-md-4">' +
            '<label class="form-label small">City <span class="text-danger">*</span></label>' +
            '<input type="text" name="city" class="form-control" value="' + (a.city || '') + '" required>' +
            '</div>' +
            '<div class="col-md-4">' +
            '<label class="form-label small">State</label>' +
            '<input type="text" name="state" class="form-control" value="' + (a.state || '') + '">' +
            '</div>' +
            '<div class="col-md-4">' +
            '<label class="form-label small">Postal Code</label>' +
            '<input type="text" name="postal_code" class="form-control" value="' + (a.postal_code || '') + '">' +
            '</div>' +
            '<div class="col-md-6">' +
            '<label class="form-label small">Country <span class="text-danger">*</span></label>' +
            '<select name="country" class="form-select" required>' +
            '<option value="">Select Country</option>' +
            '<option value="US"' + (a.country === 'US' ? ' selected' : '') + '>United States</option>' +
            '<option value="CA"' + (a.country === 'CA' ? ' selected' : '') + '>Canada</option>' +
            '<option value="UK"' + (a.country === 'UK' ? ' selected' : '') + '>United Kingdom</option>' +
            '<option value="IN"' + (a.country === 'IN' ? ' selected' : '') + '>India</option>' +
            '<option value="AU"' + (a.country === 'AU' ? ' selected' : '') + '>Australia</option>' +
            '</select>' +
            '</div>' +
            '<div class="col-md-6 d-flex align-items-end">' +
            '<div class="form-check">' +
            '<input class="form-check-input" type="checkbox" name="is_default" id="editIsDefault" value="1"' + (a.is_default ? ' checked' : '') + '>' +
            '<label class="form-check-label small" for="editIsDefault">Set as default address</label>' +
            '</div>' +
            '</div>' +
            '</div>' +
            '<div class="mt-3 d-flex gap-2">' +
            '<button type="submit" class="btn btn-primary">Update Address</button>' +
            '<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>' +
            '</div>' +
            '</form>';
    }
}
</script>
@endpush
