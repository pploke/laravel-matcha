<?php

namespace Database\Factories;

use App\Models\Order;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class OrderFactory extends Factory
{
    public function definition(): array
    {
        $deliveryType = $this->faker->randomElement(['antar', 'ambil']);
        $distanceKm = $deliveryType === 'antar'
            ? round($this->faker->randomFloat(2, 2, 18), 2)
            : null;
        $billableKm = $distanceKm === null
            ? 0
            : (int) max(0, ceil($distanceKm - (float) config('shipping.included_km', 3)));
        $shippingFee = $billableKm * (int) config('shipping.per_km_fee', 2000);
        $subtotal = $this->faker->numberBetween(25000, 100000);

        return [
            'user_id' => User::factory(),
            'order_number' => 'MATCHA-'.date('Ymd').'-'.strtoupper(Str::random(5)),
            'checkout_token' => (string) Str::uuid(),
            'customer_name' => $this->faker->name(),
            'customer_phone' => $this->faker->phoneNumber(),
            'shipping_address' => $deliveryType === 'antar'
                ? 'Jl. Melati No. '.$this->faker->numberBetween(1, 99).', Bangkalan'
                : 'Ambil di tempat',
            'shipping_fee' => $shippingFee,
            'subtotal' => $subtotal,
            'discount_amount' => 0,
            'total_amount' => $subtotal + $shippingFee,
            'delivery_type' => $deliveryType,
            'payment_method' => Order::PAYMENT_METHOD_BANK_TRANSFER,
            'order_status' => Order::STATUS_PROCESSING,
            'payment_status' => 'UNPAID',
            'customer_lat' => $deliveryType === 'antar' ? -7.1292 : null,
            'customer_lng' => $deliveryType === 'antar' ? 112.7235 : null,
            'distance_km' => $distanceKm,
            'estimated_minutes' => $deliveryType === 'antar' ? 25 : null,
            'delivery_status' => $deliveryType === 'antar'
                ? Order::DELIVERY_STATUS_WAITING
                : null,
            'notes' => $this->faker->optional()->sentence(),
        ];
    }
}
