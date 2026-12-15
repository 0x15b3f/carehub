<?php

namespace Tests\Feature;

use App\Models\Complaint;
use App\Models\LabBooking;
use App\Models\Notification;
use App\Models\PharmacyOrder;
use App\Models\ServiceBooking;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** حالات الطلبات، الرد على الشكاوى، والبحث والتصفية في قوائم الإدارة. */
class AdminOrdersComplaintsTest extends TestCase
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

    public function test_orders_page_renders_with_filters_and_status_forms(): void
    {
        $booking = ServiceBooking::firstOrFail();

        $this->actingAs($this->admin())->get('/pages/admin-orders')
            ->assertOk()
            ->assertSee('إدارة الطلبات', false)
            ->assertSee('تحديث الحالة', false)
            ->assertSee($booking->booking_code, false);
    }

    public function test_admin_can_change_service_booking_status(): void
    {
        $booking = ServiceBooking::firstOrFail();

        $this->actingAs($this->admin())
            ->patch('/admin/orders/service/' . $booking->id . '/status', ['status' => 'مكتمل'])
            ->assertSessionHasNoErrors();

        $this->assertSame('مكتمل', $booking->fresh()->status);
        $this->assertDatabaseHas('booking_status_history', [
            'entity_type' => 'service',
            'entity_id' => $booking->id,
            'new_status' => 'مكتمل',
        ]);

        if ($booking->customer_id) {
            $this->assertDatabaseHas('notifications', [
                'user_id' => $booking->customer_id,
                'related_code' => $booking->booking_code,
            ]);
        }
    }

    public function test_admin_can_change_lab_and_pharmacy_status(): void
    {
        $lab = LabBooking::firstOrFail();
        $order = PharmacyOrder::firstOrFail();

        $this->actingAs($this->admin())
            ->patch('/admin/orders/lab/' . $lab->id . '/status', ['status' => 'تم سحب العينة'])
            ->assertSessionHasNoErrors();
        $this->assertSame('تم سحب العينة', $lab->fresh()->status);

        $this->actingAs($this->admin())
            ->patch('/admin/orders/pharmacy/' . $order->id . '/status', ['status' => 'قيد التجهيز'])
            ->assertSessionHasNoErrors();
        $this->assertSame('قيد التجهيز', $order->fresh()->status);

        $this->assertDatabaseHas('booking_status_history', ['entity_type' => 'lab', 'entity_id' => $lab->id]);
        $this->assertDatabaseHas('booking_status_history', ['entity_type' => 'pharmacy', 'entity_id' => $order->id]);
    }

    public function test_unknown_status_is_rejected(): void
    {
        $booking = ServiceBooking::firstOrFail();
        $before = $booking->status;

        $this->actingAs($this->admin())
            ->patch('/admin/orders/service/' . $booking->id . '/status', ['status' => 'حالة غير معروفة'])
            ->assertSessionHasErrors('status');

        $this->assertSame($before, $booking->fresh()->status);
    }

    public function test_admin_can_reply_to_complaint(): void
    {
        $complaint = Complaint::firstOrFail();

        $this->actingAs($this->admin())
            ->patch('/admin/complaints/' . $complaint->id, [
                'status' => 'answered',
                'response' => 'تم التواصل مع مقدم الخدمة وإعادة المبلغ.',
            ])
            ->assertSessionHasNoErrors();

        $complaint->refresh();
        $this->assertSame('answered', $complaint->status);
        $this->assertSame('تم التواصل مع مقدم الخدمة وإعادة المبلغ.', $complaint->response);
        $this->assertNotNull($complaint->handled_by);

        $this->assertDatabaseHas('booking_status_history', ['entity_type' => 'complaint', 'entity_id' => $complaint->id]);

        if ($complaint->customer_id) {
            $this->assertDatabaseHas('notifications', [
                'user_id' => $complaint->customer_id,
                'related_code' => $complaint->complaint_code,
            ]);
        }
    }

    public function test_answering_without_response_is_rejected(): void
    {
        $complaint = Complaint::firstOrFail();

        $this->actingAs($this->admin())
            ->patch('/admin/complaints/' . $complaint->id, ['status' => 'answered'])
            ->assertSessionHasErrors('response');

        $this->assertNotSame('answered', $complaint->fresh()->status);
    }

    public function test_customer_cannot_change_orders_or_complaints(): void
    {
        $booking = ServiceBooking::firstOrFail();
        $complaint = Complaint::firstOrFail();
        $before = $booking->status;

        $this->actingAs($this->customer())
            ->patch('/admin/orders/service/' . $booking->id . '/status', ['status' => 'مكتمل'])
            ->assertForbidden();

        $this->actingAs($this->customer())
            ->patch('/admin/complaints/' . $complaint->id, ['status' => 'closed'])
            ->assertForbidden();

        $this->assertSame($before, $booking->fresh()->status);
        $this->assertNull($complaint->fresh()->handled_by);
    }

    public function test_users_list_filters_by_search_and_role(): void
    {
        $this->actingAs($this->admin())->get('/pages/admin-users?q=sara')
            ->assertOk()
            ->assertSee('sara@carehub.local', false)
            ->assertDontSee('mohamed@carehub.local', false);

        $this->actingAs($this->admin())->get('/pages/admin-users?role=admin')
            ->assertOk()
            ->assertSee('admin@carehub.local', false)
            ->assertDontSee('sara@carehub.local', false);
    }

    public function test_orders_list_filters_by_type(): void
    {
        $booking = ServiceBooking::firstOrFail();

        $this->actingAs($this->admin())->get('/pages/admin-orders?type=pharmacy')
            ->assertOk()
            ->assertDontSee($booking->booking_code, false);
    }

    public function test_complaints_list_filters_by_search(): void
    {
        $this->actingAs($this->admin())->get('/pages/admin-complaints?q=لا-يوجد-مطابق')
            ->assertOk()
            ->assertSee('لا توجد شكاوى مطابقة', false);
    }
}
