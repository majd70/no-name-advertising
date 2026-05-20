<footer class="bg-[var(--color-ink)] text-[var(--color-paper)] relative overflow-hidden" data-footer data-spotlight>
    {{-- Cursor-following spotlight (desktop only — see lib/spotlight.js) --}}
    <div aria-hidden="true" class="spotlight-layer pointer-events-none absolute inset-0"></div>
    <div class="container-x py-20 lg:py-28 grid gap-12 lg:grid-cols-12 relative z-10">

        {{-- Brand block --}}
        <div class="lg:col-span-5 space-y-6">
            <a href="{{ route('home') }}" class="font-display font-extrabold tracking-tight text-3xl leading-none">
                {{ config('site.brand.short') }}<span aria-hidden="true">.</span>
            </a>
            <p class="text-white/70 max-w-md text-lg leading-snug">{{ __('site.footer.tagline') }}</p>
            <p class="text-white/60 text-sm leading-relaxed">{{ config('site.contact.address.'.app()->getLocale()) }}</p>
        </div>

        {{-- Navigation links --}}
        <div class="lg:col-span-3 space-y-4">
            <h3 class="eyebrow text-white/50">{{ __('site.footer.navigation') }}</h3>
            <ul class="space-y-2 text-base">
                @foreach(['home','about','portfolio','team','clients','testimonials','contact'] as $r)
                    <li>
                        <a href="{{ route($r) }}"
                           data-nav-link data-route="{{ $r }}"
                           class="hover:opacity-60 transition-opacity">
                            {{ __('site.nav.'.$r) }}
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>

        {{-- Studio + social --}}
        <div class="lg:col-span-4 space-y-4">
            <h3 class="eyebrow text-white/50">{{ __('site.footer.studio') }}</h3>
            <ul class="space-y-2 text-base">
                <li>
                    <a href="mailto:{{ config('site.contact.email') }}" data-no-barba class="hover:opacity-60 transition-opacity">
                        {{ config('site.contact.email') }}
                    </a>
                </li>
                <li>
                    <a href="tel:{{ preg_replace('/\s/', '', config('site.contact.phone')) }}" data-no-barba class="hover:opacity-60 transition-opacity">
                        {{ config('site.contact.phone_display') }}
                    </a>
                </li>
            </ul>
            <h3 class="eyebrow text-white/50 pt-4">{{ __('site.footer.follow') }}</h3>
            <ul class="flex flex-wrap gap-x-4 gap-y-2 text-base">
                @foreach(['instagram','linkedin','x','behance','youtube','tiktok'] as $platform)
                    @if($url = config('site.social.'.$platform))
                        <li>
                            <a href="{{ $url }}" target="_blank" rel="noopener" data-no-barba class="capitalize hover:opacity-60 transition-opacity">
                                {{ $platform }}
                            </a>
                        </li>
                    @endif
                @endforeach
            </ul>
        </div>
    </div>

    <div class="border-t border-white/10 relative z-10">
        <div class="container-x py-6 flex flex-wrap items-center justify-between gap-2 text-xs text-white/50">
            <span>© {{ now()->year }} {{ config('site.brand.name') }}. {{ __('site.footer.rights') }}</span>
            <span>{{ __('site.footer.colophon') }}</span>
        </div>
    </div>
</footer>
