<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class ProductFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => $this->faker->words(3, true),
            'description' => $this->faker->sentence(),
            'base_price' => 25000,
            'cost_price' => 12000,
            'weight_grams' => 500,
            // Kosong: resolver otomatis memakai foto di public/images/menu
            // bila nama produk cocok, atau ilustrasi gelas jika tidak ada.
            'image_url' => null,
            'is_active' => true,
        ];
    }
}
