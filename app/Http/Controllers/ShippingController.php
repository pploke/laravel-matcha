<?php

namespace App\Http\Controllers;

use App\Services\RouteDistanceService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ShippingController extends Controller
{
    public function __construct(
        private readonly RouteDistanceService $routeDistance
    ) {}

    /**
     * Estimasi ongkir berbasis jarak rute dari gerai ke titik pelanggan.
     * Frontend tidak pernah mengirim ongkir; semuanya dihitung di server.
     */
    public function estimate(Request $request): JsonResponse
    {
        // Anggap "antar" sebagai default agar required_if tetap aktif saat type dihilangkan.
        $request->merge(['type' => $request->input('type', 'antar')]);

        $data = $request->validate([
            'type' => ['nullable', 'in:antar,ambil'],
            'lat' => ['required_if:type,antar', 'nullable', 'numeric', 'between:-90,90'],
            'lng' => ['required_if:type,antar', 'nullable', 'numeric', 'between:-180,180'],
        ], [
            'lat.required_if' => 'Titik lokasi pengantaran wajib ditentukan.',
            'lng.required_if' => 'Titik lokasi pengantaran wajib ditentukan.',
        ]);

        if (($data['type'] ?? 'antar') === 'ambil') {
            return response()->json([
                'in_range' => true,
                'distance_km' => 0,
                'estimated_minutes' => 0,
                'shipping_fee' => 0,
                'billable_km' => 0,
                'source' => 'pickup',
                'message' => null,
            ]);
        }

        $estimate = $this->routeDistance->estimate(
            (float) $data['lat'],
            (float) $data['lng']
        );

        return response()->json($estimate, $estimate['in_range'] ? 200 : 422);
    }
}
