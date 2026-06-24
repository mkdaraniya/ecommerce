@extends('layouts.frontend')

@section('title', $post->title.' - '.config('app.name'))
@section('meta_description', Str::limit(strip_tags($post->excerpt ?? $post->content), 160))
@section('meta_keywords', $post->meta_keywords ?? '')

@section('og_tags')
    <meta property="og:title" content="{{ $post->title }}">
    <meta property="og:description" content="{{ Str::limit(strip_tags($post->excerpt ?? $post->content), 160) }}">
    <meta property="og:image" content="{{ $post->featured_image ? asset('storage/' . $post->featured_image) : imageUrl(null, 'blog') }}">
    <meta property="og:type" content="article">
    <meta property="article:published_time" content="{{ $post->published_at->toIso8601String() }}">
    <meta property="article:author" content="{{ $post->author->name ?? 'Admin' }}">
@endsection

@section('content')
    @include('frontend.partials.breadcrumb', ['items' => [
        ['label' => 'Blog', 'url' => route('blog.index')],
        ['label' => $post->title]
    ]])

    <section class="py-4">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <article>
                        <div class="mb-4">
                            <div class="d-flex gap-2 mb-3">
                                @foreach($post->categories as $category)
                                    <span class="badge bg-primary">{{ $category->name }}</span>
                                @endforeach
                            </div>
                            <h1 class="fw-bold display-6 mb-3">{{ $post->title }}</h1>
                            <div class="d-flex align-items-center gap-3 text-muted small mb-4">
                                <span><i class="fas fa-user me-1"></i>{{ $post->author->name ?? 'Admin' }}</span>
                                <span><i class="far fa-calendar me-1"></i>{{ $post->published_at->format('F d, Y') }}</span>
                                <span><i class="far fa-clock me-1"></i>{{ $post->read_time ?? '5' }} min read</span>
                                <span><i class="far fa-comment me-1"></i>{{ $post->comments_count ?? 0 }} comments</span>
                            </div>
                        </div>

                        @if($post->featured_image)
                            <img src="{{ imageUrl($post->featured_image, 'blog') }}" alt="{{ $post->title }}"
                                 class="img-fluid rounded-3 w-100 mb-4" style="max-height:500px;object-fit:cover;">
                        @endif

                        @if($post->excerpt)
                            <div class="lead text-muted mb-4 fst-italic">
                                {{ $post->excerpt }}
                            </div>
                        @endif

                        <div class="ck-content blog-content">
                            {!! $post->content !!}
                        </div>

                        @if($post->tags->count() > 0)
                            <div class="mt-4">
                                <h6 class="fw-bold mb-2">Tags:</h6>
                                <div class="d-flex flex-wrap gap-2">
                                    @foreach($post->tags as $tag)
                                        <a href="{{ route('blog.index', ['tag' => $tag->slug]) }}" class="badge bg-light text-dark text-decoration-none">
                                            #{{ $tag->name }}
                                        </a>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        <hr class="my-4">

                        <div class="d-flex justify-content-between">
                            <div>
                                @if($previous)
                                    <a href="{{ route('blog.show', $previous->slug) }}" class="text-decoration-none">
                                        <i class="fas fa-arrow-left me-1"></i> Previous: {{ $previous->title }}
                                    </a>
                                @endif
                            </div>
                            <div>
                                @if($next)
                                    <a href="{{ route('blog.show', $next->slug) }}" class="text-decoration-none">
                                        Next: {{ $next->title }} <i class="fas fa-arrow-right me-1"></i>
                                    </a>
                                @endif
                            </div>
                        </div>

                        <hr class="my-4">

                        <div class="card border-0 bg-light p-4">
                            <div class="d-flex align-items-center gap-3">
                                <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center" style="width:60px;height:60px;font-size:1.5rem;">
                                    {{ substr($post->author->name ?? 'Admin', 0, 1) }}
                                </div>
                                <div>
                                    <h6 class="fw-bold mb-1">{{ $post->author->name ?? 'Admin' }}</h6>
                                    <p class="text-muted small mb-0">{{ $post->author->bio ?? 'Author at '.config('app.name') }}</p>
                                </div>
                            </div>
                        </div>
                    </article>
                </div>
            </div>
        </div>
    </section>
@endsection

@section('styles')
    <style>
        .blog-content h2 { font-size: 1.75rem; margin-top: 2rem; margin-bottom: 1rem; }
        .blog-content h3 { font-size: 1.35rem; margin-top: 1.5rem; margin-bottom: .75rem; }
        .blog-content p { margin-bottom: 1rem; line-height: 1.8; }
        .blog-content ul, .blog-content ol { margin-bottom: 1rem; padding-left: 1.5rem; }
        .blog-content img { max-width: 100%; height: auto; border-radius: .375rem; margin: 1rem 0; }
        .blog-content blockquote {
            border-left: 4px solid #0d9488;
            padding: 1rem 1.5rem;
            margin: 1.5rem 0;
            background: #f8f9fa;
            border-radius: .25rem;
            font-style: italic;
        }
        .blog-content pre {
            background: #1e293b;
            color: #e2e8f0;
            padding: 1rem;
            border-radius: .375rem;
            overflow-x: auto;
        }
        .blog-content code {
            background: #f1f5f9;
            padding: .2rem .4rem;
            border-radius: .25rem;
            font-size: .875rem;
        }
    </style>
@endsection
