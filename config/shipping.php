<?php

return [
    /*
     * Titik gerai: Telang, Kamal, Bangkalan.
     * Koordinat ini dipakai sebagai asal rute ORS dan pusat peta checkout.
     */
    'store' => [
        'label' => env('SHIPPING_STORE_LABEL', 'Gerai Telang, Kamal, Bangkalan'),
        'lat' => (float) env('SHIPPING_STORE_LAT', -7.1292),
        'lng' => (float) env('SHIPPING_STORE_LNG', 112.7235),
    ],

    /*
     * Lapisan validasi 1: bounding box Bangkalan.
     * Lapisan validasi 2: jarak rute maksimal (lihat max_delivery_km).
     */
    'bbox' => [
        'min_lat' => (float) env('SHIPPING_BBOX_MIN_LAT', -7.20),
        'max_lat' => (float) env('SHIPPING_BBOX_MAX_LAT', -6.85),
        'min_lng' => (float) env('SHIPPING_BBOX_MIN_LNG', 112.68),
        'max_lng' => (float) env('SHIPPING_BBOX_MAX_LNG', 113.15),
    ],

    'max_delivery_km' => (float) env('SHIPPING_MAX_DELIVERY_KM', 25),

    /*
     * Tarif: 0 s.d. included_km gratis, setelah itu per_km_fee per km
     * yang dibulatkan ke atas. Contoh: 10 km -> ceil(10 - 3) * 2000 = Rp 14.000.
     */
    'included_km' => (float) env('SHIPPING_INCLUDED_KM', 3),
    'per_km_fee' => (int) env('SHIPPING_PER_KM_FEE', 2000),

    'reject_message' => 'Silahkan pesan di gerai terdekat anda',

    'cache_ttl' => (int) env('SHIPPING_CACHE_TTL', 86400),

    'ors' => [
        'key' => env('ORS_API_KEY'),
        'url' => env('ORS_URL', 'https://api.openrouteservice.org/v2/directions/driving-car'),
        'timeout' => (int) env('ORS_TIMEOUT', 8),
        'retries' => (int) env('ORS_RETRIES', 2),
    ],

    /*
     * Dipakai saat ORS timeout/gagal: jarak garis lurus dikali faktor belokan.
     */
    'fallback' => [
        'detour_factor' => (float) env('SHIPPING_FALLBACK_DETOUR', 1.3),
        'speed_kmh' => (float) env('SHIPPING_FALLBACK_SPEED_KMH', 25),
    ],
];
