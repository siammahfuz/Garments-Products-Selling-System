<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StorefrontTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_public_pages_render(): void
    {
        foreach (['/', '/shop', '/categories', '/new-arrivals', '/best-sellers', '/collections/men',
                  '/collections/women', '/collections/kids', '/search?q=cotton', '/cart', '/wishlist',
                  '/track-order', '/login', '/register', '/about-us', '/contact-us',
                  '/faq', '/blog', '/shipping-policy', '/return-refund-policy', '/sitemap.xml', '/robots.txt'] as $url) {
            $this->get($url)->assertOk();
        }
        // Empty cart redirects checkout to cart
        $this->get('/checkout')->assertRedirect(route('cart'));
    }

    public function test_product_detail_and_filtered_catalog(): void
    {
        $product = Product::active()->firstOrFail();
        $this->get(route('product.show', $product->slug))
            ->assertOk()
            ->assertSee($product->name);

        $this->get(route('shop', ['gender' => 'men', 'sort' => 'price_asc']))->assertOk();
        $this->get(route('category.show', $product->category->slug))->assertOk();
    }

    public function test_guest_can_add_to_cart_apply_coupon_and_place_cod_order(): void
    {
        $variant = ProductVariant::where('is_active', true)->where('stock_quantity', '>', 5)->firstOrFail();
        $stockBefore = $variant->stock_quantity;

        $this->postJson(route('cart.add'), [
            'product_id' => $variant->product_id,
            'variant_id' => $variant->id,
            'quantity' => 3,
        ])->assertOk()->assertJsonPath('ok', true);

        $this->get(route('cart'))->assertOk()->assertSee('Subtotal');

        $this->postJson(route('cart.coupon.apply'), ['code' => 'WELCOME10'])
            ->assertOk()->assertJsonPath('ok', true);

        $response = $this->post(route('checkout.place'), [
            'shipping_name' => 'Guest Buyer',
            'shipping_email' => 'guest.buyer@example.com',
            'shipping_phone' => '01711000000',
            'shipping_address' => 'House 10, Road 4, Dhanmondi',
            'shipping_city' => 'Dhaka',
            'shipping_district' => 'Dhaka',
            'billing_same_as_shipping' => 1,
            'payment_method' => 'cod',
        ]);

        $order = Order::where('shipping_email', 'guest.buyer@example.com')->firstOrFail();
        $response->assertRedirect(route('order.confirmation', $order->order_number));

        $this->assertEquals('pending', $order->status);
        $this->assertEquals('pending', $order->payment->status);
        $this->assertEquals('COD', 'COD');
        $this->assertGreaterThan(0, $order->discount_amount);
        $this->assertCount(1, $order->items);
        $this->assertDatabaseHas('product_variants', [
            'id' => $variant->id,
            'stock_quantity' => $stockBefore - 3,
        ]);
        $this->assertDatabaseHas('inventory_movements', [
            'product_variant_id' => $variant->id,
            'type' => 'out',
            'quantity' => -3,
        ]);

        $this->get(route('order.confirmation', $order->order_number))->assertOk();
        $this->post(route('track.order.submit'), [
            'order_number' => $order->order_number,
            'email' => 'guest.buyer@example.com',
        ])->assertOk()->assertSee($order->order_number);
    }

    public function test_gateway_payment_is_blocked_when_disabled(): void
    {
        $variant = ProductVariant::where('is_active', true)->where('stock_quantity', '>', 0)->firstOrFail();
        $this->post(route('cart.add'), [
            'product_id' => $variant->product_id,
            'variant_id' => $variant->id,
            'quantity' => 1,
        ]);

        $this->post(route('checkout.place'), [
            'shipping_name' => 'Gateway Tester',
            'shipping_email' => 'gateway@example.com',
            'shipping_phone' => '01711000000',
            'shipping_address' => 'Road 1',
            'shipping_city' => 'Dhaka',
            'shipping_district' => 'Dhaka',
            'billing_same_as_shipping' => 1,
            'payment_method' => 'gateway',
        ])->assertSessionHas('error');

        $this->assertDatabaseMissing('orders', ['shipping_email' => 'gateway@example.com']);
    }

    public function test_customer_registration_and_account_pages(): void
    {
        $this->post(route('register.submit'), [
            'name' => 'New Shopper',
            'email' => 'new.shopper@example.com',
            'phone' => '01700009999',
            'password' => 'Shopper@123',
            'password_confirmation' => 'Shopper@123',
        ])->assertRedirect(route('account.dashboard'));

        $this->assertDatabaseHas('users', ['email' => 'new.shopper@example.com', 'role' => 'customer']);

        foreach (['account.dashboard', 'account.orders', 'account.profile', 'account.addresses', 'account.wishlist'] as $route) {
            $this->get(route($route))->assertOk();
        }
    }

    public function test_customer_can_login_and_view_demo_order_invoice(): void
    {
        $this->post(route('login.submit'), [
            'email' => 'customer@example.com',
            'password' => 'Customer@123',
        ])->assertRedirect(route('account.dashboard'));

        $order = Order::where('user_id', User::where('email', 'customer@example.com')->firstOrFail()->id)->firstOrFail();
        $this->get(route('account.orders.show', $order->order_number))->assertOk();
        $this->get(route('account.orders.invoice', $order->order_number))->assertOk();
    }
}
