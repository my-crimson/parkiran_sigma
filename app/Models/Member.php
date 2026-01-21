<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Member extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama',
        'plat_nomor',
        'berlaku_hingga',
    ];

    protected function casts(): array
    {
        return [
            'berlaku_hingga' => 'date',
        ];
    }

    public function isActive(): bool
    {
        return $this->berlaku_hingga >= now()->toDateString();
    }
}
