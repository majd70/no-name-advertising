@extends('layouts.app')

@php
    /**
     * Brand logos for the two marquee strips. Each entry is matched to a
     * Client model row (by name) so clicks still link out to that
     * client's website. Logos themselves come straight from
     * storage/app/public/clients/logo_*.png — independent of the
     * Client model's `logo` column (which now holds person photos for
     * the portrait grid below).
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
@endphp

@section('section')
<div data-barba="container" data-barba-namespace="clients" class="pt-32 lg:pt-40" data-clients>

    <section class="container-x">
        <p class="eyebrow" data-anim-scramble>{{ __('site.clients.eyebrow') }}</p>
        <h1 class="display mt-4 split-reveal" data-splitting>{{ __('site.clients.title') }}</h1>
        <p class="mt-8 max-w-2xl text-xl text-[var(--color-mute)]" data-anim-words>{{ __('site.clients.lead') }}</p>
    </section>

    {{-- Marquee row 1 — brand logos scrolling. --}}
    <section class="border-y hairline py-16 mt-20 overflow-hidden">
        <div class="marquee" data-marquee>
            <div class="marquee__track items-center gap-16">
                @foreach($logoFiles as $logo)
                    @php $client = $clientByName->get($logo['name']); @endphp
                    <a href="{{ $client?->website ?: '#' }}" target="_blank" rel="noopener" data-no-barba
                       class="block shrink-0 opacity-60 hover:opacity-100 transition-opacity">
                        <img src="{{ asset('storage/' . $logo['file']) }}"
                             alt="{{ $logo['name'] }} logo"
                             loading="lazy" decoding="async"
                             class="h-12 lg:h-16 w-auto object-contain">
                    </a>
                @endforeach
            </div>
            {{-- Duplicate for seamless loop --}}
            <div class="marquee__track items-center gap-16" aria-hidden="true">
                @foreach($logoFiles as $logo)
                    <span class="block shrink-0 opacity-60">
                        <img src="{{ asset('storage/' . $logo['file']) }}" alt=""
                             loading="lazy" decoding="async"
                             class="h-12 lg:h-16 w-auto object-contain">
                    </span>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Marquee row 2 — reverse direction. --}}
    <section class="border-b hairline py-16 overflow-hidden">
        <div class="marquee marquee--reverse" data-marquee>
            <div class="marquee__track items-center gap-16">
                @foreach(array_reverse($logoFiles) as $logo)
                    @php $client = $clientByName->get($logo['name']); @endphp
                    <a href="{{ $client?->website ?: '#' }}" target="_blank" rel="noopener" data-no-barba
                       class="block shrink-0 opacity-60 hover:opacity-100 transition-opacity">
                        <img src="{{ asset('storage/' . $logo['file']) }}"
                             alt="{{ $logo['name'] }} logo"
                             loading="lazy" decoding="async"
                             class="h-12 lg:h-16 w-auto object-contain">
                    </a>
                @endforeach
            </div>
            <div class="marquee__track items-center gap-16" aria-hidden="true">
                @foreach(array_reverse($logoFiles) as $logo)
                    <span class="block shrink-0 opacity-60">
                        <img src="{{ asset('storage/' . $logo['file']) }}" alt=""
                             loading="lazy" decoding="async"
                             class="h-12 lg:h-16 w-auto object-contain">
                    </span>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Portrait grid — each card is a square photo of the brand's
         representative, with the brand name underneath. Responsive:
         2 cols (mobile) → 3 (sm) → 4 (lg). --}}
    <section class="container-x section">
        <ul class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-x-6 gap-y-12 lg:gap-x-8 lg:gap-y-16">
            @foreach($clients as $client)
                <li>
                    <a href="{{ $client->website ?: '#' }}"
                       @if($client->website) target="_blank" rel="noopener" data-no-barba @endif
                       class="group block">
                        <div class="client-portrait relative overflow-hidden aspect-square bg-[var(--color-soft)] rounded-[10px]">
                            <img src="{{ $client->logoUrl() }}"
                                 alt="Portrait of the {{ $client->name }} representative"
                                 loading="lazy" decoding="async"
                                 data-img-fallback
                                 class="img-mono w-full h-full object-cover transition-transform duration-700 ease-out group-hover:scale-[1.05]">
                            {{-- Hover veil --}}
                            <div class="pointer-events-none absolute inset-0 bg-[var(--color-ink)]/0 group-hover:bg-[var(--color-ink)]/15 transition-colors duration-500"></div>
                        </div>
                        <div class="mt-4">
                            <h3 class="text-base lg:text-lg font-semibold leading-snug transition-transform duration-500 group-hover:translate-x-1 rtl:group-hover:-translate-x-1">
                                {{ $client->name }}
                            </h3>
                            @if($client->website)
                                <span class="eyebrow mt-1 block">Visit →</span>
                            @endif
                        </div>
                    </a>
                </li>
            @endforeach
        </ul>
    </section>

</div>
@endsection
