<?php

namespace Tests\Feature;

use App\Models\LabBooking;
use App\Models\LabBookingTest;
use App\Models\PharmacyOrder;
use App\Models\PharmacyOrderItem;
use App\Models\ServiceBooking;
use App\Models\ServiceCatalog;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

/** إنشاء الطلبات: طلب خدمة، حجز تحليل، طلب دواء — تُحفظ فعليًا في قاعدة البيانات. */
class BookingFlowTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
        Storage::fake('local');
    }

    private function customer(): User
    {
        return User::where('email', 'sara@carehub.local')->firstOrFail();
    }

    private function servicePayload(array $overrides = []): array
    {
        return array_merge([
            'service_id' => ServiceCatalog::where('is_active', true)->firstOrFail()->id,
            'date' => now()->addDays(2)->toDateString(),
            'phone' => '01012345678',
            'city' => 'المنصورة',
            'area' => 'حي الجامعة',
            'address' => 'شارع الجمهورية - عمارة 12',
            'notes' => 'الدور الثالث',
            'payment_type' => 'full',
            'payment_timing' => 'later',
            'defect_description' => 'تسريب في مواسير الحمام أسفل الحوض.',
            'defect_size' => '50 سم × 30 سم',
            'photos' => [
                UploadedFile::fake()->create('proof-1.jpg', 120, 'image/jpeg'),
                UploadedFile::fake()->create('proof-2.jpg', 120, 'image/jpeg'),
                UploadedFile::fake()->create('proof-3.jpg', 120, 'image/jpeg'),
                UploadedFile::fake()->create('proof-4.jpg', 120, 'image/jpeg'),
            ],
        ], $overrides);
    }

    public function test_customer_can_create_service_booking(): void
    {
        $customer = $this->customer();
        $before = ServiceBooking::count();

        $this->actingAs($customer)->post('/bookings/service', $this->servicePayload())
            ->assertRedirect()
            ->assertSessionHasNoErrors();

        $this->assertSame($before + 1, ServiceBooking::count());

        $booking = ServiceBooking::latest('id')->first();
        $this->assertSame($customer->id, $booking->customer_id);
        $this->assertSame('بانتظار موافقة مقدم الخدمة', $booking->status);
        $this->assertSame('01012345678', $booking->phone);
        $this->assertDatabaseHas('notifications', ['user_id' => $customer->id, 'related_code' => $booking->booking_code]);
    }

    public function test_service_booking_can_target_a_provider(): void
    {
        $customer = $this->customer();
        $provider = User::where('role', 'provider')->whereIn('status', ['approved', 'active'])->firstOrFail();

        $this->actingAs($customer)->post('/bookings/service', $this->servicePayload(['provider' => $provider->public_id]))
            ->assertSessionHasNoErrors();

        $booking = ServiceBooking::latest('id')->first();
        $this->assertSame($provider->id, $booking->provider_user_id);
        $this->assertDatabaseHas('notifications', ['user_id' => $provider->id, 'related_code' => $booking->booking_code]);
    }

    public function test_service_booking_rejects_bad_phone_and_past_date(): void
    {
        $customer = $this->customer();
        $before = ServiceBooking::count();

        $this->actingAs($customer)->post('/bookings/service', $this->servicePayload(['phone' => '12345']))
            ->assertSessionHasErrors('phone');

        $this->actingAs($customer)->post('/bookings/service', $this->servicePayload(['date' => now()->subDay()->toDateString()]))
            ->assertSessionHasErrors('date');

        $this->assertSame($before, ServiceBooking::count());
    }

    public function test_deposit_order_uses_catalog_price_and_never_marks_immediate_choice_paid(): void
    {
        $response = $this->actingAs($this->customer())->post('/bookings/service', $this->servicePayload([
            'price' => 1,
            'payment_type' => 'deposit',
            'deposit_amount' => 100,
            'payment_timing' => 'now',
        ]));
        $response->assertSessionHasNoErrors();

        $booking = ServiceBooking::latest('id')->firstOrFail();
        $this->assertEquals(350, $booking->price);
        $this->assertSame('100.00', $booking->deposit_amount);
        $this->assertSame('now', $booking->payment_timing);
        $this->assertNull($booking->paid_at);
        $this->assertCount(4, $booking->photos);
        foreach ($booking->photos as $photo) {
            Storage::disk('local')->assertExists($photo->path);
        }
    }

    public function test_service_booking_rejects_short_proof_set_and_deposit_at_full_price(): void
    {
        $before = ServiceBooking::count();
        $this->actingAs($this->customer())->post('/bookings/service', $this->servicePayload(['photos' => []]))
            ->assertSessionHasErrors('photos');
        $this->post('/bookings/service', $this->servicePayload([
            'payment_type' => 'deposit', 'deposit_amount' => 350,
        ]))->assertSessionHasErrors('deposit_amount');
        $this->assertSame($before, ServiceBooking::count());
        $this->assertSame([], Storage::disk('local')->allFiles('booking-proofs'));
    }

    public function test_customer_can_create_lab_booking_with_tests(): void
    {
        $customer = $this->customer();
        $lab = User::where('role', 'lab')->whereIn('status', ['approved', 'active'])->firstOrFail();

        $this->actingAs($customer)->post('/bookings/lab', [
            'labId' => $lab->public_id,
            'patientName' => 'سارة أحمد محمود',
            'tests' => 'صورة دم كاملة، سكر صائم',
            'serviceType' => 'سحب عينة من المنزل',
            'address' => 'شارع الجمهورية - عمارة 12',
            'phone' => '01012345678',
            'date' => now()->addDays(1)->toDateString(),
            'notes' => 'صباحًا',
        ])->assertRedirect()->assertSessionHasNoErrors();

        $booking = LabBooking::latest('id')->first();
        $this->assertSame($customer->id, $booking->customer_id);
        $this->assertSame($lab->id, $booking->lab_user_id);
        $this->assertSame('بانتظار تأكيد المعمل', $booking->status);
        $this->assertSame(2, LabBookingTest::where('lab_booking_id', $booking->id)->count());
        $this->assertDatabaseHas('notifications', ['user_id' => $lab->id, 'related_code' => $booking->booking_code]);
    }

    public function test_customer_can_create_pharmacy_order_with_items(): void
    {
        $customer = $this->customer();
        $pharmacy = User::where('role', 'pharmacy')->whereIn('status', ['approved', 'active'])->firstOrFail();

        $this->actingAs($customer)->post('/bookings/pharmacy', [
            'pharmacy' => $pharmacy->public_id,
            'patientName' => 'سارة أحمد محمود',
            'medicines' => "باراسيتامول 500 2\nفيتامين د 1",
            'prescription' => 'وصفة من د. أحمد',
            'address' => 'شارع الجمهورية - عمارة 12',
            'phone' => '01012345678',
        ])->assertRedirect()->assertSessionHasNoErrors();

        $order = PharmacyOrder::latest('id')->first();
        $this->assertSame($customer->id, $order->customer_id);
        $this->assertSame($pharmacy->id, $order->pharmacy_user_id);
        $this->assertSame('طلب جديد - بانتظار مراجعة الصيدلية', $order->status);

        $items = PharmacyOrderItem::where('pharmacy_order_id', $order->id)->get();
        $this->assertCount(2, $items);
        $this->assertSame('باراسيتامول 500', $items[0]->medicine_name);
        $this->assertSame('2', $items[0]->quantity);
    }

    public function test_guest_cannot_create_bookings(): void
    {
        $before = ServiceBooking::count();

        $this->post('/bookings/service', $this->servicePayload())->assertRedirect('/login');

        $this->assertSame($before, ServiceBooking::count());
    }

    public function test_non_customer_cannot_create_bookings(): void
    {
        $provider = User::where('role', 'provider')->firstOrFail();
        $before = ServiceBooking::count();

        $this->actingAs($provider)->post('/bookings/service', $this->servicePayload())->assertForbidden();

        $this->assertSame($before, ServiceBooking::count());
    }

    public function test_pages_render_with_live_forms(): void
    {
        $customer = $this->customer();

        $this->actingAs($customer)->get('/pages/service-details')
            ->assertOk()
            ->assertSee('/bookings/service', false);

        $this->actingAs($customer)->get('/pages/lab-booking')
            ->assertOk()
            ->assertSee('/bookings/lab', false);

        $this->actingAs($customer)->get('/pages/customer-pharmacy-orders')
            ->assertOk()
            ->assertSee('/bookings/pharmacy', false);
    }
}
