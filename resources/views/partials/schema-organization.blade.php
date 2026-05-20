@php
    $org = [
        '@context' => 'https://schema.org',
        '@type'    => 'Organization',
        'name'     => config('site.brand.name'),
        'url'      => url('/'),
        'logo'     => asset(config('site.brand.logo')),
        'description' => config('site.seo.description.'.app()->getLocale()),
        'sameAs'   => array_values(array_filter([
            config('site.social.instagram'),
            config('site.social.linkedin'),
            config('site.social.x'),
            config('site.social.behance'),
            config('site.social.youtube'),
            config('site.social.tiktok'),
        ])),
        'contactPoint' => [
            '@type'       => 'ContactPoint',
            'email'       => config('site.contact.email'),
            'telephone'   => config('site.contact.phone'),
            'contactType' => 'customer service',
            'areaServed'  => 'Worldwide',
            'availableLanguage' => ['en', 'ar'],
        ],
    ];
@endphp
<script type="application/ld+json">{!! json_encode($org, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
