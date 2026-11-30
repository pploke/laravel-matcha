<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use RuntimeException;
use Throwable;

/**
 * Menghitung jarak rute nyata dari gerai ke titik pelanggan.
 *
 * Sumber utama: OpenRouteService (profil driving-car).
 * Jika ORS gagal/timeout, pakai Haversine x faktor belokan agar checkout
 * tetap bisa dipakai. Fallback sengaja tidak di-cache.
 */
class RouteDistanceService
{
    /** Lapisan validasi 1: titik harus berada di bounding box Bangkalan. */
    public function isInBangkalan(float $lat, float $lng): bool
    {
        $bbox = config('shipping.bbox');

        return $lat >= (float) $bbox['min_lat']
            && $lat <= (float) $bbox['max_lat']
            && $lng >= (float) $bbox['min_lng']
            && $lng <= (float) $bbox['max_lng'];
    }

    /** Ongkir: gratis sampai included_km, lalu per km dibulatkan ke atas. */
    public function feeFor(float $km): int
    {
        return $this->billableKm($km) * (int) config('shipping.per_km_fee');
    }

    /**
     * Jarak + durasi rute. Cache HANYA hasil ORS yang berhasil.
     *
     * @return array{distance_km: float, duration_minutes: int, source: string}
     */
    public function route(float $lat, float $lng): array
    {
        $key = 'shipping:route:'
            .number_format($lat, 4, '.', '').':'
            .number_format($lng, 4, '.', '');

        $cached = Cache::get($key);

        if (is_array($cached)) {
            return $cached;
        }

        try {
            $response = Http::withHeaders([
                'Authorization' => (string) config('shipping.ors.key'),
                'Accept' => 'application/json',
            ])
                ->timeout((int) config('shipping.ors.timeout'))
                ->retry((int) config('shipping.ors.retries'), 200)
                ->post((string) config('shipping.ors.url'), [
                    // ORS memakai urutan [longitude, latitude].
                    'coordinates' => [
                        [
                            (float) config('shipping.store.lng'),
                            (float) config('shipping.store.lat'),
                        ],
                        [$lng, $lat],
                    ],
                ]);

            if (! $response->successful()) {
                throw new RuntimeException('ORS mengembalikan HTTP '.$response->status());
            }

            $summary = $response->json('routes.0.summary');

            if (! is_array($summary) || ! isset($summary['distance'], $summary['duration'])) {
                throw new RuntimeException('Respons ORS tidak memuat summary rute.');
            }

            $result = [
                'distance_km' => round(((float) $summary['distance']) / 1000, 2),
                'duration_minutes' => max(1, (int) ceil(((float) $summary['duration']) / 60)),
                'source' => 'ors',
            ];

            Cache::put($key, $result, (int) config('shipping.cache_ttl'));

            return $result;
        } catch (Throwable $e) {
            Log::warning('ORS gagal, memakai fallback Haversine', [
                'lat' => $lat,
                'lng' => $lng,
                'error' => $e->getMessage(),
            ]);

            return $this->haversine($lat, $lng);
        }
    }

    /**
     * Estimasi lengkap dipakai endpoint /shipping/estimate dan checkout.
     *
     * @return array{
     *     in_range: bool, distance_km: ?float, estimated_minutes: ?int,
     *     shipping_fee: int, billable_km: int, source: ?string, message: ?string
     * }
     */
    public function estimate(float $lat, float $lng): array
    {
        if (! $this->isInBangkalan($lat, $lng)) {
            return $this->rejected();
        }

        $route = $this->route($lat, $lng);

        if ($route['distance_km'] > (float) config('shipping.max_delivery_km')) {
            return $this->rejected();
        }

        $billableKm = $this->billableKm($route['distance_km']);

        return [
            'in_range' => true,
            'distance_km' => $route['distance_km'],
            'estimated_minutes' => $route['duration_minutes'],
            'shipping_fee' => $billableKm * (int) config('shipping.per_km_fee'),
            'billable_km' => $billableKm,
            'source' => $route['source'],
            'message' => null,
        ];
    }

    private function billableKm(float $km): int
    {
        $included = (float) config('shipping.included_km');

        return $km <= $included ? 0 : (int) ceil($km - $included);
    }

    /** @return array{in_range: bool, distance_km: null, estimated_minutes: null, shipping_fee: int, billable_km: int, source: null, message: string} */
    private function rejected(): array
    {
        return [
            'in_range' => false,
            'distance_km' => null,
            'estimated_minutes' => null,
            'shipping_fee' => 0,
            'billable_km' => 0,
            'source' => null,
            'message' => (string) config('shipping.reject_message'),
        ];
    }

    /** @return array{distance_km: float, duration_minutes: int, source: string} */
    private function haversine(float $lat, float $lng): array
    {
        $storeLat = (float) config('shipping.store.lat');
        $storeLng = (float) config('shipping.store.lng');

        $dLat = deg2rad($lat - $storeLat);
        $dLng = deg2rad($lng - $storeLng);

        $a = sin($dLat / 2) ** 2
            + cos(deg2rad($storeLat)) * cos(deg2rad($lat)) * sin($dLng / 2) ** 2;

        $straightKm = 6371.0 * 2 * asin(min(1.0, sqrt($a)));
        $km = round($straightKm * (float) config('shipping.fallback.detour_factor'), 2);

        $speed = max(1.0, (float) config('shipping.fallback.speed_kmh'));

        return [
            'distance_km' => $km,
            'duration_minutes' => max(1, (int) ceil($km / $speed * 60)),
            'source' => 'haversine',
        ];
    }
}
