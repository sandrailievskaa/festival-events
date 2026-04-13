<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', __('Admin')) — {{ config('app.name') }}</title>
    @include('partials.google-fonts')
    @include('partials.admin-assets')
</head>
<body class="admin-app">
    <div class="admin-layout">
        <aside class="admin-sidebar d-none d-lg-flex" aria-label="{{ __('Admin navigation') }}">
            <div class="admin-sidebar__brand">
                <a href="{{ route('admin.dashboard') }}" class="admin-sidebar__brand-name">{{ config('app.name') }}</a>
                <span class="admin-sidebar__tag">{{ __('Organizer console') }}</span>
            </div>
            <nav class="admin-sidebar__nav">
                @include('admin.partials.nav-links')
            </nav>
            @include('admin.partials.sidebar-footer')
        </aside>

        <div class="admin-main">
            <header class="admin-mobile-bar d-lg-none">
                <a href="{{ route('admin.dashboard') }}" class="admin-mobile-bar__brand">{{ config('app.name') }}</a>
                <button
                    type="button"
                    class="admin-mobile-bar__btn"
                    data-bs-toggle="offcanvas"
                    data-bs-target="#adminNavOffcanvas"
                    aria-controls="adminNavOffcanvas"
                    aria-label="{{ __('Open menu') }}"
                >
                    <span class="material-symbols-outlined" style="font-size: 1.35rem;" aria-hidden="true">menu</span>
                </button>
            </header>

            <div
                class="offcanvas offcanvas-start admin-offcanvas d-lg-none"
                tabindex="-1"
                id="adminNavOffcanvas"
                aria-labelledby="adminNavOffcanvasLabel"
            >
                <div class="offcanvas-header">
                    <div>
                        <p id="adminNavOffcanvasLabel" class="admin-sidebar__brand-name mb-0">{{ config('app.name') }}</p>
                        <span class="admin-sidebar__tag">{{ __('Menu') }}</span>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="{{ __('Close') }}"></button>
                </div>
                <div class="offcanvas-body d-flex flex-column p-0">
                    <nav class="admin-sidebar__nav flex-grow-1">
                        @include('admin.partials.nav-links')
                    </nav>
                    @include('admin.partials.sidebar-footer')
                </div>
            </div>

            <div class="admin-content">
                <x-flash-messages />
                @yield('content')
            </div>
        </div>
    </div>

    @stack('scripts')
</body>
</html>
