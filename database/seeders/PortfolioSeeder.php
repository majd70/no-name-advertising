<?php

namespace Database\Seeders;

use App\Models\PortfolioItem;
use Illuminate\Database\Seeder;

/**
 * Image strategy:
 *   - cover_image points to a file inside storage/app/public/ (served via the
 *     public/storage symlink).
 *   - The 10 covers below come from the project's image-seeding/product_images/
 *     folder and were copied into storage/app/public/portfolio/.
 *   - When cover_image is NULL, PortfolioItem::coverUrl() falls back to a
 *     generated B&W SVG placeholder labelled with the item title.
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
                'cover_image' => 'portfolio/eid_centerpiece_01.png',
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
                'cover_image' => 'portfolio/char_folk_woman_01.png',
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
                'cover_image' => 'portfolio/ramadan_signs_01.png',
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
                'cover_image' => 'portfolio/ramadan_lanterns_01.png',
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
                'cover_image' => 'portfolio/eid_giftbox_01.png',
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
                'cover_image' => 'portfolio/char_jester_01.png',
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
                'cover_image' => 'portfolio/char_merchant_carpet_01.png',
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
                'cover_image' => 'portfolio/char_arabic_boy_01.png',
                'images'      => null,
                'link'        => null,
                'order'       => 8,
            ],
            [
                'slug'        => 'layla-childrens-book',
                'title'       => ['en' => 'Layla — Children\'s Book Series', 'ar' => 'ليلى — سلسلة كتب أطفال'],
                'description' => ['en' => 'Illustrations and full editorial design for a bilingual children\'s book series.', 'ar' => 'رسوم توضيحية وتصميم تحريري لسلسلة كتب أطفال ثنائية اللغة.'],
                'category'    => 'branding',
                'client_name' => 'Layla Press',
                'year'        => 2024,
                'cover_image' => 'portfolio/char_arabic_girl_01.png',
                'images'      => null,
                'link'        => null,
                'order'       => 9,
            ],
            [
                'slug'        => 'pippa-mascot',
                'title'       => ['en' => 'Pippa — Mascot Design', 'ar' => 'بيبا — تصميم تميمة'],
                'description' => ['en' => 'A playful mascot system for a children\'s lifestyle brand, with a full motion kit.', 'ar' => 'منظومة تميمة مرحة لعلامة أطفال، مع مجموعة حركة كاملة.'],
                'category'    => 'branding',
                'client_name' => 'Pippa & Co.',
                'year'        => 2025,
                'cover_image' => 'portfolio/char_bunny_pink_01.png',
                'images'      => null,
                'link'        => null,
                'order'       => 10,
            ],
        ];

        foreach ($items as $item) {
            PortfolioItem::updateOrCreate(['slug' => $item['slug']], $item);
        }
    }
}
