<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ZonaParkir extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_zona',
        'lokasi',
        'kapasitas',
    ];

    public function transaksi(): HasMany
    {
        return $this->hasMany(TransaksiParkir::class, 'zona_id');
    }

    public function kapasitasTersedia(): int
    {
        $terisi = $this->transaksi()
            ->whereNull('waktu_keluar')
            ->count();

        return max(0, $this->kapasitas - $terisi);
    }

    public function persentasiTerisi(): float
    {
        $terisi = $this->transaksi()
            ->whereNull('waktu_keluar')
            ->count();

        return $this->kapasitas > 0 ? ($terisi / $this->kapasitas) * 100 : 0;
    }
}
