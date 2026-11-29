<?php

namespace App\Services;

use App\Models\Order;
use App\Support\ReportPeriod;
use Carbon\Carbon;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Facades\DB;

class BestSellerService
{
    public const PERIODS = ReportPeriod::PERIODS;

    /** PRK-127: ubah pilihan filter menjadi rentang waktu. */
    public function resolvePeriod(string $period, ?string $start = null, ?string $end = null): array
    {
        return ReportPeriod::resolve($period, $start, $end);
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
