{{--
    Version A — staggered editorial grid.
    5 tiles arranged asymmetrically in the right ~46% of the hero. Each tile
    floats independently and parallaxes with the cursor. Labels sit bottom-
    inline-start with a subtle dark gradient backing for readability.
--}}
<div class="hero-collage hidden md:block absolute inset-y-0 end-0 w-[46%] lg:w-[48%] pointer-events-none"
     data-hero-collage>
    @php $tilt3dSlug = config('site.hero_showcase.tilt_3d_slug'); @endphp
    @foreach($heroShowcase->take(5) as $i => $item)
        @php
            $title = $item->getTranslation('title', app()->getLocale());
            $href  = $item->link ?: route('portfolio');
            $isExt = (bool) $item->link;
            $is3d  = $tilt3dSlug && $item->slug === $tilt3dSlug;
        @endphp
        <a href="{{ $href }}"
           class="hero-tile hero-tile--{{ $i + 1 }} group pointer-events-auto block bg-[var(--color-soft)] {{ $is3d ? 'hero-tile--3d' : '' }}"
           data-hero-tile
           @if($is3d) data-tilt-3d @endif
           @if($isExt) target="_blank" rel="noopener" data-no-barba
           @else data-nav-link data-route="portfolio" @endif
           aria-label="{{ $title }}">
            <img src="{{ $item->coverUrl() }}"
                 alt="{{ $title }}"
                 loading="eager" decoding="async"
                 data-img-fallback
                 class="img-mono w-full h-full object-cover {{ $is3d ? 'object-contain' : '' }}">

            {{-- Shine sweep — soft diagonal highlight glides across on hover --}}
            <span class="hero-tile__shine" aria-hidden="true"></span>

            {{-- Hover dark veil --}}
            <span class="pointer-events-none absolute inset-0 bg-[var(--color-ink)]/0 group-hover:bg-[var(--color-ink)]/10 transition-colors duration-500"></span>

            {{-- Label: bottom-inline-start, on a subtle gradient. --}}
            <span class="hero-tile__label pointer-events-none absolute inset-x-0 bottom-0 p-2.5 lg:p-3 flex items-end">
                <span class="text-[10px] lg:text-[11px] uppercase tracking-[0.2em] font-semibold text-white drop-shadow-sm">
                    {{ $title }}
                </span>
            </span>
        </a>
    @endforeach
</div>
