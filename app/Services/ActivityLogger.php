<?php

namespace App\Services;

use App\Models\LogAktivitas;

class ActivityLogger
{
    /**
     * Catat aktivitas pengguna ke tabel log_aktivitas.
     */
    public static function log(
        ?int $userId,
        string $aktivitas,
        ?string $tabelTerkait = null,
        ?int $dataId = null,
        ?string $keterangan = null
    ): LogAktivitas {
        return LogAktivitas::create([
            'user_id' => $userId,
            'aktivitas' => $aktivitas,
            'tabel_terkait' => $tabelTerkait,
            'data_id' => $dataId,
            'waktu_aktivitas' => now(),
            'keterangan' => $keterangan,
        ]);
    }
}
