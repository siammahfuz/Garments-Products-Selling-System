<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Coupon;
use App\Models\Order;
use App\Models\ProductVariant;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    private function loginAsAdmin(): void
    {
        $this->post(route('admin.login.submit'), [
            'email' => 'admin@aurelia-atelier.local',
            'password' => 'Admin@123',
        ])->assertRedirect(route('admin.dashboard'));
    }

    public function test_guest_cannot_access_admin_dashboard(): void
    {
        $this->get(route('admin.dashboard'))->assertRedirect(route('admin.login'));
    }

    public function test_admin_pages_render(): void
    {
        $this->loginAsAdmin();
        $order = Order::firstOrFail();

        foreach (['admin.dashboard', 'admin.profile', 'admin.products.index', 'admin.products.create',
                  'admin.categories.index', 'admin.brands.index', 'admin.attributes.index', 'admin.inventory',
                  'admin.orders.index', 'admin.orders.show', 'admin.orders.invoice', 'admin.payments.index',
                  'admin.returns.index', 'admin.refunds.index', 'admin.coupons.index', 'admin.customers.index',
                  'admin.banners.index', 'admin.pages.index', 'admin.blog-posts.index', 'admin.testimonials.index',
                  'admin.faqs.index', 'admin.reviews.index', 'admin.messages.index', 'admin.shipping.index',
                  'admin.settings.index', 'admin.logs.index', 'admin.reports.index'] as $route) {
            $this->get(route($route, $route === 'admin.orders.show' || $route === 'admin.orders.invoice' ? $order->order_number : []))
                ->assertOk();
        }
    }

    public function test_admin_can_create_update_and_delete_coupon(): void
    {
        $this->loginAsAdmin();

        $this->post(route('admin.coupons.store'), [
            'code' => 'TEST25',
            'type' => 'percentage',
            'value' => 25,
            'min_order_amount' => 500,
            'max_discount' => 300,
            'is_active' => 1,
        ])->assertRedirect(route('admin.coupons.index'));

        $coupon = Coupon::where('code', 'TEST25')->firstOrFail();
        $this->get(route('admin.coupons.edit', $coupon))->assertOk()->assertSee('TEST25');

        $this->put(route('admin.coupons.update', $coupon), [
            'code' => 'TEST25',
            'type' => 'percentage',
            'value' => 30,
            'min_order_amount' => 600,
            'is_active' => 1,
        ])->assertRedirect(route('admin.coupons.index'));
        $this->assertEquals(30, $coupon->fresh()->value);

        $this->delete(route('admin.coupons.destroy', $coupon))->assertRedirect();
        $this->assertSoftDeleted('coupons', ['code' => 'TEST25']);
    }

    public function test_admin_can_manage_category_and_unique_slugs(): void
    {
        $this->loginAsAdmin();

        foreach (['First Smoke Category', 'First Smoke Category'] as $name) {
            $this->post(route('admin.categories.store'), [
                'name' => $name,
                'gender' => 'all',
                'is_active' => 1,
            ])->assertRedirect(route('admin.categories.index'));
        }

        $this->assertDatabaseHas('categories', ['name' => 'First Smoke Category', 'slug' => 'first-smoke-category']);
        $this->assertDatabaseHas('categories', ['name' => 'First Smoke Category', 'slug' => 'first-smoke-category-2']);
    }

    public function test_admin_can_update_order_status_and_adjust_inventory(): void
    {
        $this->loginAsAdmin();
        $order = Order::firstOrFail();

        $this->patch(route('admin.orders.status', $order->order_number), ['status' => 'cancelled'])
            ->assertRedirect();
        $this->assertEquals('cancelled', $order->fresh()->status);

        $variant = ProductVariant::firstOrFail();
        $stock = $variant->stock_quantity + 7;
        $this->patch(route('admin.inventory.update', $variant), ['stock_quantity' => $stock])
            ->assertRedirect();
        $this->assertEquals($stock, $variant->fresh()->stock_quantity);
        $this->assertDatabaseHas('inventory_movements', [
            'product_variant_id' => $variant->id,
            'type' => 'adjustment',
            'quantity' => 7,
        ]);
    }

    public function test_admin_can_save_settings(): void
    {
        $this->loginAsAdmin();

        $this->patch(route('admin.settings.update'), [
            'settings' => ['store_name' => 'Aurelia Test Atelier', 'currency_symbol' => '৳'],
        ])->assertRedirect();

        $this->assertEquals('Aurelia Test Atelier', \App\Models\WebsiteSetting::get('store_name'));
    }
}
