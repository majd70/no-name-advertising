# No Name Advertising — Bilingual Animated Portfolio (Phase 1)

A Laravel-powered bilingual (EN / AR) portfolio site for a creative advertising agency.
Acts like a single-page app — every nav click changes the URL and the visible section animates
in and out — but **uses real Laravel routes** behind the scenes (no SPA framework, no API layer).

> **Phase 1** = no admin panel. Content is managed via database seeders + `config/site.php`.
> **Phase 2** (later) = add Filament 3 on top of the existing tables. No model or migration
> rewrites should be needed.

---

## Stack

| Layer            | Choice |
|------------------|--------|
| Backend          | Laravel 12 (PHP 8.2+) |
| Database         | MySQL 8 (XAMPP-friendly) |
| Templating       | Blade |
| CSS              | TailwindCSS 4 (`@theme` in CSS, native RTL via logical utilities) |
| Build            | Vite 7 |
| Page transitions | Barba.js v2 |
| Animation        | GSAP 3 + ScrollTrigger + Flip |
| Smooth scroll    | Lenis |
| Slider           | Swiper |
| Lightbox         | GLightbox |
| Text reveal      | Splitting.js |
| Scroll reveal    | AOS |
| 3D hover         | vanilla-tilt |

Composer packages: `spatie/laravel-translatable`, `spatie/laravel-sitemap`,
`mcamara/laravel-localization`, `intervention/image`.

---

## Quick start

```bash
# 1. Install deps
composer install
npm install

# 2. Env + key
cp .env.example .env
php artisan key:generate

# 3. Database (make sure XAMPP MySQL is running; DB is named `no-name-advertising`)
#    create the DB with phpMyAdmin or:
#    mysql -u root -e "CREATE DATABASE \`no-name-advertising\` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
php artisan migrate --seed

# 4. Storage symlink (so seeded images & uploads resolve under /storage)
php artisan storage:link

# 5. Run (dev)  --- pick any free port; 8000 is already used on this XAMPP box
php artisan serve --port=9000
npm run dev          # in a second terminal

# 5b. Run (prod build)
npm run build

# 6. Visit
#    http://127.0.0.1:9000/        -> redirects to /en or /ar based on browser
#    http://127.0.0.1:9000/en      -> English
#    http://127.0.0.1:9000/ar      -> Arabic (RTL)
```

---

## How content is managed (Phase 1)

Until the admin panel is added, all content is driven from two sources:

### 1. `config/site.php`
Brand identity, contact info, social links, SEO defaults, animated `stats`, portfolio
filter categories, and reCAPTCHA keys. Edit and reload — no DB write needed.

### 2. Database seeders (in `database/seeders/`)
Translatable content lives in the DB. To change copy, images, or order:

| Section      | Edit this file                          | Re-seed                              |
|--------------|-----------------------------------------|--------------------------------------|
| Portfolio    | `database/seeders/PortfolioSeeder.php`  | `php artisan db:seed --class=PortfolioSeeder` |
| Team         | `database/seeders/TeamSeeder.php`       | `php artisan db:seed --class=TeamSeeder` |
| Clients      | `database/seeders/ClientSeeder.php`     | `php artisan db:seed --class=ClientSeeder` |
| Testimonials | `database/seeders/TestimonialSeeder.php`| `php artisan db:seed --class=TestimonialSeeder` |
| All          |                                          | `php artisan db:seed`                |

Seeders use `updateOrCreate(['slug' => …])`, so re-running them updates existing rows
instead of duplicating. Nuclear option: `php artisan migrate:fresh --seed`.

### 3. Direct DB editing
Open the `no-name-advertising` MySQL DB in phpMyAdmin and edit the JSON cells of
`portfolio_items`, `team_members`, etc. The JSON columns hold `{"en": "...", "ar": "..."}`.

### 4. Image assets
Currently the seeders point to external placeholder URLs (`picsum.photos`,
`dummyimage.com`). To use real images:

1. Put files under `storage/app/public/<section>/your-file.jpg`
2. Either:
   - Set the DB column directly to the relative path (e.g. `portfolio/aurora-1.jpg`), or
   - Edit the seeder and re-run it.

The model helpers (`coverUrl()`, `photoUrl()`, `logoUrl()`) automatically detect whether
the stored value is a full URL or a `storage/`-relative path.

### 5. Translations (UI strings)
- `lang/en/site.php` — English copy
- `lang/ar/site.php` — Arabic copy

Add a key to both, reference with `__('site.your.key')` in Blade.

---

## Project structure (relevant bits)

```
app/
├── Console/Commands/GenerateSitemap.php
├── Http/
│   ├── Controllers/PageController.php   # one controller, one method per section
│   ├── Controllers/ContactController.php
│   ├── Middleware/SecurityHeaders.php   # CSP / HSTS / X-Frame-Options
│   └── Requests/StoreContactRequest.php # validation + reCAPTCHA v3
├── Mail/ContactSubmissionReceived.php
└── Models/
    ├── PortfolioItem.php   (translatable: title, description)
    ├── TeamMember.php      (translatable: name, role, bio)
    ├── Client.php
    ├── Testimonial.php     (translatable: name, role, company, quote)
    └── ContactSubmission.php

config/
├── site.php                  # brand, contact, social, SEO, recaptcha, locales, stats
└── laravellocalization.php   # only en + ar enabled

resources/
├── css/app.css               # Tailwind 4 @theme + components (B&W palette)
├── js/
│   ├── app.js                # main entry, page-loader, init wiring
│   ├── barba.js              # signature page transition + per-namespace dispatch
│   ├── lenis.js              # smooth scroll bridge to GSAP ticker
│   ├── animations/           # one module per section, each exports init(container)
│   │   ├── hero.js
│   │   ├── about.js
│   │   ├── portfolio.js
│   │   ├── team.js
│   │   ├── clients.js
│   │   ├── testimonials.js
│   │   └── contact.js
│   └── lib/
│       ├── navbar.js         # sticky shrink + show/hide on scroll
│       ├── cursor.js         # animated cursor (desktop only)
│       ├── mobile-menu.js    # fullscreen overlay menu
│       ├── scroll-progress.js
│       ├── magnetic.js       # CTA button cursor magnetism
│       └── marquee.js        # auto-speed marquee
└── views/
    ├── layouts/app.blade.php # persistent navbar + footer + barba wrapper
    ├── partials/             # navbar, footer, meta, schema-organization, page-loader, mobile-menu, language-switcher
    └── sections/             # one Blade per route, each in a data-barba="container"

routes/web.php                # localized group (/en, /ar) with mcamara middleware
```

