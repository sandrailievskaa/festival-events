@extends('layouts.public')

@section('title', 'Арт Сити — ' . config('app.name'))

@php
    $img = static fn (string $name): string => asset('images/' . rawurlencode($name));
@endphp

@section('content')
    <div class="art-city">
        
        <section class="art-city-hero" aria-hidden="true">
            <div class="art-city-hero__bg"></div>
            <div class="container art-city-hero__container">
                <div class="art-city-hero__frame">
                    <img src="{{ $img('hero.png') }}" alt="" class="art-city-hero__img" width="1600" height="420" loading="eager" decoding="async">
                </div>
            </div>
        </section>

        
        <section class="art-city-vision position-relative py-5 art-city-section--spacious">
            <div class="container position-relative z-1">
                <h2 class="art-city-section__title text-center text-uppercase fw-bold mb-4">Нашата визија</h2>
                <p class="art-city-vision__prose text-center text-muted mx-auto mb-0">
                    Арт Сити го поврзува јавниот простор со уметнички практики што го менуваат ритамот на градот.
                    Преку мурали, инсталации и заеднички настани создаваме слоеви на искуство каде секоја улица станува сцена,
                    а секој сретнат ѕид — повик заедно да ја замислиме иднината на нашата средина.
                </p>
            </div>
        </section>

        
        <section class="art-city-program py-4 py-lg-5">
            <div class="container">
                <div class="art-city-program__card mx-auto">
                    <img
                        src="{{ $img('Vector (1).png') }}"
                        alt=""
                        class="art-city-program__bg"
                        width="1100"
                        height="520"
                        loading="lazy"
                        decoding="async"
                    >
                    <h2 class="art-city-section__title art-city-program__title text-center fw-bold mb-4">Програма</h2>
                    <div class="art-city-program__grid">
                        <div class="art-city-program__slot">
                            <p class="art-city-program__day mb-2">Среда</p>
                            <p class="art-city-program__text mb-2">Отворање на Арт Сити и работилница за скици во јавен простор со водечки уметници.</p>
                            <p class="art-city-program__time mb-0">18.00h</p>
                        </div>
                        <div class="art-city-program__slot">
                            <p class="art-city-program__day mb-2">Четврток</p>
                            <p class="art-city-program__text mb-2">Разговор за урбана уметност и воден обиколка по муралите и инсталациите низ градот.</p>
                            <p class="art-city-program__time mb-0">20.00h</p>
                        </div>
                        <div class="art-city-program__slot">
                            <p class="art-city-program__day mb-2">Петок</p>
                            <p class="art-city-program__text mb-2">Живо сликање на ѕидови и мала отворена сцена — музика и спој на уметност и заедница.</p>
                            <p class="art-city-program__time mb-0">21.00h</p>
                        </div>
                        <div class="art-city-program__slot">
                            <p class="art-city-program__day mb-2">Сабота</p>
                            <p class="art-city-program__text mb-2">Затворање: споделување на искуства, фотографирање на завршените дела и дружење со публиката.</p>
                            <p class="art-city-program__time mb-0">20.00h</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        
        <section class="art-city-map py-4 py-lg-5 position-relative">
            <img
                src="{{ $img('22.png') }}"
                alt=""
                class="art-city-map__deco"
                width="260"
                height="210"
                loading="lazy"
                decoding="async"
            >
            <div class="container position-relative z-1">
                <h2 class="art-city-section__title text-center text-uppercase fw-bold mb-4">Мапа</h2>
                <div class="art-city-map__frame art-city-map__frame--embed position-relative mx-auto">
                    <div class="ratio ratio-16x9 art-city-map__ratio">
                        <iframe
                            title="{{ __('Мапа на настани') }}"
                            class="art-city-map__iframe"
                            loading="lazy"
                            allowfullscreen
                            referrerpolicy="no-referrer-when-downgrade"
                            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2965.0824050173574!2d-87.6849256845543!3d41.97926297921436!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x880fd3f2e4e5b5b5%3A0x5b5b5b5b5b5b5b5b!2sChicago%2C%20IL!5e0!3m2!1sen!2sus!4v1"
                        ></iframe>
                    </div>
                    <div class="art-city-map__badge fw-bold">Кавадарци 9–11 август</div>
                </div>
            </div>
        </section>

        
        <section class="art-city-artists py-5 position-relative overflow-hidden">
            <div class="container position-relative z-1">
                <h2 class="art-city-section__title text-center text-uppercase fw-bold mb-4">Запознај ги уметниците</h2>
                <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-4 g-4 justify-content-center">
                    @foreach ([
                        ['file' => 'umetnik slika.png', 'name' => 'Лока Лукиќ'],
                        ['file' => 'umetnik slika (1).png', 'name' => 'Михаил Петров'],
                        ['file' => 'umetnik slika (2).png', 'name' => 'Ана Стојановска'],
                        ['file' => 'umetnik slika (3).png', 'name' => 'Стефан Наумов'],
                    ] as $artist)
                        <div class="col">
                            <article class="art-city-artist-card h-100">
                                <div class="art-city-artist-card__media">
                                    <img src="{{ $img($artist['file']) }}" alt="" class="art-city-artist-card__img" loading="lazy" decoding="async">
                                </div>
                            </article>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        
        <section class="art-city-expect py-5 art-city-section--spacious-bottom">
            <div class="container">
                <h2 class="art-city-section__title text-center text-uppercase fw-bold mb-4">Што можеш да очекуваш</h2>
                <div class="row row-cols-2 row-cols-md-3 row-cols-lg-5 g-3">
                    @foreach (['slika 1.jpg', 'slika 2.png', 'Rectangle 4424.png', 'slika 3.png', 'slika 4.png'] as $shot)
                        <div class="col">
                            <div class="art-city-expect__item">
                                <div class="art-city-expect__tile">
                                    <img src="{{ $img($shot) }}" alt="" class="art-city-expect__img" loading="lazy" decoding="async">
                                </div>
                                @if ($loop->first)
                                    <img
                                        src="{{ $img('Group 1000004134.png') }}"
                                        alt=""
                                        class="art-city-expect__deco"
                                        width="90"
                                        height="90"
                                        loading="lazy"
                                        decoding="async"
                                    >
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        
        <div class="art-city-foot-cloud d-none d-md-block" aria-hidden="true">
            <img
                src="{{ $img('Group 1000004135.png') }}"
                alt=""
                class="art-city-foot-cloud__left"
                width="120"
                height="120"
                loading="lazy"
                decoding="async"
            >
        </div>
    </div>
@endsection
