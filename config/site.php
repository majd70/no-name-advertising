<?php

/**
 * Site-wide settings.
 *
 * In Phase 1 (no admin panel) this file is the single source of truth for:
 * - Brand identity (logo, name, tagline)
 * - Contact info (email, phone, address)
 * - Social links
 * - Default SEO defaults
 *
 * Phase 2: These values can be migrated to a `Setting` model managed in Filament
 * without changing any of the consumers — keep accessors helper-shaped.
 */

return [

    /*
    |--------------------------------------------------------------------------
    | Brand
    |--------------------------------------------------------------------------
    */
    'brand' => [
        'name'     => 'No Name Advertising',
        // Full name everywhere — keep `short` to avoid breaking partials that
        // already reference brand.short (navbar, footer, mobile-menu, loader).
        'short'    => 'No Name Advertising',
        'tagline'  => [
            'en' => 'A creative studio without a name. Work that needs no introduction.',
            'ar' => 'استوديو إبداعي بلا اسم. أعمال لا تحتاج إلى تقديم.',
        ],
        // Path is relative to /public OR a URL. SVG inline preferred.
        // All asset paths resolve via asset(); SVG files live in public/images/.
        'logo'      => 'images/logo.svg',
        'logo_dark' => 'images/logo-dark.svg',
        'favicon'   => 'favicon.ico',           // Laravel ships a default favicon.ico
    ],

    /*
    |--------------------------------------------------------------------------
    | Contact details
    |--------------------------------------------------------------------------
    */
    'contact' => [
        'email'           => env('CONTACT_ADMIN_EMAIL', 'hello@nonameadvertising.test'),
        'phone'           => '+966 50 000 0000',
        'phone_display'   => '+966 50 000 0000',
        'whatsapp'        => '+966500000000',
        'address' => [
            'en' => '12 Studio Lane, Riyadh 11564, Saudi Arabia',
            'ar' => '12 شارع الاستوديو، الرياض 11564، المملكة العربية السعودية',
        ],
        // Optional: Google Maps embed src or coordinates.
        'map_embed' => 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d28912.343634573323!2d46.6753!3d24.7136!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zMjTCsDQyJzQ4LjkiTiA0NsKwNDAnMzEuMSJF!5e0!3m2!1sen!2s!4v1700000000000',
        'coords'    => ['lat' => 24.7136, 'lng' => 46.6753],
    ],

    /*
    |--------------------------------------------------------------------------
    | Social links — keys must match the icon name in the navbar partial.
    |--------------------------------------------------------------------------
    */
    'social' => [
        'instagram' => 'https://instagram.com/nonameadvertising',
        'linkedin'  => 'https://linkedin.com/company/nonameadvertising',
        'x'         => 'https://x.com/nonameadvertising',
        'behance'   => 'https://behance.net/nonameadvertising',
        'youtube'   => null,
        'tiktok'    => null,
    ],

    /*
    |--------------------------------------------------------------------------
    | About stats — displayed as animated counters on /about.
    |--------------------------------------------------------------------------
    */
    'stats' => [
        ['key' => 'years',    'value' => 12,  'label' => ['en' => 'Years',    'ar' => 'سنوات']],
        ['key' => 'projects', 'value' => 240, 'label' => ['en' => 'Projects', 'ar' => 'مشروع']],
        ['key' => 'clients',  'value' => 80,  'label' => ['en' => 'Clients',  'ar' => 'عميل']],
        ['key' => 'awards',   'value' => 27,  'label' => ['en' => 'Awards',   'ar' => 'جائزة']],
    ],

    /*
    |--------------------------------------------------------------------------
    | SEO defaults — per-route overrides happen in the controllers / views.
    |--------------------------------------------------------------------------
    */
    'seo' => [
        'title_suffix' => ' — No Name Advertising',
        'description'  => [
            'en' => 'A bilingual creative studio building brand systems, campaigns, films, and digital products. Based in Riyadh, working everywhere.',
            'ar' => 'استوديو إبداعي ثنائي اللغة يبني أنظمة العلامات والحملات والأفلام والمنتجات الرقمية. مقرنا الرياض، ونعمل في كل مكان.',
        ],
        'og_image'   => 'images/og-default.svg',
        'twitter'    => '@nonameadvertising',
    ],

    /*
    |--------------------------------------------------------------------------
    | reCAPTCHA v3 — used on the contact form.
    |--------------------------------------------------------------------------
    */
    'recaptcha' => [
        'enabled'    => (bool) env('RECAPTCHA_SECRET_KEY'),
        'site_key'   => env('RECAPTCHA_SITE_KEY'),
        'secret_key' => env('RECAPTCHA_SECRET_KEY'),
        'threshold'  => 0.5,
    ],

    /*
    |--------------------------------------------------------------------------
    | Locales — used by routes, language switcher and SEO hreflang.
    |--------------------------------------------------------------------------
    */
    'locales' => [
        'en' => ['name' => 'English',  'native' => 'English', 'dir' => 'ltr'],
        'ar' => ['name' => 'Arabic',   'native' => 'العربية', 'dir' => 'rtl'],
    ],
    'default_locale' => 'en',

    /*
    |--------------------------------------------------------------------------
    | Hero showcase — the visual treatment of the work strip in the hero.
    |
    |  mode = 'grid'   → asymmetric collage of 5 tiles, gentle float
    |  mode = 'slider' → single image crossfading slowly through 5 works
    |
    | The mode can be overridden per-request with ?hero=grid|slider for
    | quick A/B comparison without rebuilding.
    |--------------------------------------------------------------------------
    */
    'hero_showcase' => [
        'mode' => env('HERO_SHOWCASE_MODE', 'grid'),

        // Used only when no PortfolioItem records are flagged (or any exist).
        // Each entry: ['url' => '...', 'label' => '...']
        'fallback_images' => [],

        // The slug of the PortfolioItem whose tile in the grid mode should
        // get an interactive 3D tilt-on-hover effect (perspective + rotateX/Y
        // following the cursor). Set to null to disable.
        'tilt_3d_slug' => 'aurora-brand-system',
    ],

    /*
    |--------------------------------------------------------------------------
    | Portfolio categories — keys used to filter the portfolio grid.
    | Mirror the values used in PortfolioItem.category.
    |--------------------------------------------------------------------------
    */
    'portfolio_categories' => [
        'all'      => ['en' => 'All',       'ar' => 'الكل'],
        'branding' => ['en' => 'Branding',  'ar' => 'هوية'],
        'campaign' => ['en' => 'Campaign',  'ar' => 'حملة'],
        'web'      => ['en' => 'Web',       'ar' => 'ويب'],
        'film'     => ['en' => 'Film',      'ar' => 'فيلم'],
    ],

];