---

## Page transition behaviour

The signature transition (`barba.js → name: 'signature-sweep'`):

1. **Leave** — a fixed black overlay sweeps up from the bottom (`yPercent: 100 → 0`).
2. Barba swaps the `<div data-barba="container">` for the new section's HTML.
3. **Enter** — Lenis scroll resets to 0, Splitting/AOS re-run on the new DOM, the new
   namespace's `init()` runs, ScrollTrigger refreshes, then the overlay sweeps off the
   top (`yPercent: 0 → -100`).
4. URL is updated by Barba's built-in history handling. Browser back/forward replays the
   same transition in reverse.

Excluded from Barba (full page reload): the language switcher, `mailto:`, `tel:`,
`target="_blank"`, anchors (`#…`), and anything with `data-no-barba`.

Each animation module owns:
- A `init(container)` function that returns a cleanup function.
- The cleanup function is called on `leave` so old ScrollTriggers, Swipers, GLightboxes
  and `vanilla-tilt` instances get destroyed cleanly.

`gsap.context(() => …, root)` scopes all GSAP tweens/triggers so `ctx.revert()` removes
them all in one call.

---

## Contact form

`POST /{locale}/contact` → `ContactController@store`:

- Validated by `StoreContactRequest`
- Honeypot (`website` field must be empty)
- reCAPTCHA v3 verified when `RECAPTCHA_SECRET_KEY` is set in `.env` (skipped in local dev)
- Rate-limited to **5 / hour / IP** via the route's `throttle:5,60` middleware
- Saves to `contact_submissions` (for the future admin inbox)
- Emails `CONTACT_ADMIN_EMAIL` using the `ContactSubmissionReceived` Mailable
- Responds JSON when called via `fetch()` (the front-end animation morphs the submit
  button into a success state); otherwise redirects back with `session('contact_success')`.

To enable reCAPTCHA in production, set:

```
RECAPTCHA_SITE_KEY=...
RECAPTCHA_SECRET_KEY=...
```

---

## SEO

- Per-route `<title>` + meta description from `controllers → meta` array + lang files
- Open Graph + Twitter Card tags in `partials/meta.blade.php`
- `hreflang` alternates for `/en` and `/ar` plus `x-default`
- Schema.org `Organization` JSON-LD in `partials/schema-organization.blade.php`
- `robots.txt` referencing `/sitemap.xml`
- Generate / regenerate sitemap: `php artisan sitemap:generate` (writes `public/sitemap.xml`)

---

## Accessibility & performance

- `prefers-reduced-motion` globally suppresses animations (CSS + JS checks)
- Skip link to `#main` (visible on focus)
- Focus rings on all interactive elements
- `aria-hidden`/`aria-expanded`/`aria-controls` on the mobile menu
- `aria-pressed` on portfolio filter buttons
- All `<img>` tags use `loading="lazy"` + `decoding="async"`
- B&W default → color hover is GPU-accelerated (`filter: grayscale`)
- 60fps animations only (transform / opacity), no layout thrash inside RAF
- GSAP `gsap.ticker.lagSmoothing(0)` keeps Lenis + ScrollTrigger in sync

---

## Phase 2 — adding the admin panel later

When you're ready for Filament:

```bash
composer require filament/filament:"^3" -W
php artisan filament:install --panels
php artisan make:filament-user
php artisan make:filament-resource PortfolioItem --generate
php artisan make:filament-resource TeamMember    --generate
php artisan make:filament-resource Client        --generate
php artisan make:filament-resource Testimonial   --generate
php artisan make:filament-resource ContactSubmission --generate
```

No model or migration changes required. The translatable columns work with the
`Spatie\Translatable\Translatable` plugin for Filament.

Other Phase-2 tasks: move `config/site.php` into a `Setting` model, add
`spatie/laravel-permission` for roles, and (optionally) `spatie/laravel-medialibrary` for
proper image uploads.

---

## Security checklist (already in)

- ✅ CSRF on the contact form (Laravel default + meta tag)
- ✅ Rate-limited contact endpoint (5/hour/IP)
- ✅ Honeypot field
- ✅ reCAPTCHA v3 hook
- ✅ Form Request validation
- ✅ `SecurityHeaders` middleware (X-Frame-Options, X-Content-Type-Options,
  Referrer-Policy, Permissions-Policy, HSTS when HTTPS, CSP when non-local)

Before going to production, audit the CSP allow-list in `SecurityHeaders.php`.

---

## Heads-up about leaked `.env`

The `.env` that originally lived in this folder was copied from another project (Zadwork /
Champ Group / meea) and contained **live AWS, Firebase, Gmail, and Telegram credentials**.
That `.env` has been rewritten clean, but those upstream credentials should be **rotated**
since they sat in version-controllable files. See `.env.example` for the new shape.
