<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class TipeKendaraanFactory extends Factory
{
    public function definition(): array
    {
        return [
            'nama_tipe' => fake()->randomElement(['Motor', 'Mobil', 'Bus', 'Truk', 'Sepeda']),
        ];
    }
}
