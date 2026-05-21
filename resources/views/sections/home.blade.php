@extends('layouts.app')

@section('section')
<div data-barba="container" data-barba-namespace="home" class="pt-24 lg:pt-32">

    {{-- ───────────── HERO ─────────────
         data-hero-mode is read by resources/js/animations/hero.js to pick
         which animation path to run (grid floats vs slider crossfade).
         Toggle modes with ?hero=grid or ?hero=slider, or set the persistent
         default in config/site.php hero_showcase.mode. --}}
    <section class="container-x relative lg:min-h-[92vh] flex flex-col justify-start lg:justify-center pb-12 lg:pb-0 hero-shell"
             data-hero
             data-hero-mode="{{ $heroMode }}">

        {{-- Desktop / tablet showcase (one of two treatments) --}}
        @if($heroShowcase->isNotEmpty())
            @if($heroMode === 'slider')
                @include('partials.hero.slider')
            @else
                @include('partials.hero.grid')
            @endif
        @endif

        {{-- Text content stays the focal point. Constrained width on
             desktop so it never collides with the showcase on the right.
             The hero-text-col wrapper carries a soft paper-tinted halo
             behind the headline (see .hero-text-col::before) so the bold
             type maintains contrast over the smoke/aurora wash without
             a visible overlay edge. --}}
        <div class="hero-text-col relative z-10 max-w-full md:max-w-[58%] lg:max-w-[52%]">
            <p class="hero-eyebrow flex items-center gap-3" data-hero-eyebrow data-anim-scramble>
                <span class="hero-eyebrow__line" aria-hidden="true"></span>
                <span class="hero-eyebrow__dot" aria-hidden="true"></span>
                <span class="hero-eyebrow__label">{{ __('site.hero.eyebrow') }}</span>
            </p>

            <h1 class="display hero-headline mt-6 split-reveal" data-splitting data-hero-headline>
                {{ __('site.hero.headline') }}
            </h1>

            <p class="hero-sub mt-6 max-w-xl text-lg lg:text-xl leading-relaxed" data-hero-sub data-anim-words>
                {{ __('site.hero.sub') }}
            </p>

            <div class="mt-8 lg:mt-9 flex flex-wrap items-center gap-3 lg:gap-4">
                {{-- Primary CTA: ink-filled pill, magnetic + shine on hover. --}}
                <a href="{{ route('contact') }}"
                   data-nav-link data-route="contact"
                   class="btn-hero btn-hero--primary magnetic">
                    <span class="btn-hero__label">{{ __('site.hero.cta_primary') }}</span>
                    <span class="btn-hero__arrow rtl:rotate-180" aria-hidden="true">
                        <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M5 12h14M13 5l7 7-7 7"/>
                        </svg>
                    </span>
                </a>

                {{-- Secondary CTA: ghost / outlined pill, fills on hover. --}}
                <a href="{{ route('portfolio') }}"
                   data-nav-link data-route="portfolio"
                   class="btn-hero btn-hero--ghost magnetic-soft">
                    <span class="btn-hero__label">{{ __('site.hero.cta_secondary') }}</span>
                    <span class="btn-hero__arrow rtl:rotate-180" aria-hidden="true">
                        <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M5 12h14M13 5l7 7-7 7"/>
                        </svg>
                    </span>
                </a>
            </div>
        </div>

        {{-- Mobile-only horizontal showcase strip (shared by both modes). --}}
        @if($heroShowcase->isNotEmpty())
            @include('partials.hero.mobile-strip')
        @endif

        {{-- Parallax background pattern (very subtle dot grid) --}}
        <div class="pointer-events-none absolute inset-0 -z-10 opacity-[0.05]" data-hero-parallax>
            <div class="absolute inset-0" style="background-image: radial-gradient(currentColor 1px, transparent 1px); background-size: 28px 28px;"></div>
        </div>

        {{-- Grain + radial glow — finest film texture + a soft warmth pool
             behind the headline. Both pure CSS, no JS, no extra requests. --}}
        <div class="hero-grain pointer-events-none absolute inset-0 -z-[8]" aria-hidden="true"></div>
        <div class="hero-glow pointer-events-none absolute inset-0 -z-[9]" aria-hidden="true"></div>

        {{-- Ambient FX layer — drifting dust, breathing aurora, smoke wisps
             from the text side toward the imagery. Populated by
             lib/hero-fx.js; sits BEHIND the headline but ABOVE the dot grid. --}}
        <div class="hero-fx pointer-events-none absolute inset-0 -z-[5] overflow-hidden" data-hero-fx aria-hidden="true">
            <div class="hero-fx__aurora absolute inset-0"></div>
            {{-- Dense static fog anchored behind the text side. --}}
            <div class="hero-fx__fog-source absolute inset-0"></div>
            <div class="hero-fx__smoke absolute inset-0" data-hero-fx-smoke></div>
            <div class="hero-fx__dust absolute inset-0" data-hero-fx-dust></div>
        </div>
    </section>

    {{-- ───────────── MARQUEE ───────────── --}}
    <section class="border-y hairline py-6 overflow-hidden" aria-hidden="true">
        <div class="marquee" data-marquee>
            <div class="marquee__track font-display font-extrabold uppercase tracking-tight text-[clamp(2rem,6vw,4.5rem)] whitespace-nowrap">
                @for($i = 0; $i < 4; $i++)
                    <span class="opacity-60">{{ __('site.hero.marquee') }}</span>
                @endfor
            </div>
        </div>
    </section>

    {{-- ───────────── FEATURED WORK PREVIEW ───────────── --}}
    <section class="section container-x">
        <div class="flex items-end justify-between mb-12">
            <div>
                <p class="eyebrow" data-anim-scramble>{{ __('site.portfolio.eyebrow') }}</p>
                <h2 class="display text-5xl lg:text-7xl mt-3">{{ __('site.portfolio.title') }}</h2>
            </div>
            <a href="{{ route('portfolio') }}" data-nav-link data-route="portfolio"
               class="hidden md:inline-flex items-center gap-2 text-sm uppercase tracking-wider hover:opacity-60 transition">
                {{ __('site.portfolio.cta') }} <span aria-hidden="true" class="rtl:rotate-180">→</span>
            </a>
        </div>

        <div class="grid sm:grid-cols-2 gap-8 lg:gap-12">
            @foreach($featuredWork as $work)
                <a href="{{ $work->link ?? route('portfolio') }}"
                   class="group block"
                   @if(! $work->link) data-nav-link data-route="portfolio" @else data-no-barba target="_blank" rel="noopener" @endif>
                    <div class="relative overflow-hidden aspect-[4/3] bg-[var(--color-soft)]"
                         data-sparkles data-sparkles-intensity="low">
                        <img src="{{ $work->coverUrl() }}"
                             alt="{{ $work->getTranslation('title', app()->getLocale()) }}"
                             loading="lazy" decoding="async"
                             data-img-fallback data-parallax data-parallax-speed="0.15"
                             class="img-mono w-full h-full object-cover transition-transform duration-700 ease-out group-hover:scale-[1.05]"
                             data-anim-image>

                        {{-- Hover overlay: dark veil + "VIEW" label slides up --}}
                        <div class="pointer-events-none absolute inset-0 bg-[var(--color-ink)]/0 group-hover:bg-[var(--color-ink)]/15 transition-colors duration-500"></div>
                        <div class="pointer-events-none absolute inset-x-0 bottom-0 p-5 lg:p-6 translate-y-full group-hover:translate-y-0 transition-transform duration-500 ease-out">
                            <span class="inline-flex items-center gap-2 text-xs uppercase tracking-[0.2em] font-semibold bg-[var(--color-paper)] text-[var(--color-ink)] px-3 py-2">
                                {{ __('site.portfolio.cta') }} <span aria-hidden="true" class="rtl:rotate-180">→</span>
                            </span>
                        </div>
                    </div>
                    <div class="mt-5 flex items-start justify-between gap-4">
                        <h3 class="text-xl lg:text-2xl font-semibold leading-snug transition-transform duration-500 group-hover:translate-x-2 rtl:group-hover:-translate-x-2">
                            {{ $work->getTranslation('title', app()->getLocale()) }}
                        </h3>
                        <span class="eyebrow shrink-0 mt-1">{{ ucfirst($work->category) }}</span>
                    </div>
                </a>
            @endforeach
        </div>
    </section>

    {{-- ───────────── CLIENT LOGO STRIP ─────────────
         The /clients page shows client portraits (people), so this
         home-page "trusted by" strip is sourced directly from the brand
         logo files in storage/app/public/clients/logo_*.png — independent
         of the Client model's `logo` column. All 12 logos rendered on a
         tighter grid with bigger sizing so they feel like proper marks,
         not lost dots. --}}
    @php
        $logoFiles = [
            ['file' => 'clients/logo_finance_01.png',    'name' => 'Aurora Capital'],
            ['file' => 'clients/logo_fashion_01.png',    'name' => 'MIRA Cosmetics'],
            ['file' => 'clients/logo_realestate_01.png', 'name' => 'ARQ Studio'],
            ['file' => 'clients/logo_ecommerce_01.png',  'name' => 'NOOR Parfums'],
            ['file' => 'clients/logo_food_01.png',       'name' => 'Plinth Co.'],
            ['file' => 'clients/logo_hotel_01.png',      'name' => 'Halcyon Hotels'],
            ['file' => 'clients/logo_tech_01.png',       'name' => 'Monolith Industrial'],
            ['file' => 'clients/logo_media_01.png',      'name' => 'Okean Foundation'],
            ['file' => 'clients/logo_education_01.png',  'name' => 'Vellum Books'],
            ['file' => 'clients/logo_health_01.png',     'name' => 'Helix Pharma'],
            ['file' => 'clients/logo_agency_01.png',     'name' => 'Cardinal Coffee'],
            ['file' => 'clients/logo_logistics_01.png',  'name' => 'Tessera Tile'],
        ];
        $logoLookup = $clientLogos->keyBy('name');
    @endphp
    <section class="border-t hairline py-10 lg:py-14">
        <div class="container-x">
            <div class="flex items-end justify-between mb-8">
                <p class="eyebrow" data-anim-scramble>{{ __('site.clients.eyebrow') }}</p>
                {{-- "View all" CTA — was duplicating the eyebrow text. Now
                     reads as a clear secondary action that links to the
                     full /clients page. --}}
                <a href="{{ route('clients') }}" data-nav-link data-route="clients"
                   class="hidden md:inline-flex items-center gap-2 text-sm uppercase tracking-wider hover:opacity-60 transition">
                    {{ __('site.clients.view_all') }} <span aria-hidden="true" class="rtl:rotate-180">→</span>
                </a>
            </div>
            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-x-4 gap-y-6 lg:gap-y-8 items-center">
                @foreach($logoFiles as $logo)
                    @php $client = $logoLookup->get($logo['name']); @endphp
                    {{-- Uniform "logo slot": every cell is the same height +
                         the inner <img> is constrained to a consistent max
                         box so the rows align even when one logo is wider
                         or taller than another. Grayscale by default,
                         eases to full colour on hover (premium "trusted by"
                         treatment). --}}
                    <a href="{{ $client?->website ?: '#' }}" target="_blank" rel="noopener"
                       class="trusted-logo flex items-center justify-center h-32 lg:h-40 px-3">
                        <img src="{{ asset('storage/' . $logo['file']) }}"
                             alt="{{ $logo['name'] }} logo"
                             loading="lazy" decoding="async"
                             class="max-h-full w-auto max-w-[220px] lg:max-w-[260px] object-contain">
                    </a>
                @endforeach
            </div>
        </div>
    </section>

</div>
@endsection
