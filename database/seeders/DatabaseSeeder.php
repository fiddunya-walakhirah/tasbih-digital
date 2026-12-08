<?php

namespace Database\Seeders;

use App\Models\Dhikr;
use App\Models\DhikrLog;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Admin account (Login via Email + Password)
        User::updateOrCreate(
            ['email' => 'admin@tasbih.com'],
            [
                'name' => 'ผู้ดูแลระบบหลัก',
                'username' => 'admin',
                'role' => User::ROLE_ADMIN,
                'password' => Hash::make('admin1234'),
                'daily_target' => 99,
                'is_active' => true,
            ]
        );

        // Standard Islamic Dhikrs with Thai reading & translation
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

        $dhikrs = [];
        foreach ($dhikrsData as $item) {
            $dhikrs[] = Dhikr::updateOrCreate(
                ['title_th' => $item['title_th']],
                $item
            );
        }

        // Demo customers (login via 8+ char access code, no email required)
        $demoCustomers = [
            [
                'name' => 'ผู้ใช้งาน #1 (อับดุลลอฮฺ)',
                'username' => 'abdullah',
                'password' => '12345678',
                'daily_target' => 99,
            ],
            [
                'name' => 'ผู้ใช้งาน #2 (ฟาฏิมะฮฺ)',
                'username' => 'fatimah',
                'password' => '87654321',
                'daily_target' => 100,
            ],
            [
                'name' => 'ผู้ใช้งาน #3 (สมชาย)',
                'username' => 'somchai',
                'password' => '11223344',
                'daily_target' => 99,
            ],
        ];

        foreach ($demoCustomers as $idx => $cust) {
            $user = User::updateOrCreate(
                ['username' => $cust['username']],
                [
                    'name' => $cust['name'],
                    'email' => null,
                    'access_token' => User::makeAccessToken($cust['password']),
                    'role' => User::ROLE_USER,
                    'password' => Hash::make($cust['password']),
                    'daily_target' => $cust['daily_target'],
                    'is_active' => true,
                    'last_login_at' => now()->subHours($idx * 3),
                ]
            );

            // Seed realistic past-week activity for demo visual richness
            if ($user->dhikrLogs()->count() === 0) {
                for ($daysAgo = 5; $daysAgo >= 0; $daysAgo--) {
                    if ($idx === 1 && $daysAgo === 2) {
                        continue;
                    }
                    $date = now()->subDays($daysAgo)->toDateString();
                    foreach (array_slice($dhikrs, 0, 3) as $dIndex => $dhikr) {
                        $cnt = ($daysAgo === 0 && $idx === 0) ? 33 : (22 + ($dIndex * 11) + ($idx * 5));
                        DhikrLog::create([
                            'user_id' => $user->id,
                            'dhikr_id' => $dhikr->id,
                            'log_date' => $date,
                            'count' => $cnt,
                            'rounds_completed' => intdiv($cnt, max(1, $dhikr->recommended_target)),
                            'last_counted_at' => now()->subDays($daysAgo),
                        ]);
                    }
                }
            }
        }
    }
}
