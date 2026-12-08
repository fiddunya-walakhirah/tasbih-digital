<?php

namespace Tests\Feature;

use App\Models\Dhikr;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class TasbihApplicationTest extends TestCase
{
    use RefreshDatabase;

    private function seedDhikr(): Dhikr
    {
        return Dhikr::create([
            'title_th' => 'ซุบฮานัลลอฮฺ',
            'arabic_text' => 'سُبْحَانَ اللَّهِ',
            'transliteration' => 'ซุบ-ฮา-นัล-ลอฮฺ',
            'meaning_th' => 'มหาบริสุทธิ์ยิ่งแด่อัลลอฮฺ',
            'recommended_target' => 33,
            'sort_order' => 1,
            'is_active' => true,
        ]);
    }

    public function test_user_enters_with_single_8_char_code_only_and_can_reenter_same_account(): void
    {
        $this->seedDhikr();

        // Fewer than 8 characters must fail
        $this->post('/enter', ['access_code' => '1234567'])
            ->assertSessionHasErrors('access_code');

        // First time: auto-creates user with only access_code (>= 8 chars)
        $this->post('/enter', ['access_code' => 'mycode88'])
            ->assertRedirect(route('user.tasbih'));

        $this->assertEquals(1, User::where('role', User::ROLE_USER)->count());
        $created = User::where('role', User::ROLE_USER)->first();
        $this->assertNull($created->email);

        // Log out and re-enter with the same code -> logs into the SAME user without creating a duplicate
        $this->post('/logout')->assertRedirect(route('user.login'));
        $this->post('/enter', ['access_code' => 'mycode88'])
            ->assertRedirect(route('user.tasbih'));

        $this->assertEquals(1, User::where('role', User::ROLE_USER)->count());
        $this->assertAuthenticatedAs($created);
    }

    public function test_user_can_count_dhikr_and_view_weekly_dashboard_with_days_read(): void
    {
        $dhikr = $this->seedDhikr();

        $user = User::factory()->create([
            'name' => 'ผู้ใช้งาน #1',
            'access_token' => User::makeAccessToken('pass8888'),
            'password' => Hash::make('pass8888'),
            'role' => User::ROLE_USER,
            'daily_target' => 99,
        ]);

        $countResponse = $this->actingAs($user)->postJson(route('user.tasbih.count'), [
            'dhikr_id' => $dhikr->id,
            'step' => 1,
        ]);

        $countResponse->assertOk()
            ->assertJsonPath('dhikr_count', 1)
            ->assertJsonPath('stats.total_days_read', 1)
            ->assertJsonPath('stats.today_total_count', 1)
            ->assertJsonPath('stats.read_today', true);

        $this->actingAs($user)->get(route('user.dashboard'))
            ->assertOk()
            ->assertSee('แดชบอร์ดรายสัปดาห์')
            ->assertSee('วันนี้อ่านไปแล้วกี่วัน');

        $this->actingAs($user)->get(route('user.tasbih'))
            ->assertOk()
            ->assertSee('ซุบ-ฮา-นัล-ลอฮฺ');
    }

    public function test_admin_login_requires_email_and_reset_code_works_for_customer_login(): void
    {
        $this->seedDhikr();

        $admin = User::factory()->admin()->create([
            'email' => 'admin@tasbih.com',
            'password' => Hash::make('admin1234'),
        ]);

        $customer = User::factory()->create([
            'name' => 'สมชาย',
            'access_token' => User::makeAccessToken('oldcode88'),
            'password' => Hash::make('oldcode88'),
            'role' => User::ROLE_USER,
        ]);

        // Normal customer cannot access admin routes
        $this->actingAs($customer)
            ->get(route('admin.dashboard'))
            ->assertRedirect(route('user.tasbih'));

        // Admin logs in using email + password
        $this->post(route('admin.login.submit'), [
            'email' => 'admin@tasbih.com',
            'password' => 'admin1234',
        ])->assertRedirect(route('admin.dashboard'));

        // Admin resets customer password (min 8 chars)
        $this->actingAs($admin)
            ->post(route('admin.customers.reset-password', $customer), [
                'new_password' => '99887766',
            ])
            ->assertRedirect();

        // Logout admin, then customer logs in using ONLY the reset code
        $this->post(route('admin.logout'));
        $this->post('/enter', ['access_code' => '99887766'])
            ->assertRedirect(route('user.tasbih'));
        $this->assertAuthenticatedAs($customer);
    }

    public function test_admin_can_create_new_dhikr(): void
    {
        $admin = User::factory()->admin()->create([
            'email' => 'admin@tasbih.com',
            'password' => Hash::make('admin1234'),
        ]);

        $this->actingAs($admin)->post(route('admin.dhikrs.store'), [
            'title_th' => 'อัสตัฆฟิรุลลอฮฺ',
            'arabic_text' => 'أَسْتَغْفِرُ اللَّهَ',
            'transliteration' => 'อัส-ตัฆ-ฟิ-รุล-ลอฮฺ',
            'meaning_th' => 'ข้าพระองค์ขออภัยโทษต่ออัลลอฮฺ',
            'recommended_target' => 100,
        ])->assertRedirect();

        $this->assertDatabaseHas('dhikrs', [
            'title_th' => 'อัสตัฆฟิรุลลอฮฺ',
            'transliteration' => 'อัส-ตัฆ-ฟิ-รุล-ลอฮฺ',
        ]);
    }
}
