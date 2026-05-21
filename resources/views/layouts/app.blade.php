<!doctype html>
<html lang="{{ app()->getLocale() }}"
      dir="{{ LaravelLocalization::getCurrentLocaleDirection() ?? (app()->getLocale() === 'ar' ? 'rtl' : 'ltr') }}">
<head>
    @include('partials.meta', ['meta' => $meta ?? []])

    {{-- Preload critical fonts (Google Fonts) --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&family=Cairo:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">

    <link rel="icon" href="{{ asset(config('site.brand.favicon')) }}">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @if(config('site.recaptcha.enabled'))
        <script src="https://www.google.com/recaptcha/api.js?render={{ config('site.recaptcha.site_key') }}" defer></script>
    @endif

    {{-- Schema.org Organization (Step 13) --}}
    @include('partials.schema-organization')
</head>
<body class="bg-[var(--color-paper)] text-[var(--color-ink)] antialiased">

{{-- Site-wide ambient sparkle layer — fixed over the viewport with
     pointer-events: none, so the twinkles glint over the whole page
     like dust catching light, without ever blocking clicks. Below the
     navbar / loader / modal layers (which sit at z >= 100). --}}
<div class="site-sparkle-bg hidden md:block fixed inset-0 z-[40] pointer-events-none"
     data-sparkles="ambient" data-sparkles-intensity="default" aria-hidden="true"></div>

{{-- ─────────────────────────────────────────────────────────
     Page loader — covers the screen on first paint then fades.
     Removed by GSAP in resources/js/app.js once everything is ready.
     ───────────────────────────────────────────────────────── --}}
@include('partials.page-loader')

{{-- Top scroll-progress indicator --}}
<div class="scroll-progress" id="scroll-progress" aria-hidden="true"></div>

{{-- ─── PERSISTENT NAVBAR ─── outside Barba wrapper so it never reloads --}}
@include('partials.navbar')

{{-- Fullscreen mobile menu (also persistent — content of the panel is static) --}}
@include('partials.mobile-menu')

{{-- ─── DYNAMIC AREA ─── Barba.js swaps the inner container on navigation --}}
<main id="main" data-barba="wrapper">
    @yield('section')
</main>

{{-- ─── PERSISTENT FOOTER ─── --}}
@include('partials.footer')

{{-- Skip link, only visible on focus (a11y) --}}
<a href="#main" class="sr-only-focusable fixed top-2 start-2 bg-black text-white px-3 py-2 z-[10001]">
    {{ __('site.nav.menu') }} ↓
</a>

</body>
</html>
