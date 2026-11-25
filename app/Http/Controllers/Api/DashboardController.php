<?php

namespace App\Http\Controllers\Api;

use App\Models\Infaq;
use App\Models\Kegiatan;
use App\Models\Peminjaman;
use App\Models\PengaturanMasjid;
use App\Models\TransaksiKeuangan;
use App\Services\PrayerTimeService;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Carbon;
use Throwable;

class DashboardController extends BaseApiController
{
    public function __construct(
        protected PrayerTimeService $prayerTimeService
    ) {}

    /**
     * Data ringkasan Dashboard Pengurus/Admin sesuai UI Figma.
     */
    public function index(): JsonResponse
    {
        $pengaturan = PengaturanMasjid::first();

        $jadwalSalat = null;
        if ($pengaturan) {
            try {
                $jadwalSalat = $this->prayerTimeService->getPrayerTimes($pengaturan);
            } catch (Throwable) {
                $jadwalSalat = null;
            }
        }

        // Ringkasan Keuangan Keseluruhan
        $totalPemasukan = (float) TransaksiKeuangan::whereHas(
            'kategori',
            fn ($q) => $q->where('jenis', 'pemasukan')
        )->sum('jumlah');

        $totalPengeluaran = (float) TransaksiKeuangan::whereHas(
            'kategori',
            fn ($q) => $q->where('jenis', 'pengeluaran')
        )->sum('jumlah');

        // Tren Pemasukan & Pengeluaran 6 Bulan Terakhir
        $trenBulanan = [];
        for ($i = 5; $i >= 0; $i--) {
            $bulan = Carbon::now()->subMonths($i);
            $awal = $bulan->copy()->startOfMonth()->toDateString();
            $akhir = $bulan->copy()->endOfMonth()->toDateString();

            $masuk = (float) TransaksiKeuangan::whereHas(
                'kategori',
                fn ($q) => $q->where('jenis', 'pemasukan')
            )->whereBetween('tanggal', [$awal, $akhir])->sum('jumlah');

            $keluar = (float) TransaksiKeuangan::whereHas(
                'kategori',
                fn ($q) => $q->where('jenis', 'pengeluaran')
            )->whereBetween('tanggal', [$awal, $akhir])->sum('jumlah');

            $trenBulanan[] = [
                'bulan' => $bulan->format('Y-m'),
                'label' => strtoupper($bulan->translatedFormat('M')),
                'pemasukan' => $masuk,
                'pengeluaran' => $keluar,
            ];
        }

        $riwayatInfaqTerbaru = Infaq::with('user:id,name,email')
            ->orderByDesc('tanggal_infaq')
            ->limit(5)
            ->get();

        $permintaanPeminjaman = Peminjaman::with(['peminjam:id,name', 'detailPeminjaman.inventaris:id,nama_barang'])
            ->where('status', 'menunggu')
            ->orderByDesc('tanggal_pengajuan')
            ->limit(5)
            ->get();

        $kegiatanTerdekat = Kegiatan::where('status', 'publikasi')
            ->where('tanggal_mulai', '>=', now())
            ->orderBy('tanggal_mulai')
            ->limit(5)
            ->get();

        return $this->successResponse([
            'masjid' => $pengaturan,
            'jadwal_salat' => $jadwalSalat,
            'ringkasan_keuangan' => [
                'total_pemasukan' => $totalPemasukan,
                'total_pengeluaran' => $totalPengeluaran,
                'saldo_akhir' => $totalPemasukan - $totalPengeluaran,
            ],
            'tren_keuangan_6_bulan' => $trenBulanan,
            'riwayat_infaq_terbaru' => $riwayatInfaqTerbaru,
            'permintaan_peminjaman' => $permintaanPeminjaman,
            'kegiatan_terdekat' => $kegiatanTerdekat,
        ], 'Data dashboard pengurus berhasil diambil.');
    }
}
