<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Vendor Dashboard') - {{ config('app.name') }}</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.11/css/dataTables.bootstrap5.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.bootstrap5.min.css">

    <style>
        :root {
            --sidebar-width: 260px;
        }
        body {
            font-size: .875rem;
            overflow-x: hidden;
            background: #f8f9fa;
        }
        .sidebar {
            position: fixed;
            top: 0;
            bottom: 0;
            left: 0;
            z-index: 100;
            width: var(--sidebar-width);
            padding: 0;
            overflow-y: auto;
            transition: transform .3s ease;
            background: linear-gradient(180deg, #1e293b 0%, #0f172a 100%);
        }
        .sidebar .sidebar-brand {
            padding: 1.25rem 1rem;
            color: #fff;
            font-size: 1.1rem;
            font-weight: 700;
            border-bottom: 1px solid rgba(255,255,255,.1);
        }
        .sidebar .sidebar-brand img {
            height: 32px;
            margin-right: 8px;
        }
        .sidebar .nav-link {
            color: rgba(255,255,255,.65);
            padding: .75rem 1rem;
            border-radius: .375rem;
            margin: .125rem .5rem;
            font-size: .875rem;
            transition: all .15s;
        }
        .sidebar .nav-link:hover {
            color: #fff;
            background: rgba(255,255,255,.1);
        }
        .sidebar .nav-link.active {
            color: #fff;
            background: rgba(255,255,255,.15);
        }
        .sidebar .nav-link i {
            width: 20px;
            margin-right: 8px;
        }
        .sidebar .nav-section {
            font-size: .65rem;
            text-transform: uppercase;
            letter-spacing: .1em;
            color: rgba(255,255,255,.35);
            padding: 1.5rem 1rem .375rem;
        }
        .main-content {
            margin-left: var(--sidebar-width);
            min-height: 100vh;
        }
        .navbar-vendor {
            background: #fff;
            box-shadow: 0 1px 3px rgba(0,0,0,.05);
        }
        .card-vendor {
            border: none;
            border-radius: .75rem;
            box-shadow: 0 1px 3px rgba(0,0,0,.08);
        }
        .stat-card-vendor {
            border: none;
            border-radius: .75rem;
            transition: transform .2s;
        }
        .stat-card-vendor:hover {
            transform: translateY(-2px);
        }
        @media (max-width: 767.98px) {
            .sidebar {
                transform: translateX(-100%);
            }
            .sidebar.show {
                transform: translateX(0);
            }
            .main-content {
                margin-left: 0;
            }
        }
        .content-header {
            padding: 1.5rem 0;
        }
    </style>
    @stack('styles')
</head>
<body>
    <div class="d-flex">
        <nav class="sidebar d-flex flex-column">
            <div class="sidebar-brand d-flex align-items-center">
                <i class="bi bi-shop me-2"></i>
                <span>{{ config('app.name') }}</span>
            </div>
            <div class="px-3 py-2 text-white-50 small">
                <i class="bi bi-person-circle me-1"></i>
                {{ Auth::user()->name ?? 'Vendor' }}
            </div>
            <ul class="nav flex-column mb-auto">
                <li class="nav-item {{ request()->routeIs('vendor.dashboard') ? 'active' : '' }}">
                    <a class="nav-link {{ request()->routeIs('vendor.dashboard') ? 'active' : '' }}" href="{{ route('vendor.dashboard') }}">
                        <i class="bi bi-speedometer2"></i> Dashboard
                    </a>
                </li>
                <li class="nav-item {{ request()->routeIs('vendor.profile*') ? 'active' : '' }}">
                    <a class="nav-link {{ request()->routeIs('vendor.profile*') ? 'active' : '' }}" href="{{ route('vendor.profile') }}">
                        <i class="bi bi-person"></i> Profile
                    </a>
                </li>
                <li class="nav-item {{ request()->routeIs('vendor.products*') ? 'active' : '' }}">
                    <a class="nav-link {{ request()->routeIs('vendor.products*') ? 'active' : '' }}" href="{{ route('vendor.products.index') }}">
                        <i class="bi bi-box"></i> Products
                    </a>
                </li>
                <li class="nav-item {{ request()->routeIs('vendor.bundles*') ? 'active' : '' }}">
                    <a class="nav-link {{ request()->routeIs('vendor.bundles*') ? 'active' : '' }}" href="{{ route('vendor.bundles.index') }}">
                        <i class="bi bi-collection"></i> Bundles
                    </a>
                </li>
                <li class="nav-item {{ request()->routeIs('vendor.inventory*') ? 'active' : '' }}">
                    <a class="nav-link {{ request()->routeIs('vendor.inventory*') ? 'active' : '' }}" href="{{ route('vendor.inventory') }}">
                        <i class="bi bi-boxes"></i> Inventory
                    </a>
                </li>
                <li class="nav-item {{ request()->routeIs('vendor.orders*') ? 'active' : '' }}">
                    <a class="nav-link {{ request()->routeIs('vendor.orders*') ? 'active' : '' }}" href="{{ route('vendor.orders.index') }}">
                        <i class="bi bi-truck"></i> Orders
                    </a>
                </li>
                <li class="nav-item {{ request()->routeIs('vendor.payouts*') ? 'active' : '' }}">
                    <a class="nav-link {{ request()->routeIs('vendor.payouts*') ? 'active' : '' }}" href="{{ route('vendor.payouts.index') }}">
                        <i class="bi bi-cash-stack"></i> Payouts
                    </a>
                </li>
                <li class="nav-item {{ request()->routeIs('vendor.reviews*') ? 'active' : '' }}">
                    <a class="nav-link {{ request()->routeIs('vendor.reviews*') ? 'active' : '' }}" href="{{ route('vendor.reviews') }}">
                        <i class="bi bi-star"></i> Reviews
                    </a>
                </li>
                <li class="nav-item {{ request()->routeIs('vendor.shipping*') ? 'active' : '' }}">
                    <a class="nav-link {{ request()->routeIs('vendor.shipping*') ? 'active' : '' }}" href="{{ route('vendor.shipping') }}">
                        <i class="bi bi-geo-alt"></i> Shipping
                    </a>
                </li>
                <li class="nav-item {{ request()->routeIs('vendor.reports*') ? 'active' : '' }}">
                    <a class="nav-link {{ request()->routeIs('vendor.reports*') ? 'active' : '' }}" href="{{ route('vendor.reports') }}">
                        <i class="bi bi-graph-up"></i> Reports
                    </a>
                </li>
                <li class="nav-item {{ request()->routeIs('vendor.documents*') ? 'active' : '' }}">
                    <a class="nav-link {{ request()->routeIs('vendor.documents*') ? 'active' : '' }}" href="{{ route('vendor.documents') }}">
                        <i class="bi bi-file-earmark-text"></i> Documents
                    </a>
                </li>
                <li class="nav-item {{ request()->routeIs('vendor.bank-details*') ? 'active' : '' }}">
                    <a class="nav-link {{ request()->routeIs('vendor.bank-details*') ? 'active' : '' }}" href="{{ route('vendor.bank-details') }}">
                        <i class="bi bi-bank"></i> Bank Details
                    </a>
                </li>
                <li class="nav-item {{ request()->routeIs('vendor.store-settings*') ? 'active' : '' }}">
                    <a class="nav-link {{ request()->routeIs('vendor.store-settings*') ? 'active' : '' }}" href="{{ route('vendor.store-settings') }}">
                        <i class="bi bi-gear"></i> Store Settings
                    </a>
                </li>
            </ul>
            <div class="p-3 border-top border-secondary">
                <a class="btn btn-outline-light btn-sm w-100" href="{{ route('home') }}">
                    <i class="bi bi-arrow-left"></i> Back to Store
                </a>
            </div>
        </nav>

        <div class="main-content d-flex flex-column">
            <nav class="navbar navbar-expand navbar-vendor px-4">
                <button class="btn btn-sm btn-outline-secondary me-3 sidebar-toggle d-md-none" type="button" onclick="document.querySelector('.sidebar').classList.toggle('show')">
                    <i class="bi bi-list"></i>
                </button>
                <span class="navbar-text d-none d-md-inline">@yield('title', 'Dashboard')</span>
                <ul class="navbar-nav ms-auto align-items-center">
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="notifDropdown" role="button" data-bs-toggle="dropdown">
                            <i class="bi bi-bell"></i>
                            <span class="badge bg-danger rounded-pill badge-notif">3</span>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end" style="width:300px;">
                            <li><h6 class="dropdown-header">Notifications</h6></li>
                            <li><a class="dropdown-item small" href="#">New order received</a></li>
                            <li><a class="dropdown-item small" href="#">Payment processed</a></li>
                            <li><a class="dropdown-item small" href="#">New review on your product</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item text-center small" href="#">View all</a></li>
                        </ul>
                    </li>
                    <li class="nav-item dropdown ms-2">
                        <a class="nav-link dropdown-toggle d-flex align-items-center" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown">
                            <i class="bi bi-person-circle fs-5 me-1"></i>
                            <span class="d-none d-md-inline">{{ Auth::user()->name ?? 'Vendor' }}</span>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="{{ route('vendor.profile') }}"><i class="bi bi-person me-2"></i>Profile</a></li>
                            <li><a class="dropdown-item" href="{{ route('vendor.store-settings') }}"><i class="bi bi-gear me-2"></i>Settings</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <a class="dropdown-item" href="{{ route('vendor.logout') }}"
                                   onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                    <i class="bi bi-box-arrow-right me-2"></i>Logout
                                </a>
                                <form id="logout-form" action="{{ route('vendor.logout') }}" method="POST" class="d-none">
                                    @csrf
                                </form>
                            </li>
                        </ul>
                    </li>
                </ul>
            </nav>

            <div class="container-fluid px-4 py-3">
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">{{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif
                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">{{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif
                @yield('content')
            </div>

            <footer class="mt-auto px-4 py-3 text-center text-muted small border-top bg-white">
                &copy; {{ date('Y') }} {{ config('app.name') }}. Vendor Dashboard.
            </footer>
        </div>
    </div>

    @include('vendor.partials.global-modal')

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.11/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.11/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/2.5.0/js/responsive.bootstrap5.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="{{ asset('js/app.js') }}"></script>
    @stack('scripts')
</body>
</html>
