{{--
    Mobile-only horizontal scroll strip shared by both hero modes.
    Headline + CTA stay above; this gives small-screen visitors a glimpse of
    the work without crowding the type. Snap scroll, hidden scrollbar.
--}}
<div class="md:hidden mt-12 -mx-[clamp(1.25rem,4vw,3rem)] relative z-10" data-hero-mobile>
    <div class="hero-mobile-strip flex gap-3 overflow-x-auto snap-x snap-mandatory px-[clamp(1.25rem,4vw,3rem)] pb-2">
        @foreach($heroShowcase as $item)
            @php
                $title = $item->getTranslation('title', app()->getLocale());
                $href  = $item->link ?: route('portfolio');
                $isExt = (bool) $item->link;
            @endphp
            <a href="{{ $href }}"
               class="group relative shrink-0 w-[68vw] aspect-[4/5] overflow-hidden bg-[var(--color-soft)] snap-center"
               @if($isExt) target="_blank" rel="noopener" data-no-barba
               @else data-nav-link data-route="portfolio" @endif>
                <img src="{{ $item->coverUrl() }}"
                     alt="{{ $title }}"
                     loading="lazy" decoding="async"
                     data-img-fallback
                     class="img-mono w-full h-full object-contain">
                <div class="absolute inset-x-0 bottom-0 p-4 bg-gradient-to-t from-black/60 to-transparent">
                    <p class="text-white text-sm font-semibold tracking-wide">{{ $title }}</p>
                </div>
            </a>
        @endforeach
    </div>
</div>
