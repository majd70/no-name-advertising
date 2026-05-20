# No Name Advertising — Project Plan

**Client:** No Name Advertising
**Stack:** Laravel + Blade + TailwindCSS + GSAP + Barba.js
**Concept:** Animated multi-route website where content transitions seamlessly between sections with URL changes — no full page reloads.

> **Phase 1 Scope (this build):** No admin panel. Content is managed via database seeders and config files.
> **Phase 2 (future):** An admin panel (Filament 3) will be added on top of the existing database structure — no rewrite needed.

---

## 1. Project Concept

The website behaves like a Single Page Application (SPA) but uses **real routes** for each section. When the user clicks a navigation item:

1. The current content animates out (fade, slide, mask, or creative transition).
2. The browser URL updates (e.g., `/about`, `/portfolio`, `/team`).
3. The new content animates in with a matching transition.
4. **No full page reload** — only the main content area changes; the navbar and footer stay persistent.
5. The transition feels intentional and premium, not jarring.

This is achieved using **Barba.js v2** for transitions + **GSAP** for animations, layered on top of Laravel Blade views.

---

## 2. Tech Stack

| Layer | Technology |
|-------|-----------|
| Backend | Laravel 11+ |
| PHP | 8.2+ |
| Database | MySQL 8.0+ |
| Templating | Blade |
| CSS | TailwindCSS 3+ (with RTL support) |
| Build Tool | Vite |
| Page Transitions | Barba.js v2 |
| Animation Engine | GSAP 3 + ScrollTrigger |
| Smooth Scroll | Lenis |
| Slider | Swiper.js |
| Lightbox | GLightbox |
| Text Animations | Splitting.js |
| Scroll Animations | AOS (Animate On Scroll) |
| 3D Hover | Vanilla-tilt.js |

---

## 3. Content Management Strategy (Phase 1)

Since there is no admin panel yet, content is structured so adding one later is effortless:

- **Database tables exist** for all dynamic content (portfolio, team, clients, testimonials, contact submissions).
- **Eloquent models** are created with translatable fields (AR/EN).
- **Database seeders** populate initial content. To update content, the developer edits the seeder and re-runs it, OR edits the database directly.
- **Images** are stored in `public/storage/` via Laravel's storage system.
- **Site-wide settings** (logo, contact info, social links) live in a `config/site.php` file for easy editing.

**When the admin panel is added later (Phase 2):**
- Install Filament 3
- Generate resources for the existing models
- No model changes, no migration rewrites, no controller changes
- The frontend keeps working exactly the same

---

## 4. Design System — Black & White Theme

| Element | Value |
|---------|-------|
| Primary | `#FFFFFF` (white), `#000000` (black) |
| Secondary | `#F5F5F5`, `#0A0A0A`, `#1A1A1A`, `#888888` |
| Accent (borders) | `#E5E5E5` |
| Heading Font (EN) | Inter / Satoshi / Manrope |
| Body Font (EN) | Inter / Plus Jakarta Sans |
| Arabic Font | Cairo / IBM Plex Sans Arabic / Tajawal |
| Image Treatment | B&W default → color on hover |
| Visual Style | Minimalist, oversized typography, generous whitespace |

---

## 5. Routes Structure

| Route | Section | URL |
|-------|---------|-----|
| `/` | Home / Hero | `/` |
| `/about` | About Us | `/about` |
| `/portfolio` | Portfolio | `/portfolio` |
| `/team` | Our Team | `/team` |
| `/clients` | Our Clients & Partners | `/clients` |
| `/testimonials` | Testimonials | `/testimonials` |
| `/contact` | Contact Us | `/contact` |

Bilingual prefix: `/en/about`, `/ar/about`.

---

## 6. Navigation & Transition Behavior

### Navigation Bar (Persistent)
- Fixed at the top, stays during transitions
- Logo on left, menu items center/right, language switcher on right
- Active state animates between items
- Mobile: animated hamburger → fullscreen overlay menu

