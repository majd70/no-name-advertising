{{--
    Version B — full-bleed background slider.
    The stage spans the entire hero (inset-0). Slides crossfade slowly through
    the showcase. Two stacked veils keep the headline readable:
      • veil-base    : flat paper layer at ~45% over the whole hero
      • veil-text    : extra paper gradient biased toward the headline zone
                       (inline-start → transparent in LTR; mirrored in RTL)
    Headline + CTA sit on top (z-10 from home.blade.php) and remain the focal
    point. The label + progress dots tuck into the bottom-inline-end corner.
--}}
<div class="hero-slider absolute inset-0 z-0 overflow-hidden" data-hero-slider>
    <div class="hero-slider__stage relative w-full h-full">

        @foreach($heroShowcase->take(5) as $i => $item)
            @php
                $title = $item->getTranslation('title', app()->getLocale());
                $href  = $item->link ?: route('portfolio');
                $isExt = (bool) $item->link;
                $active = $i === 0;
            @endphp
            <a href="{{ $href }}"
               class="hero-slide group absolute inset-0 block"
               data-hero-slide
               data-slide-label="{{ $title }}"
               aria-hidden="{{ $active ? 'false' : 'true' }}"
               style="opacity: {{ $active ? 1 : 0 }};"
               @if($isExt) target="_blank" rel="noopener" data-no-barba
               @else data-nav-link data-route="portfolio" @endif
               aria-label="{{ $title }}">
                <img src="{{ $item->coverUrl() }}"
                     alt="{{ $title }}"
                     loading="{{ $active ? 'eager' : 'lazy' }}" decoding="async"
                     data-img-fallback
                     class="hero-slide__img w-full h-full object-cover">
            </a>
        @endforeach

        {{-- Layer 1: flat paper wash over the whole hero --}}
        <div class="hero-slider__veil-base pointer-events-none absolute inset-0"></div>

        {{-- Layer 2: extra paper gradient biased toward the headline zone --}}
        <div class="hero-slider__veil-text pointer-events-none absolute inset-0"></div>

        {{-- Active project label — bottom-inline-end so it never crosses text/CTA --}}
        <div class="absolute bottom-6 end-6 z-10 flex flex-col items-end gap-2 pointer-events-none">
            <div class="flex items-center gap-1.5">
                @foreach($heroShowcase->take(5) as $i => $item)
                    <span class="hero-slider__dot block h-[2px] w-5 bg-[var(--color-ink)]/30 transition-all duration-500 {{ $i === 0 ? 'is-active' : '' }}"></span>
                @endforeach
            </div>
            <span class="hero-slider__label inline-block text-[10px] uppercase tracking-[0.22em] font-semibold text-[var(--color-ink)] bg-[var(--color-paper)]/85 backdrop-blur-sm px-2.5 py-1.5"
                  data-hero-slider-label>
                {{ $heroShowcase->first()->getTranslation('title', app()->getLocale()) }}
            </span>
        </div>
    </div>
</div>
