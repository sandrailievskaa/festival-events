@php
    $pageTitle = trim($__env->yieldContent('title', config('app.name')));
    $defaultDescription = config('seo.default_description');
    $metaDescription = trim($__env->yieldContent('meta_description', $defaultDescription));
    $canonical = url()->current();
    $ogType = trim($__env->yieldContent('og_type', 'website'));
    $ogImage = trim($__env->yieldContent('og_image', asset('images/logo.png')));
    $ogLocale = match (app()->getLocale()) {
        'mk' => 'mk_MK',
        default => 'en_US',
    };
@endphp
<meta name="description" content="{{ $metaDescription }}">
<link rel="canonical" href="{{ $canonical }}">
<meta name="theme-color" content="#2f6ae2">
<meta property="og:locale" content="{{ $ogLocale }}">
<meta property="og:type" content="{{ $ogType }}">
<meta property="og:title" content="{{ $pageTitle }}">
<meta property="og:description" content="{{ $metaDescription }}">
<meta property="og:url" content="{{ $canonical }}">
<meta property="og:site_name" content="{{ config('app.name') }}">
<meta property="og:image" content="{{ $ogImage }}">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="{{ $pageTitle }}">
<meta name="twitter:description" content="{{ $metaDescription }}">
<meta name="twitter:image" content="{{ $ogImage }}">
<link rel="icon" href="{{ asset('images/logo.png') }}" type="image/png">
@stack('head')
