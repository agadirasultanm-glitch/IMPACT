<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Petugas extends Model
{
    use HasFactory;

    protected $table = 'petugas';

    protected $fillable = [
        'nama_petugas',
        'no_telepon',
        'keterangan',
    ];

    public function jadwalPetugas(): HasMany
    {
        return $this->hasMany(JadwalPetugas::class, 'petugas_id');
    }
}
