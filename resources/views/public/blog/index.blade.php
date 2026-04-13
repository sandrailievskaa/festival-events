@extends('layouts.public')

@section('title', __('Blog') . ' — ' . config('app.name'))

@section('meta_description', __('News, interviews, and behind-the-scenes stories from the festival.'))

@section('content')
    <div class="blog-page py-1">
        <p class="blog-page__kicker mb-0">{{ __('Stories') }}</p>
        <h1 class="h2 fw-bold mb-3 letter-spacing-tight">{{ __('Blog') }}</h1>
        <p class="blog-page__lead mb-2">{{ __('News, interviews, and behind-the-scenes stories.') }}</p>
        <p class="blog-page__feed small text-muted mb-4">
            <a href="{{ route('blog.feed') }}" rel="alternate" type="application/rss+xml" class="blog-page__feed-link link-secondary text-decoration-none">{{ __('Subscribe via RSS') }}</a>
        </p>

        <ul class="blog-list">
            @foreach ([
                ['slug' => 'welcome-to-the-festival', 'title' => __('Welcome to the festival blog')],
                ['slug' => 'artist-spotlight', 'title' => __('Artist spotlight: voices from last year')],
                ['slug' => 'program-preview', 'title' => __('Program preview and map tips')],
            ] as $post)
                <li class="blog-list__item">
                    <a href="{{ route('blog.show', $post['slug']) }}" class="blog-list__link stretched-link d-block">
                        {{ $post['title'] }}
                    </a>
                    <p class="blog-list__hint mb-0">{{ __('Read article') }} →</p>
                </li>
            @endforeach
        </ul>
    </div>
@endsection
