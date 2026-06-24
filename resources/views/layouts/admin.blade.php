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
        :root { --sidebar-width: 240px; }
        body { font-size: .85rem; overflow-x: hidden; background: #f5f6fa; }
        .sidebar { position: fixed; top: 0; bottom: 0; left: 0; z-index: 100; width: var(--sidebar-width); padding: 0; overflow-y: auto; transition: transform .3s ease; }
        .sidebar .nav-link { font-weight: 500; color: #4a5568; padding: .5rem .85rem; border-radius: .375rem; margin: 1px .5rem; font-size: .82rem; width: 100%; }
        .sidebar .nav-link:hover { background: #edf2f7; color: #1a202c; }
        .sidebar .nav-link.active { color: #0d9488; background: #e6f7f5; }
        .sidebar .nav-link i { width: 18px; margin-right: 6px; font-size: .9rem; }
        .sidebar .nav-section { font-size: .65rem; text-transform: uppercase; letter-spacing: .08em; color: #a0aec0; padding: .75rem .85rem .25rem; font-weight: 700; }
        .main-content { margin-left: var(--sidebar-width); min-height: 100vh; }
        .navbar-admin { box-shadow: 0 1px 3px rgba(0,0,0,.04); background: #fff; }
        .sidebar-toggle { display: none; }
        @media (max-width: 767.98px) { .sidebar { transform: translateX(-100%); } .sidebar.show { transform: translateX(0); } .main-content { margin-left: 0; } .sidebar-toggle { display: inline-block; } }
        .content-header { padding: 1.25rem 0 .75rem; }
        .table-admin th { font-weight: 600; font-size: .75rem; text-transform: uppercase; letter-spacing: .04em; color: #718096; border-top: none; }
        .card-dashboard { border: none; border-radius: .625rem; box-shadow: 0 1px 3px rgba(0,0,0,.06); }
        .dataTables_wrapper .dataTables_processing { background: rgba(255,255,255,.95); border: 1px solid #e2e8f0; border-radius: .5rem; box-shadow: 0 4px 12px rgba(0,0,0,.08); padding: 1.5rem; }
        .table > :not(caption) > * > * { vertical-align: middle; }
        .btn-group-actions .btn { padding: .2rem .45rem; font-size: .78rem; }
        .badge-status { padding: .3em .6em; font-size: .72rem; font-weight: 500; }
        .modal-lg { max-width: 720px; }
        @media (min-width: 992px) { .modal-xl { max-width: 1140px; } }
        .btn-primary { background:#0d9488 !important; border-color:#0d9488 !important; color:#fff !important; }
        .btn-primary:hover { background:#0f766e !important; border-color:#0f766e !important; }
        .btn-outline-primary { color:#0d9488 !important; border-color:#0d9488 !important; }
        .btn-outline-primary:hover { background:#0d9488 !important; border-color:#0d9488 !important; color:#fff !important; }
        .text-primary { color:#0d9488 !important; }
        .bg-primary { background:#0d9488 !important; }
        a { color:#0d9488; }
        a:hover { color:#0f766e; }
    </style>
    @stack('styles')
</head>
<body>
    <div>
        @include('admin.partials.sidebar')
        <div class="main-content d-flex flex-column">
            @include('admin.partials.navbar')
            <div class="container-fluid px-4 py-3">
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
    @if(session('success'))
        <script>$(function(){ toastSuccess('{{ session('success') }}'); });</script>
    @endif
    @if(session('error'))
        <script>$(function(){ toastError('{{ session('error') }}'); });</script>
    @endif
    @if(config('seo.footer_scripts')){!! config('seo.footer_scripts') !!}@endif
</body>
</html>
