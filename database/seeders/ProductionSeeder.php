<?php

namespace Database\Seeders;

use App\Models\Dhikr;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class ProductionSeeder extends Seeder
{
    /**
     * Seed essential admin account and default Dhikr list idempotently.
     */
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => env('ADMIN_EMAIL', 'admin@tasbih.com')],
            [
                'name' => 'ผู้ดูแลระบบหลัก',
                'username' => 'admin',
                'role' => User::ROLE_ADMIN,
                'password' => Hash::make(env('ADMIN_PASSWORD', 'admin1234')),
                'daily_target' => 99,
                'is_active' => true,
            ]
        );

        $dhikrsData = [
            [
                'title_th' => 'ซุบฮานัลลอฮฺ (ตัสบีห์)',
                'arabic_text' => 'سُبْحَانَ اللَّهِ',
                'transliteration' => 'ซุบ-ฮา-นัล-ลอฮฺ',
                'meaning_th' => 'มหาบริสุทธิ์ยิ่งแด่อัลลอฮฺ',
                'recommended_target' => 33,
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'title_th' => 'อัลฮัมดุลิลลาฮฺ (ตะห์มีด)',
                'arabic_text' => 'الْحَمْدُ لِلَّهِ',
                'transliteration' => 'อัล-ฮัม-ดุ-ลิล-ลาฮฺ',
                'meaning_th' => 'การสรรเสริญทั้งมวลเป็นสิทธิของอัลลอฮฺ',
                'recommended_target' => 33,
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'title_th' => 'อัลลอฮุอักบัร (ตักบีร)',
                'arabic_text' => 'اللَّهُ أَكْبَرُ',
                'transliteration' => 'อัล-ลอ-ฮุ-อัก-บัร',
                'meaning_th' => 'อัลลอฮฺทรงเกรียงไกรยิ่ง',
                'recommended_target' => 33,
                'sort_order' => 3,
                'is_active' => true,
            ],
            [
                'title_th' => 'ลาอิลาฮะอิลลัลลอฮฺ (ตะห์ลีล)',
                'arabic_text' => 'لَا إِلَٰهَ إِلَّا اللَّهُ',
                'transliteration' => 'ลา-อิ-ลา-ฮะ-อิล-ลัล-ลอฮฺ',
                'meaning_th' => 'ไม่มีพระเจ้าอื่นใดที่ควรแก่การเคารพสักการะนอกจากอัลลอฮฺ',
                'recommended_target' => 100,
                'sort_order' => 4,
                'is_active' => true,
            ],
            [
                'title_th' => 'อัสตัฆฟิรุลลอฮฺ (อิสติฆฟาร)',
                'arabic_text' => 'أَسْتَغْفِرُ اللَّهَ',
                'transliteration' => 'อัส-ตัฆ-ฟิ-รุล-ลอฮฺ',
                'meaning_th' => 'ข้าพระองค์ขออภัยโทษต่ออัลลอฮฺ',
                'recommended_target' => 100,
                'sort_order' => 5,
                'is_active' => true,
            ],
            [
                'title_th' => 'ซุบฮานัลลอฮิ วะบิฮัมดิฮี',
                'arabic_text' => 'سُبْحَانَ اللَّهِ وَبِحَمْدِهِ',
                'transliteration' => 'ซุบ-ฮา-นัล-ลอ-ฮิ วะ-บิ-ฮัม-ดิ-ฮี',
                'meaning_th' => 'มหาบริสุทธิ์ยิ่งแด่อัลลอฮฺ และด้วยการสรรเสริญพระองค์',
                'recommended_target' => 100,
                'sort_order' => 6,
                'is_active' => true,
            ],
            [
                'title_th' => 'ศอละวาตแก่นบีมุฮัมมัด ﷺ',
                'arabic_text' => 'اللَّهُمَّ صَلِّ عَلَى مُحَمَّدٍ',
                'transliteration' => 'อัล-ลอ-ฮุม-มะ ศ็อล-ลิ อะ-ลา มุ-ฮัม-มัด',
                'meaning_th' => 'โอ้อัลลอฮฺ โปรดประทานพรแด่ท่านนบีมุฮัมมัด',
                'recommended_target' => 100,
                'sort_order' => 7,
                'is_active' => true,
            ],
        ];

        foreach ($dhikrsData as $item) {
            Dhikr::firstOrCreate(
                ['title_th' => $item['title_th']],
                $item
            );
        }
    }
}