### Page Transition Sequence
1. User clicks a nav item.
2. **Leave Animation** (current section):
   - Text masks out (Splitting.js + GSAP)
   - Images scale down or slide away
   - Background color may shift (white → black or vice versa)
3. **URL updates** via Barba.js (`history.pushState`).
4. **Enter Animation** (new section):
   - Custom entrance for each section
   - Hero: split-text reveal + parallax background
   - About: scroll-triggered fades + counters
   - Portfolio: grid items stagger-in
   - Team: cards slide up with tilt enabled
   - Testimonials: slider fade-in
   - Contact: form fields fade in sequentially
5. ScrollTrigger and other GSAP instances re-initialize after transition.

### Transition Variants (creative options)
- **Mask wipe** — black overlay sweeps across the screen revealing new content
- **Curtain reveal** — split horizontal panels open
- **Glitch / RGB shift** — quick distortion between sections
- **Logo bridge** — logo morphs and scales between transitions
- Pick one signature transition for the whole site to feel consistent.

---

## 7. Section Animation Details

### Home / Hero
- Animated headline (split-text character reveal)
- Marquee tagline scrolling horizontally
- Parallax background
- Magnetic CTA buttons (button follows cursor slightly on hover)
- Animated scroll indicator

### About Us
- Scroll-triggered fade & slide-ins
- Animated number counters (years of experience, projects done, clients)
- Image reveal masks (clip-path animations)

### Portfolio
- Filterable category buttons with animated underline
- Grid items with FLIP animation when filtering
- Image hover: B&W → color + slight zoom
- Click to open animated lightbox

### Our Team
- 3D tilt cards on hover (vanilla-tilt.js)
- Staggered grid entrance
- Photo transitions B&W → color on hover
- Social icons reveal on hover

### Our Clients & Partners
- Infinite scrolling logo marquee
- Grayscale logos → color on hover
- Two rows scrolling in opposite directions

### Testimonials
- Swiper.js slider with smooth fade transitions
- Large animated quote marks
- Auto-play with pause on hover

### Contact Us
- Animated form field focus states (label floats up)
- Map reveal animation on scroll
- Social icons with hover micro-animations
- Submit button morphs to success state

---

## 8. Database Models (Future-Ready)

Even without an admin panel, we build proper Eloquent models so the admin panel can plug in later.

| Model | Fields | Notes |
|-------|--------|-------|
| `PortfolioItem` | title, description, category, images, link, order | Translatable (AR/EN) |
| `TeamMember` | name, role, bio, photo, social_links (JSON), order | Translatable |
| `Client` | name, logo, website, order | Single language (logos) |
| `Testimonial` | name, role, company, quote, photo, order | Translatable |
| `ContactSubmission` | name, email, phone, message, created_at | Stored in DB; admin can view later |

Site-wide settings (logo path, contact info, social links) go in `config/site.php` for now. Later, they can be moved to a `Setting` model when admin panel is added.

---

## 9. Recommended Laravel Packages

| Package | Purpose |
|---------|---------|
| `spatie/laravel-translatable` | Multilingual database fields |
| `spatie/laravel-sitemap` | XML sitemap generation |
| `mcamara/laravel-localization` | URL-based locale switching (`/ar/`, `/en/`) |
| `intervention/image` | Image manipulation |

**Not installed yet (Phase 2):** `filamentphp/filament`, `spatie/laravel-permission`, `spatie/laravel-medialibrary`.

---

## 10. Frontend Requirements

- **Responsive:** Mobile (≤767px), Tablet (768–1024px), Desktop (≥1025px), Large (≥1440px)
- **Browsers:** Chrome, Firefox, Safari, Edge (last 2 versions)
- **Mobile:** iOS Safari 14+, Chrome Mobile, Samsung Internet
- **RTL Support:** Full Arabic layout (logical CSS properties, Tailwind RTL plugin)
- **Performance:** Lighthouse ≥ 90 desktop, ≥ 85 mobile
- **Animation:** 60fps target, GPU-accelerated, `prefers-reduced-motion` respected
- **Accessibility:** WCAG 2.1 AA, keyboard navigation, ARIA labels, focus states

---

