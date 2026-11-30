<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\Product;
use App\Services\CartService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Tests\TestCase;

class ShippingCheckoutTest extends TestCase
{
    use RefreshDatabase;

    private const ORS_URL = 'https://api.openrouteservice.org/v2/directions/driving-car';

    protected function setUp(): void
    {
        parent::setUp();

        config([
            'shipping.ors.url' => self::ORS_URL,
            'shipping.ors.key' => 'test-ors-key',
            'shipping.ors.retries' => 0,
        ]);

        Cache::flush();
        Http::preventStrayRequests();
    }

    private function createProduct(array $overrides = []): Product
    {
        return Product::create(array_merge([
            'name' => 'Matcha Powder',
            'base_price' => 45000,
            'weight_grams' => 500,
            'is_active' => true,
        ], $overrides));
    }

    private function seedCart(Product $product, int $qty): void
    {
        app(CartService::class)->add($product->id, null, 'normal', '', $qty);
    }

    private function newToken(): string
    {
        $token = (string) Str::uuid();
        $this->withSession(['checkout_tokens' => [$token]]);

        return $token;
    }

    /** @return array<string, mixed> */
    private function payload(string $token, string $type = 'antar', array $overrides = []): array
    {
        return array_merge([
            'name' => 'Budi',
            'phone' => '08123456789',
            'type' => $type,
            'address' => $type === 'antar' ? 'Jl. Mawar No. 1' : null,
            'pickup' => $type === 'ambil' ? 'Secepatnya (± 15 menit)' : null,
            'checkout_token' => $token,
            'payment_method' => Order::PAYMENT_METHOD_CASH,
            'customer_lat' => $type === 'antar' ? -7.10 : null,
            'customer_lng' => $type === 'antar' ? 112.80 : null,
            'customer_address_detail' => $type === 'antar' ? 'Depan masjid' : null,
        ], $overrides);
    }

    private function fakeRoute(float $km = 10.0, int $minutes = 25): void
    {
        Http::fake([
            self::ORS_URL => Http::response([
                'routes' => [[
                    'summary' => [
                        'distance' => (int) round($km * 1000),
                        'duration' => $minutes * 60,
                    ],
                ]],
            ]),
        ]);
    }

    public function test_pickup_checkout_sets_zero_fee_and_skips_ors(): void
    {
        Http::fake();

        $product = $this->createProduct(['base_price' => 45000]);
        $token = $this->newToken();
        $this->seedCart($product, 2);

        $this->post('/checkout', $this->payload($token, 'ambil', [
            'shipping_fee' => 50000,
            'customer_lat' => -7.10,
            'customer_lng' => 112.80,
        ]))->assertRedirect();

        Http::assertNothingSent();

        $order = Order::firstOrFail();
        $this->assertSame(0, (int) $order->shipping_fee);
        $this->assertNull($order->customer_lat);
        $this->assertNull($order->customer_lng);
        $this->assertNull($order->customer_address_detail);
        $this->assertNull($order->distance_km);
        $this->assertNull($order->estimated_minutes);
        $this->assertNull($order->delivery_status);
        $this->assertSame(90000, (int) $order->total_amount);
    }

    public function test_delivery_checkout_recalculates_fee_and_stores_route_metadata(): void
    {
        $this->fakeRoute(10.0, 25);

        $product = $this->createProduct(['name' => 'Ceremonial Matcha Tin', 'base_price' => 60000]);
        $token = $this->newToken();
        $this->seedCart($product, 3);

        $this->post('/checkout', $this->payload($token, 'antar', [
            'shipping_fee' => 100,
            'distance_km' => 999,
        ]))->assertRedirect();

        Http::assertSent(fn (Request $request) => $request->url() === self::ORS_URL);

        $order = Order::firstOrFail();
        $this->assertSame(14000, (int) $order->shipping_fee);
        $this->assertSame(10.0, (float) $order->distance_km);
        $this->assertSame(25, (int) $order->estimated_minutes);
        $this->assertSame(-7.1, (float) $order->customer_lat);
        $this->assertSame(112.8, (float) $order->customer_lng);
        $this->assertSame('Depan masjid', $order->customer_address_detail);
        $this->assertSame(Order::DELIVERY_STATUS_WAITING, $order->delivery_status);
        $this->assertNotNull($order->delivery_status_updated_at);
        $this->assertSame(180000, (int) $order->subtotal);
        $this->assertSame(194000, (int) $order->total_amount);
    }

