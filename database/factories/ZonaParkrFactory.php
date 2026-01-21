<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class ZonaParkrFactory extends Factory
{
    public function definition(): array
    {
        $locations = ['Basement', 'Lantai 1', 'Lantai 2', 'Lantai 3', 'Outdoor', 'Rooftop'];

        return [
            'nama_zona' => 'Zona '.fake()->randomElement(['A', 'B', 'C', 'D', 'E']),
            'lokasi' => fake()->randomElement($locations),
            'kapasitas' => fake()->numberBetween(20, 100),
        ];
    }
}