## 11. Contact Form

- Form submits via standard Laravel POST route
- Validates input (name, email, phone, message)
- Sends email notification to admin email via Laravel Mail
- Stores submission in `contact_submissions` table for future admin panel inbox
- Honeypot + reCAPTCHA v3 spam protection
- Animated success state on submit

---

## 12. Implementation Phases

### Phase 1: Foundation (2–3 days)
- Laravel project setup
- TailwindCSS + Vite configuration
- Database migrations & Eloquent models
- Database seeders with sample content
- Routes & controllers
- Base Blade layout (navbar + footer persistent)
- Multilingual setup (AR/EN)

### Phase 2: Barba.js + GSAP Integration (3–4 days)
- Install and configure Barba.js v2
- Set up GSAP + ScrollTrigger
- Implement Lenis smooth scroll
- Build signature page transition
- Wire up navigation to trigger transitions
- Handle URL changes & browser back/forward buttons
- Re-init ScrollTrigger after each transition

### Phase 3: Section Development (7–10 days)
- Hero section with all animations
- About section with counters & scroll animations
- Portfolio with filtering & lightbox
- Team with tilt cards
- Clients with marquee
- Testimonials with Swiper
- Contact with form, validation, & email

### Phase 4: Polish, QA & Optimization (3–4 days)
- Cross-browser testing
- Mobile responsiveness
- Animation performance tuning
- SEO meta tags, sitemap, schema markup
- Accessibility audit
- `prefers-reduced-motion` fallbacks
- Image optimization & lazy loading
- Final QA pass

### Future Phase 5: Admin Panel (Not in this build)
- Install Filament 3
- Generate resources for existing models
- Add roles/permissions
- Site settings management
- Contact submissions inbox

---

## 13. Folder Structure (High Level)

```
no-name-advertising/
├── app/
│   ├── Http/Controllers/     # Section controllers
│   ├── Mail/                 # Contact form mailable
│   └── Models/               # PortfolioItem, TeamMember, Client, Testimonial, ContactSubmission
├── config/
│   └── site.php              # Site-wide settings (logo, contact info, social links)
├── database/
│   ├── migrations/
│   └── seeders/              # Initial content seeders
├── resources/
│   ├── css/
│   │   └── app.css           # Tailwind + custom CSS
│   ├── js/
│   │   ├── app.js            # Main entry
│   │   ├── barba.js          # Barba.js setup & transitions
│   │   ├── animations/       # GSAP animation modules per section
│   │   │   ├── hero.js
│   │   │   ├── about.js
│   │   │   ├── portfolio.js
│   │   │   └── ...
│   │   └── lib/              # Lenis, custom cursor, etc.
│   ├── views/
│   │   ├── layouts/
│   │   │   └── app.blade.php # Persistent navbar + footer
│   │   ├── partials/
│   │   │   ├── navbar.blade.php
│   │   │   └── footer.blade.php
│   │   └── sections/
│   │       ├── home.blade.php
│   │       ├── about.blade.php
│   │       └── ...
├── routes/
│   └── web.php
└── public/
    └── storage/              # Uploaded images
```

---

## 14. Client-Provided Assets

- All text content (Arabic + English)
- Portfolio images (high-resolution)
- Team member photos
- Client/partner logos (vector preferred)
- Company logo (SVG)
- Brand guidelines (optional)
- Social media links
- Contact details
- Testimonials (with client permission)

---

## 15. Out of Scope (Phase 1)

- **Admin panel** *(planned for Phase 2 — Filament 3)*
- User accounts / login for visitors
- E-commerce functionality
- Blog / CMS articles
- Booking system
- Payment integration
- Mobile native app

---

## Summary

This is a **Laravel-powered, animation-driven, multi-route SPA-feel website** with:
- Persistent navbar & footer
- URL-changing section transitions (no page reloads)
- Black & white minimalist aesthetic
- Bilingual Arabic/English support
- Content managed via seeders & config (admin panel coming in Phase 2)
- Database structure ready for future admin panel — no rewrite needed
- Premium animation experience using GSAP + Barba.js
