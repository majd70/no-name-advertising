@extends('layouts.app')

@section('section')
<div data-barba="container" data-barba-namespace="testimonials" class="pt-32 lg:pt-40" data-testimonials>

    <section class="container-x">
        <p class="eyebrow">{{ __('site.testimonials.eyebrow') }}</p>
        <h1 class="display mt-4 split-reveal" data-splitting>{{ __('site.testimonials.title') }}</h1>
    </section>

    <section class="container-x section">
        <div class="relative">
            {{-- Oversized decorative quote mark --}}
            <span aria-hidden="true"
                  class="absolute -top-12 start-0 font-display font-extrabold text-[12rem] lg:text-[20rem] leading-none text-[var(--color-line)] select-none pointer-events-none">
                &ldquo;
            </span>

            <div class="swiper testimonials-swiper relative" data-testimonials-swiper>
                <div class="swiper-wrapper">
                    @foreach($testimonials as $t)
                        <div class="swiper-slide">
                            <blockquote class="grid lg:grid-cols-12 gap-10 lg:gap-16 items-center">
                                @if($t->photoUrl())
                                    <div class="lg:col-span-4">
                                        <div class="aspect-square w-40 lg:w-full max-w-sm overflow-hidden">
                                            <img src="{{ $t->photoUrl() }}" alt="{{ $t->getTranslation('name', app()->getLocale()) }}"
                                                 loading="lazy" decoding="async"
                                                 class="img-mono w-full h-full object-cover">
                                        </div>
                                    </div>
                                @endif
                                <div class="{{ $t->photoUrl() ? 'lg:col-span-8' : 'lg:col-span-12' }}">
                                    <p class="font-display text-2xl lg:text-4xl leading-tight tracking-tight">
                                        {{ $t->getTranslation('quote', app()->getLocale()) }}
                                    </p>
                                    <footer class="mt-8 text-[var(--color-mute)]">
                                        <cite class="not-italic font-semibold text-[var(--color-ink)] block">
                                            {{ $t->getTranslation('name', app()->getLocale()) }}
                                        </cite>
                                        <span class="text-sm">
                                            {{ $t->getTranslation('role', app()->getLocale()) }}
                                            @if($t->getTranslation('company', app()->getLocale(), false))
                                                · {{ $t->getTranslation('company', app()->getLocale()) }}
                                            @endif
                                        </span>
                                    </footer>
                                </div>
                            </blockquote>
                        </div>
                    @endforeach
                </div>

                <div class="flex items-center justify-between gap-6 mt-12">
                    <div class="flex gap-3">
                        <button type="button" class="testimonials-prev p-3 border hairline rounded-full hover:bg-[var(--color-ink)] hover:text-[var(--color-paper)] transition-colors" aria-label="Previous" data-cursor-hover>
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M15 6l-6 6 6 6" class="rtl:hidden" stroke-linecap="round" stroke-linejoin="round"/><path d="M9 6l6 6-6 6" class="hidden rtl:block" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        </button>
                        <button type="button" class="testimonials-next p-3 border hairline rounded-full hover:bg-[var(--color-ink)] hover:text-[var(--color-paper)] transition-colors" aria-label="Next" data-cursor-hover>
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M9 6l6 6-6 6" class="rtl:hidden" stroke-linecap="round" stroke-linejoin="round"/><path d="M15 6l-6 6 6 6" class="hidden rtl:block" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        </button>
                    </div>
                    <div class="testimonials-pagination flex gap-2"></div>
                </div>
            </div>
        </div>
    </section>

</div>
@endsection
