<?php

namespace Database\Factories;

use App\Models\TipeKendaraan;
use Illuminate\Database\Eloquent\Factories\Factory;

class KendaraanFactory extends Factory
{
    public function definition(): array
    {
        return [
            'plat_nomor' => fake()->regexify('[A-Z]{1,2} [0-9]{1,4} [A-Z]{1,3}'),
            'tipe_kendaraan_id' => TipeKendaraan::factory(),
            'status' => fake()->randomElement(['parkir', 'keluar']),
        ];
    }

    public function parked(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'parkir',
        ]);
    }

    public function exited(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'keluar',
        ]);
    }
}
