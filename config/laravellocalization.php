<?php

return [

    // Only EN + AR for this project. Add more here later if needed.
    'supportedLocales' => [
        'en' => ['name' => 'English', 'script' => 'Latn', 'native' => 'English', 'regional' => 'en_US', 'direction' => 'ltr'],
        'ar' => ['name' => 'Arabic',  'script' => 'Arab', 'native' => 'العربية', 'regional' => 'ar_SA', 'direction' => 'rtl'],
    ],

    // If true, the browser's Accept-Language header is used to negotiate a locale on first hit.
    'useAcceptLanguageHeader' => true,

    // If true, the default locale (en) will NOT appear in the URL (e.g. /about vs /en/about).
    // We keep both prefixes (/en, /ar) so analytics and SEO are unambiguous.
    'hideDefaultLocaleInURL' => false,

    // Force redirect from non-localized URLs (/about) to localized ones (/en/about).
    'urlsIgnored' => ['/skipped', '/contact/store'],

    // Locale alias keys/values for "Did you mean?" type redirects.
    'localesMapping' => [],

    // Translate URL slugs in routes/translatable_routes.json (we don't translate slugs in Phase 1).
    'utf8suffix'     => '.utf8',

    // Order locales in the language switcher.
    'localesOrder' => ['en', 'ar'],

];
