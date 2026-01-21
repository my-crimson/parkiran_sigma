<?php

namespace Database\Factories;

use App\Models\TipeKendaraan;
use Illuminate\Database\Eloquent\Factories\Factory;

class TarifParkrFactory extends Factory
{
    public function definition(): array
    {
        return [
            'tipe_kendaraan_id' => TipeKendaraan::factory(),
            'harga_per_jam' => fake()->numberBetween(2000, 15000),
            'diskon_member' => fake()->randomElement([0, 5, 10, 15, 20]),
        ];
    }
}
