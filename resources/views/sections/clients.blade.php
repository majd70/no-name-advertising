@extends('layouts.app')

@section('section')
<div data-barba="container" data-barba-namespace="clients" class="pt-32 lg:pt-40" data-clients>

    <section class="container-x">
        <p class="eyebrow" data-anim-scramble>{{ __('site.clients.eyebrow') }}</p>
        <h1 class="display mt-4 split-reveal" data-splitting>{{ __('site.clients.title') }}</h1>
        <p class="mt-8 max-w-2xl text-xl text-[var(--color-mute)]" data-anim-words>{{ __('site.clients.lead') }}</p>
    </section>

    {{-- Marquee row 1 --}}
    <section class="border-y hairline py-16 mt-20 overflow-hidden">
        <div class="marquee" data-marquee>
            <div class="marquee__track items-center gap-16">
                @foreach($clients as $client)
                    <a href="{{ $client->website ?: '#' }}" target="_blank" rel="noopener" data-no-barba
                       class="block shrink-0 opacity-60 hover:opacity-100 transition-opacity">
                        <img src="{{ $client->logoUrl() }}" alt="{{ $client->name }}"
                             loading="lazy" decoding="async"
                             class="img-mono h-12 lg:h-16 w-auto object-contain">
                    </a>
                @endforeach
            </div>
            {{-- Duplicate for seamless loop --}}
            <div class="marquee__track items-center gap-16" aria-hidden="true">
                @foreach($clients as $client)
                    <span class="block shrink-0 opacity-60">
                        <img src="{{ $client->logoUrl() }}" alt="" loading="lazy" decoding="async"
                             class="img-mono h-12 lg:h-16 w-auto object-contain">
                    </span>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Marquee row 2 — reverse direction --}}
    <section class="border-b hairline py-16 overflow-hidden">
        <div class="marquee marquee--reverse" data-marquee>
            <div class="marquee__track items-center gap-16">
                @foreach($clients->reverse() as $client)
                    <a href="{{ $client->website ?: '#' }}" target="_blank" rel="noopener" data-no-barba
                       class="block shrink-0 opacity-60 hover:opacity-100 transition-opacity">
                        <img src="{{ $client->logoUrl() }}" alt="{{ $client->name }}"
                             loading="lazy" decoding="async"
                             class="img-mono h-12 lg:h-16 w-auto object-contain">
                    </a>
                @endforeach
            </div>
            <div class="marquee__track items-center gap-16" aria-hidden="true">
                @foreach($clients->reverse() as $client)
                    <span class="block shrink-0 opacity-60">
                        <img src="{{ $client->logoUrl() }}" alt="" loading="lazy" decoding="async"
                             class="img-mono h-12 lg:h-16 w-auto object-contain">
                    </span>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Static grid below the marquees --}}
    <section class="container-x section">
        <ul class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-8 items-center">
            @foreach($clients as $client)
                <li>
                    <a href="{{ $client->website ?: '#' }}" target="_blank" rel="noopener" data-no-barba
                       class="client-tile relative block aspect-[3/2] grid place-items-center border hairline p-6 opacity-70 hover:opacity-100 transition-all duration-500 ease-out">
                        <img src="{{ $client->logoUrl() }}" alt="{{ $client->name }}"
                             loading="lazy" decoding="async"
                             class="img-mono max-h-12 w-auto transition-transform duration-500 ease-out">
                    </a>
                </li>
            @endforeach
        </ul>
    </section>

</div>
@endsection
