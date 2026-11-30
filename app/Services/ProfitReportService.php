<?php

namespace App\Services;

use App\Models\Expense;
use App\Models\Order;
use App\Models\Product;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class ProfitReportService
{
    /**
     * Kategori pengeluaran yang TIDAK dihitung sebagai biaya operasional,
     * karena biayanya sudah masuk HPP (snapshot harga modal per item).
     * Menghitung keduanya akan membuat biaya bahan terhitung dua kali.
     */
    public const EXCLUDED_EXPENSE_CATEGORIES = ['Bahan Baku'];

    /** PRK-130: laba kotor = penjualan bersih - HPP. */
    public static function grossProfit(int $netSales, int $cogs): int
    {
        return $netSales - $cogs;
    }

    /** PRK-131: laba bersih = laba kotor - biaya operasional. */
    public static function netProfit(int $grossProfit, int $operatingExpenses): int
    {
        return $grossProfit - $operatingExpenses;
    }

    /** Margin dalam persen (1 desimal); 0 jika penjualan 0. */
    public static function margin(int $profit, int $netSales): float
    {
        return $netSales > 0 ? round($profit / $netSales * 100, 1) : 0.0;
    }

    /**
     * Laporan laba lengkap untuk satu periode.
     * Pendapatan memakai harga barang saja (ongkir tidak dihitung sebagai penjualan),
     * hanya dari pesanan berstatus COMPLETED berdasarkan completed_at.
     */
    public function report(?Carbon $from = null, ?Carbon $to = null): array
    {
        $products = $this->productRows($from, $to);

        $grossSales = (int) $products->sum('revenue');
        $discount = $this->discountTotal($from, $to);
        $netSales = $grossSales - $discount;
        $cogs = (int) $products->sum('cogs');

        $grossProfit = self::grossProfit($netSales, $cogs);

        $expenseRows = $this->expenseRows($from, $to);
        $operatingExpenses = (int) $expenseRows->sum('total');
        $excludedExpenses = $this->excludedExpensesTotal($from, $to);

        $netProfit = self::netProfit($grossProfit, $operatingExpenses);

        return [
            'gross_sales' => $grossSales,
            'discount' => $discount,
            'net_sales' => $netSales,
            'cogs' => $cogs,
            'gross_profit' => $grossProfit,
            'gross_margin' => self::margin($grossProfit, $netSales),
            'operating_expenses' => $operatingExpenses,
            'excluded_expenses' => $excludedExpenses,
            'net_profit' => $netProfit,
            'net_margin' => self::margin($netProfit, $netSales),
            'units' => (int) $products->sum('units'),
            'products' => $products,
            'expenses' => $expenseRows,
        ];
    }

    /** Laba kotor per produk, diurutkan dari yang paling menguntungkan. */
    public function productRows(?Carbon $from, ?Carbon $to): Collection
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
                SUM(order_items.quantity) AS units,
                SUM(order_items.quantity * order_items.unit_price) AS revenue,
                SUM(order_items.quantity * order_items.cost_price) AS cogs
            ')
            ->get()
            ->map(function ($row) {
                $row->units = (int) $row->units;
                $row->revenue = (int) $row->revenue;
                $row->cogs = (int) $row->cogs;
                $row->profit = $row->revenue - $row->cogs;
                $row->margin = self::margin($row->profit, $row->revenue);

                return $row;
            })
            ->sortByDesc('profit')
            ->values();
    }

    private function discountTotal(?Carbon $from, ?Carbon $to): int
    {
        return (int) DB::table('orders')
            ->where('order_status', Order::STATUS_COMPLETED)
            ->when($from, fn ($q) => $q->where('completed_at', '>=', $from))
            ->when($to, fn ($q) => $q->where('completed_at', '<=', $to))
            ->sum('discount_amount');
    }

    /** Biaya operasional per kategori (tanpa kategori yang sudah masuk HPP). */
    private function expenseRows(?Carbon $from, ?Carbon $to): Collection
    {
        return $this->expenseQuery($from, $to)
            ->whereNotIn('category', self::EXCLUDED_EXPENSE_CATEGORIES)
            ->selectRaw('category, SUM(amount) AS total, COUNT(*) AS count')
            ->groupBy('category')
            ->orderByDesc('total')
            ->get()
            ->map(function ($row) {
                $row->total = (int) $row->total;

                return $row;
            });
    }

    private function excludedExpensesTotal(?Carbon $from, ?Carbon $to): int
    {
        return (int) $this->expenseQuery($from, $to)
            ->whereIn('category', self::EXCLUDED_EXPENSE_CATEGORIES)
            ->sum('amount');
    }

    private function expenseQuery(?Carbon $from, ?Carbon $to)
    {
        return Expense::query()
            ->when($from, fn ($q) => $q->whereDate('expense_date', '>=', $from->toDateString()))
            ->when($to, fn ($q) => $q->whereDate('expense_date', '<=', $to->toDateString()));
    }

    /**
     * PRK-129: produk aktif yang data HPP-nya meragukan
     * (belum diisi / nol, atau lebih besar dari harga jual).
     *
     * @return Collection<int, array{product: Product, issue: string}>
     */
    public function productsWithCostIssues(): Collection
    {
        return Product::query()
            ->where('is_active', true)
            ->orderBy('name')
            ->get()
            ->map(function (Product $product) {
                $issue = match (true) {
                    (int) $product->cost_price <= 0 => 'HPP belum diisi',
                    (int) $product->cost_price > (int) $product->base_price => 'HPP lebih besar dari harga jual',
                    default => null,
                };

                return $issue ? ['product' => $product, 'issue' => $issue] : null;
            })
            ->filter()
            ->values();
    }
}
