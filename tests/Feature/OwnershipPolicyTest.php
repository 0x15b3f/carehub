<?php

namespace Tests\Feature;

use App\Models\LabBooking;
use App\Models\LabBookingTest;
use App\Models\Notification;
use App\Models\ServiceBooking;
use App\Models\ServiceCatalog;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Tests\TestCase;

/**
 * سياسات الملكية: صاحب السجل يعدّله، وغيره لا، والإدارة تعدّل أي سجل.
 */
class OwnershipPolicyTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    private function user(string $email): User
    {
        return User::where('email', $email)->firstOrFail();
    }

    private function serviceBooking(int $customerId, int $providerId): ServiceBooking
    {
        $id = DB::table('service_bookings')->insertGetId([
            'booking_code' => 'TEST-SB-' . uniqid(),
            'customer_id' => $customerId,
            'provider_user_id' => $providerId,
            'service_name_snapshot' => 'مرافقة منزلية',
            'customer_name' => 'عميل اختبار',
            'phone' => '01012345678',
            'governorate' => 'الدقهلية',
            'city' => 'المنصورة',
            'address' => 'شارع الاختبار',
            'status' => 'بانتظار موافقة مقدم الخدمة',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return ServiceBooking::findOrFail($id);
    }

    public function test_customer_can_update_own_booking_only(): void
    {
        $owner = $this->user('sara@carehub.local');
        $stranger = $this->user('mohamed@carehub.local');
        $provider = User::where('role', 'provider')->firstOrFail();

        $booking = $this->serviceBooking($owner->id, $provider->id);

        $this->assertTrue(Gate::forUser($owner)->allows('update', $booking));
        $this->assertFalse(Gate::forUser($stranger)->allows('update', $booking));
        $this->assertFalse(Gate::forUser($stranger)->allows('delete', $booking));
    }

    public function test_provider_can_update_booking_assigned_to_them(): void
    {
        $customer = $this->user('sara@carehub.local');
        $provider = User::where('role', 'provider')->firstOrFail();
        $otherProvider = User::where('role', 'provider')->where('id', '!=', $provider->id)->first();

        $booking = $this->serviceBooking($customer->id, $provider->id);

        $this->assertTrue(Gate::forUser($provider)->allows('update', $booking));

        if ($otherProvider) {
            $this->assertFalse(Gate::forUser($otherProvider)->allows('update', $booking));
        }
    }

    public function test_admin_can_update_any_booking(): void
    {
        $admin = $this->user('admin@carehub.local');
        $customer = $this->user('sara@carehub.local');
        $provider = User::where('role', 'provider')->firstOrFail();

        $booking = $this->serviceBooking($customer->id, $provider->id);

        $this->assertTrue(Gate::forUser($admin)->allows('update', $booking));
        $this->assertTrue(Gate::forUser($admin)->allows('delete', $booking));
    }

    public function test_child_record_inherits_parent_ownership(): void
    {
        $customer = $this->user('sara@carehub.local');
        $stranger = $this->user('mohamed@carehub.local');
        $lab = User::where('role', 'lab')->firstOrFail();

        $bookingId = DB::table('lab_bookings')->insertGetId([
            'booking_code' => 'TEST-LB-' . uniqid(),
            'customer_id' => $customer->id,
            'lab_user_id' => $lab->id,
            'patient_name' => 'مريض اختبار',
            'phone' => '01012345678',
            'address' => 'شارع الاختبار',
            'status' => 'بانتظار موافقة المعمل',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $testId = DB::table('lab_booking_tests')->insertGetId([
            'lab_booking_id' => $bookingId,
            'test_name' => 'صورة دم كاملة',
        ]);

        $labBooking = LabBooking::findOrFail($bookingId);
        $labTest = LabBookingTest::findOrFail($testId);

        $this->assertTrue(Gate::forUser($lab)->allows('update', $labBooking));
        $this->assertTrue(Gate::forUser($lab)->allows('update', $labTest));
        $this->assertTrue(Gate::forUser($customer)->allows('view', $labTest));
        $this->assertFalse(Gate::forUser($stranger)->allows('update', $labTest));
    }

    public function test_notification_belongs_to_its_user(): void
    {
        $customer = $this->user('sara@carehub.local');
        $stranger = $this->user('mohamed@carehub.local');

        $notification = Notification::create([
            'user_id' => $customer->id,
            'title' => 'اختبار',
            'body' => 'نص الاختبار',
        ]);

        $this->assertTrue(Gate::forUser($customer)->allows('update', $notification));
        $this->assertFalse(Gate::forUser($stranger)->allows('update', $notification));
        $this->assertFalse(Gate::forUser($stranger)->allows('view', $notification));
    }

    public function test_catalog_writes_are_admin_only(): void
    {
        $customer = $this->user('sara@carehub.local');
        $admin = $this->user('admin@carehub.local');
        $service = ServiceCatalog::firstOrFail();

        $this->assertFalse(Gate::forUser($customer)->allows('create', ServiceCatalog::class));
        $this->assertFalse(Gate::forUser($customer)->allows('update', $service));
        $this->assertTrue(Gate::forUser($admin)->allows('create', ServiceCatalog::class));
        $this->assertTrue(Gate::forUser($admin)->allows('update', $service));
    }

    public function test_create_permissions_follow_role(): void
    {
        $customer = $this->user('sara@carehub.local');
        $provider = User::where('role', 'provider')->firstOrFail();
        $lab = User::where('role', 'lab')->firstOrFail();

        $this->assertTrue(Gate::forUser($customer)->allows('create', ServiceBooking::class));
        $this->assertFalse(Gate::forUser($provider)->allows('create', ServiceBooking::class));
        $this->assertFalse(Gate::forUser($lab)->allows('create', LabBooking::class));
        $this->assertTrue(Gate::forUser($customer)->allows('create', LabBooking::class));
    }

    public function test_user_policy_rules(): void
    {
        $admin = $this->user('admin@carehub.local');
        $customer = $this->user('sara@carehub.local');
        $stranger = $this->user('mohamed@carehub.local');

        $this->assertTrue(Gate::forUser($admin)->allows('update', $customer));
        $this->assertTrue(Gate::forUser($customer)->allows('update', $customer));
        $this->assertFalse(Gate::forUser($customer)->allows('update', $stranger));
        $this->assertFalse(Gate::forUser($customer)->allows('delete', $stranger));
        $this->assertTrue(Gate::forUser($admin)->allows('delete', $customer));
        $this->assertFalse(Gate::forUser($admin)->allows('delete', $admin));
    }
}
