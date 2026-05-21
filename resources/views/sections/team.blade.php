@extends('layouts.app')

@section('section')
<div data-barba="container" data-barba-namespace="team" class="pt-32 lg:pt-40" data-team>

    <section class="container-x">
        <p class="eyebrow" data-anim-scramble>{{ __('site.team.eyebrow') }}</p>
        <h1 class="display mt-4 split-reveal" data-splitting>{{ __('site.team.title') }}</h1>
        <p class="mt-8 max-w-2xl text-xl text-[var(--color-mute)]" data-anim-words>{{ __('site.team.lead') }}</p>
    </section>

    <section class="container-x section">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-x-8 gap-y-16">
            @foreach($members as $member)
                <article class="group" data-team-card>
                    <div class="relative overflow-hidden aspect-[4/5] bg-[var(--color-soft)]">
                        <img src="{{ $member->photoUrl() }}"
                             alt="Portrait of {{ $member->getTranslation('name', app()->getLocale()) }}, {{ $member->getTranslation('role', app()->getLocale()) }}"
                             loading="lazy" decoding="async"
                             data-img-fallback data-parallax data-parallax-speed="0.1"
                             class="img-mono w-full h-full object-cover transition-transform duration-700 ease-out group-hover:scale-[1.05]">

                        {{-- Social icons overlay (fade in on hover) --}}
                        @if($member->social_links)
                            <ul class="absolute inset-x-0 bottom-0 p-4 flex gap-3 text-[var(--color-paper)] bg-gradient-to-t from-black/70 to-transparent opacity-0 translate-y-2 transition-all duration-300 group-hover:opacity-100 group-hover:translate-y-0 text-xs uppercase tracking-wider">
                                @foreach($member->social_links as $platform => $url)
                                    @if($url)
                                        <li>
                                            <a href="{{ $platform === 'email' ? 'mailto:'.$url : $url }}"
                                               target="_blank" rel="noopener" data-no-barba
                                               class="hover:opacity-70 transition-opacity">
                                                {{ ucfirst($platform) }}
                                            </a>
                                        </li>
                                    @endif
                                @endforeach
                            </ul>
                        @endif
                    </div>
                    <div class="mt-5">
                        <h3 class="text-xl font-semibold leading-snug">{{ $member->getTranslation('name', app()->getLocale()) }}</h3>
                        <p class="text-sm text-[var(--color-mute)] mt-1">{{ $member->getTranslation('role', app()->getLocale()) }}</p>
                        @if($bio = $member->getTranslation('bio', app()->getLocale(), false))
                            <p class="text-sm leading-relaxed mt-3 text-[var(--color-mute)]">{{ $bio }}</p>
                        @endif
                    </div>
                </article>
            @endforeach
        </div>
    </section>

</div>
@endsection
