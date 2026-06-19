@extends('layouts.frontend')

@section('title', 'Blog - '.config('app.name'))
@section('meta_description', 'Read our latest articles, news, and updates about products and shopping tips.')

@section('content')
    @include('frontend.partials.breadcrumb', ['items' => [['label' => 'Blog']]])

    <section class="py-4">
        <div class="container">
            <div class="text-center mb-5">
                <h1 class="fw-bold">Our Blog</h1>
                <p class="text-muted">Read the latest news, tips, and updates</p>
            </div>

            @if(isset($posts) && $posts->count() > 0)
                <div class="row g-4">
                    @foreach($posts as $post)
                        <div class="col-md-6 col-lg-4">
                            <article class="card border-0 shadow-sm h-100">
                                <a href="{{ route('blog.show', $post->slug) }}">
                                    <img src="{{ asset($post->featured_image ?? 'images/blog-placeholder.png') }}"
                                         class="card-img-top" alt="{{ $post->title }}"
                                         style="height:220px;object-fit:cover;">
                                </a>
                                <div class="card-body d-flex flex-column">
                                    <div class="d-flex gap-2 mb-2">
                                        @foreach($post->categories as $category)
                                            <span class="badge bg-primary">{{ $category->name }}</span>
                                        @endforeach
                                    </div>
                                    <h5 class="card-title fw-bold">
                                        <a href="{{ route('blog.show', $post->slug) }}" class="text-dark text-decoration-none">
                                            {{ $post->title }}
                                        </a>
                                    </h5>
                                    <p class="card-text text-muted small flex-grow-1">
                                        {{ Str::limit(strip_tags($post->excerpt ?? $post->content), 150) }}
                                    </p>
                                    <div class="d-flex justify-content-between align-items-center mt-auto">
                                        <div class="d-flex align-items-center gap-2">
                                            <div class="bg-light rounded-circle d-flex align-items-center justify-content-center" style="width:30px;height:30px;">
                                                <i class="fas fa-user text-muted" style="font-size:10px;"></i>
                                            </div>
                                            <small class="text-muted">{{ $post->author->name ?? 'Admin' }}</small>
                                        </div>
                                        <small class="text-muted">
                                            <i class="far fa-calendar me-1"></i>{{ $post->published_at->format('M d, Y') }}
                                        </small>
                                    </div>
                                </div>
                            </article>
                        </div>
                    @endforeach
                </div>

                <div class="mt-4">
                    {{ $posts->links('frontend.partials.pagination') }}
                </div>
            @else
                <div class="text-center py-5">
                    <i class="fas fa-newspaper text-muted" style="font-size:4rem;"></i>
                    <h4 class="mt-3">No Articles Yet</h4>
                    <p class="text-muted">Check back soon for new blog posts.</p>
                </div>
            @endif
        </div>
    </section>
@endsection
