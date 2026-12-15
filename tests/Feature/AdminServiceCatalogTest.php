<?php

namespace Tests\Feature;

use App\Models\ServiceCatalog;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** إدارة دليل الخدمات: إضافة، تعديل، إيقاف وإعادة تفعيل، للإدارة فقط. */
class AdminServiceCatalogTest extends TestCase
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

    public function test_admin_services_page_renders_with_actions(): void
    {
        $this->actingAs($this->admin())->get('/pages/admin-services')
            ->assertOk()
            ->assertSee('إدارة الخدمات', false)
            ->assertSee('إضافة خدمة', false)
            ->assertSee('تعديل', false);
    }

    public function test_admin_can_create_service(): void
    {
        $this->actingAs($this->admin())->post('/admin/services', [
            'service_name' => 'جلسات تخاطب منزلية',
            'category' => 'الخدمات الطبية',
            'description' => 'جلسات أسبوعية في المنزل.',
            'default_price' => 250,
            'is_active' => '1',
        ])->assertSessionHasNoErrors();

        $this->assertDatabaseHas('service_catalog', [
            'service_name' => 'جلسات تخاطب منزلية',
            'category' => 'الخدمات الطبية',
            'is_active' => true,
        ]);
    }

    public function test_create_validates_required_fields(): void
    {
        $this->actingAs($this->admin())->post('/admin/services', ['service_name' => ''])
            ->assertSessionHasErrors(['service_name', 'category']);

        $this->assertSame(0, ServiceCatalog::where('service_name', '')->count());
    }

    public function test_admin_can_edit_service(): void
    {
        $service = ServiceCatalog::firstOrFail();

        $this->actingAs($this->admin())->patch('/admin/services/' . $service->id, [
            'service_name' => 'اسم محدّث',
            'category' => $service->category,
            'description' => $service->description,
            'default_price' => 300,
            'is_active' => '1',
        ])->assertSessionHasNoErrors();

        $service->refresh();
        $this->assertSame('اسم محدّث', $service->service_name);
        $this->assertEquals(300, $service->default_price);
    }

    public function test_admin_can_deactivate_and_reactivate_service(): void
    {
        $service = ServiceCatalog::where('is_active', true)->firstOrFail();

        $this->actingAs($this->admin())->post('/admin/services/' . $service->id . '/toggle')->assertSessionHasNoErrors();
        $this->assertFalse($service->fresh()->is_active);

        $this->actingAs($this->admin())->post('/admin/services/' . $service->id . '/toggle')->assertSessionHasNoErrors();
        $this->assertTrue($service->fresh()->is_active);
    }

    public function test_customer_cannot_change_catalog(): void
    {
        $service = ServiceCatalog::firstOrFail();

        $this->actingAs($this->customer())->post('/admin/services', [
            'service_name' => 'خدمة من عميل',
            'category' => 'اختبار',
        ])->assertForbidden();

        $this->actingAs($this->customer())->patch('/admin/services/' . $service->id, [
            'service_name' => 'تعديل من عميل',
            'category' => $service->category,
        ])->assertForbidden();

        $this->actingAs($this->customer())->post('/admin/services/' . $service->id . '/toggle')->assertForbidden();

        $this->assertDatabaseMissing('service_catalog', ['service_name' => 'خدمة من عميل']);
        $this->assertNotSame('تعديل من عميل', $service->fresh()->service_name);
    }
}
