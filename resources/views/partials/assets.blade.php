@if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
    @vite(['resources/css/app.css', 'resources/js/app.js'])
@else
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous" defer></script>
    <style>
        :root {
            --festival-accent: #f4c430;
            --festival-accent-dark: #d9a91e;
            --festival-ink: #1c1c28;
            --festival-bg: #fafbfd;
            --festival-surface: #ffffff;
            --festival-muted: #5a5f6e;
            --evo-blue: #2f6ae2;
            --evo-blue-dark: #2556ba;
            --evo-sky-soft: #e8f3fe;
            --evo-radius: 1.65rem;
            --evo-gradient-primary: linear-gradient(to right, #1389d1, #2c39b9);
            --evo-gradient-soft: linear-gradient(to right, #67b0e2, #7c88d4);
            --evo-btn-radius: 11px;
        }
        body { font-family: 'Montserrat', 'Fira Sans', system-ui, sans-serif; }
        .public-shell { background-color: var(--festival-bg); color: var(--festival-ink); min-height: 100vh; overflow-x: clip; }
        .site-header, .nav-bottom-bar { background-color: var(--festival-surface); }
        .site-header { border-bottom: 1px solid rgba(28,28,40,.06); box-shadow: 0 1px 0 rgba(28,28,40,.03); }
        .site-header .navbar { --bs-navbar-padding-y: 0; }
        .site-header .navbar-brand { color: var(--festival-ink); padding-top: 0; padding-bottom: 0; }
        .site-header .navbar-toggler:focus { box-shadow: none; }
        .site-header, .site-header .navbar, .site-header .navbar > .container { overflow: visible; }
        .site-brand__mark-wrap { margin-block: clamp(-.65rem, -1.5vw, -.45rem); }
        .site-brand__mark {
            width: clamp(3.5rem, 6.5vw, 4.75rem); height: clamp(3.5rem, 6.5vw, 4.75rem);
            max-width: none; border-radius: 12px; object-fit: contain; display: block;
        }
        .site-brand__text { font-size: clamp(.8rem, 1.5vw, .95rem); letter-spacing: .02em; line-height: 1.15; max-width: 11rem; }
        .site-logo { color: var(--festival-ink); }
        .header-link, .footer-link { color: var(--festival-muted); }
        .header-link:hover, .footer-link:hover { color: var(--evo-blue); }
        .header-link.is-active { color: var(--festival-ink); font-weight: 600; }
        .site-heading { color: var(--festival-ink); letter-spacing: -.02em; }
        .letter-spacing-tight { letter-spacing: .08em; }
        .hero-placeholder {
            background: linear-gradient(145deg, rgba(47,106,226,.1), rgba(28,28,40,.04));
            border: 1px solid rgba(28,28,40,.06);
        }
        .explore-tile { background: var(--festival-surface); border-radius: .75rem; }
        .explore-tile:hover { box-shadow: 0 .5rem 1.25rem rgba(28,28,40,.1) !important; transform: translateY(-2px); }
        .site-footer {
            --footer-border: #c4c8cd; --footer-logo-size: 17vh; --footer-pad-top: 1.75rem; --footer-social-bg: #6b94ac; --footer-social-size: 3.125rem;
            background: #fff; border-top: 1px solid var(--footer-border); padding-top: var(--footer-pad-top); padding-bottom: 1.5rem;
            position: relative; overflow: visible;
        }
        .site-footer__deco-right {  position: absolute; right: 35px; bottom: 0px;  transform: translateY(-140%); pointer-events: none; z-index: 0; height: 10vh; }
        .site-footer__logo-link { margin-top: calc(-1 * (var(--footer-pad-top) + var(--footer-logo-size) / 2)); }
        .site-footer__logo-img { width: var(--footer-logo-size); height: var(--footer-logo-size); border-radius: 12px; object-fit: contain; display: block; }
        .site-footer__contact { color: var(--festival-ink); font-weight: 500; line-height: 1.45; }
        .site-footer__pipe { color: #5c616b; margin-right: .45rem; }
        .site-footer__contact-text { margin-right: .4rem; }
        .site-footer__email { color: inherit; font-weight: 500; overflow-wrap: anywhere; word-break: break-word; }
        .site-footer__email:hover { color: var(--evo-blue); }
        .site-footer__socials { gap: 15px; }
        @media (max-width: 767.98px) { .site-footer__logo-link { margin-top: 0; } .site-footer { padding-top: 1.25rem; } }
        .text-festival-accent { color: var(--festival-accent) !important; }
        .btn-festival, .btn-evo {
            --bs-btn-color: #fff;
            --bs-btn-bg: transparent;
            --bs-btn-border-color: transparent;
            --bs-btn-hover-color: #fff;
            --bs-btn-hover-bg: transparent;
            --bs-btn-hover-border-color: transparent;
            --bs-btn-active-color: #fff;
            --bs-btn-active-bg: transparent;
            --bs-btn-active-border-color: transparent;
            --bs-btn-focus-shadow-rgb: 44, 57, 185;
            background-image: var(--evo-gradient-primary);
            background-color: transparent;
            border: none;
            border-radius: var(--evo-btn-radius) !important;
            font-weight: 600;
            letter-spacing: .04em;
            text-transform: uppercase;
            box-shadow: 0 .15rem .5rem rgba(44, 57, 185, .25);
            transition: background-image .2s, box-shadow .2s, filter .2s;
        }
        .btn-festival:hover, .btn-evo:hover, .btn-festival:focus-visible, .btn-evo:focus-visible {
            background-image: var(--evo-gradient-soft);
            color: #fff;
            border-color: transparent;
            box-shadow: 0 .25rem .75rem rgba(103, 176, 226, .35);
            filter: brightness(1.02);
        }
        .btn-festival:active, .btn-evo:active {
            background-image: var(--evo-gradient-primary);
            color: #fff;
            filter: brightness(.96);
            box-shadow: 0 .1rem .35rem rgba(44, 57, 185, .3);
        }
        .site-footer .site-social {
            display: inline-flex; align-items: center; justify-content: center;
            width: var(--footer-social-size); height: var(--footer-social-size); border-radius: 50%;
            background: var(--footer-social-bg); color: #fff; border: none;
            transition: background .2s, color .2s, transform .2s, filter .2s;
        }
        .site-footer .site-social:hover { background: #5a8399; color: #fff; transform: translateY(-1px); filter: brightness(1.03); }
        .public-main { padding-bottom: 0; }
        @media (max-width: 767.98px) { .public-main { padding-bottom: max(5rem, calc(4.25rem + env(safe-area-inset-bottom, 0px))); } }
        .nav-bottom-bar { z-index: 1030; box-shadow: 0 -.25rem 1rem rgba(28,28,40,.08); border-top: 1px solid rgba(28,28,40,.06); padding-bottom: env(safe-area-inset-bottom, 0px); }
        .nav-bottom-bar .nav-link { color: var(--festival-muted); font-size: clamp(.6rem, 2.6vw, .72rem); padding: .4rem .15rem; line-height: 1.15; display: flex; flex-direction: column; align-items: center; justify-content: center; gap: .15rem; min-height: 3.25rem; max-width: 5.5rem; margin-inline: auto; text-align: center; hyphens: auto; }
        .nav-bottom-bar .nav-link.active { color: var(--evo-blue); font-weight: 600; }
        .figma-icon { display: inline-flex; align-items: center; justify-content: center; line-height: 0; color: inherit; }
        .figma-icon svg { width: 1.5rem; height: 1.5rem; display: block; }
        .nav-bottom-bar .figma-icon svg { width: 26px; height: 26px; margin-bottom: 2px; }
        .explore-tile__icon.figma-icon svg { width: 2rem; height: 2rem; }
        .header-link__icon.figma-icon svg { width: 1.125rem; height: 1.125rem; }
        .material-symbols-outlined {
            font-family: 'Material Symbols Outlined';
            font-size: 24px;
            line-height: 1;
            display: inline-block;
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
            -webkit-font-smoothing: antialiased;
        }
        .nav-bottom-bar .nav-link.active .material-symbols-outlined { font-variation-settings: 'FILL' 1, 'wght' 500, 'GRAD' 0, 'opsz' 24; }
        .nav-bottom-bar .material-symbols-outlined { font-size: 26px; display: block; margin: 0 auto 2px; }
        .home-landing { overflow-x: visible; }
        .home-intro { position: relative; isolation: isolate; overflow-x: clip; overflow-y: visible; }
        .home-hero { padding-top: .5rem; padding-bottom: .5rem; }
        .home-hero__kicker, .home-hero__title, .home-hero__lead { position: relative; z-index: 1; }
        .home-landing h1.home-hero__title { color: var(--festival-ink); letter-spacing: -.03em; font-size: clamp(1.45rem, 4.2vw + .35rem, 2.75rem); line-height: 1.12; }
        .home-hero__lead { max-width: 34rem; font-size: clamp(0.95rem, 2.2vw + .4rem, 1.25rem); }
        .home-hero__frame {
            overflow: hidden;
            box-shadow: 0 1.25rem 3rem rgba(47,106,226,.12); max-width: min(100%, 560px); margin-left: auto; margin-right: auto;
        }
        @media (min-width: 768px) { .home-hero__frame { max-width: min(100%, 600px); } }
        @media (min-width: 992px) { .home-hero__frame { max-width: min(100%, 640px); } }
        @media (min-width: 1200px) { .home-hero__frame { max-width: min(100%, 700px); } }
        .home-hero__photo { display: block; }
        .home-section__title { letter-spacing: .06em; padding-top: clamp(.35rem, 1.2vw, .9rem); padding-bottom: clamp(.35rem, 1.2vw, .9rem); }
        .home-section__prose { max-width: 48rem; line-height: 1.75; }
        @media (min-width: 992px) { .py-lg-6 { padding-top: 4rem !important; padding-bottom: 4rem !important; } }
        @media (min-width: 768px) and (max-width: 991.98px) { .home-about__col-text { padding-left: clamp(.75rem, 7vw, 4.5rem); } }
        @media (min-width: 992px) { .home-about__col-text { padding-left: clamp(1.5rem, 12vw, 14rem); } }
        .home-about__figure { max-width: min(100%, 640px); width: 100%; }
        @media (max-width: 767.98px) { .home-about__figure { max-width: min(92vw, 22rem); margin-left: auto; margin-right: auto; } }
        .home-about__img { display: block; width: 100%; height: auto; object-fit: contain; object-position: left top; }
        .home-about__inner { max-width: 42rem; }
        @media (min-width: 768px) { .home-about__inner { max-width: none; } }
        @media (min-width: 992px) { .home-about__inner { max-width: 38rem; } }
        .home-about__prose { line-height: 1.75; color: var(--festival-ink); }
        .home-about { overflow-x: clip; overflow-y: visible; }
        @media (min-width: 992px) { .home-about { overflow-x: visible; } }
        @media (min-width: 768px) and (max-width: 991.98px) {
            .home-about__col-visual { overflow-x: clip; }
            .home-about__figure {
                max-width: 100%;
                transform: translateY(clamp(0rem, 1.5vw, 1rem)) scale(1.14);
                transform-origin: left top;
                margin-bottom: clamp(-2.75rem, -9vw, -5rem);
                position: relative;
                z-index: 1;
            }
        }
        @media (min-width: 992px) {
            .home-about__figure {
                max-width: min(125%, 780px);
                transform: translateY(clamp(0rem, 2vw, 1.25rem)) scale(1.3);
                transform-origin: left top;
                margin-bottom: clamp(-4.25rem, -12.5vw, -7.25rem);
                position: relative;
                z-index: 1;
            }
        }
        .home-lower {
            position: relative;
            z-index: 2;
            
            
            padding-top: clamp(1rem, 2.5vw, 2rem);
            
            
            overflow-x: clip;
        }
        .home-video-fullbleed { width: 100vw; max-width: 100vw; margin-left: calc(50% - 50vw); margin-right: calc(50% - 50vw); position: relative; overflow: visible; }
        .home-video-fullbleed .home-video-card { position: relative; z-index: 2; }
        .home-video-deco {
            position: absolute; right: clamp(-.25rem, 1vw, .75rem); bottom: 0;
            width: clamp(7.5rem, 28vw, 17.5rem); max-width: min(46vw, 280px); height: auto;
            z-index: 1; pointer-events: none; transform: translateY(50%); transform-origin: center center;
        }
        .home-section--video { padding-top: 0; padding-bottom: clamp(.25rem, 1.5vw, .75rem); }
        .home-section--past {
            --past-surface-top: clamp(2rem, 6vw, 3.75rem);
            position: relative; padding-top: var(--past-surface-top); padding-bottom: 2.5rem; background: transparent;
        }
        .home-section--past::before {
            content: ''; position: absolute; left: 0; right: 0; top: var(--past-surface-top); bottom: 0;
            background: var(--festival-surface); z-index: 0;
        }
        .home-section--past .home-section__title { margin-top: clamp(1rem, 3.5vw, 2.25rem) !important; margin-bottom: clamp(1rem, 3.5vw, 2.25rem) !important; }
        .home-section--past > * { position: relative; z-index: 1; }
        .home-section--insta { padding-top: 2.5rem; padding-bottom: 3rem; overflow-x: clip; }
        .home-section--insta .home-section__title { margin-top: clamp(1rem, 3.5vw, 2.25rem) !important; margin-bottom: clamp(1rem, 3.5vw, 2.25rem) !important; }
        .home-insta__deco-left { position: absolute; left: 45%; top: 0; width: clamp(14rem, 40vw, 35rem); height: auto; transform: translateX(-49vw) translateY(-30%); opacity: .55; pointer-events: none; z-index: 0; }
        .home-insta__head, .home-section--insta .row { position: relative; z-index: 1; }
        .home-insta__deco-under { position: absolute; left: 100%; bottom: clamp(-.75rem, -1.5vw, -.25rem); width: clamp(20rem, 60vw, 50rem); height: 240vh; transform: translateX(-85%); opacity: .20; pointer-events: none; z-index: 0; }
        .home-landing .home-hero__frame, .home-landing .home-hero__photo, .home-landing .home-video-card, .home-landing .home-video-card__thumb,
        .home-landing .home-event-card, .home-landing .home-event-card__media, .home-landing .home-event-card__img,
        .home-landing .home-insta__tile, .home-landing .home-insta__tile img { border-radius: 0 !important; }
        .home-video-card { box-shadow: 0 .75rem 2rem rgba(28,28,40,.08); }
        .home-video-fullbleed .home-video-card__thumb { max-height: min(52vw, 420px); }
        .home-video-card__thumb { display: block; object-fit: cover; width: 100%; height: auto; min-height: 180px; max-height: min(58vw, 360px); }
        @media (max-width: 575.98px) { .home-video-fullbleed .home-video-card__thumb { max-height: min(68vw, 300px); } }
        @media (min-width: 576px) and (max-width: 767.98px) {
            .home-video-card__thumb { min-height: 200px; max-height: min(50vw, 380px); }
            .home-video-fullbleed .home-video-card__thumb { max-height: min(48vw, 440px); }
        }
        @media (min-width: 768px) { .home-video-card__thumb { min-height: 240px; max-height: 440px; } .home-video-fullbleed .home-video-card__thumb { max-height: min(42vw, 560px); } }
        .home-video-card__overlay {
            position: absolute; inset: 0;
            background: linear-gradient(180deg, rgba(20,30,50,.15) 0%, rgba(20,30,50,.55) 100%);
            transition: background .2s;
        }
        .home-video-card:hover .home-video-card__overlay {
            background: linear-gradient(180deg, rgba(20,30,50,.25) 0%, rgba(20,30,50,.65) 100%);
        }
        .home-video-card__centerpiece { position: relative; width: 7rem; height: 7rem; flex-shrink: 0; }
        @media (min-width: 576px) { .home-video-card__centerpiece { width: 8rem; height: 8rem; } }
        .home-video-card__logo {
            position: absolute; left: 50%; top: 50%; transform: translate(-50%, -50%);
            width: min(48vw, 240px); height: auto; max-width: none; opacity: .2; pointer-events: none;
        }
        .home-video-card__play {
            position: absolute; left: 50%; top: 50%; transform: translate(-50%, -50%);
            width: 5.25rem; height: 5.25rem; border-radius: 50%; border: 5px solid rgba(22,33,62,.95);
            background: transparent; box-shadow: 0 .35rem 1.25rem rgba(0,0,0,.25); z-index: 1;
        }
        @media (min-width: 576px) {
            .home-video-card__play { width: 5.75rem; height: 5.75rem; border-width: 6px; }
        }
        .home-video-card__play::after {
            content: ''; position: absolute; left: 50%; top: 50%; transform: translate(-38%, -50%);
            border-style: solid; border-width: .65rem 0 .65rem 1.05rem;
            border-color: transparent transparent transparent #16213e;
        }
        .home-event-card { box-shadow: 0 .5rem 1.5rem rgba(28,28,40,.08); background: var(--festival-surface); }
        .home-event-card__media { position: relative; width: 100%; overflow: hidden; }
        .home-event-card__media--wide { aspect-ratio: 21 / 9; }
        .home-event-card__media--tall { aspect-ratio: 4 / 3; }
        .home-event-card__img { width: 100%; height: 100%; object-fit: cover; display: block; }
        .home-event-card__bar {
            position: absolute; left: 0; right: 0; bottom: 0; padding: .85rem 1.1rem;
            background: rgba(232,243,254,.92); backdrop-filter: blur(6px); border-top: 1px solid rgba(47,106,226,.1);
        }
        @media (min-width: 768px) {
            .home-event-card__bar { display: flex; flex-direction: row; align-items: center; justify-content: space-between; gap: 1rem; }
            .home-event-card__bar-title { margin-bottom: 0 !important; }
        }
        .home-insta { position: relative; }
        .home-insta__heading { max-width: 22rem; }
        @media (min-width: 576px) { .home-insta__heading { max-width: none; } .home-insta__head { justify-content: center !important; } }
        .home-insta__tile { overflow: hidden; box-shadow: 0 .35rem 1rem rgba(28,28,40,.07); }
        .home-insta__tile img { display: block; aspect-ratio: 3 / 4; object-fit: cover; width: 100%; height: 100%; }
        @media (min-width: 992px) { .home-hero { padding-top: 1.5rem; padding-bottom: 1.5rem; } }
        .art-city, .about-page, .apply-page-bleed {
            width: 100vw; max-width: 100vw; margin-left: calc(50% - 50vw); margin-right: calc(50% - 50vw);
            position: relative; min-height: min(85vh, 56rem);
        }
        .art-city { overflow-x: clip; padding-bottom: clamp(2rem, 5vw, 3.5rem); }
        .about-page, .apply-page-bleed { overflow: hidden; }
        .art-city-section__title { font-size: clamp(1.15rem, 2.5vw, 1.45rem); letter-spacing: .06em; color: var(--festival-ink); }
        .art-city-hero {
            
            
            
        }
        .art-city-hero__bg { position: absolute; inset: 0; z-index: 0;  }
        .art-city-hero__container { position: relative; z-index: 1; padding-top: clamp(.75rem, 2vw, 1.25rem); padding-bottom: clamp(.75rem, 2vw, 1.25rem); }
        .art-city-hero__frame {  overflow: hidden; box-shadow: 0 .75rem 2rem rgba(28,28,40,.12); }
        .art-city-hero__img { display: block; width: 100%; height: clamp(220px, 55vh, 70vh); object-fit: cover; mix-blend-mode: multiply; opacity: .92; }
        @media (min-width: 768px) { .art-city-hero__img { height: clamp(280px, 62vh, 70vh); } }
        .art-city-vision__cloud { position: absolute; pointer-events: none; opacity: .35; z-index: 0; }
        .art-city-vision__cloud--r { right: clamp(-1.5rem, -3vw, 0); top: 45%; transform: translateY(-50%); width: clamp(9rem, 24vw, 15rem); height: auto; }
        .art-city-program__card {
            position: relative;
            width: min(980px, 100%);
            padding: clamp(2rem, 6vw, 3rem) clamp(1.25rem, 4vw, 2.75rem);
        }
        .art-city-program__bg { position: absolute; inset: 0; width: 100%; height: 100%; object-fit: fill; z-index: 0; pointer-events: none; }
        .art-city-program__title { position: relative; z-index: 1; margin-bottom: clamp(1rem, 2vw, 1.5rem) !important; }
        .art-city-program__grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: clamp(1.25rem, 4vw, 2.25rem);
            align-items: start;
            text-align: center;
            position: relative; z-index: 1;
        }
        .art-city-program__day { font-weight: 800; text-transform: uppercase; letter-spacing: .06em; color: #273266; font-size: clamp(.85rem, 1.4vw, 1rem); }
        .art-city-program__text { color: rgba(28,28,40,.65); font-size: clamp(.72rem, 1.2vw, .85rem); line-height: 1.35; max-width: 18rem; margin-inline: auto; }
        .art-city-program__time { font-weight: 700; color: #2f6ae2; font-size: clamp(.75rem, 1.2vw, .9rem); }
        @media (max-width: 575.98px) { .art-city-program__grid { grid-template-columns: 1fr; gap: 1.25rem; } }
        .art-city-map__frame {  overflow: hidden; box-shadow: 0 .75rem 2rem rgba(28,28,40,.12);  }
        .art-city-map__deco { position: absolute; right: clamp(.25rem, 3vw, .25rem); bottom: clamp(-9.5rem, -6vw, 6.5rem); width: clamp(6rem, 20vw, 20rem); margin-bottom: -10vh; height: auto; z-index: 0; pointer-events: none; }
        .art-city-map__img { display: block; aspect-ratio: 16 / 10; object-fit: cover; width: 100%; }
        .art-city-map__badge {
            position: absolute; right: clamp(.65rem, 2vw, 1.25rem); top: clamp(.65rem, 2vw, 1.25rem); z-index: 2;
            font-size: clamp(.65rem, 1.5vw, .85rem); letter-spacing: .05em; text-transform: uppercase;
            background: rgba(255,255,255,.92); padding: .45rem .75rem; border-radius: .5rem;
        }
        .art-city-map__pin {
            position: absolute; width: .85rem; height: .85rem; margin: -.425rem 0 0 -.425rem; border-radius: 50%;
            background: #e63946; border: 2px solid #fff; box-shadow: 0 .15rem .4rem rgba(0,0,0,.25); z-index: 2;
        }
        .art-city-artist-card { border-radius: 1.25rem; overflow: hidden; box-shadow: 0 .45rem 1.25rem rgba(28,28,40,.1); background: var(--festival-surface); }
        .art-city-artist-card__media { aspect-ratio: 3 / 4; overflow: hidden; }
        .art-city-artist-card__img { width: 100%; height: 100%; object-fit: cover; display: block; }
        .art-city-artist-card__name {
            text-align: center; padding: .85rem .75rem; font-size: .8rem; font-weight: 700; letter-spacing: .04em; text-transform: uppercase;
            background: rgba(248,250,252,.98);
        }
        .art-city-expect__item { position: relative; }
        .art-city-expect__tile { border-radius: 1rem; overflow: hidden; box-shadow: 0 .4rem 1rem rgba(28,28,40,.08); height: 100%; }
        .art-city-expect__img { display: block; width: 100%; aspect-ratio: 3 / 5; object-fit: cover; }
        .art-city-expect__deco { position: absolute; left: 0; bottom: 0; width: clamp(4.25rem, 14vw, 7.25rem); height: auto; transform: translateY(100%); pointer-events: none; }
        .art-city-foot-cloud { position: relative; pointer-events: none; }
        .art-city-foot-cloud__left { margin-left: 5vw; position: absolute; left: clamp(5.75rem, 25.5vw, 12.5rem); bottom: 0; width: clamp(4.75rem, 10vw, 9.25rem); height: auto; transform: translateY(103%); opacity: .95; pointer-events: none; }
        .about-page { padding-top: .75rem; padding-bottom: 2rem; }
        .about-inner { position: relative; z-index: 1; }
        .about-deco { position: absolute; pointer-events: none; z-index: 0; }
        .about-deco--swirl-left { left: clamp(-10rem, -18vw, -6rem); top: 10rem; width: clamp(14rem, 34vw, 24rem); height: auto; opacity: .75; }
        .about-deco--blob-left { left: clamp(-1rem, 2vw, -.5rem); bottom: 20vh; width: clamp(13rem, 25vw, 25rem); height: auto; opacity: .55; margin-bottom: -22vh; }
        .about-deco--cloud-right { right: 0; bottom: 14vh; width: clamp(22rem, 52vw, 46rem); height: auto; opacity: .42; }
        .about-section { position: relative; z-index: 1; padding-top: clamp(1rem, 2.5vw, 2rem); padding-bottom: clamp(1rem, 2.5vw, 2rem); }
        .about-section__title { font-size: clamp(1.05rem, 2.2vw, 1.35rem); letter-spacing: .08em; }
        .about-section__subtitle { font-size: clamp(.95rem, 1.9vw, 1.15rem); letter-spacing: .08em; }
        .about-section__subtitle--center { text-align: center; margin-top: clamp(1.25rem, 5vw, 4.5rem); margin-bottom: clamp(1.75rem, 5vw, 4.25rem) !important; }
        .about-news-card {  border-radius: .5rem; overflow: hidden; box-shadow: 0 .75rem 2rem rgba(28,28,40,.12); background: var(--festival-surface); }
        .about-news-card__img { display: block; width: 100%; height: auto; aspect-ratio: 16 / 9; object-fit: cover; border-radius: inherit; }
        .about-news-card__bar { display: flex; align-items: center; justify-content: space-between; gap: 1rem; padding: .85rem 1rem; background: rgba(255,255,255,.96); border-top: 1px solid rgba(28,28,40,.08); }
        .about-news-card__kicker { font-weight: 800; letter-spacing: .04em; text-transform: uppercase; margin: 0; font-size: .78rem; }
        .about-years { padding-top: .5rem; }
        .about-story { display: grid; grid-template-columns: .9fr 1.1fr; gap: clamp(1rem, 3vw, 2rem); align-items: center; margin-top: clamp(1.25rem, 3vw, 2.25rem); }
        .about-story--left { grid-template-columns: 1.1fr .9fr; }
        .about-story__media { border-radius: 1.1rem; overflow: hidden; box-shadow: 0 .6rem 1.75rem rgba(28,28,40,.1); }
        .about-story__img { width: 100%; height: auto; display: block; aspect-ratio: 4 / 3; object-fit: cover; }
        .about-story__pill { display: inline-flex; align-items: center; padding: .35rem .65rem; background: rgba(232,243,254,.95); border: 1px solid rgba(47,106,226,.12); border-radius: 999px; font-size: .72rem; letter-spacing: .06em; }
        .about-story__title { font-size: 1rem; letter-spacing: .05em; }
        .about-story__text { line-height: 1.6; }
        .about-story--blob { grid-template-columns: .9fr 1.1fr; }
        .about-blob { position: relative; padding: 2.25rem 1.75rem 2rem; background: var(--evo-yellow); border-radius: 2.25rem; box-shadow: 0 .6rem 1.75rem rgba(28,28,40,.1); min-height: 16rem; overflow: hidden; }
        .about-blob__pin { position: absolute; left: .9rem; top: .9rem; width: clamp(3.25rem, 8vw, 4.5rem); height: auto; opacity: .95; }
        .about-blob__title { text-align: center; font-weight: 900; letter-spacing: .08em; }
        .about-blob__grid { display: grid; gap: .6rem; margin-top: .75rem; }
        .about-blob__row { display: flex; align-items: baseline; justify-content: space-between; gap: 1rem; padding: .35rem .25rem; border-bottom: 1px solid rgba(28,28,40,.08); }
        .about-blob__label { font-weight: 800; text-transform: uppercase; letter-spacing: .06em; color: rgba(28,28,40,.85); }
        .about-blob__time { font-weight: 800; color: var(--evo-blue); }
        @media (max-width: 991.98px) { .about-story, .about-story--left, .about-story--blob { grid-template-columns: 1fr; } }
        
        .apply-page-slash { display: block; width: 4.5rem; height: 2px; background: var(--festival-ink); transform: rotate(-42deg); transform-origin: left center; margin-bottom: 1.25rem; margin-left: 0.15rem; }
        .apply-page-deco--circles { position: absolute; right: -4rem; bottom: -5rem; width: 18rem; height: 18rem; pointer-events: none; z-index: 0; background: radial-gradient(circle at 35% 40%, rgba(180, 200, 215, 0.45) 0%, rgba(180, 200, 215, 0) 55%), radial-gradient(circle at 62% 58%, rgba(212, 233, 252, 0.65) 0%, rgba(212, 233, 252, 0) 50%), radial-gradient(circle at 48% 72%, rgba(200, 210, 220, 0.35) 0%, rgba(200, 210, 220, 0) 45%); border-radius: 50%; filter: blur(0.5px); }
        .apply-page-heading { font-size: clamp(1.35rem, 3.5vw, 1.85rem); letter-spacing: 0.04em; line-height: 1.25; color: var(--festival-ink); }
        .apply-page-aside { padding-top: 0.25rem; }
        .apply-page-contact__row { display: flex; align-items: flex-start; gap: 0.65rem; margin-bottom: 1rem; font-size: 0.9rem; color: var(--festival-ink); }
        .apply-page-contact__row:last-child { margin-bottom: 0; }
        .apply-page-contact__icon { font-size: 1.15rem; color: var(--festival-muted); flex-shrink: 0; margin-top: 0.05rem; }
        .apply-page-contact__link { color: inherit; text-decoration: none; word-break: break-word; }
        .apply-page-contact__link:hover { color: var(--evo-blue); }
        .apply-form__grid { --bs-gutter-x: 1.25rem; --bs-gutter-y: 1.35rem; }
        @media (min-width: 768px) { .apply-form__grid { --bs-gutter-y: 1.75rem; } }
        .apply-form .apply-field__label { display: block; font-size: 0.82rem; font-weight: 700; color: var(--festival-ink); margin-bottom: 0.35rem; letter-spacing: 0.01em; }
        .apply-form .apply-field__label--question { font-size: 0.88rem; line-height: 1.4; margin-bottom: 0.6rem; max-width: 38rem; }
        .apply-form .apply-field__label--file { margin-bottom: 0.65rem; }
        .apply-form .apply-field--textarea-block .apply-field__label { margin-bottom: 0.55rem; }
        .apply-form input.apply-field__control, .apply-form textarea.apply-field__control { display: block; width: 100%; max-width: 100%; border: 0 !important; border-top: 0 !important; border-left: 0 !important; border-right: 0 !important; border-bottom: 1px solid #757575 !important; border-radius: 0 !important; background: transparent !important; background-color: transparent !important; padding: 0.35rem 0.1rem 0.45rem; font-size: 0.95rem; color: var(--festival-ink); line-height: 1.4; -webkit-appearance: none; appearance: none; box-shadow: none !important; transition: border-color 0.15s ease; }
        .apply-form input.apply-field__control::placeholder, .apply-form textarea.apply-field__control::placeholder { color: rgba(28, 28, 40, 0.38); opacity: 1; }
        .apply-form input.apply-field__control:-webkit-autofill, .apply-form textarea.apply-field__control:-webkit-autofill, .apply-form input.apply-field__control:-webkit-autofill:hover, .apply-form textarea.apply-field__control:-webkit-autofill:hover, .apply-form input.apply-field__control:-webkit-autofill:focus, .apply-form textarea.apply-field__control:-webkit-autofill:focus { -webkit-text-fill-color: var(--festival-ink) !important; caret-color: var(--festival-ink); box-shadow: 0 0 0 1000px var(--apply-bg, #f5f4f0) inset !important; border-bottom-color: #757575 !important; }
        .apply-form input.apply-field__control:focus, .apply-form textarea.apply-field__control:focus { outline: none !important; border-bottom-color: var(--evo-blue) !important; box-shadow: none !important; }
        .apply-form input.apply-field__control:focus-visible, .apply-form textarea.apply-field__control:focus-visible { outline: none !important; box-shadow: none !important; }
        .apply-form input.apply-field__control.is-invalid, .apply-form textarea.apply-field__control.is-invalid { border-bottom-color: #dc3545 !important; }
        .apply-form .apply-field__control--textarea { resize: vertical; min-height: 6.5rem; line-height: 1.55; margin-top: 0.15rem; padding-top: 0.65rem; padding-bottom: 0.65rem; }
        .apply-form .apply-file-input { display: block; width: 100%; max-width: 100%; border-radius: 0.65rem; border: 1px solid rgba(28, 28, 40, 0.12); background: rgba(255, 255, 255, 0.65); padding: 0.45rem 0.65rem; font-size: 0.88rem; color: var(--festival-ink); -webkit-appearance: none; appearance: none; box-shadow: none !important; }
        .apply-form .apply-file-input:focus { outline: none; border-color: rgba(47, 106, 226, 0.45); }
        .apply-form .apply-file-input.is-invalid { border-color: #dc3545; }
        .apply-form .apply-file-input::file-selector-button { margin-right: 0.75rem; padding: 0.4rem 0.95rem; border: none; border-radius: 0.5rem; background: #c8ced6; color: #fff; font-size: 0.82rem; font-weight: 600; cursor: pointer; }
        .apply-form .apply-file-input::file-selector-button:hover { filter: brightness(0.95); }
        @media (max-width: 991.98px) { .art-city, .about-page, .apply-page-bleed { min-height: 0; } .apply-page-slash { margin-bottom: 0.75rem; } }
        @media (max-width: 575.98px) { .home-landing .display-4.home-hero__title { font-size: clamp(1.5rem, 7.5vw + .35rem, 2.35rem); line-height: 1.08; } .apply-page-contact__link, .apply-page-contact__text { overflow-wrap: anywhere; word-break: break-word; } }
        @media (min-width: 768px) and (max-width: 991.98px) { .site-header #siteNav > .d-flex.flex-md-row { flex-wrap: wrap; row-gap: .65rem; justify-content: flex-end; } .site-header #siteNav nav.flex-md-row { flex-wrap: wrap; row-gap: .35rem; column-gap: .85rem !important; font-size: .8125rem; } .site-header #siteNav .btn-evo { font-size: .72rem; padding-inline: .9rem !important; } }
    </style>
@endif
