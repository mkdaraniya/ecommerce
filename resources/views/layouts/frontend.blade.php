<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    @php
        $seoMetaTitle = config('seo.meta_title', 'ShopGrid – Multi-Vendor Ecommerce Marketplace Demo');
        $seoMetaDescription = config('seo.meta_description', 'ShopGrid is a feature-rich multi-vendor ecommerce marketplace built with Laravel. Browse products from multiple vendors, manage orders, and experience a full-fledged online shopping platform demo.');
        $seoMetaKeywords = config('seo.meta_keywords', 'ecommerce, marketplace, multi-vendor, laravel, online shopping, demo, shopgrid');
        $seoOgTitle = config('seo.og_title', 'ShopGrid – Multi-Vendor Ecommerce Marketplace');
        $seoOgDescription = config('seo.og_description', 'Explore ShopGrid – a complete multi-vendor ecommerce platform demo built with Laravel.');
        $seoOgImage = config('seo.og_image', '');
    @endphp
    <title>@yield('title', $seoMetaTitle)</title>
    <meta name="description" content="@yield('meta_description', $seoMetaDescription)">
    <meta name="keywords" content="@yield('meta_keywords', $seoMetaKeywords)">
    <meta name="author" content="{{ config('settings.site_name', config('app.name')) }}">

    <meta property="og:title" content="@yield('og_title', $seoOgTitle)">
    <meta property="og:description" content="@yield('og_description', $seoOgDescription)">
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url()->current() }}">
    @if($seoOgImage)<meta property="og:image" content="{{ $seoOgImage }}">@endif

    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="@yield('og_title', $seoOgTitle)">
    <meta name="twitter:description" content="@yield('og_description', $seoOgDescription)">
    @if($seoOgImage)<meta name="twitter:image" content="{{ $seoOgImage }}">@endif

    @if(config('seo.header_scripts')){!! config('seo.header_scripts') !!}@endif

    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">

    @yield('styles')
    @stack('styles')
</head>
<body>
    <div id="app">
        @include('frontend.partials.header')
        @include('frontend.partials.navigation')

        @include('frontend.partials.flash-messages')

        <main>
            @yield('content')
        </main>

        @include('frontend.partials.footer')
    </div>

    @include('partials.global-modal')

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="{{ asset('js/app.js') }}"></script>
    @include('frontend.partials.scripts')
    @stack('scripts')
    @if(config('seo.footer_scripts')){!! config('seo.footer_scripts') !!}@endif
</body>
</html>
