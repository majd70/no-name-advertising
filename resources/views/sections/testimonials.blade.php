@extends('layouts.app')

@php
    /**
     * Build a 1-2 character initials string from a name, used as a fallback
     * when no testimonial photo has been uploaded yet.
     */
    $initials = function (string $name): string {
        $parts = preg_split('/\s+/u', trim($name)) ?: [];
        $first = mb_substr($parts[0] ?? '?', 0, 1, 'UTF-8');
        $last  = isset($parts[1]) ? mb_substr($parts[1], 0, 1, 'UTF-8') : '';
        return mb_strtoupper($first.$last, 'UTF-8');
    };
@endphp

@section('section')
<div data-barba="container" data-barba-namespace="testimonials" class="pt-32 lg:pt-40" data-testimonials>

    <section class="container-x">
        <p class="eyebrow" data-anim-scramble>{{ __('site.testimonials.eyebrow') }}</p>
        <h1 class="display mt-4 split-reveal" data-splitting>{{ __('site.testimonials.title') }}</h1>
    </section>

    <section class="container-x section">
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
                            $hasPhoto  = (bool) $t->photo;   // raw DB column, not the helper
                        @endphp

                        <div class="swiper-slide">
                            <blockquote class="max-w-5xl mx-auto">
                                {{-- The quote leads. Big, elegant, generous. --}}
                                <p class="font-display font-medium tracking-tight leading-[1.1]
                                          text-3xl sm:text-4xl lg:text-5xl xl:text-6xl
                                          text-[var(--color-ink)]">
                                    {{ $t->getTranslation('quote', app()->getLocale()) }}
                                </p>

                                {{-- Attribution row: small circular thumb + name + role · company. --}}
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

                {{-- Controls — arrows on the left, dot bar on the right (RTL flips it) --}}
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

                    {{-- Numeric counter — current of total. Updated by Swiper in JS. --}}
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
