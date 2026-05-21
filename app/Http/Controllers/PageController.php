<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\PortfolioItem;
use App\Models\TeamMember;
use App\Models\Testimonial;
use Illuminate\Http\Request;

/**
 * Single controller for the static, content-driven pages of the site.
 *
 * Each method:
 *   1. Loads the published, ordered content for its section
 *   2. Returns a Blade view in `sections/<name>.blade.php`
 *
 * The Blade base layout wraps the section in
 *   <main data-barba="wrapper">
 *     @yield('section')   <-- contains <div data-barba="container" data-barba-namespace="...">
 *   </main>
 *
 * which Barba.js uses to swap section contents without a full page reload.
 */
class PageController extends Controller
{
    public function home(Request $request)
    {
        $featuredWork = PortfolioItem::published()->ordered()->take(4)->get();
        $clientLogos  = Client::published()->ordered()->take(8)->get();

        // Hero showcase: prefer explicitly-flagged hero items; fall back to
        // the first 5 published items by order so the collage is never empty.
        $heroShowcase = PortfolioItem::published()->heroFeatured()->ordered()->take(5)->get();
        if ($heroShowcase->isEmpty()) {
            $heroShowcase = PortfolioItem::published()->ordered()->take(5)->get();
        }

        // ?hero=grid|slider overrides the persistent config setting so the
        // two treatments can be A/B'd without a rebuild.
        $heroMode = strtolower((string) $request->query('hero',
            config('site.hero_showcase.mode', 'grid')));
        if (!\in_array($heroMode, ['grid', 'slider'], true)) {
            $heroMode = 'grid';
        }

        return view('sections.home', [
            'featuredWork' => $featuredWork,
            'heroShowcase' => $heroShowcase,
            'heroMode'     => $heroMode,
            'clientLogos'  => $clientLogos,
            'meta' => [
                'title'       => __('site.meta.home_title'),
                'description' => config('site.seo.description.'.app()->getLocale()),
            ],
        ]);
    }

    public function about()
    {
        return view('sections.about', [
            'stats' => config('site.stats'),
            'meta' => [
                'title'       => __('site.meta.about_title'),
                'description' => __('site.meta.about_description'),
            ],
        ]);
    }

    public function portfolio(Request $request)
    {
        $category = $request->query('category');

        $items = PortfolioItem::published()
            ->category($category)
            ->ordered()
            ->get();

        return view('sections.portfolio', [
            'items'      => $items,
            'categories' => config('site.portfolio_categories'),
            'current'    => $category ?: 'all',
            'meta' => [
                'title'       => __('site.meta.portfolio_title'),
                'description' => __('site.meta.portfolio_description'),
            ],
        ]);
    }

    public function team()
    {
        return view('sections.team', [
            'members' => TeamMember::published()->ordered()->get(),
            'meta' => [
                'title'       => __('site.meta.team_title'),
                'description' => __('site.meta.team_description'),
            ],
        ]);
    }

    public function clients()
    {
        return view('sections.clients', [
            'clients' => Client::published()->ordered()->get(),
            'meta' => [
                'title'       => __('site.meta.clients_title'),
                'description' => __('site.meta.clients_description'),
            ],
        ]);
    }

    public function testimonials()
    {
        return view('sections.testimonials', [
            'testimonials' => Testimonial::published()->ordered()->get(),
            'meta' => [
                'title'       => __('site.meta.testimonials_title'),
                'description' => __('site.meta.testimonials_description'),
            ],
        ]);
    }

    public function contact()
    {
        return view('sections.contact', [
            'meta' => [
                'title'       => __('site.meta.contact_title'),
                'description' => __('site.meta.contact_description'),
            ],
        ]);
    }
}
