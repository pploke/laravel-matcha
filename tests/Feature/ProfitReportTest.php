<?php

namespace Tests\Feature;

use App\Models\Expense;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use App\Services\ProfitReportService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** PRK-133: pengujian perhitungan laba kotor dan laba bersih dengan data nyata di database. */
class ProfitReportTest extends TestCase
{
    use RefreshDatabase;

    private function product(int $price, int $cost): Product
    {
        return Product::create([
            'name' => 'Matcha Latte ' . uniqid(),
            'base_price' => $price,
            'cost_price' => $cost,
            'is_active' => true,
        ]);
    }

    private function order(string $status, array $items, ?string $completedAt = null): Order
    {
        $subtotal = collect($items)->sum(fn ($i) => $i['qty'] * $i['price']);

        $order = Order::forceCreate([
            'order_number' => 'TEST-' . uniqid(),
            'checkout_token' => (string) \Illuminate\Support\Str::uuid(),
            'customer_name' => 'Tester',
            'customer_phone' => '08123456789',
            'shipping_address' => 'Ambil di tempat',
            'shipping_fee' => 10000, // ongkir tidak boleh masuk penjualan
            'subtotal' => $subtotal,
            'discount_amount' => 0,
            'total_amount' => $subtotal + 10000,
            'delivery_type' => 'ambil',
            'payment_method' => Order::PAYMENT_METHOD_CASH,
            'order_status' => $status,
            'payment_status' => 'PAID',
            'completed_at' => $completedAt,
        ]);

        foreach ($items as $item) {
            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $item['product']->id,
                'quantity' => $item['qty'],
                'unit_price' => $item['price'],
                'cost_price' => $item['cost'],
            ]);
        }

        return $order;
    }

    public function test_laba_kotor_dan_laba_bersih_dihitung_dari_pesanan_selesai(): void
    {
        $latte = $this->product(25000, 10000);
        $berry = $this->product(30000, 12000);

        // 2 x 25.000 (HPP 10.000) + 1 x 30.000 (HPP 12.000) => penjualan 80.000, HPP 32.000
        $this->order(Order::STATUS_COMPLETED, [
            ['product' => $latte, 'qty' => 2, 'price' => 25000, 'cost' => 10000],
            ['product' => $berry, 'qty' => 1, 'price' => 30000, 'cost' => 12000],
        ], now()->toDateTimeString());

        // Pesanan belum selesai & dibatalkan tidak boleh ikut dihitung.
        $this->order(Order::STATUS_PROCESSING, [['product' => $latte, 'qty' => 5, 'price' => 25000, 'cost' => 10000]]);
        $this->order(Order::STATUS_CANCELLED, [['product' => $latte, 'qty' => 5, 'price' => 25000, 'cost' => 10000]]);

        Expense::create(['title' => 'Listrik', 'category' => 'Listrik & Air', 'amount' => 8000, 'expense_date' => today()]);
        Expense::create(['title' => 'Gaji', 'category' => 'Gaji', 'amount' => 12000, 'expense_date' => today()]);
        // Bahan Baku sudah tercermin di HPP, jadi tidak boleh mengurangi laba lagi.
        Expense::create(['title' => 'Beli matcha', 'category' => 'Bahan Baku', 'amount' => 50000, 'expense_date' => today()]);

        $report = app(ProfitReportService::class)->report(now()->startOfMonth(), now()->endOfMonth());

        $this->assertSame(80000, $report['net_sales']);
        $this->assertSame(32000, $report['cogs']);
        $this->assertSame(48000, $report['gross_profit']);          // 80.000 - 32.000
        $this->assertSame(20000, $report['operating_expenses']);    // 8.000 + 12.000
        $this->assertSame(50000, $report['excluded_expenses']);
        $this->assertSame(28000, $report['net_profit']);            // 48.000 - 20.000
        $this->assertSame(60.0, $report['gross_margin']);
    }

    public function test_snapshot_hpp_tidak_berubah_saat_hpp_produk_diubah(): void
    {
        $product = $this->product(25000, 10000);

        $this->order(Order::STATUS_COMPLETED, [
            ['product' => $product, 'qty' => 2, 'price' => 25000, 'cost' => 10000],
        ], now()->toDateTimeString());

        // HPP produk naik setelah pesanan dibuat.
        $product->update(['cost_price' => 20000]);

        $report = app(ProfitReportService::class)->report(now()->startOfMonth(), now()->endOfMonth());

        $this->assertSame(20000, $report['cogs']);          // tetap 2 x 10.000
        $this->assertSame(30000, $report['gross_profit']);  // 50.000 - 20.000
    }

    public function test_filter_periode_hanya_menghitung_pesanan_dalam_rentang(): void
    {
        $product = $this->product(25000, 10000);

        $this->order(Order::STATUS_COMPLETED, [
            ['product' => $product, 'qty' => 1, 'price' => 25000, 'cost' => 10000],
        ], now()->subMonths(2)->toDateTimeString());

        $report = app(ProfitReportService::class)->report(now()->startOfMonth(), now()->endOfMonth());

        $this->assertSame(0, $report['net_sales']);
        $this->assertSame(0, $report['gross_profit']);
    }

    public function test_verifikasi_hpp_menandai_produk_bermasalah(): void
    {
        $this->product(25000, 0);       // HPP belum diisi
        $this->product(25000, 30000);   // HPP > harga jual
        $this->product(25000, 10000);   // valid

        $issues = app(ProfitReportService::class)->productsWithCostIssues();

        $this->assertCount(2, $issues);
    }

    public function test_halaman_laporan_laba_hanya_untuk_admin(): void
    {
        $admin = User::forceCreate([
            'name' => 'Admin', 'email' => 'admin@test.local', 'password' => bcrypt('secret123'), 'role' => 'ADMIN',
        ]);
        $customer = User::forceCreate([
            'name' => 'Budi', 'email' => 'budi@test.local', 'password' => bcrypt('secret123'), 'role' => 'CUSTOMER',
        ]);

        $this->get('/admin/laporan-laba')->assertRedirect(route('login'));
        $this->actingAs($customer)->get('/admin/laporan-laba')->assertForbidden();
        $this->actingAs($admin)->get('/admin/laporan-laba')->assertOk()->assertSee('Laba Bersih');
    }
}