    public function test_delivery_checkout_rejects_point_outside_bangkalan(): void
    {
        Http::fake();

        $product = $this->createProduct();
        $token = $this->newToken();
        $this->seedCart($product, 1);

        $this->from('/checkout')->post('/checkout', $this->payload($token, 'antar', [
            'customer_lat' => -7.50,
            'customer_lng' => 112.80,
        ]))
            ->assertRedirect('/checkout')
            ->assertSessionHasErrors(['customer_lat']);

        Http::assertNothingSent();
        $this->assertSame(0, Order::count());
    }

    public function test_delivery_checkout_requires_coordinates_and_address_detail(): void
    {
        Http::fake();

        $product = $this->createProduct();
        $token = $this->newToken();
        $this->seedCart($product, 1);

        $this->from('/checkout')->post('/checkout', $this->payload($token, 'antar', [
            'customer_lat' => null,
            'customer_lng' => null,
            'customer_address_detail' => null,
        ]))
            ->assertRedirect('/checkout')
            ->assertSessionHasErrors([
                'customer_lat',
                'customer_lng',
                'customer_address_detail',
            ]);

        Http::assertNothingSent();
        $this->assertSame(0, Order::count());
    }

    public function test_checkout_rejects_empty_cart_before_calling_ors(): void
    {
        Http::fake();
        $token = $this->newToken();

        $this->from('/checkout')->post('/checkout', $this->payload($token))
            ->assertRedirect('/checkout')
            ->assertSessionHas('error');

        Http::assertNothingSent();
        $this->assertSame(0, Order::count());
    }

    public function test_delivery_checkout_uses_fallback_when_ors_fails(): void
    {
        Http::fake([self::ORS_URL => Http::response([], 500)]);

        $product = $this->createProduct(['base_price' => 30000]);
        $token = $this->newToken();
        $this->seedCart($product, 2);

        $this->post('/checkout', $this->payload($token))->assertRedirect();

        $order = Order::firstOrFail();
        $this->assertGreaterThan(0.0, (float) $order->distance_km);
        $this->assertSame(Order::DELIVERY_STATUS_WAITING, $order->delivery_status);
        $this->assertSame(60000 + (int) $order->shipping_fee, (int) $order->total_amount);
    }

    public function test_delivery_checkout_keeps_idempotency_for_double_submit(): void
    {
        $this->fakeRoute(5.0, 15);

        $product = $this->createProduct();
        $token = $this->newToken();
        $this->seedCart($product, 1);
        $payload = $this->payload($token);

        $this->post('/checkout', $payload)->assertRedirect();
        $order = Order::firstOrFail();

        $this->post('/checkout', $payload)
            ->assertRedirect(route('payment.show', $order));

        $this->assertSame(1, Order::count());
    }

    public function test_checkout_page_renders_shipping_map_and_new_fields(): void
    {
        Http::fake();

        $product = $this->createProduct();
        $this->seedCart($product, 1);

        $this->get('/checkout')
            ->assertOk()
            ->assertSee('name="checkout_token"', false)
            ->assertSee('data-shipping-map', false)
            ->assertSee('name="customer_lat"', false)
            ->assertSee('name="customer_lng"', false)
            ->assertSee('name="customer_address_detail"', false)
            ->assertSee('Ongkir sesuai jarak tempuh')
            ->assertDontSee('name="shipping_destination_id"', false)
            ->assertDontSee('name="shipping_courier"', false)
            ->assertDontSee('name="shipping_service"', false);
    }
}
