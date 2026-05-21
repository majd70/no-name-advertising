@extends('layouts.app')

@section('section')
<div data-barba="container" data-barba-namespace="portfolio" class="pt-32 lg:pt-40" data-portfolio>

    <section class="container-x">
        <p class="eyebrow" data-anim-scramble>{{ __('site.portfolio.eyebrow') }}</p>
        <h1 class="display mt-4 split-reveal" data-splitting>{{ __('site.portfolio.title') }}</h1>

        {{-- Filter bar --}}
        <div class="mt-12 flex flex-wrap gap-3" role="tablist" aria-label="Portfolio filters">
            @foreach($categories as $key => $label)
                <button type="button"
                        class="relative inline-flex items-center px-5 py-2 text-sm uppercase tracking-wider border hairline rounded-full transition-colors duration-300 hover:bg-[var(--color-ink)] hover:text-[var(--color-paper)] {{ $current === $key ? 'bg-[var(--color-ink)] text-[var(--color-paper)] is-active' : '' }}"
                        data-portfolio-filter
                        data-filter="{{ $key }}"
                        aria-pressed="{{ $current === $key ? 'true' : 'false' }}"
                       >
                    {{ $label[app()->getLocale()] }}
                </button>
            @endforeach
        </div>
    </section>

    {{-- Grid --}}
    <section class="container-x section">
        @if($items->isEmpty())
            <p class="text-[var(--color-mute)]">{{ __('site.portfolio.empty') }}</p>
        @else
            <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-x-8 gap-y-14" data-portfolio-grid>
                @foreach($items as $item)
                    <article class="group"
                             data-portfolio-item
                             data-category="{{ $item->category }}">
                        <a href="{{ $item->coverUrl() }}"
                           class="glightbox-trigger block"
                           data-glightbox="title: {{ $item->getTranslation('title', app()->getLocale()) }}; description: {{ $item->client_name }} · {{ $item->year }}"
                           data-no-barba>
                            <div class="relative overflow-hidden aspect-[4/3] bg-[var(--color-soft)]"
                                 data-sparkles data-sparkles-intensity="low">
                                <img src="{{ $item->coverUrl() }}"
                                     alt="{{ $item->getTranslation('title', app()->getLocale()) }}"
                                     loading="lazy" decoding="async"
                                     data-img-fallback data-parallax data-parallax-speed="0.12"
                                     class="img-mono w-full h-full object-cover transition-transform duration-700 ease-out group-hover:scale-[1.06]">

                                {{-- Hover overlay --}}
                                <div class="pointer-events-none absolute inset-0 bg-[var(--color-ink)]/0 group-hover:bg-[var(--color-ink)]/15 transition-colors duration-500"></div>
                                <div class="pointer-events-none absolute inset-x-0 bottom-0 p-5 translate-y-full group-hover:translate-y-0 transition-transform duration-500 ease-out">
                                    <span class="inline-flex items-center gap-2 text-xs uppercase tracking-[0.2em] font-semibold bg-[var(--color-paper)] text-[var(--color-ink)] px-3 py-2">
                                        {{ __('site.portfolio.cta') }} <span aria-hidden="true" class="rtl:rotate-180">→</span>
                                    </span>
                                </div>
                            </div>
                        </a>
                        <div class="mt-5 flex items-baseline justify-between gap-4">
                            <h3 class="text-lg lg:text-xl font-semibold leading-snug">
                                {{ $item->getTranslation('title', app()->getLocale()) }}
                            </h3>
                            <span class="eyebrow shrink-0">{{ $item->year }}</span>
                        </div>
                        @if($item->client_name)
                            <p class="text-sm text-[var(--color-mute)] mt-1">{{ $item->client_name }}</p>
                        @endif
                    </article>
                @endforeach
            </div>
        @endif
    </section>

    {{-- ───────────── 360° PRODUCT VIEW ─────────────
         Interactive image-sequence viewer. Drag (mouse) or swipe
         (touch) to rotate. Auto-rotates on viewport entry; pauses
         while the user grabs the stage; resumes after a few seconds
         of inactivity. Powered by lib/spin360.js. --}}
    <section class="container-x section">
        <div class="max-w-3xl mb-10">
            <p class="eyebrow" data-anim-scramble>{{ __('site.portfolio.spin_eyebrow') }}</p>
            <h2 class="display text-4xl lg:text-6xl mt-3">{{ __('site.portfolio.spin_title') }}</h2>
            <p class="mt-6 text-lg text-[var(--color-mute)]" data-anim-words>
                {{ __('site.portfolio.spin_lead') }}
            </p>
        </div>

        <div class="spin360"
             data-spin360
             data-spin360-base="{{ asset('storage/360/') }}/"
             data-spin360-pattern="frame_{NN}_{DDD}deg.png"
             data-spin360-frames="24">
            <div class="spin360__stage" data-spin360-stage>
                <img data-spin360-img
                     src="{{ asset('storage/360/frame_01_000deg.png') }}"
                     alt="{{ __('site.portfolio.spin_alt') }}"
                     draggable="false">

                {{-- Drag-to-rotate hint --}}
                <div class="spin360__hint" data-spin360-hint>
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M3 12a9 9 0 1 0 3-6.7"/>
                        <polyline points="3 4 3 8 7 8"/>
                    </svg>
                    <span>{{ __('site.portfolio.spin_hint') }}</span>
                </div>

                {{-- Preload overlay — visible until all 24 frames are cached --}}
                <div class="spin360__loader" data-spin360-loader>
                    <span data-spin360-progress>0%</span>
                </div>
            </div>
        </div>
    </section>

</div>
@endsection
