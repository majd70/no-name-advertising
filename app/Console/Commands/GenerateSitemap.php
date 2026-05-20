<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Spatie\Sitemap\Sitemap;
use Spatie\Sitemap\Tags\Url;

class GenerateSitemap extends Command
{
    protected $signature   = 'sitemap:generate';
    protected $description = 'Generate sitemap.xml at public/sitemap.xml for the public-facing routes (EN + AR)';

    public function handle(): int
    {
        $sitemap = Sitemap::create();
        $routes  = ['home', 'about', 'portfolio', 'team', 'clients', 'testimonials', 'contact'];

        foreach (['en', 'ar'] as $locale) {
            foreach ($routes as $name) {
                $url = url('/'.$locale.($name === 'home' ? '' : '/'.$name));
                $sitemap->add(
                    Url::create($url)
                        ->setLastModificationDate(now())
                        ->setChangeFrequency(Url::CHANGE_FREQUENCY_MONTHLY)
                        ->setPriority($name === 'home' ? 1.0 : 0.8)
                );
            }
        }

        $sitemap->writeToFile(public_path('sitemap.xml'));
        $this->info('Sitemap written: '.public_path('sitemap.xml'));

        return self::SUCCESS;
    }
}
