<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') - {{ config('app.name') }}</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.11/css/dataTables.bootstrap5.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.bootstrap5.min.css">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">

    <style>
        :root { --sidebar-width: 260px; }
        body { font-size: .875rem; overflow-x: hidden; }
        .sidebar { position: fixed; top: 0; bottom: 0; left: 0; z-index: 100; width: var(--sidebar-width); padding: 0; box-shadow: 0 2px 5px rgba(0,0,0,.05); overflow-y: auto; transition: transform .3s ease; }
        .sidebar .nav-link { font-weight: 500; color: #333; padding: .625rem 1rem; border-radius: .375rem; margin: .125rem .5rem; }
        .sidebar .nav-link:hover { background: #f0f0f0; }
        .sidebar .nav-link.active { color: #0d9488; background: #e6f7f5; }
        .sidebar .nav-link i { width: 20px; margin-right: 8px; }
        .sidebar .sub-menu { padding-left: 2.25rem; }
        .sidebar .nav-section { font-size: .7rem; text-transform: uppercase; letter-spacing: .1em; color: #6c757d; padding: 1rem 1rem .375rem; }
        .main-content { margin-left: var(--sidebar-width); min-height: 100vh; }
        .navbar-admin { box-shadow: 0 1px 3px rgba(0,0,0,.05); }
        .sidebar-toggle { display: none; }
        .stat-card { border: none; border-radius: .75rem; transition: transform .2s; }
        .stat-card:hover { transform: translateY(-2px); }
        @media (max-width: 767.98px) { .sidebar { transform: translateX(-100%); } .sidebar.show { transform: translateX(0); } .main-content { margin-left: 0; } .sidebar-toggle { display: inline-block; } }
        .table-admin th { font-weight: 600; font-size: .8rem; text-transform: uppercase; letter-spacing: .05em; color: #6c757d; }
        .badge-status { padding: .35em .65em; font-size: .75rem; }
        .content-header { padding: 1.5rem 0; }
        .card-dashboard { border: none; border-radius: .75rem; box-shadow: 0 1px 3px rgba(0,0,0,.08); }
        .dataTables_wrapper .dataTables_processing { background: rgba(255,255,255,.9); border: 1px solid #dee2e6; border-radius: .375rem; box-shadow: 0 2px 8px rgba(0,0,0,.1); padding: 1.5rem; }
        .table > :not(caption) > * > * { vertical-align: middle; }
        .btn-group-actions .btn { padding: .25rem .5rem; font-size: .8rem; }
        .modal-lg { max-width: 800px; }
        @media (min-width: 992px) { .modal-xl { max-width: 1140px; } }
    </style>
    @stack('styles')
</head>
<body>
    <div class="d-flex">
        @include('admin.partials.sidebar')
        <div class="main-content d-flex flex-column">
            @include('admin.partials.navbar')
            <div class="container-fluid px-4 py-3">
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">{{ session('success') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
                @endif
                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">{{ session('error') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
                @endif
                @yield('content')
            </div>
            <footer class="mt-auto px-4 py-3 text-center text-muted small border-top">&copy; {{ date('Y') }} {{ config('app.name') }}. All rights reserved.</footer>
        </div>
    </div>

    @include('partials.global-modal')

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
