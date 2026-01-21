<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TransaksiParkir extends Model
{
    use HasFactory;

    protected $fillable = [
        'kendaraan_id',
        'zona_id',
        'waktu_masuk',
        'waktu_keluar',
        'durasi',
        'total_bayar',
        'metode_pembayaran',
    ];

    protected function casts(): array
    {
        return [
            'waktu_masuk' => 'datetime',
            'waktu_keluar' => 'datetime',
            'total_bayar' => 'decimal:2',
        ];
    }

    public function kendaraan(): BelongsTo
    {
        return $this->belongsTo(Kendaraan::class, 'kendaraan_id');
    }

    public function zona(): BelongsTo
    {
        return $this->belongsTo(ZonaParkir::class, 'zona_id');
    }

    public function isCompleted(): bool
    {
        return $this->waktu_keluar !== null;
    }

    public function getDurasiJamAttribute(): int
    {
        if ($this->waktu_keluar) {
            return (int) ceil($this->waktu_masuk->diffInMinutes($this->waktu_keluar) / 60);
        }

        return (int) ceil($this->waktu_masuk->diffInMinutes(now()) / 60);
    }
}
