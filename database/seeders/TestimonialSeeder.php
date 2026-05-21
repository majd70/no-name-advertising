<?php

namespace Database\Seeders;

use App\Models\Testimonial;
use Illuminate\Database\Seeder;

/**
 * Real client photos sit in storage/app/public/testimonials/ (copied from the
 * project's image-seeding/client_images/ folder, files client_01.png –
 * client_12.png). We pair one photo with each of the 12 testimonials below.
 * If photo is NULL, Testimonial::photoUrl() falls back to /placeholder.svg.
 */
class TestimonialSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            [
                'name'    => ['en' => 'Marwan Idris',     'ar' => 'مروان إدريس'],
                'role'    => ['en' => 'CEO',              'ar' => 'الرئيس التنفيذي'],
                'company' => ['en' => 'Aurora Capital',   'ar' => 'أورورا كابيتال'],
                'quote'   => [
                    'en' => 'No Name Advertising took our brand from a scattered set of assets to a single, confident voice. They are the rare studio that thinks like a strategist and ships like an engineer.',
                    'ar' => 'حوّل فريق نو نيم أدفرتايزينج علامتنا من مجموعة مبعثرة من الأصول إلى صوت واحد واثق. هم الاستوديو النادر الذي يفكر كاستراتيجي ويُسلّم كمهندس.',
                ],
                'photo' => 'testimonials/client_01.png',
                'order' => 1,
            ],
            [
                'name'    => ['en' => 'Sara El-Khoury',   'ar' => 'سارة الخوري'],
                'role'    => ['en' => 'Head of Brand',    'ar' => 'رئيسة قسم العلامة'],
                'company' => ['en' => 'MIRA Cosmetics',   'ar' => 'ميرا كوزماتيكس'],
                'quote'   => [
                    'en' => 'The campaign performed beyond every benchmark we set. More importantly, it actually looked like us.',
                    'ar' => 'تجاوزت الحملة كل المعايير التي وضعناها، والأهم من ذلك أنها بدت كأنها تشبهنا فعلًا.',
                ],
                'photo' => 'testimonials/client_02.png',
                'order' => 2,
            ],
            [
                'name'    => ['en' => 'Daniel Park',      'ar' => 'دانيال بارك'],
                'role'    => ['en' => 'Founding Partner', 'ar' => 'شريك مؤسس'],
                'company' => ['en' => 'ARQ Studio',       'ar' => 'آركيو ستوديو'],
                'quote'   => [
                    'en' => 'A six-week engagement that re-shaped how we present our work for the next decade.',
                    'ar' => 'ارتباط من ستة أسابيع أعاد تشكيل طريقة عرضنا لأعمالنا للعقد القادم.',
                ],
                'photo' => 'testimonials/client_03.png',
                'order' => 3,
            ],
            [
                'name'    => ['en' => 'Hana Yusuf',       'ar' => 'هناء يوسف'],
                'role'    => ['en' => 'Marketing Director', 'ar' => 'مديرة التسويق'],
                'company' => ['en' => 'NOOR Parfums',     'ar' => 'نور بارفُم'],
                'quote'   => [
                    'en' => 'They listen first, then deliver. Both qualities are rare. Together, they are unmatched.',
                    'ar' => 'يستمعون أولًا، ثم يُسلّمون. كلتا الصفتين نادرتان، ومعًا لا مثيل لهما.',
                ],
                'photo' => 'testimonials/client_04.png',
                'order' => 4,
            ],
            [
                'name'    => ['en' => 'Reem Al-Saud',     'ar' => 'ريم آل سعود'],
                'role'    => ['en' => 'Creative Director', 'ar' => 'المديرة الإبداعية'],
                'company' => ['en' => 'Plinth Co.',       'ar' => 'بلِنث'],
                'quote'   => [
                    'en' => 'They turned a packaging brief into a brand language. We use the same grid on everything from receipts to gift boxes now.',
                    'ar' => 'حوّلوا ملف تغليف إلى لغة علامة كاملة. صرنا نستخدم نفس الشبكة على كل شيء من الفواتير إلى علب الهدايا.',
                ],
                'photo' => 'testimonials/client_05.png',
                'order' => 5,
            ],
            [
                'name'    => ['en' => 'Tariq Mansour',    'ar' => 'طارق منصور'],
                'role'    => ['en' => 'Managing Director', 'ar' => 'المدير العام'],
                'company' => ['en' => 'Halcyon Hotels',   'ar' => 'هالسيون للفنادق'],
                'quote'   => [
                    'en' => 'Our bookings up 34% in the quarter after launch. The site reads as quietly as the lobbies we shoot it in.',
                    'ar' => 'ارتفعت حجوزاتنا 34% في الربع التالي للإطلاق. الموقع يقرأ بنفس هدوء الردهات التي نصوّره فيها.',
                ],
                'photo' => 'testimonials/client_06.png',
                'order' => 6,
            ],
            [
                'name'    => ['en' => 'Anders Lindqvist', 'ar' => 'أندرس ليندكفيست'],
                'role'    => ['en' => 'Head of Design',   'ar' => 'رئيس قسم التصميم'],
                'company' => ['en' => 'Monolith Industrial', 'ar' => 'مونوليث الصناعية'],
                'quote'   => [
                    'en' => 'Most agencies show you a moodboard. They showed up with a working prototype on day three. Different team.',
                    'ar' => 'معظم الوكالات تعرض عليك لوحة مزاج. هم وصلوا بنموذج عملي في اليوم الثالث. فريق مختلف.',
                ],
                'photo' => 'testimonials/client_07.png',
                'order' => 7,
            ],
            [
                'name'    => ['en' => 'Lina Haddad',      'ar' => 'لينا حداد'],
                'role'    => ['en' => 'Programme Lead',   'ar' => 'مديرة البرنامج'],
                'company' => ['en' => 'Okean Foundation', 'ar' => 'مؤسسة أوكِيان'],
                'quote'   => [
                    'en' => 'A non-profit budget, an agency-grade result. Their work moved policy makers, not just designers.',
                    'ar' => 'ميزانية منظمة غير ربحية، ونتيجة بمستوى وكالة. عملهم أثّر في صنّاع القرار، لا فقط في المصممين.',
                ],
                'photo' => 'testimonials/client_08.png',
                'order' => 8,
            ],
            [
                'name'    => ['en' => 'Omar Najjar',      'ar' => 'عمر نجار'],
                'role'    => ['en' => 'Publisher',        'ar' => 'الناشر'],
                'company' => ['en' => 'Vellum Books',     'ar' => 'فيلم للكتب'],
                'quote'   => [
                    'en' => 'They redesigned a 40-year-old imprint without making it look like a startup. That restraint is the whole craft.',
                    'ar' => 'أعادوا تصميم دار نشر عمرها 40 عامًا دون أن تبدو كشركة ناشئة. هذا الانضباط هو الحرفة كاملة.',
                ],
                'photo' => 'testimonials/client_09.png',
                'order' => 9,
            ],
            [
                'name'    => ['en' => 'Dr. Aisha Karim',  'ar' => 'د. عائشة كريم'],
                'role'    => ['en' => 'Chief Commercial Officer', 'ar' => 'الرئيسة التجارية'],
                'company' => ['en' => 'Helix Pharma',     'ar' => 'هيليكس فارما'],
                'quote'   => [
                    'en' => 'In a regulated industry, finding a partner who understands compliance AND craft is almost impossible. They do.',
                    'ar' => 'في صناعة منظَّمة، يكاد يكون من المستحيل إيجاد شريك يفهم الامتثال والحرفة معًا. هم كذلك.',
                ],
                'photo' => 'testimonials/client_10.png',
                'order' => 10,
            ],
            [
                'name'    => ['en' => 'Felix Romero',     'ar' => 'فيليكس روميرو'],
                'role'    => ['en' => 'Founder',          'ar' => 'المؤسس'],
                'company' => ['en' => 'Cardinal Coffee',  'ar' => 'كاردينال للقهوة'],
                'quote'   => [
                    'en' => 'They named the brand, designed the cup, shot the launch, and wrote the manifesto. One studio. One voice.',
                    'ar' => 'سمّوا العلامة، وصمّموا الكوب، وصوّروا الإطلاق، وكتبوا البيان. استوديو واحد. صوت واحد.',
                ],
                'photo' => 'testimonials/client_11.png',
                'order' => 11,
            ],
            [
                'name'    => ['en' => 'Noura Al-Otaibi',  'ar' => 'نورة العتيبي'],
                'role'    => ['en' => 'Brand Owner',      'ar' => 'صاحبة العلامة'],
                'company' => ['en' => 'Tessera Tile',     'ar' => 'تيسرا للبلاط'],
                'quote'   => [
                    'en' => 'They turned a 60-year-old family workshop into a brand my daughter is proud to point at on Instagram.',
                    'ar' => 'حوّلوا ورشة عائلية عمرها 60 عامًا إلى علامة تفخر ابنتي بالإشارة إليها على إنستغرام.',
                ],
                'photo' => 'testimonials/client_12.png',
                'order' => 12,
            ],
        ];

        foreach ($items as $item) {
            Testimonial::updateOrCreate(
                ['name->en' => $item['name']['en']],
                $item
            );
        }
    }
}
