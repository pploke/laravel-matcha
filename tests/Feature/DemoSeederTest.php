<?php

namespace Tests\Feature;

use App\Models\Expense;
use App\Models\LowStockAlert;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DemoSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_seeder_mengisi_data_demo_lengkap(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->assertSame(60, User::count());
        $this->assertSame(14, Product::count());
        $this->assertSame(42, ProductVariant::count());
        $this->assertSame(14, LowStockAlert::count());
        $this->assertSame(100, Order::count());
        // 29 pesanan tunai sengaja tidak punya baris Midtrans.
        $this->assertSame(71, Payment::count());
        $this->assertSame(60, Expense::count());

        $this->assertSame(65, Order::where('order_status', Order::STATUS_COMPLETED)->count());
        $this->assertSame(15, Order::where('order_status', Order::STATUS_PROCESSING)->count());
        $this->assertSame(10, Order::where('order_status', Order::STATUS_PENDING)->count());
        $this->assertSame(10, Order::where('order_status', Order::STATUS_CANCELLED)->count());

        $this->assertGreaterThanOrEqual(200, OrderItem::count());
        $this->assertSame(0, (int) Product::where('cost_price', 0)->count());
    }

    public function test_semua_produk_demo_memiliki_file_gambar(): void
    {
        $this->seed(DatabaseSeeder::class);

        foreach (Product::orderBy('id')->get() as $product) {
            $this->assertNotNull($product->image_url);
            $this->assertFileExists(public_path(ltrim($product->image_url, '/')));
            $this->assertNotNull($product->image);
            $this->assertStringContainsString(basename($product->image_url), $product->image);
        }
    }

    public function test_pesanan_antar_menyimpan_data_rute_dan_ongkir_jarak(): void
    {
        $this->seed(DatabaseSeeder::class);

        $delivery = Order::where('delivery_type', 'antar')->get();
        $pickup = Order::where('delivery_type', 'ambil')->get();

        $this->assertGreaterThan(0, $delivery->count());
        $this->assertGreaterThan(0, $pickup->count());

        $delivery->each(function (Order $order) {
            $this->assertNotNull($order->distance_km);
            $this->assertNotNull($order->customer_lat);
            $this->assertNotNull($order->customer_lng);
            $this->assertNotNull($order->estimated_minutes);
            $this->assertGreaterThan(0, (int) $order->shipping_fee);
        });

        $pickup->each(function (Order $order) {
            $this->assertSame(0, (int) $order->shipping_fee);
            $this->assertNull($order->distance_km);
            $this->assertNull($order->delivery_status);
        });
    }
}
