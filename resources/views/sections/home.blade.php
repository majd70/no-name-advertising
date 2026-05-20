@extends('layouts.app')

@section('section')
<div data-barba="container" data-barba-namespace="home" class="pt-24 lg:pt-32">

    {{-- ───────────── HERO ───────────── --}}
    <section class="container-x relative min-h-[88vh] flex flex-col justify-center" data-hero>
        <p class="eyebrow" data-hero-eyebrow>{{ __('site.hero.eyebrow') }}</p>

        <h1 class="display mt-4 split-reveal" data-splitting data-hero-headline>
            {{ __('site.hero.headline') }}
        </h1>

        <p class="mt-8 max-w-xl text-lg text-[var(--color-mute)]" data-hero-sub>
            {{ __('site.hero.sub') }}
        </p>

        <div class="mt-10 flex items-center gap-6">
            <a href="{{ route('portfolio') }}"
               data-nav-link data-route="portfolio"
               class="magnetic inline-flex items-center gap-3 rounded-full bg-[var(--color-ink)] text-[var(--color-paper)] px-6 py-3 text-sm tracking-wider uppercase font-semibold hover:bg-[var(--color-coal)] transition-colors"
               data-cursor-hover>
                <span>{{ __('site.hero.cta') }}</span>
                <span aria-hidden="true" class="rtl:rotate-180">→</span>
            </a>
        </div>

        {{-- Scroll indicator --}}
        <div class="absolute bottom-8 inset-x-0 flex justify-center text-xs tracking-[0.3em] uppercase text-[var(--color-mute)]" data-hero-scroll>
            <span class="flex flex-col items-center gap-2">
                {{ __('site.hero.scroll') }}
                <span class="block w-px h-12 bg-[var(--color-line)] relative overflow-hidden">
                    <span class="absolute inset-x-0 top-0 h-1/2 bg-[var(--color-ink)] animate-pulse"></span>
                </span>
            </span>
        </div>

        {{-- Parallax background pattern (very subtle dot grid) --}}
        <div class="pointer-events-none absolute inset-0 -z-10 opacity-[0.06]" data-hero-parallax>
            <div class="absolute inset-0" style="background-image: radial-gradient(currentColor 1px, transparent 1px); background-size: 28px 28px;"></div>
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
                <p class="eyebrow">{{ __('site.portfolio.eyebrow') }}</p>
                <h2 class="display text-5xl lg:text-7xl mt-3">{{ __('site.portfolio.title') }}</h2>
            </div>
            <a href="{{ route('portfolio') }}" data-nav-link data-route="portfolio"
               class="hidden md:inline-flex items-center gap-2 text-sm uppercase tracking-wider hover:opacity-60 transition" data-cursor-hover>
                {{ __('site.portfolio.cta') }} <span aria-hidden="true" class="rtl:rotate-180">→</span>
            </a>
        </div>

        <div class="grid sm:grid-cols-2 gap-8 lg:gap-12">
            @foreach($featuredWork as $work)
                <a href="{{ $work->link ?? route('portfolio') }}"
                   class="group block"
                   data-cursor-hover
                   @if(! $work->link) data-nav-link data-route="portfolio" @else data-no-barba target="_blank" rel="noopener" @endif>
                    <div class="relative overflow-hidden aspect-[4/3] bg-[var(--color-soft)]">
                        <img src="{{ $work->coverUrl() }}"
                             alt="{{ $work->getTranslation('title', app()->getLocale()) }}"
                             loading="lazy" decoding="async"
                             class="img-mono w-full h-full object-cover group-hover:scale-[1.03]"
                             data-anim-image>
                    </div>
                    <div class="mt-5 flex items-start justify-between gap-4">
                        <h3 class="text-xl lg:text-2xl font-semibold leading-snug">
                            {{ $work->getTranslation('title', app()->getLocale()) }}
                        </h3>
                        <span class="eyebrow shrink-0 mt-1">{{ ucfirst($work->category) }}</span>
                    </div>
                </a>
            @endforeach
        </div>
    </section>

    {{-- ───────────── CLIENT LOGO STRIP ───────────── --}}
    <section class="border-t hairline py-12">
        <div class="container-x">
            <p class="eyebrow mb-8">{{ __('site.clients.eyebrow') }}</p>
            <div class="grid grid-cols-3 sm:grid-cols-4 lg:grid-cols-8 gap-8 items-center">
                @foreach($clientLogos as $client)
                    <a href="{{ $client->website ?: '#' }}" target="_blank" rel="noopener"
                       class="block opacity-60 hover:opacity-100 transition-opacity">
                        <img src="{{ $client->logoUrl() }}"
                             alt="{{ $client->name }}"
                             loading="lazy" decoding="async"
                             class="img-mono w-full h-12 object-contain">
                    </a>
                @endforeach
            </div>
        </div>
    </section>

</div>
@endsection
