<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Inventaris extends Model
{
    use HasFactory;

    protected $table = 'inventaris';

    protected $fillable = [
        'nama_barang',
        'deskripsi',
        'jumlah_total',
        'jumlah_tersedia',
        'kondisi',
        'dapat_dipinjam',
    ];

    protected function casts(): array
    {
        return [
            'jumlah_total' => 'integer',
            'jumlah_tersedia' => 'integer',
            'dapat_dipinjam' => 'boolean',
        ];
    }

    public function detailPeminjaman(): HasMany
    {
        return $this->hasMany(DetailPeminjaman::class, 'inventaris_id');
    }
}
