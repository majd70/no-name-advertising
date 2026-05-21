@php
    // Testimonials merged into /clients — see navbar.blade.php.
    $navItems = [
        ['name' => 'home', 'route' => 'home'],
        ['name' => 'about', 'route' => 'about'],
        ['name' => 'portfolio', 'route' => 'portfolio'],
        ['name' => 'team', 'route' => 'team'],
        ['name' => 'clients', 'route' => 'clients'],
        ['name' => 'contact', 'route' => 'contact'],
    ];
@endphp

<div id="mobile-menu"
     class="fixed inset-0 z-[99] bg-[var(--color-ink)] text-[var(--color-paper)] pointer-events-none opacity-0 transition-opacity duration-300"
     data-mobile-menu
     aria-hidden="true">
    <div class="h-full w-full flex flex-col">
        <div class="container-x flex items-center justify-between py-5">
            <span class="font-display font-extrabold tracking-tight text-xl">{{ config('site.brand.short') }}<span aria-hidden="true">.</span></span>
            <button type="button" class="p-2 -me-2" data-menu-close>
                <span class="sr-only">{{ __('site.nav.close') }}</span>
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                    <path d="M6 6 18 18 M18 6 6 18" stroke-linecap="round"/>
                </svg>
            </button>
        </div>

        <nav class="flex-1 grid place-items-center" aria-label="{{ __('site.nav.menu') }}">
            <ul class="text-center space-y-4 font-display font-extrabold text-5xl sm:text-6xl tracking-tight leading-none">
                @foreach($navItems as $i => $item)
                    <li class="overflow-hidden">
                        <a href="{{ route($item['route']) }}"
                           data-menu-item
                           data-nav-link
                           data-route="{{ $item['route'] }}"
                           class="inline-block translate-y-full opacity-0 will-change-transform hover:opacity-60 transition-opacity">
                            {{ __('site.nav.'.$item['name']) }}
                        </a>
                    </li>
                @endforeach
            </ul>
        </nav>

        <div class="container-x py-6 flex flex-wrap items-center justify-between gap-4 text-sm opacity-80">
            <a href="mailto:{{ config('site.contact.email') }}" data-no-barba>{{ config('site.contact.email') }}</a>
            <div class="flex items-center gap-4">
                @foreach(['instagram','linkedin','x','behance'] as $platform)
                    @if($url = config('site.social.'.$platform))
                        <a href="{{ $url }}" target="_blank" rel="noopener" class="capitalize">{{ $platform }}</a>
                    @endif
                @endforeach
            </div>
        </div>
    </div>
</div>
