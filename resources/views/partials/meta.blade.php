@php
    $locale       = app()->getLocale();
    $brand        = config('site.brand.name');
    $title        = ($meta['title'] ?? $brand) . (str_contains($meta['title'] ?? '', $brand) ? '' : config('site.seo.title_suffix'));
    $description  = $meta['description'] ?? (config('site.seo.description.'.$locale) ?? '');
    $ogImage      = asset(config('site.seo.og_image'));
    $canonical    = url()->current();
@endphp

<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<meta name="theme-color" content="#000000">
<meta name="format-detection" content="telephone=no">

<title>{{ $title }}</title>
<meta name="description" content="{{ $description }}">

<link rel="canonical" href="{{ $canonical }}">

{{-- hreflang for each supported locale --}}
@foreach(LaravelLocalization::getSupportedLocales() as $code => $properties)
    <link rel="alternate" hreflang="{{ $code }}"
          href="{{ LaravelLocalization::getLocalizedURL($code, null, [], true) }}">
@endforeach
<link rel="alternate" hreflang="x-default" href="{{ url('/'.config('site.default_locale')) }}">

{{-- Open Graph --}}
<meta property="og:type"        content="website">
<meta property="og:site_name"   content="{{ $brand }}">
<meta property="og:title"       content="{{ $title }}">
<meta property="og:description" content="{{ $description }}">
<meta property="og:url"         content="{{ $canonical }}">
<meta property="og:image"       content="{{ $ogImage }}">
<meta property="og:locale"      content="{{ $locale === 'ar' ? 'ar_SA' : 'en_US' }}">

{{-- Twitter --}}
<meta name="twitter:card"        content="summary_large_image">
<meta name="twitter:site"        content="{{ config('site.seo.twitter') }}">
<meta name="twitter:title"       content="{{ $title }}">
<meta name="twitter:description" content="{{ $description }}">
<meta name="twitter:image"       content="{{ $ogImage }}">

<meta name="csrf-token" content="{{ csrf_token() }}">
