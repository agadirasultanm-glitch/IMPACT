<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Seed data jadwal petugas untuk produksi.
     * Migration ini memastikan petugas tampil di portal jamaah.
     */
    public function up(): void
    {
        // Ambil petugas yang sudah ada
        $petugas = DB::table('petugas')->orderBy('id')->get();

        if ($petugas->isEmpty()) {
            // Buat petugas default jika belum ada
            $p1 = DB::table('petugas')->insertGetId([
                'nama_petugas' => 'Ust. Dr. Muhammad Zaki, M.Ag.',
                'no_telepon'   => '081234560001',
                'keterangan'   => 'Imam Rawatib & Guru Tahsin Al-Quran',
                'created_at'   => now(),
                'updated_at'   => now(),
            ]);
            $p2 = DB::table('petugas')->insertGetId([
                'nama_petugas' => 'H. Abdullah Rahman',
                'no_telepon'   => '081234560002',
                'keterangan'   => 'Muazin Utama & Khotib Jumat',
                'created_at'   => now(),
                'updated_at'   => now(),
            ]);
            $p3 = DB::table('petugas')->insertGetId([
                'nama_petugas' => 'Ust. Salman Al-Farisi',
                'no_telepon'   => '081234560003',
                'keterangan'   => 'Imam Pengganti & Pengampu Kajian Tematik',
                'created_at'   => now(),
                'updated_at'   => now(),
            ]);
        } else {
            $p1 = $petugas[0]->id;
            $p2 = isset($petugas[1]) ? $petugas[1]->id : $p1;
            $p3 = isset($petugas[2]) ? $petugas[2]->id : $p1;
        }

        // Seed jadwal untuk hari ini + 14 hari ke depan (timezone WIB/Asia/Jakarta)
        $jadwalContoh = [
            ['waktu_salat' => 'subuh',   'jenis_tugas' => 'imam',   'pid' => $p1],
            ['waktu_salat' => 'subuh',   'jenis_tugas' => 'muazin', 'pid' => $p2],
            ['waktu_salat' => 'zuhur',   'jenis_tugas' => 'imam',   'pid' => $p1],
            ['waktu_salat' => 'zuhur',   'jenis_tugas' => 'muazin', 'pid' => $p2],
            ['waktu_salat' => 'asar',    'jenis_tugas' => 'imam',   'pid' => $p3],
            ['waktu_salat' => 'asar',    'jenis_tugas' => 'muazin', 'pid' => $p2],
            ['waktu_salat' => 'maghrib', 'jenis_tugas' => 'imam',   'pid' => $p1],
            ['waktu_salat' => 'maghrib', 'jenis_tugas' => 'muazin', 'pid' => $p2],
            ['waktu_salat' => 'isya',    'jenis_tugas' => 'imam',   'pid' => $p3],
            ['waktu_salat' => 'isya',    'jenis_tugas' => 'muazin', 'pid' => $p2],
        ];

        for ($i = 0; $i <= 14; $i++) {
            $tgl = now('Asia/Jakarta')->addDays($i)->toDateString();
            foreach ($jadwalContoh as $j) {
                $exists = DB::table('jadwal_petugas')
                    ->where('petugas_id', $j['pid'])
                    ->where('tanggal', $tgl)
                    ->where('waktu_salat', $j['waktu_salat'])
                    ->where('jenis_tugas', $j['jenis_tugas'])
                    ->exists();

                if (! $exists) {
                    DB::table('jadwal_petugas')->insert([
                        'petugas_id'  => $j['pid'],
                        'tanggal'     => $tgl,
                        'waktu_salat' => $j['waktu_salat'],
                        'jenis_tugas' => $j['jenis_tugas'],
                        'created_at'  => now(),
                        'updated_at'  => now(),
                    ]);
                }
            }
        }
    }

    public function down(): void
    {
        // Tidak ada rollback — data jadwal tidak dihapus otomatis
    }
};
