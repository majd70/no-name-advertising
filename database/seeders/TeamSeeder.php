<?php

namespace Database\Seeders;

use App\Models\TeamMember;
use Illuminate\Database\Seeder;

/**
 * Real headshots live in storage/app/public/team/ (copied from the project's
 * image-seeding/client_images/ folder). When photo is NULL, TeamMember::
 * photoUrl() falls back to the local /placeholder.svg.
 */
class TeamSeeder extends Seeder
{
    public function run(): void
    {
        $members = [
            [
                'slug'  => 'layla-haddad',
                'name'  => ['en' => 'Layla Haddad',   'ar' => 'ليلى حداد'],
                'role'  => ['en' => 'Founder & Creative Director', 'ar' => 'المؤسسة والمديرة الإبداعية'],
                'bio'   => ['en' => 'Twelve years building brand systems for fashion, hospitality, and cultural institutions across the MENA region.', 'ar' => 'اثنا عشر عامًا في بناء أنظمة العلامات للأزياء والضيافة والمؤسسات الثقافية في منطقة الشرق الأوسط وشمال أفريقيا.'],
                'photo' => 'team/client_01.png',
                'social_links' => [
                    'linkedin'  => 'https://linkedin.com/in/layla',
                    'instagram' => 'https://instagram.com/layla',
                    'email'     => 'layla@nonameadvertising.test',
                ],
                'order' => 1,
            ],
            [
                'slug'  => 'omar-saif',
                'name'  => ['en' => 'Omar Saif', 'ar' => 'عمر سيف'],
                'role'  => ['en' => 'Head of Strategy', 'ar' => 'رئيس قسم الاستراتيجية'],
                'bio'   => ['en' => 'Behavioural strategist with a background in cultural research and brand positioning.', 'ar' => 'استراتيجي سلوكي بخلفية في البحث الثقافي وتموضع العلامات.'],
                'photo' => 'team/client_02.png',
                'social_links' => [
                    'linkedin' => 'https://linkedin.com/in/omar',
                    'x'        => 'https://x.com/omar',
                ],
                'order' => 2,
            ],
            [
                'slug'  => 'nour-fares',
                'name'  => ['en' => 'Nour Fares', 'ar' => 'نور فارس'],
                'role'  => ['en' => 'Design Lead', 'ar' => 'قائدة التصميم'],
                'bio'   => ['en' => 'Type-obsessed designer working at the intersection of editorial and motion.', 'ar' => 'مصمّمة مولعة بالطباعة، تعمل عند تقاطع التحرير والحركة.'],
                'photo' => 'team/client_03.png',
                'social_links' => [
                    'instagram' => 'https://instagram.com/nour',
                    'behance'   => 'https://behance.net/nour',
                ],
                'order' => 3,
            ],
            [
                'slug'  => 'rami-khoury',
                'name'  => ['en' => 'Rami Khoury', 'ar' => 'رامي خوري'],
                'role'  => ['en' => 'Motion & 3D Director', 'ar' => 'مدير الحركة والثلاثي الأبعاد'],
                'bio'   => ['en' => 'Director and animator with credits across feature films, brand films, and music videos.', 'ar' => 'مخرج ورسّام متحرّك بأعمال تشمل الأفلام الطويلة وأفلام العلامات والفيديو الموسيقي.'],
                'photo' => 'team/client_04.png',
                'social_links' => [
                    'instagram' => 'https://instagram.com/rami',
                    'dribbble'  => 'https://dribbble.com/rami',
                ],
                'order' => 4,
            ],
            [
                'slug'  => 'dana-ali',
                'name'  => ['en' => 'Dana Ali', 'ar' => 'دانة علي'],
                'role'  => ['en' => 'Account Director', 'ar' => 'مديرة الحسابات'],
                'bio'   => ['en' => 'Bilingual client partner managing engagements from Riyadh to London.', 'ar' => 'شريكة عملاء ثنائية اللغة تدير ارتباطات من الرياض إلى لندن.'],
                'photo' => 'team/client_05.png',
                'social_links' => [
                    'linkedin' => 'https://linkedin.com/in/dana',
                    'email'    => 'dana@nonameadvertising.test',
                ],
                'order' => 5,
            ],
            [
                'slug'  => 'youssef-mansour',
                'name'  => ['en' => 'Youssef Mansour', 'ar' => 'يوسف منصور'],
                'role'  => ['en' => 'Technical Director', 'ar' => 'المدير التقني'],
                'bio'   => ['en' => 'Front-end engineer building production-grade interactive experiences.', 'ar' => 'مهندس واجهات أمامية يبني تجارب تفاعلية عالية الجودة.'],
                'photo' => 'team/client_06.png',
                'social_links' => [
                    'linkedin' => 'https://linkedin.com/in/youssef',
                    'x'        => 'https://x.com/youssef',
                ],
                'order' => 6,
            ],
        ];

        foreach ($members as $m) {
            TeamMember::updateOrCreate(['slug' => $m['slug']], $m);
        }
    }
}
