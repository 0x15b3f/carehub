<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** صفحة الأعمال السابقة: تعرض المحتوى من الإعدادات، بالعربية واتجاه RTL، وتظهر في الهيدر. */
class PortfolioPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_portfolio_page_renders_with_projects(): void
    {
        $response = $this->get('/pages/portfolio');

        $response->assertOk()
            ->assertSee('الأعمال السابقة', false)
            ->assertSee('المدة:', false)
            ->assertSee('رعاية يومية لكبير سن داخل المنزل', false)
            ->assertSee('النتيجة:', false)->assertSee('وصف العمل:')->assertSee('٢ ساعة')->assertSee('أمثلة توضيحية');
    }

    public function test_portfolio_page_is_rtl_and_lists_categories(): void
    {
        $response = $this->get('/pages/portfolio');

        $response->assertOk()
            ->assertSee('dir="rtl"', false)
            ->assertSee('سحب عينات وتحاليل', false)
            ->assertSee('متابعة مرضى مزمنين', false);
    }

    public function test_portfolio_link_appears_in_public_navigation(): void
    {
        $this->get('/pages/home')
            ->assertOk()
            ->assertSee('أعمالنا', false)
            ->assertSee('/pages/portfolio', false);
    }

    public function test_legacy_html_link_redirects_to_the_page(): void
    {
        $this->get('/pages/portfolio.html')->assertRedirect('/pages/portfolio');
    }
}
