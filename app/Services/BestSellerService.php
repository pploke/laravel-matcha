<?php

namespace App\Services;

use App\Models\Order;
use Carbon\Carbon;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Facades\DB;

class BestSellerService
{
    public const PERIODS = [
        'today' => 'Hari Ini',
        'week' => 'Minggu Ini',
        'month' => 'Bulan Ini',
        'year' => 'Tahun Ini',
        'all' => 'Semua Waktu',
        'custom' => 'Pilih Tanggal',
    ];

    /**
     * PRK-127: ubah pilihan filter menjadi rentang waktu.
     *
     * @return array{0: ?Carbon, 1: ?Carbon, 2: string} [dari, sampai, label]
     */
    public function resolvePeriod(string $period, ?string $start = null, ?string $end = null): array
    {
        $now = now();

        return match ($period) {
            'today' => [$now->copy()->startOfDay(), $now->copy()->endOfDay(), 'Hari Ini'],
            'week' => [$now->copy()->startOfWeek(), $now->copy()->endOfWeek(), 'Minggu Ini'],
            'year' => [$now->copy()->startOfYear(), $now->copy()->endOfYear(), 'Tahun ' . $now->year],
            'all' => [null, null, 'Semua Waktu'],
            'custom' => $this->customRange($start, $end),
            default => [
                $now->copy()->startOfMonth(),
                $now->copy()->endOfMonth(),
                $now->copy()->locale('id')->translatedFormat('F Y'),
            ],
        };
    }

    private function customRange(?string $start, ?string $end): array
    {
        $from = Carbon::parse($start ?: today()->startOfMonth()->toDateString())->startOfDay();
        $to = Carbon::parse($end ?: today()->toDateString())->endOfDay();

        $label = $from->copy()->locale('id')->translatedFormat('d M Y')
            . ' – '
            . $to->copy()->locale('id')->translatedFormat('d M Y');

        return [$from, $to, $label];
    }

    /**
     * PRK-124 + PRK-125: hitung jumlah terjual per produk, lalu urutkan dari yang terlaris.
     * Hanya pesanan berstatus COMPLETED yang dihitung (sama seperti laporan penjualan).
     */
    public function query(?Carbon $from = null, ?Carbon $to = null): Builder
    {
        return DB::table('order_items')
            ->join('orders', 'orders.id', '=', 'order_items.order_id')
            ->join('products', 'products.id', '=', 'order_items.product_id')
            ->where('orders.order_status', Order::STATUS_COMPLETED)
            ->when($from, fn ($q) => $q->where('orders.completed_at', '>=', $from))
            ->when($to, fn ($q) => $q->where('orders.completed_at', '<=', $to))
            ->groupBy('products.id', 'products.name', 'products.image_url')
            ->selectRaw('
                products.id,
                products.name,
                products.image_url,
                SUM(order_items.quantity) AS total_sold,
                SUM(order_items.quantity * order_items.unit_price) AS revenue,
                COUNT(DISTINCT order_items.order_id) AS order_count
            ')
            ->orderByDesc('total_sold')
            ->orderByDesc('revenue')
            ->orderBy('products.name');
    }

    /** Ringkasan di atas tabel: total unit terjual & pendapatan untuk periode terpilih. */
    public function summary(?Carbon $from = null, ?Carbon $to = null): array
    {
        $rows = $this->query($from, $to)->get();

        return [
            'products' => $rows->count(),
            'units' => (int) $rows->sum('total_sold'),
            'revenue' => (int) $rows->sum('revenue'),
            'top' => $rows->first(),
        ];
    }
}
