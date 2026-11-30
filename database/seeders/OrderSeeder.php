<?php

namespace Database\Seeders;

use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class OrderSeeder extends Seeder
{
    private const ORDER_COUNT = 100;

    private const SWEETNESS = ['Normal', '50%', 'Less Sugar', 'No Sugar'];

    private const ITEM_NOTES = ['Less ice', 'Tambah es', 'Tanpa sedotan', 'Gula terpisah'];

    /**
     * 100 pesanan deterministik: 65 selesai, 20 diproses/menunggu, 15 dibatalkan.
     * Ongkir mengikuti konfigurasi jarak ORS/Leaflet, bukan tarif flat.
     */
    public function run(): void
    {
        $users = User::query()->where('role', 'CUSTOMER')->orderBy('id')->get(['id', 'name']);
        $products = Product::query()->orderBy('id')->with('variants')->get()->values();

        if ($users->isEmpty() || $products->isEmpty()) {
            throw new RuntimeException('Jalankan UserSeeder dan ProductSeeder sebelum OrderSeeder.');
        }

        $includedKm = (float) config('shipping.included_km', 3);
        $perKmFee = (int) config('shipping.per_km_fee', 2000);
        $speedKmh = max(1.0, (float) config('shipping.fallback.speed_kmh', 25));
        $storeLat = (float) config('shipping.store.lat', -7.1292);
        $storeLng = (float) config('shipping.store.lng', 112.7235);
        $now = now();

        $orderRows = [];
        $itemRows = [];
        $paymentRows = [];
        $userCount = $users->count();
        $productCount = $products->count();

        for ($i = 1; $i <= self::ORDER_COUNT; $i++) {
            $status = match (true) {
                $i <= 65 => Order::STATUS_COMPLETED,
                $i <= 80 => Order::STATUS_PROCESSING,
                $i <= 90 => Order::STATUS_PENDING,
                default => Order::STATUS_CANCELLED,
            };

            if ($i <= 6) {
                // Beberapa pesanan hari ini agar dashboard langsung berisi.
                $createdAt = $now->copy()->subMinutes(12 + ($i * 9));
            } else {
                $daysAgo = 1 + (($i - 7) % 59);
                $createdAt = $now->copy()->subDays($daysAgo)->setTime(8 + ($i % 11), ($i * 7) % 60, 0);
            }

            $onlineMethod = $i % 2 === 0
                ? Order::PAYMENT_METHOD_QRIS
                : Order::PAYMENT_METHOD_BANK_TRANSFER;
            $paymentMethod = $status === Order::STATUS_PENDING
                ? $onlineMethod
                : ($i % 3 === 0 ? Order::PAYMENT_METHOD_CASH : $onlineMethod);

            $isPaid = in_array($status, [Order::STATUS_COMPLETED, Order::STATUS_PROCESSING], true)
                || ($status === Order::STATUS_CANCELLED && $i % 3 === 0);
            $paymentStatus = $isPaid
                ? 'PAID'
                : ($status === Order::STATUS_CANCELLED && $i % 3 === 1 ? 'EXPIRED' : 'UNPAID');

            $paidAt = $isPaid ? $createdAt->copy()->addMinutes(2 + ($i % 6)) : null;
            $completedAt = $status === Order::STATUS_COMPLETED
                ? $paidAt->copy()->addMinutes(15 + ($i % 20))
                : null;
            $cancelledAt = $status === Order::STATUS_CANCELLED
                ? $createdAt->copy()->addMinutes(20 + ($i % 10))
                : null;
            $expiresAt = (! $isPaid && $paymentMethod !== Order::PAYMENT_METHOD_CASH)
                ? ($i === 81 ? $now->copy()->addMinutes(15) : $createdAt->copy()->addMinutes(15))
                : null;
            $updatedAt = $completedAt ?? $cancelledAt ?? $paidAt ?? $createdAt;

            // Ongkir & data pengiriman berbasis jarak (sesuai checkout Leaflet).
            $isDelivery = $i % 5 !== 0;
            $distanceKm = null;
            $shippingFee = 0;
            $estimatedMinutes = null;
            $customerLat = null;
            $customerLng = null;
            $deliveryStatus = null;
            $deliveryUpdatedAt = null;
            $trackingNumber = null;
            $address = 'Ambil di tempat (Gerbang Toko)';
            $addressDetail = null;

            if ($isDelivery) {
                // Selalu di atas batas gratis agar ongkir jarak terlihat di demo.
                $distanceKm = round($includedKm + 0.5 + ((($i * 13) % 200) / 10), 2);
                $billableKm = (int) max(0, ceil($distanceKm - $includedKm));
                $shippingFee = $billableKm * $perKmFee;
                $estimatedMinutes = (int) max(5, ceil($distanceKm / $speedKmh * 60) + 5);
                $customerLat = round($storeLat + ((($i % 17) - 8) * 0.004), 7);
                $customerLng = round($storeLng + ((($i % 23) - 11) * 0.008), 7);
                $address = 'Jl. Melati No. '.$i.', Kel. Telang, Kamal, Bangkalan';
                $addressDetail = 'Patokan: dekat '.($i % 2 === 0 ? 'minimarket' : 'masjid').', Blok '.$i;

                $deliveryStatus = match ($status) {
                    Order::STATUS_COMPLETED => Order::DELIVERY_STATUS_DELIVERED,
                    Order::STATUS_PROCESSING => $i % 2 === 0
                        ? Order::DELIVERY_STATUS_ON_THE_WAY
                        : Order::DELIVERY_STATUS_WAITING,
                    Order::STATUS_PENDING => Order::DELIVERY_STATUS_WAITING,
                    default => null,
                };
                $deliveryUpdatedAt = $deliveryStatus
                    ? ($paidAt ?? $createdAt)->copy()->addMinutes(5)
                    : null;
                $trackingNumber = in_array($deliveryStatus, [
                    Order::DELIVERY_STATUS_DELIVERED,
                    Order::DELIVERY_STATUS_ON_THE_WAY,
                ], true)
                    ? sprintf('RESI-%06d', 250000 + $i)
                    : null;
            }

            $orderNumber = sprintf('MB-%s-%04d', $createdAt->format('Ymd'), $i);
            $customer = $users[($i - 1) % $userCount];
            $subtotal = 0;
            $itemCount = 2 + ($i % 2);

            for ($j = 0; $j < $itemCount; $j++) {
                $product = $products[($i + $j * 5) % $productCount];
                $variant = $product->variants->sortBy('id')->values()[($i + $j) % 3];
                $unitPrice = (int) $product->base_price + (int) $variant->additional_price;
                $quantity = 1 + (($i + $j) % 3);

                $itemRows[] = [
                    '_order_number' => $orderNumber,
                    'product_id' => $product->id,
                    'product_variant_id' => $variant->id,
                    'quantity' => $quantity,
                    'unit_price' => $unitPrice,
                    'cost_price' => (int) $product->cost_price,
                    'sweetness' => self::SWEETNESS[($i + $j) % count(self::SWEETNESS)],
                    'note' => $j === 0 && $i % 4 === 0
                        ? self::ITEM_NOTES[$i % count(self::ITEM_NOTES)]
                        : null,
                    'created_at' => $createdAt,
                    'updated_at' => $updatedAt,
                ];

                $subtotal += $unitPrice * $quantity;
            }

            // Beberapa pesanan memakai diskon agar laporan laba tidak seragam.
            $discount = $i % 10 === 0 ? min(2000, $subtotal) : 0;
            $totalAmount = $subtotal - $discount + $shippingFee;

            $orderRows[] = [
                'user_id' => $customer->id,
                'order_number' => $orderNumber,
                'customer_name' => $customer->name,
                'customer_phone' => sprintf('0812%08d', 10000000 + $i),
                'shipping_address' => $address,
                'customer_address_detail' => $addressDetail,
                'shipping_fee' => $shippingFee,
                'subtotal' => $subtotal,
                'discount_amount' => $discount,
                'total_amount' => $totalAmount,
                'delivery_type' => $isDelivery ? 'antar' : 'ambil',
                'payment_method' => $paymentMethod,
                'order_status' => $status,
                'payment_status' => $paymentStatus,
                'paid_at' => $paidAt,
                'expires_at' => $expiresAt,
                'completed_at' => $completedAt,
                'cancelled_at' => $cancelledAt,
                'notes' => $i % 4 === 0 ? 'Catatan demo pesanan ke-'.$i : null,
                'checkout_token' => 'demo-checkout-'.str_pad((string) $i, 22, '0', STR_PAD_LEFT),
                'customer_lat' => $customerLat,
                'customer_lng' => $customerLng,
                'distance_km' => $distanceKm,
                'estimated_minutes' => $estimatedMinutes,
                'delivery_status' => $deliveryStatus,
                'delivery_status_updated_at' => $deliveryUpdatedAt,
                'tracking_number' => $trackingNumber,
                'stock_deducted_at' => $isPaid ? $paidAt : null,
                'stock_restored_at' => $status === Order::STATUS_CANCELLED && $isPaid
                    ? $cancelledAt
                    : null,
                'created_at' => $createdAt,
                'updated_at' => $updatedAt,
            ];

            // Pesanan tunai sengaja tidak punya baris Midtrans.
            if ($paymentMethod !== Order::PAYMENT_METHOD_CASH) {
                $transactionStatus = $isPaid
                    ? 'settlement'
                    : ($paymentStatus === 'EXPIRED' ? 'expire' : 'pending');

                $paymentRows[] = [
                    '_order_number' => $orderNumber,
                    'provider' => 'midtrans',
                    'midtrans_order_id' => sprintf('MID-DEMO-%06d', $i),
                    'transaction_id' => $isPaid ? sprintf('TRX-%06d', 500000 + $i) : null,
                    'transaction_status' => $transactionStatus,
                    'fraud_status' => $isPaid ? 'accept' : null,
                    'payment_type' => $paymentMethod === Order::PAYMENT_METHOD_QRIS
                        ? 'qris'
                        : 'bank_transfer',
                    'payment_status' => $paymentStatus === 'EXPIRED'
                        ? 'EXPIRED'
                        : ($isPaid ? 'PAID' : 'PENDING'),
                    'gross_amount' => $totalAmount,
                    'snap_token' => 'dummy_snap_demo_'.$i,
                    'redirect_url' => 'https://app.sandbox.midtrans.com/snap/v2/vtweb/demo-'.$i,
                    'raw_response' => json_encode([
                        'status_message' => 'Demo Midtrans response',
                        'transaction_status' => $transactionStatus,
                        'gross_amount' => $totalAmount,
                    ]),
                    'paid_at' => $paidAt,
                    'expires_at' => $expiresAt,
                    'created_at' => $createdAt,
                    'updated_at' => $updatedAt,
                ];
            }
        }

        foreach (array_chunk($orderRows, 50) as $chunk) {
            DB::table('orders')->insert($chunk);
        }

        $idsByNumber = DB::table('orders')->pluck('id', 'order_number');

        $attachOrderId = function (array &$rows) use ($idsByNumber): void {
            foreach ($rows as &$row) {
                $row['order_id'] = $idsByNumber[$row['_order_number']];
                unset($row['_order_number']);
            }
            unset($row);
        };

        $attachOrderId($itemRows);
        $attachOrderId($paymentRows);

        foreach (array_chunk($itemRows, 100) as $chunk) {
            DB::table('order_items')->insert($chunk);
        }

        foreach (array_chunk($paymentRows, 50) as $chunk) {
            DB::table('payments')->insert($chunk);
        }
    }
}
