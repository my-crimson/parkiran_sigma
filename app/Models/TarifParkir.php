<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TarifParkir extends Model
{
    use HasFactory;

    protected $fillable = [
        'tipe_kendaraan_id',
        'harga_per_jam',
        'diskon_member',
    ];

    protected function casts(): array
    {
        return [
            'harga_per_jam' => 'decimal:2',
            'diskon_member' => 'decimal:2',
        ];
    }

    public function tipeKendaraan(): BelongsTo
    {
        return $this->belongsTo(TipeKendaraan::class, 'tipe_kendaraan_id');
    }
}
