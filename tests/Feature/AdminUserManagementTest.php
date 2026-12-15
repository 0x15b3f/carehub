<?php

namespace Tests\Feature;

use App\Models\Notification;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

/**
 * إدارة المستخدمين من لوحة الإدارة: تعديل بيانات أي مستخدم وتغيير نوعه،
 * إعادة تعيين كلمة المرور، والحذف الناعم، مع منع غير الإدارة.
 */
class AdminUserManagementTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    private function admin(): User
    {
        return User::where('email', 'admin@carehub.local')->firstOrFail();
    }

    private function customer(): User
    {
        return User::where('email', 'sara@carehub.local')->firstOrFail();
    }

    private function payload(array $overrides = [], ?User $user = null): array
    {
        $user = $user ?? $this->customer();

        return array_merge([
            'full_name' => $user->full_name,
            'email' => $user->email,
            'phone' => $user->phone,
            'role' => $user->role,
            'status' => $user->status,
            'gender' => $user->gender,
            'governorate' => $user->governorate,
            'city' => $user->city,
            'area' => $user->area,
            'address' => $user->address,
        ], $overrides);
    }

    public function test_admin_users_page_shows_edit_actions(): void
    {
        $this->actingAs($this->admin())->get('/pages/admin-users')
            ->assertOk()
            ->assertSee('إدارة المستخدمين', false)
            ->assertSee('تعديل', false);
    }

    public function test_admin_sees_edit_panel_for_selected_user(): void
    {
        $customer = $this->customer();

        $this->actingAs($this->admin())->get('/pages/admin-users?edit=' . $customer->public_id)
            ->assertOk()
            ->assertSee('تعديل حساب: ' . $customer->full_name, false)
            ->assertSee('تعيين كلمة المرور', false)
            ->assertSee('حذف الحساب', false);
    }

    public function test_admin_can_edit_any_user(): void
    {
        $customer = $this->customer();

        $this->actingAs($this->admin())
            ->patch('/admin/users/' . $customer->public_id, $this->payload([
                'full_name' => 'سارة أحمد محمود علي',
                'email' => 'sara.new@carehub.local',
                'phone' => '01098765432',
                'area' => 'طلخا',
                'address' => 'شارع آخر',
            ]))
            ->assertRedirect()
            ->assertSessionHasNoErrors();

        $customer->refresh();
        $this->assertSame('سارة أحمد محمود علي', $customer->full_name);
        $this->assertSame('sara.new@carehub.local', $customer->email);
        $this->assertSame('01098765432', $customer->phone);
        $this->assertSame('طلخا', $customer->area);
    }

    public function test_admin_can_change_role(): void
    {
        $customer = $this->customer();

        $this->actingAs($this->admin())
            ->patch('/admin/users/' . $customer->public_id, $this->payload(['role' => 'provider']))
            ->assertSessionHasNoErrors();

        $this->assertSame('provider', $customer->fresh()->role);
        $this->assertDatabaseHas('notifications', ['user_id' => $customer->id, 'related_type' => 'account']);
    }

    public function test_admin_cannot_remove_own_admin_role(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)
            ->patch('/admin/users/' . $admin->public_id, $this->payload(['role' => 'customer'], $admin))
            ->assertSessionHas('error');

        $this->assertSame('admin', $admin->fresh()->role);
    }

    public function test_invalid_phone_and_duplicate_email_are_rejected(): void
    {
        $customer = $this->customer();

        $this->actingAs($this->admin())
            ->patch('/admin/users/' . $customer->public_id, $this->payload(['phone' => '12345']))
            ->assertSessionHasErrors('phone');

        $this->actingAs($this->admin())
            ->patch('/admin/users/' . $customer->public_id, $this->payload(['email' => 'mohamed@carehub.local']))
            ->assertSessionHasErrors('email');

        $this->assertSame('01012345678', $customer->fresh()->phone);
    }

    public function test_admin_can_reset_password(): void
    {
        $customer = $this->customer();

        $this->actingAs($this->admin())
            ->post('/admin/users/' . $customer->public_id . '/password', ['password' => 'NewPass@2026'])
            ->assertRedirect()
            ->assertSessionHasNoErrors();

        $this->assertTrue(Hash::check('NewPass@2026', $customer->fresh()->password_hash));
        $this->assertFalse(Hash::check('CareHub@2026', $customer->fresh()->password_hash));
    }

    public function test_short_password_is_rejected(): void
    {
        $customer = $this->customer();

        $this->actingAs($this->admin())
            ->post('/admin/users/' . $customer->public_id . '/password', ['password' => '123'])
            ->assertSessionHasErrors('password');

        $this->assertTrue(Hash::check('CareHub@2026', $customer->fresh()->password_hash));
    }

    public function test_admin_can_soft_delete_user(): void
    {
        $customer = $this->customer();

        $this->actingAs($this->admin())
            ->delete('/admin/users/' . $customer->public_id)
            ->assertRedirect('/pages/admin-users');

        $this->assertSoftDeleted('users', ['id' => $customer->id]);
        $this->assertDatabaseHas('users', ['id' => $customer->id]);
    }

    public function test_admin_cannot_delete_self(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)->delete('/admin/users/' . $admin->public_id)->assertForbidden();

        $this->assertNotSoftDeleted('users', ['id' => $admin->id]);
    }

    public function test_soft_deleted_user_cannot_log_in(): void
    {
        $customer = $this->customer();

        $this->actingAs($this->admin())->delete('/admin/users/' . $customer->public_id);
        auth()->logout();

        $this->post('/login', [
            'role' => 'customer',
            'email' => 'sara@carehub.local',
            'password' => 'CareHub@2026',
        ])->assertSessionHasErrors();

        $this->assertGuest();
    }

    public function test_customer_cannot_use_admin_endpoints(): void
    {
        $customer = $this->customer();
        $other = User::where('email', 'mohamed@carehub.local')->firstOrFail();

        $this->actingAs($customer)
            ->patch('/admin/users/' . $other->public_id, $this->payload([], $other))
            ->assertForbidden();

        $this->actingAs($customer)
            ->post('/admin/users/' . $other->public_id . '/password', ['password' => 'Hacked@2026'])
            ->assertForbidden();

        $this->actingAs($customer)
            ->delete('/admin/users/' . $other->public_id)
            ->assertForbidden();

        $this->assertFalse(Hash::check('Hacked@2026', $other->fresh()->password_hash));
        $this->assertNotSoftDeleted('users', ['id' => $other->id]);
    }

    public function test_guest_is_redirected_from_admin_endpoints(): void
    {
        $customer = $this->customer();

        $this->delete('/admin/users/' . $customer->public_id)->assertRedirect('/login');

        $this->assertNotSoftDeleted('users', ['id' => $customer->id]);
    }

    public function test_rejecting_requires_a_written_reason(): void
    {
        $provider = User::where('role', 'provider')->where('status', 'pending')->firstOrFail();

        $this->actingAs($this->admin())
            ->post('/admin/users/' . $provider->public_id . '/status', ['status' => 'rejected'])
            ->assertSessionHasErrors('rejection_reason');

        $this->assertSame('pending', $provider->fresh()->status);
    }

    public function test_rejecting_stores_reason_and_notifies_user(): void
    {
        $provider = User::where('role', 'provider')->where('status', 'pending')->firstOrFail();

        $this->actingAs($this->admin())
            ->post('/admin/users/' . $provider->public_id . '/status', [
                'status' => 'rejected',
                'rejection_reason' => 'ترخيص المهنة غير مرفق مع الطلب.',
            ])
            ->assertSessionHasNoErrors();

        $this->assertSame('rejected', $provider->fresh()->status);
        $this->assertSame('ترخيص المهنة غير مرفق مع الطلب.', $provider->fresh()->rejection_reason);
        $this->assertDatabaseHas('notifications', [
            'user_id' => $provider->id,
            'related_type' => 'account',
        ]);
        $this->assertStringContainsString(
            'ترخيص المهنة غير مرفق مع الطلب.',
            (string) Notification::where('user_id', $provider->id)->latest('id')->value('body')
        );
    }

    public function test_approving_clears_previous_reason(): void
    {
        $provider = User::where('role', 'provider')->where('status', 'pending')->firstOrFail();
        $provider->update(['rejection_reason' => 'سبب قديم']);

        $this->actingAs($this->admin())
            ->post('/admin/users/' . $provider->public_id . '/status', ['status' => 'approved'])
            ->assertSessionHasNoErrors();

        $this->assertSame('approved', $provider->fresh()->status);
        $this->assertNull($provider->fresh()->rejection_reason);
    }
}
