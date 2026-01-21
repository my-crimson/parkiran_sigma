<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\TipeKendaraan;
use App\Models\ZonaParkir;
use App\Models\TarifParkir;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Users
        User::create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        User::create([
            'name' => 'Petugas Parkir',
            'email' => 'petugas@example.com',
            'password' => Hash::make('password'),
            'role' => 'petugas',
        ]);

        User::create([
            'name' => 'Owner',
            'email' => 'owner@example.com',
            'password' => Hash::make('password'),
            'role' => 'owner',
        ]);

        // Tipe Kendaraan
        $motor = TipeKendaraan::create(['nama_tipe' => 'Motor']);
        $mobil = TipeKendaraan::create(['nama_tipe' => 'Mobil']);
        $bus = TipeKendaraan::create(['nama_tipe' => 'Bus']);

        // Zones
        ZonaParkir::create(['nama_zona' => 'Zona A (Basement)', 'lokasi' => 'Basement', 'kapasitas' => 50]);
        ZonaParkir::create(['nama_zona' => 'Zona B (Lantai 1)', 'lokasi' => 'Lantai 1', 'kapasitas' => 50]);
        ZonaParkir::create(['nama_zona' => 'Zona C (Outdoor)', 'lokasi' => 'Outdoor', 'kapasitas' => 100]);

        // Tariffs
        TarifParkir::create(['tipe_kendaraan_id' => $motor->id, 'harga_per_jam' => 2000, 'diskon_member' => 10]);
        TarifParkir::create(['tipe_kendaraan_id' => $mobil->id, 'harga_per_jam' => 5000, 'diskon_member' => 10]);
        TarifParkir::create(['tipe_kendaraan_id' => $bus->id, 'harga_per_jam' => 10000, 'diskon_member' => 0]);
    }
}
