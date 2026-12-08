<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

/**
 * تغطية شرطي العميل: تسجيل الدخول والتسجيل يعملان فعليًا،
 * واسم المستخدم يظهر في الهيدر بعد الدخول.
 */
class AuthTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_login_page_renders(): void
    {
        $this->get('/login')->assertOk()->assertSee('تسجيل الدخول', false);
    }

    public function test_customer_can_log_in_and_lands_on_customer_dashboard(): void
    {
        $response = $this->post('/login', [
            'role' => 'customer',
            'email' => 'sara@carehub.local',
            'password' => 'CareHub@2026',
        ]);

        $response->assertRedirect('/pages/customer-dashboard');
        $this->assertAuthenticated();

        $user = User::where('email', 'sara@carehub.local')->firstOrFail();
        $this->assertSame('سارة أحمد محمود', $user->full_name);
    }

    public function test_header_shows_signed_in_user_name(): void
    {
        $user = User::where('email', 'sara@carehub.local')->firstOrFail();

        $this->actingAs($user)->get('/pages/customer-dashboard')
            ->assertOk()
            ->assertSee('سارة أحمد محمود', false)
            ->assertSee('حساب العميل', false);
    }

    public function test_header_shows_login_and_register_links_for_guests(): void
    {
        $this->get('/pages/home')
            ->assertOk()
            ->assertSee('تسجيل الدخول', false)
            ->assertSee('إنشاء حساب', false);
    }

    public function test_wrong_password_is_rejected(): void
    {
        $this->from('/login')->post('/login', [
            'role' => 'customer',
            'email' => 'sara@carehub.local',
            'password' => 'wrong-password',
        ])->assertRedirect('/login')->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_role_mismatch_is_rejected(): void
    {
        $this->post('/login', [
            'role' => 'provider',
            'email' => 'sara@carehub.local',
            'password' => 'CareHub@2026',
        ])->assertSessionHasErrors('role');

        $this->assertGuest();
    }

    public function test_pending_provider_cannot_log_in(): void
    {
        $pending = User::where('email', 'karim@carehub.local')->firstOrFail();
        $this->assertSame('pending', $pending->status);

        $this->post('/login', [
            'role' => 'provider',
            'email' => 'karim@carehub.local',
            'password' => 'CareHub@2026',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_customer_registration_creates_account_and_logs_in(): void
    {
        $response = $this->post('/register', [
            'role' => 'customer',
            'name' => 'ياسمين علي حسن',
            'phone' => '01099887766',
            'email' => 'yasmin@example.com',
            'governorate' => 'الدقهلية',
            'area' => 'المنصورة',
            'password' => 'Secret@2026',
            'password_confirmation' => 'Secret@2026',
        ]);

        $response->assertRedirect('/pages/customer-dashboard');
        $this->assertAuthenticated();

        $user = User::where('email', 'yasmin@example.com')->firstOrFail();
        $this->assertSame('customer', $user->role);
        $this->assertSame('active', $user->status);
        $this->assertTrue(Hash::check('Secret@2026', $user->password_hash));

        $this->get('/pages/customer-dashboard')->assertOk()->assertSee('ياسمين علي حسن', false);
    }

    public function test_registration_rejects_duplicate_email(): void
    {
        $this->from('/register')->post('/register', [
            'role' => 'customer',
            'name' => 'ياسمين علي حسن',
            'phone' => '01099887766',
            'email' => 'sara@carehub.local',
            'governorate' => 'الدقهلية',
            'area' => 'المنصورة',
            'password' => 'Secret@2026',
            'password_confirmation' => 'Secret@2026',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();
        $this->assertSame(1, User::where('email', 'sara@carehub.local')->count());
    }

    public function test_provider_registration_waits_for_admin_approval(): void
    {
        $response = $this->post('/register', [
            'role' => 'provider',
            'name' => 'حسام محمد فتحي',
            'phone' => '01199887766',
            'email' => 'hossam@example.com',
            'governorate' => 'الدقهلية',
            'area' => 'طلخا',
            'password' => 'Secret@2026',
            'password_confirmation' => 'Secret@2026',
            'service' => 'رعاية كبار السن',
            'price' => 300,
            'unit' => 'للساعة',
            'photo' => $this->fakePng('photo.png'),
        ]);

        $response->assertRedirect('/login?role=provider');
        $this->assertGuest();

        $user = User::where('email', 'hossam@example.com')->firstOrFail();
        $this->assertSame('pending', $user->status);

        $this->post('/login', [
            'role' => 'provider',
            'email' => 'hossam@example.com',
            'password' => 'Secret@2026',
        ])->assertSessionHasErrors('email');
    }

    /** صورة PNG صغيرة حقيقية، لتجنّب الاعتماد على دوال GD داخل بيئة الاختبار. */
    private function fakePng(string $name): \Illuminate\Http\UploadedFile
    {
        $png = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mP8z8BQDwAEhQGAhKmMIQAAAABJRU5ErkJggg==');

        return \Illuminate\Http\UploadedFile::fake()->createWithContent($name, $png);
    }

    public function test_logout_ends_the_session(): void
    {
        $user = User::where('email', 'sara@carehub.local')->firstOrFail();

        $this->actingAs($user)->post('/logout')->assertRedirect('/');
        $this->assertGuest();
    }
}
