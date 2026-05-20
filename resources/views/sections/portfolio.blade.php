@extends('layouts.app')

@section('section')
<div data-barba="container" data-barba-namespace="portfolio" class="pt-32 lg:pt-40" data-portfolio>

    <section class="container-x">
        <p class="eyebrow">{{ __('site.portfolio.eyebrow') }}</p>
        <h1 class="display mt-4 split-reveal" data-splitting>{{ __('site.portfolio.title') }}</h1>

        {{-- Filter bar --}}
        <div class="mt-12 flex flex-wrap gap-3" role="tablist" aria-label="Portfolio filters">
            @foreach($categories as $key => $label)
                <button type="button"
                        class="relative inline-flex items-center px-5 py-2 text-sm uppercase tracking-wider border hairline rounded-full transition-colors duration-300 hover:bg-[var(--color-ink)] hover:text-[var(--color-paper)] {{ $current === $key ? 'bg-[var(--color-ink)] text-[var(--color-paper)] is-active' : '' }}"
                        data-portfolio-filter
                        data-filter="{{ $key }}"
                        aria-pressed="{{ $current === $key ? 'true' : 'false' }}"
                        data-cursor-hover>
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
                           data-no-barba
                           data-cursor-hover>
                            <div class="relative overflow-hidden aspect-[4/3] bg-[var(--color-soft)]">
                                <img src="{{ $item->coverUrl() }}"
                                     alt="{{ $item->getTranslation('title', app()->getLocale()) }}"
                                     loading="lazy" decoding="async"
                                     class="img-mono w-full h-full object-cover group-hover:scale-[1.04]">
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

</div>
@endsection
