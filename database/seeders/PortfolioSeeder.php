<?php

namespace Database\Seeders;

use App\Models\PortfolioItem;
use Illuminate\Database\Seeder;

/**
 * Image strategy:
 *   - When cover_image is set, the file at storage/app/public/<path> is
 *     served (via the public/storage symlink).
 *   - When NULL, PortfolioItem::coverUrl() returns a generated B&W SVG
 *     placeholder labelled with the item title.
 *   - Real images currently live in storage/app/public/portfolio/ (seeded
 *     from the project-root image-seeding/ folder).
 */
class PortfolioSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            [
                'slug'        => 'aurora-brand-system',
                'title'       => ['en' => 'Aurora — Brand System',  'ar' => 'أورورا — نظام علامة تجارية'],
                'description' => ['en' => 'A full identity redesign for a Riyadh-based fintech startup, blending serif geometry with motion-first principles.', 'ar' => 'إعادة تصميم كاملة لهوية شركة فينتك ناشئة في الرياض، تجمع بين الهندسة والحركة.'],
                'category'    => 'branding',
                'client_name' => 'Aurora Capital',
                'year'        => 2025,
                'cover_image' => 'portfolio/3d.jpg',
                'images'      => null,
                'link'        => null,
                'order'       => 1,
                'is_hero_featured' => true,
            ],
            [
                'slug'        => 'mira-campaign',
                'title'       => ['en' => 'MIRA — Print Campaign', 'ar' => 'ميرا — حملة مطبوعات'],
                'description' => ['en' => 'A six-piece editorial campaign exploring scale, restraint, and the weight of white space.', 'ar' => 'حملة تحريرية مكوّنة من ستة أعمال تستكشف الحجم والانضباط البصري.'],
                'category'    => 'campaign',
                'client_name' => 'MIRA Cosmetics',
                'year'        => 2025,
                'cover_image' => 'portfolio/470534652_1620637101897511_1150315131920075978_n.jpg',
                'images'      => null,
                'link'        => null,
                'order'       => 2,
                'is_hero_featured' => true,
            ],
            [
                'slug'        => 'arq-architecture-site',
                'title'       => ['en' => 'ARQ — Architecture Website', 'ar' => 'آركيو — موقع شركة عمارة'],
                'description' => ['en' => 'A scroll-driven portfolio for an award-winning architecture studio.', 'ar' => 'موقع متحرك بالتمرير لمكتب معماري حائز على جوائز.'],
                'category'    => 'web',
                'client_name' => 'ARQ Studio',
                'year'        => 2024,
                'cover_image' => 'portfolio/470562722_1620636761897545_610642728859467882_n.jpg',
                'images'      => null,
                'link'        => 'https://arq.example',
                'order'       => 3,
                'is_hero_featured' => true,
            ],
            [
                'slug'        => 'noor-launch-film',
                'title'       => ['en' => 'NOOR — Launch Film', 'ar' => 'نور — فيلم إطلاق'],
                'description' => ['en' => 'A 60-second launch film shot on 16mm for a luxury fragrance line.', 'ar' => 'فيلم إطلاق مدته ٦٠ ثانية مصوّر بكاميرا ١٦ ملم لخط عطور فاخر.'],
                'category'    => 'film',
                'client_name' => 'NOOR Parfums',
                'year'        => 2024,
                'cover_image' => 'portfolio/470663983_1620637008564187_6983237189751712892_n.jpg',
                'images'      => null,
                'link'        => null,
                'order'       => 4,
                'is_hero_featured' => true,
            ],
            [
                'slug'        => 'plinth-packaging',
                'title'       => ['en' => 'Plinth — Packaging System', 'ar' => 'بلِنث — منظومة تغليف'],
                'description' => ['en' => 'A modular packaging system for a sculptural homeware brand.', 'ar' => 'منظومة تغليف معيارية لعلامة أدوات منزلية نحتية.'],
                'category'    => 'branding',
                'client_name' => 'Plinth Co.',
                'year'        => 2024,
                'cover_image' => 'portfolio/470668904_1620636775230877_5643092473828861076_n.jpg',
                'images'      => null,
                'link'        => null,
                'order'       => 5,
                'is_hero_featured' => true,
            ],
            [
                'slug'        => 'okean-art-direction',
                'title'       => ['en' => 'Okean — Art Direction', 'ar' => 'أوكِيان — توجيه فني'],
                'description' => ['en' => 'Editorial art direction for a maritime conservation campaign.', 'ar' => 'توجيه فني تحريري لحملة حماية بيئة بحرية.'],
                'category'    => 'campaign',
                'client_name' => 'Okean Foundation',
                'year'        => 2023,
                'cover_image' => 'portfolio/470685818_1620637128564175_8403248424444523950_n.jpg',
                'images'      => null,
                'link'        => null,
                'order'       => 6,
            ],
            [
                'slug'        => 'halcyon-web',
                'title'       => ['en' => 'Halcyon — Hospitality Website', 'ar' => 'هالسيون — موقع ضيافة'],
                'description' => ['en' => 'A serene, type-driven website for a boutique hotel group.', 'ar' => 'موقع هادئ معتمد على الطباعة لمجموعة فنادق بوتيك.'],
                'category'    => 'web',
                'client_name' => 'Halcyon Hotels',
                'year'        => 2023,
                'cover_image' => 'portfolio/470755517_1620636765230878_8589404222579363702_n.jpg',
                'images'      => null,
                'link'        => 'https://halcyon.example',
                'order'       => 7,
            ],
            [
                'slug'        => 'monolith-film',
                'title'       => ['en' => 'Monolith — Brand Film', 'ar' => 'مونوليث — فيلم علامة'],
                'description' => ['en' => 'A two-minute brand film for an industrial design firm.', 'ar' => 'فيلم علامة مدته دقيقتان لشركة تصميم صناعي.'],
                'category'    => 'film',
                'client_name' => 'Monolith Industrial',
                'year'        => 2023,
                'cover_image' => null,
                'images'      => null,
                'link'        => null,
                'order'       => 8,
            ],
        ];

        foreach ($items as $item) {
            PortfolioItem::updateOrCreate(['slug' => $item['slug']], $item);
        }
    }
}
