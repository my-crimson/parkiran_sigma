<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Kendaraan extends Model
{
    use HasFactory;

    protected $fillable = [
        'plat_nomor',
        'tipe_kendaraan_id',
        'status',
    ];

    public function tipeKendaraan(): BelongsTo
    {
        return $this->belongsTo(TipeKendaraan::class, 'tipe_kendaraan_id');
    }

    public function transaksi(): HasMany
    {
        return $this->hasMany(TransaksiParkir::class, 'kendaraan_id');
    }

    public function sedangParkir(): bool
    {
        return $this->status === 'parkir' && $this->transaksi()
            ->whereNull('waktu_keluar')
            ->exists();
    }
}
