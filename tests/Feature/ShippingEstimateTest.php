<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class ShippingEstimateTest extends TestCase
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

    public function test_pickup_estimate_is_free_without_external_api(): void
    {
        Http::fake();

        $this->getJson('/shipping/estimate?type=ambil')
            ->assertOk()
            ->assertJson([
                'in_range' => true,
                'distance_km' => 0,
                'estimated_minutes' => 0,
                'shipping_fee' => 0,
                'source' => 'pickup',
                'message' => null,
            ]);

        Http::assertNothingSent();
    }

    public function test_delivery_estimate_returns_route_distance_eta_and_fee(): void
    {
        $this->fakeRoute(10.0, 25);

        $this->getJson('/shipping/estimate?type=antar&lat=-7.10&lng=112.80')
            ->assertOk()
            ->assertJson([
                'in_range' => true,
                'distance_km' => 10.0,
                'estimated_minutes' => 25,
                'shipping_fee' => 14000,
                'billable_km' => 7,
                'source' => 'ors',
            ]);

        Http::assertSent(function (Request $request) {
            return $request->url() === self::ORS_URL
                && $request->hasHeader('Authorization', 'test-ors-key')
                && $request->data()['coordinates'] === [[112.7235, -7.1292], [112.8, -7.1]];
        });
    }

    public function test_delivery_estimate_requires_coordinates(): void
    {
        Http::fake();

        $this->getJson('/shipping/estimate')
            ->assertStatus(422)
            ->assertJsonValidationErrors(['lat', 'lng']);

        Http::assertNothingSent();
    }

    public function test_delivery_estimate_rejects_invalid_coordinates(): void
    {
        Http::fake();

        $this->getJson('/shipping/estimate?type=antar&lat=abc&lng=999')
            ->assertStatus(422)
            ->assertJsonValidationErrors(['lat', 'lng']);

        Http::assertNothingSent();
    }

    public function test_point_outside_bangkalan_is_rejected_without_calling_ors(): void
    {
        Http::fake();

        $this->getJson('/shipping/estimate?type=antar&lat=-7.50&lng=112.80')
            ->assertStatus(422)
            ->assertJson([
                'in_range' => false,
                'message' => 'Silahkan pesan di gerai terdekat anda',
            ]);

        Http::assertNothingSent();
    }

    public function test_route_longer_than_max_delivery_is_rejected(): void
    {
        $this->fakeRoute(30.0, 45);

        $this->getJson('/shipping/estimate?type=antar&lat=-7.00&lng=113.00')
            ->assertStatus(422)
            ->assertJson([
                'in_range' => false,
                'message' => 'Silahkan pesan di gerai terdekat anda',
            ]);
    }

    public function test_estimate_still_succeeds_with_haversine_when_ors_fails(): void
    {
        Http::fake([self::ORS_URL => Http::response([], 500)]);

        $response = $this->getJson('/shipping/estimate?type=antar&lat=-7.13&lng=112.73')
            ->assertOk()
            ->assertJsonPath('in_range', true)
            ->assertJsonPath('source', 'haversine');

        $this->assertGreaterThan(0.0, (float) $response->json('distance_km'));
    }
}
