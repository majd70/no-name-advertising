<?php

namespace Database\Seeders;

use App\Models\Testimonial;
use Illuminate\Database\Seeder;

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
                    'en' => 'No Name took our brand from a scattered set of assets to a single, confident voice. They are the rare studio that thinks like a strategist and ships like an engineer.',
                    'ar' => 'حوّل فريق نو نيم علامتنا من مجموعة مبعثرة من الأصول إلى صوت واحد واثق. هم الاستوديو النادر الذي يفكر كاستراتيجي ويُسلّم كمهندس.',
                ],
                'photo' => 'https://picsum.photos/seed/marwan/300/300',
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
                'photo' => 'https://picsum.photos/seed/sara/300/300',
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
                'photo' => 'https://picsum.photos/seed/daniel/300/300',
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
                'photo' => 'https://picsum.photos/seed/hana/300/300',
                'order' => 4,
            ],
        ];

        foreach ($items as $item) {
            // Match by english name to keep idempotent re-seeding.
            Testimonial::updateOrCreate(
                ['name->en' => $item['name']['en']],
                $item
            );
        }
    }
}
