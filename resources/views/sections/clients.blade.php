@extends('layouts.app')

@php
    /**
     * Brand logos for the two marquee strips. Each entry is matched to a
     * Client model row (by name) so clicks still link out to that
     * client's website. Logos themselves come straight from
     * storage/app/public/clients/logo_*.png — independent of the
     * Client model's `logo` column.
     */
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
    $clientByName = $clients->keyBy('name');

    /**
     * Initials helper for the testimonial attribution fallback (used when
     * a testimonial has no photo uploaded yet). Returns 1–2 uppercase
     * characters from the speaker's name.
     */
    $initials = function (string $name): string {
        $parts = preg_split('/\s+/u', trim($name)) ?: [];
        $first = mb_substr($parts[0] ?? '?', 0, 1, 'UTF-8');
        $last  = isset($parts[1]) ? mb_substr($parts[1], 0, 1, 'UTF-8') : '';
        return mb_strtoupper($first.$last, 'UTF-8');
    };
@endphp

@section('section')
<div data-barba="container" data-barba-namespace="clients" class="pt-32 lg:pt-40" data-clients>

    <section class="container-x">
        <p class="eyebrow" data-anim-scramble>{{ __('site.clients.eyebrow') }}</p>
        <h1 class="display mt-4 split-reveal" data-splitting>{{ __('site.clients.title') }}</h1>
        <p class="mt-8 max-w-2xl text-xl text-[var(--color-mute)]" data-anim-words>{{ __('site.clients.lead') }}</p>
    </section>

    {{-- ───────── Marquee row 1 — brand logos scrolling ─────────
         Logos sized up so the rows feel like a proper wall of brands
         instead of a dotted strip. py-20 lg:py-24 keeps the band
         generous on desktop without flooding mobile. --}}
    <section class="border-y hairline py-20 lg:py-24 mt-20 overflow-hidden">
        <div class="marquee" data-marquee>
            <div class="marquee__track items-center gap-20 lg:gap-28">
                @foreach($logoFiles as $logo)
                    @php $client = $clientByName->get($logo['name']); @endphp
                    <a href="{{ $client?->website ?: '#' }}" target="_blank" rel="noopener" data-no-barba
                       class="block shrink-0 opacity-75 hover:opacity-100 transition-opacity">
                        <img src="{{ asset('storage/' . $logo['file']) }}"
                             alt="{{ $logo['name'] }} logo"
                             loading="lazy" decoding="async"
                             class="h-20 lg:h-28 w-auto max-w-[260px] lg:max-w-[320px] object-contain">
                    </a>
                @endforeach
            </div>
            {{-- Duplicate for seamless loop --}}
            <div class="marquee__track items-center gap-20 lg:gap-28" aria-hidden="true">
                @foreach($logoFiles as $logo)
                    <span class="block shrink-0 opacity-75">
                        <img src="{{ asset('storage/' . $logo['file']) }}" alt=""
                             loading="lazy" decoding="async"
                             class="h-20 lg:h-28 w-auto max-w-[260px] lg:max-w-[320px] object-contain">
                    </span>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ───────── Marquee row 2 — reverse direction ───────── --}}
    <section class="border-b hairline py-20 lg:py-24 overflow-hidden">
        <div class="marquee marquee--reverse" data-marquee>
            <div class="marquee__track items-center gap-20 lg:gap-28">
                @foreach(array_reverse($logoFiles) as $logo)
                    @php $client = $clientByName->get($logo['name']); @endphp
                    <a href="{{ $client?->website ?: '#' }}" target="_blank" rel="noopener" data-no-barba
                       class="block shrink-0 opacity-75 hover:opacity-100 transition-opacity">
                        <img src="{{ asset('storage/' . $logo['file']) }}"
                             alt="{{ $logo['name'] }} logo"
                             loading="lazy" decoding="async"
                             class="h-20 lg:h-28 w-auto max-w-[260px] lg:max-w-[320px] object-contain">
                    </a>
                @endforeach
            </div>
            <div class="marquee__track items-center gap-20 lg:gap-28" aria-hidden="true">
                @foreach(array_reverse($logoFiles) as $logo)
                    <span class="block shrink-0 opacity-75">
                        <img src="{{ asset('storage/' . $logo['file']) }}" alt=""
                             loading="lazy" decoding="async"
                             class="h-20 lg:h-28 w-auto max-w-[260px] lg:max-w-[320px] object-contain">
                    </span>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ───────── Testimonials (moved here from the standalone
         /testimonials page) — Swiper fade slider with autoplay,
         numeric counter, custom pagination. Powered by the swiper
         init in animations/clients.js. ───────── --}}
    <section class="container-x section" id="testimonials">
        <div class="mb-12 lg:mb-16">
            <p class="eyebrow" data-anim-scramble>{{ __('site.testimonials.eyebrow') }}</p>
            <h2 class="display text-4xl lg:text-6xl mt-3">{{ __('site.testimonials.title') }}</h2>
        </div>

        <div class="relative">
            {{-- Oversized decorative open-quote glyph, sitting behind the slide --}}
            <span aria-hidden="true"
                  class="absolute -top-16 lg:-top-24 -start-2 lg:-start-6 font-display font-black
                         text-[18rem] lg:text-[28rem] leading-[0.8] text-[var(--color-line)]
                         select-none pointer-events-none z-0">
                &ldquo;
            </span>

            <div class="swiper testimonials-swiper relative z-10" data-testimonials-swiper>
                <div class="swiper-wrapper">
                    @foreach($testimonials as $t)
                        @php
                            $name      = $t->getTranslation('name', app()->getLocale());
                            $role      = $t->getTranslation('role', app()->getLocale(), false);
                            $company   = $t->getTranslation('company', app()->getLocale(), false);
                            $hasPhoto  = (bool) $t->photo;
                        @endphp

                        <div class="swiper-slide">
                            <blockquote class="max-w-5xl mx-auto">
                                <p class="font-display font-medium tracking-tight leading-[1.1]
                                          text-3xl sm:text-4xl lg:text-5xl xl:text-6xl
                                          text-[var(--color-ink)]">
                                    {{ $t->getTranslation('quote', app()->getLocale()) }}
                                </p>

                                <footer class="mt-12 lg:mt-16 flex items-center gap-4">
                                    @if($hasPhoto)
                                        <img src="{{ $t->photoUrl() }}"
                                             alt="Portrait of {{ $name }}{{ $role ? ', ' . $role : '' }}{{ $company ? ' at ' . $company : '' }}"
                                             loading="lazy" decoding="async"
                                             data-img-fallback
                                             class="magnetic-soft img-mono w-14 h-14 rounded-full object-cover shrink-0 border hairline">
                                    @else
                                        <span aria-hidden="true"
                                              class="magnetic-soft w-14 h-14 rounded-full bg-[var(--color-ink)] text-[var(--color-paper)]
                                                     grid place-items-center font-semibold text-sm tracking-wider shrink-0">
                                            {{ $initials($name) }}
                                        </span>
                                    @endif

                                    <div class="leading-tight">
                                        <cite class="not-italic font-semibold text-base lg:text-lg text-[var(--color-ink)] block">
                                            {{ $name }}
                                        </cite>
                                        @if($role || $company)
                                            <span class="text-sm text-[var(--color-mute)]">
                                                {{ $role }}@if($role && $company) <span class="px-1">·</span> @endif{{ $company }}
                                            </span>
                                        @endif
                                    </div>
                                </footer>
                            </blockquote>
                        </div>
                    @endforeach
                </div>

                <div class="mt-16 lg:mt-20 flex items-center justify-between gap-6 max-w-5xl mx-auto">
                    <div class="flex gap-2">
                        <button type="button"
                                class="testimonials-prev p-3 border hairline rounded-full transition-colors duration-300
                                       hover:bg-[var(--color-ink)] hover:text-[var(--color-paper)]"
                                aria-label="Previous testimonial">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6">
                                <path d="M15 6l-6 6 6 6" class="rtl:hidden" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M9 6l6 6-6 6"  class="hidden rtl:block" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </button>
                        <button type="button"
                                class="testimonials-next p-3 border hairline rounded-full transition-colors duration-300
                                       hover:bg-[var(--color-ink)] hover:text-[var(--color-paper)]"
                                aria-label="Next testimonial">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6">
                                <path d="M9 6l6 6-6 6"  class="rtl:hidden" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M15 6l-6 6 6 6" class="hidden rtl:block" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </button>
                    </div>

                    <div class="font-display font-semibold text-sm tracking-wider tabular-nums text-[var(--color-mute)]"
                         data-testimonials-counter>
                        <span data-current>01</span>
                        <span class="mx-1 opacity-50">/</span>
                        <span data-total>{{ str_pad((string) $testimonials->count(), 2, '0', STR_PAD_LEFT) }}</span>
                    </div>

                    <div class="testimonials-pagination flex gap-1.5"></div>
                </div>
            </div>
        </div>
    </section>

</div>
@endsection
