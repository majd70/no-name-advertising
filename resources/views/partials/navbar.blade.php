@php
    /** @var string $currentRoute */
    $currentRoute = request()->route()?->getName();
    // Testimonials section was merged into the Clients page, so it no
    // longer needs its own top-level nav slot.
    $navItems = [
        ['name' => 'home',         'route' => 'home'],
        ['name' => 'about',        'route' => 'about'],
        ['name' => 'portfolio',    'route' => 'portfolio'],
        ['name' => 'team',         'route' => 'team'],
        ['name' => 'clients',      'route' => 'clients'],
        ['name' => 'contact',      'route' => 'contact'],
    ];
@endphp

<header id="site-navbar"
        class="fixed top-0 inset-x-0 z-[100] bg-white/80 backdrop-blur-md transition-all duration-300 ease-out"
        data-navbar>

    {{-- Hairline divider revealed on scroll --}}
    <div class="absolute inset-x-0 bottom-0 h-px bg-[var(--color-line)] opacity-0 transition-opacity duration-300" data-navbar-border></div>

    <nav class="container-x flex items-center justify-between py-5 lg:py-7 transition-[padding] duration-300 ease-out" aria-label="{{ __('site.nav.menu') }}" data-navbar-inner>
        {{-- Logo (text-only mark — replace with SVG in public/images/logo.svg) --}}
        <a href="{{ route('home') }}" class="font-display font-extrabold tracking-tight text-xl lg:text-2xl leading-none">
            {{ config('site.brand.short') }}<span aria-hidden="true">.</span>
        </a>

        {{-- Desktop nav --}}
        <ul class="hidden lg:flex items-center gap-10 text-sm" data-nav-list>
            @foreach($navItems as $item)
                <li>
                    <a href="{{ route($item['route']) }}"
                       data-nav-link
                       data-route="{{ $item['route'] }}"
                       class="magnetic-soft nav-link relative inline-flex items-center pb-1 hover:text-[var(--color-ink)] {{ $currentRoute === $item['route'] ? 'is-active' : 'text-[var(--color-mute)]' }}">
                        <span class="nav-link__dot" aria-hidden="true"></span>
                        <span class="nav-link__label">{{ __('site.nav.'.$item['name']) }}</span>
                        <span class="nav-underline pointer-events-none absolute inset-x-0 -bottom-0.5 h-px origin-{{ app()->getLocale() === 'ar' ? 'right' : 'left' }} bg-current"></span>
                    </a>
                </li>
            @endforeach
        </ul>

        <div class="flex items-center gap-4">
            @include('partials.language-switcher')

            {{-- Mobile hamburger --}}
            <button type="button"
                    class="lg:hidden inline-flex flex-col gap-1.5 p-2 -me-2"
                    aria-controls="mobile-menu"
                    aria-expanded="false"
                    data-menu-toggle
                   >
                <span class="sr-only">{{ __('site.nav.menu') }}</span>
                <span class="block h-px w-6 bg-current transition-transform duration-300"></span>
                <span class="block h-px w-6 bg-current transition-transform duration-300"></span>
            </button>
        </div>
    </nav>
</header>
