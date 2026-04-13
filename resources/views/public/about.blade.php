@extends('layouts.public')

@section('title', 'Повеќе за нас — ' . config('app.name'))

@php
    $img = static fn (string $name): string => asset('images/' . rawurlencode($name));
@endphp

@section('content')
    <div class="about-page">
        <img src="{{ $img('Group 1000004131.png') }}" alt="" class="about-deco about-deco--blob-left" width="260" height="260" loading="lazy" decoding="async">
        <img src="{{ $img('Group.png') }}" alt="" class="about-deco about-deco--cloud-right" width="520" height="260" loading="lazy" decoding="async">

        <div class="about-inner container">
            <section class="about-section about-hero">
                <h1 class="about-section__title text-center text-uppercase fw-bold mb-4">Најнови новости</h1>
                <article class="about-news-card mx-auto">
                    <img src="{{ $img('Frame 20138.png') }}" alt="" class="about-news-card__img" width="1400" height="780" loading="lazy" decoding="async">
                </article>
            </section>

            <section class="about-section about-years">
                <h2 class="about-section__subtitle about-section__subtitle--center text-uppercase fw-bold mb-4">Погледни што се случуваше изминатите години</h2>

                <div class="about-story about-story--right">
                    <div class="about-story__media">
                        <img src="{{ $img('Screenshot 2026-04-13 162506.png') }}" alt="" class="about-story__img" loading="lazy" decoding="async">
                    </div>
                    <div class="about-story__body">
                        <div class="about-story__pill text-uppercase fw-bold">ЕВОЛУЦИЈА НА СОНОТ 3</div>
                        <h3 class="about-story__title text-uppercase fw-bold mt-3 mb-2">ЕВОЛУЦИЈА НА СОНОТ 3</h3>
                        <p class="about-story__text text-muted mb-3">
                            Еволуција на сонот е независна културна организација посветена на современата уметност и креативниот израз во јавниот простор.
                            Преку фестивали, работилници и соработка со уметници од земјата и светот, создаваме искуства што ги поврзуваат луѓето.
                        </p>
                        <a href="{{ route('blog.index') }}" class="btn btn-evo">Повеќе</a>
                    </div>
                </div>

                <div class="about-story about-story--left">
                    <div class="about-story__body">
                        <h3 class="about-story__title text-uppercase fw-bold mb-2">ЕВОЛУЦИЈА НА СОНОТ 2</h3>
                        <p class="about-story__text text-muted mb-3">
                            Преку уметност, урбани мурали и настани ја редефинираме секојдневната реалност. Придружи ни се на патот низ боја, звук и идеи.
                        </p>
                        <a href="{{ route('blog.index') }}" class="btn btn-evo">Повеќе</a>
                    </div>
                    <div class="about-story__media">
                        <img src="{{ $img('Screenshot 2025-12-21 at 10.12.17 1.png') }}" alt="" class="about-story__img" loading="lazy" decoding="async">
                    </div>
                </div>

                <div class="about-story about-story--blob">
                    <div class="about-story__media">
                        <img src="{{ $img('Screenshot 2025-12-17 at 20.15.08 1.png') }}" alt="" class="about-story__img" loading="lazy" decoding="async">
                    </div>

                    <div class="about-story__body">
                        <h3 class="about-story__title text-uppercase fw-bold mb-2">ЕВОЛУЦИЈА НА СОНОТ 1</h3>
                        <p class="about-story__text text-muted mb-3">
                            Фестивалот се случува во јавен простор, со работилници, музика и мурали што остануваат како траен печат на градот.
                        </p>
                        <a href="{{ route('blog.index') }}" class="btn btn-evo">Повеќе</a>
                    </div>
                </div>
            </section>

            <section class="about-section about-cta text-center">
                <h2 class="about-section__subtitle text-uppercase fw-bold mb-3">Сакаш да бидеш дел од нашиот колектив?</h2>
                <a href="{{ route('work-with-us.create') }}" class="btn btn-evo px-4">Пријави се</a>
            </section>
        </div>
    </div>
@endsection

