<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PengaturanMasjid extends Model
{
    use HasFactory;

    protected $table = 'pengaturan_masjid';

    protected $fillable = [
        'nama_masjid',
        'alamat',
        'latitude',
        'longitude',
        'zona_waktu',
    ];

    protected function casts(): array
    {
        return [
            'latitude' => 'decimal:7',
            'longitude' => 'decimal:7',
        ];
    }
}
