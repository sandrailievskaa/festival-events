@extends('layouts.public')

@section('title', 'ЕВОЛУЦИЈА НА СОНОТ — ' . config('app.name'))

@push('head')
@php
    $schema = [
        '@context' => 'https://schema.org',
        '@type' => 'Organization',
        'name' => preg_replace('/ — .*/u', '', config('seo.default_description')),
        'url' => url('/'),
        'email' => 'evolucijanasonot@gmail.com',
        'sameAs' => [
            'https://www.youtube.com/',
            'https://www.instagram.com/',
            'https://www.facebook.com/',
        ],
    ];
@endphp
<script type="application/ld+json">{!! json_encode($schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}</script>
@endpush

@php
    $img = static fn (string $name): string => asset('images/' . rawurlencode($name));
@endphp

@section('content')
    <div class="home-landing">
        <div class="home-intro position-relative">
            <section class="home-hero position-relative mb-5 z-1">
            <div class="row align-items-center g-4 g-lg-5">
                <div class="col-12 col-lg-6 order-1 position-relative">
                    <p class="text-uppercase small fw-semibold text-body mb-2 letter-spacing-tight home-hero__kicker">
                        РЕФИНИРАЊЕ НА РЕАЛНОСТА
                    </p>
                    <h1 class="display-4 fw-bold home-hero__title text-uppercase mb-3">ЕВОЛУЦИЈА НА СОНОТ</h1>
                    <p class="lead text-muted home-hero__lead mb-0 mb-lg-4">
                        Заедница што преку уметност, урбани мурали и настани ја редефинира секојдневната реалност. Придружи ни се на патот низ боја, звук и идеи што растат во срцето на градот.
                    </p>
                </div>
                <div class="col-12 col-lg-6 order-2 position-relative">
                    <div class="home-hero__frame mx-auto ms-lg-auto me-lg-0">
                        <img
                            src="{{ $img('Rectangle 4423.png') }}"
                            alt=""
                            class="home-hero__photo img-fluid w-100 h-auto"
                            width="520"
                            height="680"
                            loading="eager"
                            decoding="async"
                        >
                    </div>
                </div>
            </div>
            </section>

            <section id="zarana" class="home-about position-relative py-5 py-lg-6 z-1">
                <div class="row align-items-start g-4 g-lg-5">
                    <div class="col-12 col-md-5 col-lg-4 text-center text-md-start home-about__col-visual">
                        <div class="home-about__figure mx-auto mx-md-0">
                            <img
                                src="{{ $img('14.png') }}"
                                alt=""
                                class="home-about__img img-fluid"
                                width="640"
                                height="640"
                                loading="lazy"
                                decoding="async"
                            >
                        </div>
                    </div>
                    <div class="col-12 col-md-7 col-lg-8 home-about__col-text">
                        <div class="home-about__inner text-center text-md-start mx-auto mx-md-0">
                            <h2 class="h3 fw-bold text-uppercase mb-3 home-section__title home-about__title">За нас</h2>
                            <p class="home-about__prose mb-0 text-body">
                                Еволуција на сонот е независна културна организација посветена на современата уметност и креативниот израз во јавниот простор.
                                Преку фестивали, работилници и соработка со уметници од земјата и светот, создаваме искуства што ги поврзуваат луѓето,
                                ја оживуваат урбаната средина и ја прават уметноста достапна за сите.
                            </p>
                        </div>
                    </div>
                </div>
            </section>
        </div>

        <div class="home-lower">
        <section class="home-section home-section--video py-0" aria-labelledby="home-video-heading">
            <h2 id="home-video-heading" class="visually-hidden">Видео</h2>
            <div class="home-video-fullbleed position-relative">
                <a href="{{ route('gallery') }}" class="home-video-card text-decoration-none d-block position-relative overflow-hidden">
                    <img
                        src="{{ $img('Frame 20154.png') }}"
                        alt="Видео: ЕВОЛУЦИЈА НА СОНОТ — Ден 2"
                        class="home-video-card__thumb w-100"
                        width="1200"
                        height="520"
                        loading="lazy"
                        decoding="async"
                    >
                </a>
            </div>
        </section>

        <section class="home-section home-past home-section--past position-relative">
            <h2 class="h4 fw-bold text-uppercase text-center mb-4 home-section__title">Претходни настани</h2>
            <article class="home-event-card overflow-hidden">
                <div class="home-event-card__media home-event-card__media--wide d-none d-md-block">
                    <img src="{{ $img('Frame 20160.png') }}" alt="" class="home-event-card__img" loading="lazy" decoding="async">
                </div>
                <div class="home-event-card__media home-event-card__media--tall d-md-none">
                    <img src="{{ $img('Frame 20160.png') }}" alt="" class="home-event-card__img" loading="lazy" decoding="async">
                </div>
            </article>
            <div class="mt-3">
                <x-button variant="evo" href="{{ route('gallery') }}">Повеќе</x-button>
            </div>
        </section>

        <section class="home-section home-insta home-section--insta position-relative">
            <img
                src="{{ $img('Group 1000004131.png') }}"
                alt=""
                class="home-insta__deco-left"
                width="260"
                height="260"
                loading="lazy"
                decoding="async"
            >
            <div class="home-insta__head d-flex flex-column flex-sm-row flex-wrap align-items-center justify-content-center gap-3 mb-4 text-center">
                <h2 class="h5 fw-bold text-uppercase mb-0 home-section__title home-insta__heading">
                    Најнови објави од Instagram
                </h2>
                <x-button variant="evo" size="sm" href="https://www.instagram.com/" target="_blank" rel="noopener noreferrer" class="flex-shrink-0">Заследи нè</x-button>
            </div>
            <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-4 g-3">
                @foreach (['Rectangle 4416.png', 'Rectangle 4424.png', 'slika 3.png', 'slika 4.png'] as $shot)
                    <div class="col">
                        <div class="home-insta__tile">
                            <img src="{{ $img($shot) }}" alt="" class="img-fluid w-100" loading="lazy" decoding="async">
                        </div>
                    </div>
                @endforeach
            </div>
            <img
                src="{{ $img('Group.png') }}"
                alt=""
                class="home-insta__deco-under"
                width="720"
                height="260"
                loading="lazy"
                decoding="async"
            >
        </section>
        </div>
    </div>
@endsection
