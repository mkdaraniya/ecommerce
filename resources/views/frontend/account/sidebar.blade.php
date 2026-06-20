<div class="card border-0 shadow-sm">
    <div class="card-body text-center p-4">
        <div class="avatar bg-primary text-white rounded-circle mx-auto mb-3 d-flex align-items-center justify-content-center" style="width:80px;height:80px;font-size:2rem;">
            {{ substr(Auth::user()->name, 0, 1) }}
        </div>
        <h5 class="fw-bold mb-0">{{ Auth::user()->name }}</h5>
        <small class="text-muted">{{ Auth::user()->email }}</small>
    </div>
    <div class="list-group list-group-flush">
        <a href="{{ route('customer.dashboard') }}" class="list-group-item list-group-item-action {{ request()->routeIs('customer.dashboard') ? 'active' : '' }}">
            <i class="fas fa-columns me-2"></i>Dashboard
        </a>
        <a href="{{ route('customer.orders.index') }}" class="list-group-item list-group-item-action {{ request()->routeIs('customer.orders.*') ? 'active' : '' }}">
            <i class="fas fa-box me-2"></i>My Orders
        </a>
        <a href="{{ route('customer.profile') }}" class="list-group-item list-group-item-action {{ request()->routeIs('customer.profile') ? 'active' : '' }}">
            <i class="fas fa-user me-2"></i>My Profile
        </a>
        <a href="{{ route('customer.addresses') }}" class="list-group-item list-group-item-action {{ request()->routeIs('customer.addresses*') ? 'active' : '' }}">
            <i class="fas fa-address-book me-2"></i>Addresses
        </a>
        <a href="{{ route('customer.wishlist') }}" class="list-group-item list-group-item-action {{ request()->routeIs('customer.wishlist') ? 'active' : '' }}">
            <i class="fas fa-heart me-2"></i>Wishlist
        </a>
        <a href="{{ route('compare.index') }}" class="list-group-item list-group-item-action {{ request()->routeIs('compare.*') ? 'active' : '' }}">
            <i class="fas fa-sync-alt me-2"></i>Compare
        </a>
        <a href="{{ route('logout') }}" class="list-group-item list-group-item-action text-danger"
           onclick="event.preventDefault(); document.getElementById('logout-sidebar').submit();">
            <i class="fas fa-sign-out-alt me-2"></i>Logout
        </a>
        <form id="logout-sidebar" action="{{ route('logout') }}" method="POST" class="d-none">@csrf</form>
    </div>
</div>
