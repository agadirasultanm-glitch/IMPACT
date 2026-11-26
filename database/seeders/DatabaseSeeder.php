<?php

namespace Database\Seeders;

use App\Models\Inventaris;
use App\Models\JadwalPetugas;
use App\Models\KategoriKeuangan;
use App\Models\LogAktivitas;
use App\Models\PengaturanMasjid;
use App\Models\Petugas;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Akun Pengguna: 1 Admin, 2 Jamaah
        $admin = User::firstOrCreate(
            ['email' => 'admin@impact.local'],
            [
                'name' => 'Administrator Masjid',
                'password' => Hash::make('Admin123!'),
                'role' => 'admin',
                'alamat' => 'Jl. Masjid Raya No. 1, Surakarta',
                'no_telepon' => '081234567890',
                'jenis_kelamin' => 'L',
                'tanggal_lahir' => '1990-01-15',
            ]
        );

        $jamaah1 = User::firstOrCreate(
            ['email' => 'ahmad.fauzi@impact.local'],
            [
                'name' => 'Ahmad Fauzi',
                'password' => Hash::make('Jamaah123!'),
                'role' => 'jamaah',
                'alamat' => 'Jl. Melati No. 12, Surakarta',
                'no_telepon' => '081298765432',
                'jenis_kelamin' => 'L',
                'tanggal_lahir' => '1995-05-20',
            ]
        );

        $jamaah2 = User::firstOrCreate(
            ['email' => 'siti.nurhaliza@impact.local'],
            [
                'name' => 'Siti Nurhaliza',
                'password' => Hash::make('Jamaah123!'),
                'role' => 'jamaah',
                'alamat' => 'Jl. Mawar No. 45, Surakarta',
                'no_telepon' => '081345678901',
                'jenis_kelamin' => 'P',
                'tanggal_lahir' => '1998-08-10',
            ]
        );

        // 2. Pengaturan Masjid
        PengaturanMasjid::firstOrCreate(
            ['nama_masjid' => 'Masjid Jami Al-Muhajirin IMPACT'],
            [
                'alamat' => 'Jl. Semar Mendem No. 10, Jebres, Surakarta, Jawa Tengah',
                'latitude' => -7.5583850,
                'longitude' => 110.8562150,
                'zona_waktu' => 'Asia/Jakarta',
            ]
        );

        // 3. Kategori Keuangan
        $katInfaqJumat = KategoriKeuangan::firstOrCreate(
            ['nama_kategori' => 'Infaq Kotak Jumat'],
            [
                'jenis' => 'pemasukan',
                'keterangan' => 'Penerimaan infaq dan sedekah dari kotak shalat jumat',
            ]
        );

        $katInfaqTransfer = KategoriKeuangan::firstOrCreate(
            ['nama_kategori' => 'Infaq Digital & Transfer'],
            [
                'jenis' => 'pemasukan',
                'keterangan' => 'Penerimaan infaq via QRIS dan transfer perbankan',
            ]
        );

        $katOperasional = KategoriKeuangan::firstOrCreate(
            ['nama_kategori' => 'Operasional & Utilitas'],
            [
                'jenis' => 'pengeluaran',
                'keterangan' => 'Biaya listrik, air, kebersihan, dan internet masjid',
            ]
        );

        $katPemeliharaan = KategoriKeuangan::firstOrCreate(
            ['nama_kategori' => 'Pemeliharaan Fasilitas'],
            [
                'jenis' => 'pengeluaran',
                'keterangan' => 'Perbaikan sound system, AC, dan fasilitas fisik',
            ]
        );

        $katSosial = KategoriKeuangan::firstOrCreate(
            ['nama_kategori' => 'Sosial & Santunan'],
            [
                'jenis' => 'pengeluaran',
                'keterangan' => 'Bantuan dhuafa, yatim piatu, dan santunan warga sekitar',
            ]
        );

        // 4. Petugas Masjid
        $petugas1 = Petugas::firstOrCreate(
            ['nama_petugas' => 'Ust. Dr. Muhammad Zaki, M.Ag.'],
            [
                'no_telepon' => '081234560001',
                'keterangan' => 'Imam Rawatib & Guru Tahsin Al-Quran',
            ]
        );

        $petugas2 = Petugas::firstOrCreate(
            ['nama_petugas' => 'H. Abdullah Rahman'],
            [
                'no_telepon' => '081234560002',
                'keterangan' => 'Muazin Utama & Khotib Jumat',
            ]
        );

        $petugas3 = Petugas::firstOrCreate(
            ['nama_petugas' => 'Ust. Salman Al-Farisi'],
            [
                'no_telepon' => '081234560003',
                'keterangan' => 'Imam Pengganti & Pengampu Kajian Tematik',
            ]
        );

        // 5. Inventaris Barang
        Inventaris::firstOrCreate(
            ['nama_barang' => 'Sound System Portable Wireless Roland'],
            [
                'deskripsi' => 'Sound system portable outdoor lengkap 2 mic wireless',
                'jumlah_total' => 2,
                'jumlah_tersedia' => 2,
                'kondisi' => 'Sangat Baik',
                'dapat_dipinjam' => true,
            ]
        );

        Inventaris::firstOrCreate(
            ['nama_barang' => 'Proyektor Epson EB-E01 XGA 3300 Lumens'],
            [
                'deskripsi' => 'Proyektor untuk kajian, pelatihan jamaah, dan nonton bareng',
                'jumlah_total' => 2,
                'jumlah_tersedia' => 2,
                'kondisi' => 'Baik',
                'dapat_dipinjam' => true,
            ]
        );

        Inventaris::firstOrCreate(
            ['nama_barang' => 'Karpet Sajadah Roll Tebal Turki'],
            [
                'deskripsi' => 'Karpet roll cadangan ukuran 1.2 x 6 meter warna hijau',
                'jumlah_total' => 15,
                'jumlah_tersedia' => 15,
                'kondisi' => 'Baik',
                'dapat_dipinjam' => false,
            ]
        );

        Inventaris::firstOrCreate(
            ['nama_barang' => 'Tenda Lipat Gazebo 3x3 Meter'],
            [
                'deskripsi' => 'Tenda lipat untuk bazar ramadhan dan kegiatan sosial jamaah',
                'jumlah_total' => 4,
                'jumlah_tersedia' => 4,
                'kondisi' => 'Baik',
                'dapat_dipinjam' => true,
            ]
        );

        Inventaris::firstOrCreate(
            ['nama_barang' => 'Kursi Lipat Chitose'],
            [
                'deskripsi' => 'Kursi lipat untuk jamaah lansia dan acara pengajian',
                'jumlah_total' => 50,
                'jumlah_tersedia' => 50,
                'kondisi' => 'Baik',
                'dapat_dipinjam' => true,
            ]
        );

        // 6. Contoh Jadwal Petugas — seed untuk hari ini & 7 hari ke depan (timezone WIB)
        $today = now('Asia/Jakarta')->toDateString();

        $jadwalContoh = [
            ['waktu_salat' => 'subuh',   'jenis_tugas' => 'imam',   'petugas_id' => $petugas1->id],
            ['waktu_salat' => 'subuh',   'jenis_tugas' => 'muazin', 'petugas_id' => $petugas2->id],
            ['waktu_salat' => 'zuhur',   'jenis_tugas' => 'imam',   'petugas_id' => $petugas1->id],
            ['waktu_salat' => 'zuhur',   'jenis_tugas' => 'muazin', 'petugas_id' => $petugas2->id],
            ['waktu_salat' => 'asar',    'jenis_tugas' => 'imam',   'petugas_id' => $petugas3->id],
            ['waktu_salat' => 'asar',    'jenis_tugas' => 'muazin', 'petugas_id' => $petugas2->id],
            ['waktu_salat' => 'maghrib', 'jenis_tugas' => 'imam',   'petugas_id' => $petugas1->id],
            ['waktu_salat' => 'maghrib', 'jenis_tugas' => 'muazin', 'petugas_id' => $petugas2->id],
            ['waktu_salat' => 'isya',    'jenis_tugas' => 'imam',   'petugas_id' => $petugas3->id],
            ['waktu_salat' => 'isya',    'jenis_tugas' => 'muazin', 'petugas_id' => $petugas2->id],
        ];

        // Seed untuk hari ini + 7 hari ke depan agar selalu ada data terbaru
        for ($i = 0; $i <= 7; $i++) {
            $tgl = now('Asia/Jakarta')->addDays($i)->toDateString();
            foreach ($jadwalContoh as $j) {
                JadwalPetugas::firstOrCreate([
                    'petugas_id'  => $j['petugas_id'],
                    'tanggal'     => $tgl,
                    'waktu_salat' => $j['waktu_salat'],
                    'jenis_tugas' => $j['jenis_tugas'],
                ]);
            }
        }

        // 7. Log Aktivitas Inisialisasi
        LogAktivitas::create([
            'user_id' => $admin->id,
            'aktivitas' => 'Inisialisasi Master Data Database IMPACT Masjid',
            'tabel_terkait' => 'pengaturan_masjid',
            'data_id' => 1,
            'waktu_aktivitas' => now(),
            'keterangan' => 'Database IMPACT berhasil diisi dengan master data seeder awal.',
        ]);
    }
}
