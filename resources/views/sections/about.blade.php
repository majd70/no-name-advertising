@extends('layouts.app')

@section('section')
<div data-barba="container" data-barba-namespace="about" class="pt-32 lg:pt-40" data-about>

    <section class="container-x">
        <p class="eyebrow" data-anim-fade data-anim-scramble>{{ __('site.about.eyebrow') }}</p>
        <h1 class="display mt-4 split-reveal" data-splitting>{{ __('site.about.title') }}</h1>

        <p class="mt-10 max-w-3xl text-xl lg:text-2xl leading-snug text-[var(--color-mute)]" data-anim-words>
            {{ __('site.about.lead') }}
        </p>
    </section>

    {{-- Stats counters --}}
    <section class="section">
        <div class="container-x grid grid-cols-2 lg:grid-cols-4 gap-y-12 border-y hairline py-12">
            @foreach($stats as $stat)
                <div class="text-center lg:text-start">
                    <span class="block font-display font-extrabold text-5xl lg:text-7xl tracking-tighter tabular-nums"
                          data-counter
                          data-counter-target="{{ $stat['value'] }}">0</span>
                    <span class="eyebrow mt-3 block">{{ $stat['label'][app()->getLocale()] }}</span>
                </div>
            @endforeach
        </div>
    </section>

    {{-- Two-column body — left column carries an at-a-glance image of
         the studio's craft (a campaign piece from our portfolio), right
         column carries the long-form copy. --}}
    <section class="container-x grid lg:grid-cols-12 gap-10 pb-24">
        <div class="lg:col-span-5">
            <div class="aspect-[4/5] bg-[var(--color-soft)] overflow-hidden relative rounded-[10px]" data-anim-mask>
                <img src="{{ asset('storage/portfolio/ramadan_lanterns_01.png') }}"
                     alt="A signature piece from the {{ config('site.brand.name') }} studio archive — ornate Ramadan lanterns."
                     loading="lazy" decoding="async"
                     data-img-fallback data-parallax data-parallax-speed="0.2"
                     class="w-full h-full object-cover">
            </div>
        </div>
        <div class="lg:col-span-6 lg:col-start-7 space-y-6 text-lg leading-relaxed text-[var(--color-mute)]">
            @foreach(__('site.about.body') as $paragraph)
                <p data-anim-words>{{ $paragraph }}</p>
            @endforeach
        </div>
    </section>

</div>
@endsection
