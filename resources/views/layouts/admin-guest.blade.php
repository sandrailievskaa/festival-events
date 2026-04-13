<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title') — {{ config('app.name') }}</title>
    @include('partials.google-fonts')
    @include('partials.admin-assets')
</head>
<body class="admin-guest">
    <div class="admin-guest-layout">
        <aside class="admin-guest-aside" aria-hidden="true">
            <p class="admin-guest-aside__title">{{ config('app.name') }}</p>
            <p class="admin-guest-aside__text">{{ __('Review applications, notify artists, and keep festival participation organized from one place.') }}</p>
        </aside>
        <div class="admin-guest-main">
            <div class="admin-guest-card">
                <div class="card-body">
                    <p class="admin-guest-kicker mb-0">{{ __('Organizer access') }}</p>
                    <a href="{{ route('home') }}" class="admin-guest-brand">{{ config('app.name') }}</a>
                    <x-flash-messages />
                    @yield('content')
                </div>
            </div>
        </div>
    </div>
    @stack('scripts')
</body>
</html>
