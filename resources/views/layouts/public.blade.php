<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', config('app.name'))</title>
    @include('partials.seo-meta')
    @include('partials.google-fonts')
    @include('partials.assets')
</head>
<body class="public-shell public-main">
    <a class="skip-link visually-hidden-focusable" href="#site-main">Прескокни до содржина</a>
    <header class="site-header sticky-top">
        <nav class="navbar navbar-expand-md py-3">
            <div class="container">
                <a href="{{ route('home') }}" class="navbar-brand site-brand site-brand--link d-flex align-items-center gap-2 text-decoration-none me-0 me-md-3">
                    <span class="site-brand__mark-wrap d-inline-flex align-items-center justify-content-center flex-shrink-0">
                        <img src="{{ asset('images/' . rawurlencode('logo.png')) }}" alt="" class="site-brand__mark" width="76" height="76" decoding="async">
                    </span>
                    <span class="site-brand__text fw-bold text-body mb-0 d-none d-sm-inline">ЕВОЛУЦИЈА НА СОНОТ</span>
                </a>
                <button class="navbar-toggler site-nav-toggler border-0 shadow-none px-2" type="button" data-bs-toggle="collapse" data-bs-target="#siteNav" aria-controls="siteNav" aria-expanded="false" aria-label="Мени">
                    <span class="material-symbols-outlined text-muted">menu</span>
                </button>
                <div class="collapse navbar-collapse" id="siteNav">
                    <div class="d-flex flex-column flex-md-row align-items-stretch align-items-md-center gap-3 gap-md-4 ms-md-auto mt-3 mt-md-0">
                        <nav class="site-nav-primary d-flex flex-column flex-md-row align-items-stretch align-items-md-center fw-medium" aria-label="Главна навигација">
                            <a href="{{ route('home') }}" class="header-link header-link--nav text-decoration-none {{ request()->routeIs('home') ? 'is-active' : '' }}">Дома</a>
                            <a href="{{ route('art-city') }}" class="header-link header-link--nav text-decoration-none {{ request()->routeIs('art-city') ? 'is-active' : '' }}">Арт Сити</a>
                            <a href="{{ route('about') }}" class="header-link header-link--nav text-decoration-none {{ request()->routeIs('about') ? 'is-active' : '' }}">Повеќе за нас</a>
                            <a href="{{ route('program') }}" class="header-link header-link--nav text-decoration-none d-md-none {{ request()->routeIs('program') ? 'is-active' : '' }}">Програма</a>
                            <a href="{{ route('gallery') }}" class="header-link header-link--nav text-decoration-none d-md-none {{ request()->routeIs('gallery') ? 'is-active' : '' }}">Галерија</a>
                        </nav>
                        <div class="d-flex align-items-center gap-2 site-header-actions flex-shrink-0">
                            <x-button variant="evo" href="{{ route('work-with-us.create') }}" class="px-4 site-header-cta w-100 w-md-auto">Пријави се</x-button>
                            <span class="material-symbols-outlined site-lang-icon site-lang-icon--accent d-none d-sm-inline" title="Јазик">language</span>
                        </div>
                    </div>
                </div>
            </div>
        </nav>
    </header>

    <main id="site-main" class="container py-3 py-md-4" tabindex="-1">
        <x-flash-messages />
        @yield('content')
    </main>

    <nav class="navbar fixed-bottom nav-bottom-bar d-md-none" aria-label="{{ __('Main navigation') }}">
        <div class="container-fluid px-1">
            <ul class="nav w-100 justify-content-between text-center">
                <li class="nav-item flex-fill">
                    <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">
                        <x-figma-icon name="home" class="nav-bottom-icon mx-auto" />
                        {{ __('Home') }}
                    </a>
                </li>
                <li class="nav-item flex-fill">
                    <a class="nav-link {{ request()->routeIs('art-city') ? 'active' : '' }}" href="{{ route('art-city') }}">
                        <x-figma-icon name="apartment" class="nav-bottom-icon mx-auto" />
                        {{ __('Art City') }}
                    </a>
                </li>
                <li class="nav-item flex-fill">
                    <a class="nav-link {{ request()->routeIs('blog.*') ? 'active' : '' }}" href="{{ route('blog.index') }}">
                        <x-figma-icon name="article" class="nav-bottom-icon mx-auto" />
                        {{ __('Blog') }}
                    </a>
                </li>
                <li class="nav-item flex-fill">
                    <a class="nav-link {{ request()->routeIs('work-with-us.*') ? 'active' : '' }}" href="{{ route('work-with-us.create') }}">
                        <x-figma-icon name="mail" class="nav-bottom-icon mx-auto" />
                        {{ __('Work with us') }}
                    </a>
                </li>
            </ul>
        </div>
    </nav>

    <footer class="site-footer mt-auto">
        <div class="container px-3 px-lg-4">
            <img
                src="{{ asset('images/' . rawurlencode('Group 1000004135.png')) }}"
                alt=""
                class="site-footer__deco-right"
                width="160"
                height="160"
                loading="lazy"
                decoding="async"
            >
            <div class="site-footer__row d-flex flex-column flex-md-row align-items-center justify-content-between gap-4">
                <div class="site-footer__start d-flex flex-column flex-sm-row align-items-center gap-3 gap-sm-4 text-center text-md-start">
                    <a href="{{ route('home') }}" class="site-footer__logo-link d-inline-flex align-items-center justify-content-center flex-shrink-0 text-decoration-none" aria-label="{{ config('app.name') }} — дома">
                        <img src="{{ asset('images/' . rawurlencode('logo.png')) }}" alt="" class="site-footer__logo-img" width="52" height="52" decoding="async">
                    </a>
                    <p class="site-footer__contact small mb-0">
                        <span class="site-footer__pipe" aria-hidden="true">|</span>
                        <span class="site-footer__contact-text">Контактирај не</span>
                        <a href="mailto:evolucijanasonot@gmail.com" class="site-footer__email text-decoration-none">evolucijanasonot@gmail.com</a>
                    </p>
                </div>
                <div class="site-footer__socials d-flex align-items-center justify-content-center flex-shrink-0" aria-label="Социјални мрежи">
                    <a class="site-social" href="https://www.youtube.com/" target="_blank" rel="noopener noreferrer" aria-label="YouTube">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M23.5 6.2a3 3 0 0 0-2.1-2.1C19.5 3.5 12 3.5 12 3.5s-7.5 0-9.4.6A3 3 0 0 0 .5 6.2 31.7 31.7 0 0 0 0 12a31.7 31.7 0 0 0 .5 5.8 3 3 0 0 0 2.1 2.1c1.9.6 9.4.6 9.4.6s7.5 0 9.4-.6a3 3 0 0 0 2.1-2.1 31.7 31.7 0 0 0 .5-5.8 31.7 31.7 0 0 0-.5-5.8zM9.75 15.02V8.98L15.5 12l-5.75 3.02z"/></svg>
                    </a>
                    <a class="site-social" href="https://www.instagram.com/" target="_blank" rel="noopener noreferrer" aria-label="Instagram">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M7.75 2h8.5A5.75 5.75 0 0 1 22 7.75v8.5A5.75 5.75 0 0 1 16.25 22h-8.5A5.75 5.75 0 0 1 2 16.25v-8.5A5.75 5.75 0 0 1 7.75 2zm0 1.5A4.25 4.25 0 0 0 3.5 7.75v8.5A4.25 4.25 0 0 0 7.75 20.5h8.5a4.25 4.25 0 0 0 4.25-4.25v-8.5A4.25 4.25 0 0 0 16.25 3.5h-8.5zM12 7a5 5 0 1 1 0 10 5 5 0 0 1 0-10zm0 1.5a3.5 3.5 0 1 0 0 7 3.5 3.5 0 0 0 0-7zm5.25-3.25a1 1 0 1 1 0 2 1 1 0 0 1 0-2z"/></svg>
                    </a>
                    <a class="site-social" href="https://www.facebook.com/" target="_blank" rel="noopener noreferrer" aria-label="Facebook">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M22 12a10 10 0 1 0-11.5 9.9v-7H7V12h3.5V9.5c0-3.5 2-5.4 5.3-5.4 1.5 0 3.1.3 3.1.3v3.5h-1.8c-1.7 0-2.2 1.1-2.2 2.2V12h3.8l-.6 3.9h-3.2v7A10 10 0 0 0 22 12z"/></svg>
                    </a>
                </div>
            </div>
        </div>
    </footer>

    @stack('scripts')
</body>
</html>
