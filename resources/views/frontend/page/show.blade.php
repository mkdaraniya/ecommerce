@extends('layouts.frontend')

@section('title', ($page->meta_title ?? $page->title).' - '.config('app.name'))
@section('meta_description', $page->meta_description ?? Str::limit(strip_tags($page->content), 160))
@section('meta_keywords', $page->meta_keywords ?? '')

@section('content')
    @include('frontend.partials.breadcrumb', ['items' => [
        ['label' => $page->title]
    ]])

    <section class="py-4">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <article class="cms-content">
                        <h1 class="fw-bold mb-4">{{ $page->title }}</h1>

                        @if($page->featured_image)
                            <img src="{{ imageUrl($page->featured_image, 'banner') }}" alt="{{ $page->title }}" class="img-fluid rounded mb-4 w-100" style="max-height:400px;object-fit:cover;">
                        @endif

                        <div class="ck-content">
                            {!! $page->content !!}
                        </div>

                        @if($page->updated_at)
                            <hr class="my-4">
                            <p class="text-muted small mb-0">
                                <i class="fas fa-clock me-1"></i>Last updated: {{ $page->updated_at->format('F d, Y') }}
                            </p>
                        @endif
                    </article>
                </div>
            </div>
        </div>
    </section>
@endsection

@section('styles')
    <style>
        .cms-content h2 { font-size: 1.75rem; margin-top: 2rem; margin-bottom: 1rem; }
        .cms-content h3 { font-size: 1.35rem; margin-top: 1.5rem; margin-bottom: .75rem; }
        .cms-content p { margin-bottom: 1rem; line-height: 1.8; }
        .cms-content ul, .cms-content ol { margin-bottom: 1rem; padding-left: 1.5rem; }
        .cms-content img { max-width: 100%; height: auto; border-radius: .375rem; }
        .cms-content blockquote {
            border-left: 4px solid #0d9488;
            padding-left: 1rem;
            margin: 1.5rem 0;
            color: #6c757d;
            font-style: italic;
        }
    </style>
@endsection
