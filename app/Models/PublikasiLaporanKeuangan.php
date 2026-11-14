<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PublikasiLaporanKeuangan extends Model
{
    use HasFactory;

    protected $table = 'publikasi_laporan_keuangan';

    protected $fillable = [
        'user_id',
        'periode_mulai',
        'periode_selesai',
        'total_pemasukan',
        'total_pengeluaran',
        'saldo_akhir',
        'status',
        'tanggal_publikasi',
    ];

    protected function casts(): array
    {
        return [
            'periode_mulai' => 'date',
            'periode_selesai' => 'date',
            'total_pemasukan' => 'decimal:2',
            'total_pengeluaran' => 'decimal:2',
            'saldo_akhir' => 'decimal:2',
            'tanggal_publikasi' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
