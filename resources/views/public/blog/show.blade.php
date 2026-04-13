@extends('layouts.public')

@php
    $titles = [
        'welcome-to-the-festival' => __('Welcome to the festival blog'),
        'artist-spotlight' => __('Artist spotlight: voices from last year'),
        'program-preview' => __('Program preview and map tips'),
    ];
    $heading = $titles[$slug] ?? __('Blog post');
    $metaDescription = \Illuminate\Support\Str::limit(strip_tags($heading.' — '.__('News, interviews, and behind-the-scenes stories.')), 155, '…');
@endphp

@section('title', $heading . ' — ' . config('app.name'))

@section('meta_description', $metaDescription)

@section('og_type', 'article')

@section('content')
    <div class="blog-page py-1">
        <nav aria-label="breadcrumb" class="blog-breadcrumb mb-4">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="{{ route('blog.index') }}">{{ __('Blog') }}</a></li>
                <li class="breadcrumb-item active text-truncate" aria-current="page" style="max-width: 14rem">{{ $heading }}</li>
            </ol>
        </nav>

        <article class="blog-article p-4 p-md-5">
            <div class="blog-article__inner">
                <p class="blog-page__kicker mb-2">{{ __('Article') }}</p>
                <h1 class="h2 fw-bold mb-3 letter-spacing-tight">{{ $heading }}</h1>
                <p class="blog-article__meta mb-4 pb-3 border-bottom border-light">{{ __('Published for demo content — connect to a posts table when ready.') }}</p>
                <div class="blog-content text-body">
                    <p>{{ __('This article body can be replaced with rich text from the CMS or markdown. Use typography from your Figma file for headings and spacing.') }}</p>
                    <p class="mb-0 small text-muted">{{ __('Slug: :slug', ['slug' => $slug]) }}</p>
                </div>
            </div>
        </article>
    </div>
@endsection
