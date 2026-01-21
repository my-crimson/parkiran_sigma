<?php

namespace Database\Factories;

use App\Models\Kendaraan;
use App\Models\ZonaParkir;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\Factory;

class TransaksiParkrFactory extends Factory
{
    public function definition(): array
    {
        $waktuMasuk = fake()->dateTimeBetween('-30 days', now());
        $waktuKeluar = fake()->dateTimeBetween($waktuMasuk, now());
        $durasi = (int) ceil(Carbon::parse($waktuMasuk)->diffInMinutes($waktuKeluar) / 60);

        return [
            'kendaraan_id' => Kendaraan::factory(),
            'zona_id' => ZonaParkir::factory(),
            'waktu_masuk' => $waktuMasuk,
            'waktu_keluar' => $waktuKeluar,
            'durasi' => $durasi * 60,
            'total_bayar' => fake()->numberBetween(5000, 100000),
            'metode_pembayaran' => fake()->randomElement(['cash', 'qris', 'debit', 'credit']),
        ];
    }

    public function ongoing(): static
    {
        return $this->state(fn (array $attributes) => [
            'waktu_keluar' => null,
            'durasi' => null,
            'total_bayar' => null,
            'metode_pembayaran' => null,
        ]);
    }

    public function completed(): static
    {
        return $this->state(fn (array $attributes) => [
            'waktu_keluar' => fake()->dateTimeBetween($attributes['waktu_masuk'], now()),
        ]);
    }
}
