<?php

namespace Tests\Unit;

use App\Services\RouteDistanceService;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class RouteDistanceServiceTest extends TestCase
{
    private RouteDistanceService $service;

    protected function setUp(): void
    {
        parent::setUp();

        config([
            'shipping.ors.retries' => 0,
            'shipping.cache_ttl' => 600,
        ]);

        Cache::flush();
        Http::preventStrayRequests();

        $this->service = app(RouteDistanceService::class);
    }

    public function test_bbox_menerima_bangkalan_dan_menolak_luar_bangkalan(): void
    {
        $this->assertTrue($this->service->isInBangkalan(-7.1292, 112.7235));
        $this->assertTrue($this->service->isInBangkalan(-6.85, 113.15));
        $this->assertFalse($this->service->isInBangkalan(-7.21, 112.7235));
        $this->assertFalse($this->service->isInBangkalan(-7.1292, 113.16));
    }

    public function test_tarif_gratis_sampai_tiga_km_lalu_per_km_dibulatkan_atas(): void
    {
        $this->assertSame(0, $this->service->feeFor(0.0));
        $this->assertSame(0, $this->service->feeFor(3.0));
        $this->assertSame(2000, $this->service->feeFor(3.01));
        $this->assertSame(4000, $this->service->feeFor(5.0));
        $this->assertSame(14000, $this->service->feeFor(10.0));
        $this->assertSame(44000, $this->service->feeFor(25.0));
    }

    public function test_route_memakai_ors_dan_mengirim_koordinat_dalam_urutan_lng_lat(): void
    {
        Http::fake([
            '*' => Http::response([
                'routes' => [['summary' => ['distance' => 10000, 'duration' => 1200]]],
            ]),
        ]);

        $result = $this->service->route(-7.10, 112.80);

        $this->assertSame(10.0, $result['distance_km']);
        $this->assertSame(20, $result['duration_minutes']);
        $this->assertSame('ors', $result['source']);

        Http::assertSent(function (Request $request) {
            $coordinates = $request->data()['coordinates'] ?? [];

            return $request->hasHeader('Authorization')
                && $coordinates[0] === [112.7235, -7.1292]
                && $coordinates[1] === [112.8, -7.1];
        });
    }

    public function test_route_di_cache_berdasarkan_koordinat_empat_desimal(): void
    {
        Http::fake([
            '*' => Http::response([
                'routes' => [['summary' => ['distance' => 5000, 'duration' => 600]]],
            ]),
        ]);

        $first = $this->service->route(-7.10001, 112.80001);
        $second = $this->service->route(-7.10004, 112.80004);

        $this->assertSame($first, $second);
        Http::assertSentCount(1);
    }

    public function test_ors_gagal_memakai_fallback_haversine(): void
    {
        Http::fake(['*' => Http::response([], 500)]);

        $result = $this->service->route(-7.13, 112.73);

        $this->assertSame('haversine', $result['source']);
        $this->assertGreaterThan(0.0, $result['distance_km']);
        $this->assertGreaterThanOrEqual(1, $result['duration_minutes']);
    }

    public function test_hasil_fallback_tidak_di_cache(): void
    {
        Http::fake([
            '*' => Http::sequence()
                ->push([], 500)
                ->push(['routes' => [['summary' => ['distance' => 8000, 'duration' => 900]]]]),
        ]);

        $fallback = $this->service->route(-7.13, 112.73);
        $recovered = $this->service->route(-7.13, 112.73);

        $this->assertSame('haversine', $fallback['source']);
        $this->assertSame('ors', $recovered['source']);
        Http::assertSentCount(2);
    }

    public function test_titik_luar_bangkalan_ditolak_tanpa_memanggil_ors(): void
    {
        $result = $this->service->estimate(-7.50, 112.80);

        $this->assertFalse($result['in_range']);
        $this->assertSame('Silahkan pesan di gerai terdekat anda', $result['message']);
        Http::assertNothingSent();
    }

    public function test_rute_lebih_dari_25_km_ditolak(): void
    {
        Http::fake([
            '*' => Http::response([
                'routes' => [['summary' => ['distance' => 30000, 'duration' => 2400]]],
            ]),
        ]);

        $result = $this->service->estimate(-7.00, 113.00);

        $this->assertFalse($result['in_range']);
        $this->assertSame('Silahkan pesan di gerai terdekat anda', $result['message']);
    }

    public function test_estimasi_mengembalikan_jarak_eta_dan_ongkir(): void
    {
        Http::fake([
            '*' => Http::response([
                'routes' => [['summary' => ['distance' => 10000, 'duration' => 1500]]],
            ]),
        ]);

        $result = $this->service->estimate(-7.10, 112.80);

        $this->assertTrue($result['in_range']);
        $this->assertSame(10.0, $result['distance_km']);
        $this->assertSame(25, $result['estimated_minutes']);
        $this->assertSame(7, $result['billable_km']);
        $this->assertSame(14000, $result['shipping_fee']);
        $this->assertSame('ors', $result['source']);
    }
}
