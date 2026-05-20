@php
    $current = app()->getLocale();
    $other   = $current === 'en' ? 'ar' : 'en';
    $otherUrl = LaravelLocalization::getLocalizedURL($other, null, [], true);
@endphp

<a href="{{ $otherUrl }}"
   class="text-xs tracking-[0.18em] uppercase font-medium px-3 py-2 rounded-full border hairline hover:bg-[var(--color-ink)] hover:text-[var(--color-paper)] transition-colors duration-300"
   data-no-barba
   data-cursor-hover
   aria-label="{{ __('site.nav.language') }}: {{ $other }}">
    {{ strtoupper($other) }}
</a>
