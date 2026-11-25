@extends('layouts.app')

@section('title', 'Beranda Jamaah — IMPACT Masjid')

@section('content')
<div class="min-h-screen flex flex-col bg-[#f6f7fa]">
    <!-- Top Navbar Coral (Persis Figma Beranda Jamaah) -->
    <header class="bg-[#ec3d56] text-white sticky top-0 z-30 shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-4">
            <a href="/portal" class="flex items-center gap-2.5 font-extrabold text-base sm:text-lg shrink-0 group">
                <span class="w-2.5 h-2.5 rounded-full bg-white/95 inline-block transition-transform group-hover:scale-125"></span>
                <span id="nav-masjid-name">IMPACT Masjid</span>
            </a>

            <nav class="hidden md:flex items-center gap-1.5 text-sm font-semibold">
                <button onclick="switchSection('beranda')" data-nav="beranda" class="nav-btn px-4 py-1.5 rounded-xl bg-black/20 text-white transition">Beranda</button>
                <button onclick="switchSection('kegiatan')" data-nav="kegiatan" class="nav-btn px-4 py-1.5 rounded-xl text-white/90 hover:bg-white/15 transition">Kegiatan</button>
                <button onclick="switchSection('transparansi')" data-nav="transparansi" class="nav-btn px-4 py-1.5 rounded-xl text-white/90 hover:bg-white/15 transition">Laporan Keuangan</button>
                <button onclick="switchSection('peminjaman')" data-nav="peminjaman" class="nav-btn px-4 py-1.5 rounded-xl text-white/90 hover:bg-white/15 transition">Pinjam Inventaris</button>
                <button onclick="switchSection('infaq')" data-nav="infaq" class="nav-btn px-4 py-1.5 rounded-xl text-white/90 hover:bg-white/15 transition">Berinfaq</button>
            </nav>

            <div class="flex items-center gap-3" id="auth-nav-actions">
                <a href="/login" class="btn-press px-4 py-1.5 rounded-xl bg-white text-[#ec3d56] font-bold text-xs sm:text-sm hover:bg-gray-50 transition shadow-xs">
                    Masuk / Daftar
                </a>
            </div>
        </div>

        <!-- Mobile Scrollable Nav -->
        <nav class="md:hidden border-t border-white/15 px-4 py-2 flex items-center gap-1.5 overflow-x-auto no-scrollbar text-xs font-semibold">
            <button onclick="switchSection('beranda')" data-nav="beranda" class="nav-btn shrink-0 px-3.5 py-1.5 rounded-xl bg-black/20 text-white transition">Beranda</button>
            <button onclick="switchSection('kegiatan')" data-nav="kegiatan" class="nav-btn shrink-0 px-3.5 py-1.5 rounded-xl text-white/90 hover:bg-white/15 transition">Kegiatan</button>
            <button onclick="switchSection('transparansi')" data-nav="transparansi" class="nav-btn shrink-0 px-3.5 py-1.5 rounded-xl text-white/90 hover:bg-white/15 transition">Laporan Keuangan</button>
            <button onclick="switchSection('peminjaman')" data-nav="peminjaman" class="nav-btn shrink-0 px-3.5 py-1.5 rounded-xl text-white/90 hover:bg-white/15 transition">Pinjam Inventaris</button>
            <button onclick="switchSection('infaq')" data-nav="infaq" class="nav-btn shrink-0 px-3.5 py-1.5 rounded-xl text-white/90 hover:bg-white/15 transition">Berinfaq</button>
        </nav>
    </header>

    <!-- Main Content -->
    <main class="flex-1 max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-7 space-y-8">
        <!-- ==================== SECTION: BERANDA (PERSIS FIGMA) ==================== -->
        <section id="sec-beranda" class="portal-section active-section space-y-7">
            <!-- Hero Card Merah Coral Jadwal Salat Hari Ini -->
            <div class="relative overflow-hidden bg-[#ec3d56] rounded-3xl p-6 sm:p-8 text-white space-y-6 shadow-md">
                <div class="pointer-events-none absolute -right-14 -top-14 w-56 h-56 rounded-full bg-white/10"></div>
                <div class="pointer-events-none absolute -right-6 -bottom-16 w-40 h-40 rounded-full bg-[#fec227]/20"></div>
                <div class="relative z-10">
                    <span id="jadwal-tanggal-label" class="inline-block bg-white/95 text-[#0f0f3d] text-xs font-bold px-3.5 py-1 rounded-full mb-3 shadow-2xs">
                        Memuat tanggal...
                    </span>
                    <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight">🕌 Jadwal Waktu Salat</h1>
                    <p id="hero-masjid-alamat" class="text-white/90 text-xs sm:text-sm mt-1">
                        Semoga Allah memudahkan kita untuk mendirikan salat tepat waktu dan berjamaah di masjid.
                    </p>
                </div>

                <!-- 5 Kartu Waktu Salat (Berikutnya lebih besar & abu-abu seperti Figma) -->
                <div id="jadwal-salat-pills" class="flex flex-wrap items-center gap-3 sm:gap-4"></div>

                <!-- Petugas Ibadah Hari Ini -->
                <div class="pt-3 border-t border-white/20 flex flex-wrap items-center gap-2 text-xs">
                    <span class="font-bold text-white/90 mr-1">🕌 Imam & Petugas Ibadah:</span>
                    <div id="jadwal-petugas-list" class="flex flex-wrap gap-2"></div>
                </div>
            </div>

            <!-- Kegiatan Mendatang -->
            <div class="space-y-4">
                <div class="flex items-center justify-between">
                    <h2 class="text-lg font-extrabold text-[#0f0f3d]">Kegiatan Mendatang</h2>
                    <button onclick="switchSection('kegiatan')" class="text-xs font-bold text-[#0f0f3d] hover:underline">Lihat semua →</button>
                </div>
                <div id="beranda-kegiatan" class="grid grid-cols-1 md:grid-cols-3 gap-5"></div>
            </div>

            <!-- Row Bawah: Pengumuman (Kiri) + Transparansi Keuangan Ungu (Kanan) -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-stretch">
                <div class="card-lift lg:col-span-6 bg-white rounded-3xl border border-[#ebebeb] p-6 space-y-3">
                    <div class="flex items-center justify-between">
                        <h2 class="text-base font-extrabold text-[#0f0f3d]">Pengumuman</h2>
                        <button onclick="switchSection('pengumuman')" class="text-xs font-bold text-[#4e4b9f] hover:underline">Lihat semua →</button>
                    </div>
                    <div id="beranda-pengumuman" class="divide-y divide-gray-100 text-sm"></div>
                </div>

                <div class="card-lift relative overflow-hidden lg:col-span-6 bg-[#4e4b9f] rounded-3xl p-6 text-white flex flex-col justify-between space-y-4 shadow-sm">
                    <div class="pointer-events-none absolute -right-10 -bottom-10 w-36 h-36 rounded-full bg-white/10"></div>
                    <div class="relative z-10 flex items-center justify-between">
                        <h2 class="text-base font-extrabold">Transparansi Keuangan</h2>
                        <button onclick="switchSection('transparansi')" class="text-xs font-semibold text-white/85 hover:underline">Detail →</button>
                    </div>
                    <div id="beranda-transparansi" class="relative z-10 grid grid-cols-3 gap-3">
                        <div>
                            <div class="text-xs text-white/75">Pemasukan</div>
                            <div class="text-lg sm:text-xl font-extrabold text-[#fec227] mt-1">Rp 0</div>
                        </div>
                        <div>
                            <div class="text-xs text-white/75">Pengeluaran</div>
                            <div class="text-lg sm:text-xl font-extrabold text-[#ec3d56] mt-1">Rp 0</div>
                        </div>
                        <div>
                            <div class="text-xs text-white/75">Saldo</div>
                            <div class="text-lg sm:text-xl font-extrabold text-white mt-1">Rp 0</div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- SECTION: KEGIATAN (PERSIS FIGMA) -->
        <section id="sec-kegiatan" class="portal-section space-y-7">
            <div class="relative overflow-hidden bg-[#ec3d56] rounded-3xl px-7 py-8 text-white shadow-md">
                <div class="pointer-events-none absolute -right-10 -top-10 w-44 h-44 rounded-full bg-white/10"></div>
                <h1 class="relative z-10 text-2xl sm:text-3xl font-extrabold">Kegiatan Masjid</h1>
                <p class="relative z-10 text-xs sm:text-sm text-white/90 mt-1">Jadwal kegiatan dan acara yang akan datang.</p>
            </div>
            <div id="list-kegiatan" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6"></div>
        </section>

        <!-- SECTION: PENGUMUMAN -->
        <section id="sec-pengumuman" class="portal-section space-y-5">
            <div class="relative overflow-hidden bg-[#ec3d56] rounded-3xl px-7 py-8 text-white shadow-md">
                <div class="pointer-events-none absolute -right-10 -top-10 w-44 h-44 rounded-full bg-white/10"></div>
                <h1 class="relative z-10 text-2xl sm:text-3xl font-extrabold">Pengumuman Masjid</h1>
                <p class="relative z-10 text-xs sm:text-sm text-white/90 mt-1">Informasi resmi dan pengumuman terbaru dari pengurus masjid.</p>
            </div>
            <div id="list-pengumuman" class="grid grid-cols-1 md:grid-cols-2 gap-5"></div>
        </section>

        <!-- SECTION: LAPORAN KEUANGAN / TRANSPARANSI (PERSIS FIGMA) -->
        <section id="sec-transparansi" class="portal-section space-y-6">
            <div class="relative overflow-hidden bg-[#ec3d56] rounded-3xl px-7 py-8 text-white shadow-md">
                <div class="pointer-events-none absolute -right-10 -top-10 w-44 h-44 rounded-full bg-white/10"></div>
                <h1 class="relative z-10 text-2xl sm:text-3xl font-extrabold">Laporan Keuangan</h1>
                <p class="relative z-10 text-xs sm:text-sm text-white/90 mt-1">Transparansi pemasukan dan pengeluaran masjid.</p>
            </div>

            <!-- 3 Summary Cards: Kuning, Coral, Abu-abu -->
            <div id="transparansi-summary-cards" class="grid grid-cols-1 md:grid-cols-3 gap-5">
                <div class="card-lift bg-[#fec227] rounded-2xl p-6 text-[#0f0f3d] shadow-xs">
                    <div class="text-xs font-semibold">Total Pemasukan</div>
                    <div id="trans-sum-masuk" class="text-2xl font-extrabold mt-1">Rp 0</div>
                </div>
                <div class="card-lift bg-[#ec3d56] rounded-2xl p-6 text-white shadow-xs">
                    <div class="text-xs font-semibold text-white/90">Total Pengeluaran</div>
                    <div id="trans-sum-keluar" class="text-2xl font-extrabold mt-1">Rp 0</div>
                </div>
                <div class="card-lift bg-[#e5e7eb] rounded-2xl p-6 text-[#0f0f3d] shadow-xs">
                    <div class="text-xs font-semibold">Saldo Akhir</div>
                    <div id="trans-sum-saldo" class="text-2xl font-extrabold mt-1">Rp 0</div>
                </div>
            </div>

            <!-- Tabel Laporan Publikasi -->
            <div class="bg-white rounded-3xl border border-[#ebebeb] p-6 overflow-x-auto shadow-2xs">
                <table class="w-full text-left text-xs sm:text-sm">
                    <thead>
                        <tr class="text-xs font-bold text-[#0f0f3d] border-b border-gray-100">
                            <th class="pb-3 pr-3">Periode</th>
                            <th class="pb-3 px-3">Pemasukan</th>
                            <th class="pb-3 px-3">Pengeluaran</th>
                            <th class="pb-3 px-3">Saldo Akhir</th>
                            <th class="pb-3 pl-3">Dokumen</th>
                        </tr>
                    </thead>
                    <tbody id="list-transparansi" class="divide-y divide-gray-100"></tbody>
                </table>
            </div>
        </section>

        <!-- SECTION: BERINFAQ (PERSIS FIGMA) -->
        <section id="sec-infaq" class="portal-section space-y-5">
            <!-- Coral hero banner -->
            <div class="relative overflow-hidden bg-[#ec3d56] rounded-3xl px-7 py-8 text-white shadow-md">
                <div class="pointer-events-none absolute -right-10 -top-10 w-44 h-44 rounded-full bg-white/10"></div>
                <h1 class="relative z-10 text-2xl sm:text-3xl font-extrabold">Berinfaq</h1>
                <p class="relative z-10 text-xs sm:text-sm text-white/90 mt-1">Infaq anda tercatat otomatis di laporan keuangan</p>
            </div>

            <!-- Guest notice -->
            <div id="infaq-guest-notice" class="hidden bg-amber-50 border border-amber-200 rounded-2xl p-5 flex items-center justify-between gap-4">
                <p class="text-sm font-medium text-amber-900">Silakan masuk terlebih dahulu untuk melakukan infaq online.</p>
                <a href="/login" class="btn-press px-4 py-2 rounded-xl bg-[#ec3d56] text-white font-bold text-sm shrink-0">Masuk</a>
            </div>

            <!-- Auth area: centered narrow cards -->
            <div id="infaq-auth-area" class="max-w-xl mx-auto space-y-4">

                <!-- Card 1: Nominal input -->
                <div class="bg-white rounded-3xl border border-[#ebebeb] p-6 space-y-5 shadow-2xs">
                    <div class="text-xs font-semibold text-[#4a4a7a] uppercase tracking-wide">Nominal infaq</div>
                    <!-- Big bottom-border-only Rp input -->
                    <div class="flex items-end border-b-2 border-black pb-2">
                        <span class="text-2xl font-bold text-[#0f0f3d] mr-1">Rp</span>
                        <input type="number" id="infaq-jumlah" min="1000" step="1000" value="0" oninput="updateInfaqButtonState()"
                            class="flex-1 text-3xl font-bold bg-transparent border-0 focus:outline-none text-[#0f0f3d] placeholder-gray-400"
                            placeholder="0">
                    </div>
                    <!-- Quick nominal chips -->
                    <div class="flex flex-wrap gap-2">
                        <button type="button" onclick="setInfaqNominal(20000)" class="btn-press px-3 py-1.5 rounded-full bg-[#f3f4f6] hover:bg-[#ec3d56] hover:text-white text-xs font-bold text-[#4a4a7a] transition">Rp 20.000</button>
                        <button type="button" onclick="setInfaqNominal(50000)" class="btn-press px-3 py-1.5 rounded-full bg-[#f3f4f6] hover:bg-[#ec3d56] hover:text-white text-xs font-bold text-[#4a4a7a] transition">Rp 50.000</button>
                        <button type="button" onclick="setInfaqNominal(100000)" class="btn-press px-3 py-1.5 rounded-full bg-[#f3f4f6] hover:bg-[#ec3d56] hover:text-white text-xs font-bold text-[#4a4a7a] transition">Rp 100.000</button>
                        <button type="button" onclick="setInfaqNominal(500000)" class="btn-press px-3 py-1.5 rounded-full bg-[#f3f4f6] hover:bg-[#ec3d56] hover:text-white text-xs font-bold text-[#4a4a7a] transition">Rp 500.000</button>
                    </div>
                    <!-- Submit button -->
                    <button type="button" onclick="submitInfaq()"
                        class="btn-press w-full py-3 rounded-full bg-[#e5e7eb] hover:bg-[#d1d5db] text-[#0f0f3d] font-bold text-sm transition">
                        Submit
                    </button>
                    <!-- Instruction box (shown after submit) -->
                    <div id="infaq-instruction-box" class="hidden p-4 rounded-2xl bg-indigo-50 border border-indigo-200 space-y-2 text-sm modal-pop">
                        <div class="font-bold text-[#4e4b9f]">Instruksi Pembayaran</div>
                        <div id="infaq-instruction-detail" class="space-y-1 text-xs text-[#0f0f3d]"></div>
                        <button type="button" id="btn-simulasi-bayar"
                            class="btn-press mt-2 px-4 py-2 rounded-xl bg-[#16a34a] hover:bg-emerald-700 text-white font-bold text-xs transition">
                            Simulasi Pembayaran Berhasil
                        </button>
                    </div>
                </div>

                <!-- Card 2: Metode pembayaran (radio cards) -->
                <div class="bg-white rounded-3xl border border-[#ebebeb] p-6 space-y-3 shadow-2xs">
                    <div class="text-xs font-semibold text-[#4a4a7a] uppercase tracking-wide">Metode pembayaran</div>
                    <div id="infaq-metode-list" class="space-y-2.5">
                        <label class="flex items-center gap-3 p-3.5 rounded-2xl bg-[#f3f4f6] has-[:checked]:bg-rose-50 cursor-pointer border-2 border-transparent has-[:checked]:border-[#ec3d56] transition">
                            <input type="radio" name="infaq-metode" value="qris" checked class="accent-[#ec3d56]">
                            <span class="text-sm font-semibold text-[#0f0f3d]">QRIS</span>
                        </label>
                        <label class="flex items-center gap-3 p-3.5 rounded-2xl bg-white hover:bg-gray-50 has-[:checked]:bg-rose-50 border border-gray-200 cursor-pointer border-2 has-[:checked]:border-[#ec3d56] transition">
                            <input type="radio" name="infaq-metode" value="va_bca" class="accent-[#ec3d56]">
                            <span class="text-sm font-semibold text-[#0f0f3d]">Virtual Account BCA</span>
                        </label>
                        <label class="flex items-center gap-3 p-3.5 rounded-2xl bg-white hover:bg-gray-50 has-[:checked]:bg-rose-50 border border-gray-200 cursor-pointer border-2 has-[:checked]:border-[#ec3d56] transition">
                            <input type="radio" name="infaq-metode" value="va_bri" class="accent-[#ec3d56]">
                            <span class="text-sm font-semibold text-[#0f0f3d]">Virtual Account BRI</span>
                        </label>
                        <label class="flex items-center gap-3 p-3.5 rounded-2xl bg-white hover:bg-gray-50 has-[:checked]:bg-rose-50 border border-gray-200 cursor-pointer border-2 has-[:checked]:border-[#ec3d56] transition">
                            <input type="radio" name="infaq-metode" value="ewallet" class="accent-[#ec3d56]">
                            <span class="text-sm font-semibold text-[#0f0f3d]">E-Wallet</span>
                        </label>
                    </div>
                </div>

                <!-- Large CTA button -->
                <button id="btn-infaq-cta" onclick="submitInfaq()"
                    class="btn-press w-full py-4 rounded-full bg-[#e5e7eb] hover:bg-[#d1d5db] text-[#0f0f3d] font-bold text-base transition">
                    Lanjut ke Pembayaran
                </button>

                <!-- Riwayat Infaq -->
                <div class="bg-white rounded-3xl border border-[#ebebeb] p-6 space-y-3 shadow-2xs">
                    <h3 class="text-sm font-bold text-[#0f0f3d]">Riwayat Infaq Saya</h3>
                    <div id="list-riwayat-infaq" class="space-y-3 text-sm"></div>
                </div>
            </div>
        </section>

        <!-- SECTION: PINJAM INVENTARIS (PERSIS FIGMA) -->
        <section id="sec-peminjaman" class="portal-section space-y-6">
            <div class="bg-[#ec3d56] rounded-3xl px-7 py-8 text-white shadow-sm">
                <h1 class="text-2xl sm:text-3xl font-extrabold">Pinjam Inventaris</h1>
                <p class="text-xs sm:text-sm text-white/90 mt-1">Ajukan peminjaman perlengkapan masjid.</p>
            </div>

            <div id="pinjam-guest-notice" class="hidden bg-amber-50 border border-amber-200 rounded-2xl p-5 flex items-center justify-between gap-4">
                <p class="text-sm font-medium text-amber-900">Silakan masuk terlebih dahulu untuk mengajukan peminjaman barang masjid.</p>
                <a href="/login" class="px-4 py-2 rounded-xl bg-[#ec3d56] text-white font-bold text-sm shrink-0">Masuk</a>
            </div>

            <div id="pinjam-auth-area" class="space-y-6">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
                    <!-- Kiri: Tabel Barang Tersedia + Input Jumlah Langsung -->
                    <div class="lg:col-span-8 bg-white rounded-3xl border border-[#ebebeb] p-6 overflow-x-auto">
                        <table class="w-full text-left text-xs sm:text-sm">
                            <thead>
                                <tr class="text-xs font-bold text-[#0f0f3d] border-b border-gray-100">
                                    <th class="pb-3 pr-3">Barang</th>
                                    <th class="pb-3 px-3">Kondisi</th>
                                    <th class="pb-3 px-3">Tersedia</th>
                                    <th class="pb-3 pl-3">Jumlah</th>
                                </tr>
                            </thead>
                            <tbody id="pinjam-barang-table" class="divide-y divide-gray-100"></tbody>
                        </table>
                    </div>

                    <!-- Kanan: Card Form Pengajuan -->
                    <div class="lg:col-span-4 bg-white rounded-3xl border border-[#ebebeb] p-6 space-y-4">
                        <h3 class="text-base font-extrabold text-[#0f0f3d]">Pengajuan</h3>
                        <form id="form-peminjaman" class="space-y-3.5 text-sm">
                            <div>
                                <label class="block text-xs font-semibold text-[#4a4a7a] mb-1">Tanggal pinjam</label>
                                <input type="date" id="pinjam-tgl-mulai" required class="w-full px-3.5 py-2.5 rounded-xl border border-gray-200 text-sm">
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-[#4a4a7a] mb-1">Rencana kembali</label>
                                <input type="date" id="pinjam-tgl-kembali" required class="w-full px-3.5 py-2.5 rounded-xl border border-gray-200 text-sm">
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-[#4a4a7a] mb-1">Keterangan</label>
                                <input type="text" id="pinjam-keterangan" placeholder="Keperluan peminjaman" class="w-full px-3.5 py-2.5 rounded-xl border border-gray-200 text-sm">
                            </div>
                            <button type="submit" class="w-full py-3 rounded-xl bg-[#e5e7eb] hover:bg-[#ec3d56] hover:text-white text-[#0f0f3d] font-bold text-sm transition">
                                Ajukan Peminjaman
                            </button>
                        </form>
                    </div>
                </div>

                <!-- Riwayat Pengajuan Peminjaman Saya -->
                <div class="bg-white rounded-3xl border border-[#ebebeb] p-6 space-y-4">
                    <h3 class="text-base font-bold text-[#0f0f3d]">Riwayat Pengajuan Peminjaman Saya</h3>
                    <div id="list-peminjaman-saya" class="space-y-3 text-sm"></div>
                </div>
            </div>
        </section>

        <!-- SECTION: PROFIL -->
        <section id="sec-profil" class="portal-section space-y-6">
            <div class="relative overflow-hidden bg-[#ec3d56] rounded-3xl px-7 py-8 text-white shadow-md flex items-center gap-4">
                <div class="pointer-events-none absolute -right-10 -top-10 w-44 h-44 rounded-full bg-white/10"></div>
                <div id="prof-avatar-big" class="relative z-10 w-14 h-14 rounded-full bg-white text-[#ec3d56] flex items-center justify-center font-extrabold text-2xl shrink-0 shadow-sm">
                    J
                </div>
                <div class="relative z-10">
                    <h1 class="text-2xl sm:text-3xl font-extrabold">Profil Saya</h1>
                    <p id="prof-email-label" class="text-xs sm:text-sm text-white/90 mt-0.5">Kelola data akun jamaah Anda.</p>
                </div>
            </div>
            <div class="bg-white rounded-3xl border border-[#ebebeb] p-6 sm:p-8 max-w-xl mx-auto space-y-4 shadow-2xs">
                <form id="form-profil" class="space-y-4">
                    <div>
                        <label class="block text-sm font-semibold mb-1 text-[#0f0f3d]">Nama Lengkap</label>
                        <input type="text" id="prof-name" required class="w-full px-4 py-2.5 rounded-xl border border-[#c9ccef] focus:outline-none focus:ring-2 focus:ring-[#ec3d56] transition">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold mb-1 text-[#0f0f3d]">No. Telepon</label>
                        <input type="text" id="prof-telp" class="w-full px-4 py-2.5 rounded-xl border border-[#c9ccef] focus:outline-none focus:ring-2 focus:ring-[#ec3d56] transition">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold mb-1 text-[#0f0f3d]">Alamat</label>
                        <textarea id="prof-alamat" rows="2" class="w-full px-4 py-2.5 rounded-xl border border-[#c9ccef] focus:outline-none focus:ring-2 focus:ring-[#ec3d56] transition"></textarea>
                    </div>
                    <div class="flex items-center justify-between pt-2">
                        <button type="submit" class="btn-press px-6 py-2.5 rounded-xl bg-[#ec3d56] hover:bg-[#d82e46] text-white font-bold text-sm transition shadow-xs">
                            Simpan Perubahan
                        </button>
                        <button type="button" onclick="logoutUser()" class="btn-press px-4 py-2 rounded-xl bg-gray-100 hover:bg-rose-50 text-[#ec3d56] font-bold text-xs transition">
                            Keluar Akun
                        </button>
                    </div>
                </form>
            </div>
        </section>
    </main>

    <!-- Portal Footer -->
    <footer class="border-t border-gray-200/70 bg-white/70 mt-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-5 flex flex-col sm:flex-row items-center justify-between gap-2 text-xs text-[#6e7382]">
            <span>© {{ date('Y') }} <span id="portal-footer-name" class="font-bold text-[#0f0f3d]">IMPACT Masjid</span>. Semua hak dilindungi.</span>
            <span>Transparansi & Layanan Jamaah Masjid</span>
        </div>
    </footer>

    <!-- Modal Detail Elegan (Kegiatan & Laporan Keuangan) -->
    <div id="portal-detail-modal" onclick="if(event.target===this) closePortalModal()" class="hidden fixed inset-0 bg-black/45 backdrop-blur-xs z-50 flex items-center justify-center p-4">
        <div class="modal-pop bg-white rounded-3xl max-w-lg w-full p-6 space-y-4 shadow-xl border border-gray-100">
            <div class="flex items-start justify-between gap-3">
                <div>
                    <span id="portal-modal-badge" class="inline-block px-3 py-1 rounded-full bg-rose-50 text-[#ec3d56] text-[11px] font-bold mb-1.5">Detail</span>
                    <h3 id="portal-modal-title" class="text-lg font-extrabold text-[#0f0f3d]">Judul</h3>
                </div>
                <button type="button" onclick="closePortalModal()" class="w-8 h-8 rounded-full bg-gray-100 hover:bg-gray-200 flex items-center justify-center text-gray-500 font-bold text-sm transition">✕</button>
            </div>
            <div id="portal-modal-body" class="text-sm text-[#4a4a7a] space-y-2.5 leading-relaxed"></div>
            <div class="pt-2 flex justify-end">
                <button type="button" onclick="closePortalModal()" class="btn-press px-5 py-2 rounded-xl bg-[#0f0f3d] text-white text-xs font-bold">Tutup</button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function renderAuthNavbar() {
        const user = getAuthUser();
        const container = document.getElementById('auth-nav-actions');
        if (!user) return;

        const adminBtn = user.role === 'admin'
            ? `<a href="/admin" class="px-3 py-1.5 rounded-xl bg-[#fec227] text-[#0f0f3d] font-bold text-xs">Admin</a>`
            : '';

        container.innerHTML = `
            ${adminBtn}
            <button onclick="switchSection('profil')" class="flex items-center gap-2.5 text-left hover:opacity-90 transition">
                <div class="w-9 h-9 rounded-full bg-white text-[#ec3d56] flex items-center justify-center font-extrabold text-sm shrink-0">
                    ${(user.name || 'J').charAt(0).toUpperCase()}
                </div>
                <div class="hidden sm:block leading-tight">
                    <div class="text-xs font-bold text-white">${user.name}</div>
                    <div class="text-[11px] text-white/80 capitalize">${user.role}</div>
                </div>
            </button>
        `;
    }

    async function logoutUser() {
        try { await apiFetch('/auth/logout', { method: 'POST' }); } catch {}
        clearAuth();
        window.location.href = '/login';
    }

    function openPortalModal(badge, title, bodyHtml) {
        document.getElementById('portal-modal-badge').textContent = badge;
        document.getElementById('portal-modal-title').textContent = title;
        document.getElementById('portal-modal-body').innerHTML = bodyHtml;
        document.getElementById('portal-detail-modal').classList.remove('hidden');
    }

    function closePortalModal() {
        document.getElementById('portal-detail-modal').classList.add('hidden');
    }

    function setInfaqNominal(val) {
        document.getElementById('infaq-jumlah').value = val;
        updateInfaqButtonState();
    }

    function updateInfaqButtonState() {
        const val = Number(document.getElementById('infaq-jumlah')?.value || 0);
        const cta = document.getElementById('btn-infaq-cta');
        if (!cta) return;
        if (val >= 1000) {
            cta.className = 'btn-press w-full py-4 rounded-full bg-[#ec3d56] hover:bg-[#d82e46] text-white font-bold text-base transition shadow-md';
        } else {
            cta.className = 'btn-press w-full py-4 rounded-full bg-[#e5e7eb] hover:bg-[#d1d5db] text-[#0f0f3d] font-bold text-base transition';
        }
    }

    function switchSection(name) {
        document.querySelectorAll('.portal-section').forEach(el => {
            el.classList.remove('active-section');
        });
        const target = document.getElementById(`sec-${name}`);
        if (target) target.classList.add('active-section');

        document.querySelectorAll('.nav-btn').forEach(btn => {
            if (btn.dataset.nav === name) {
                btn.className = 'nav-btn shrink-0 px-3.5 sm:px-4 py-1.5 rounded-xl bg-black/20 text-white font-semibold transition';
            } else {
                btn.className = 'nav-btn shrink-0 px-3.5 sm:px-4 py-1.5 rounded-xl text-white/90 hover:bg-white/15 font-semibold transition';
            }
        });

        window.scrollTo({ top: 0, behavior: 'smooth' });

        if (name === 'kegiatan') loadKegiatan();
        if (name === 'pengumuman') loadPengumuman();
        if (name === 'transparansi') loadTransparansi();
        if (name === 'infaq') loadInfaqSection();
        if (name === 'peminjaman') loadPeminjamanSection();
        if (name === 'profil') loadProfil();
    }

    function getActivePrayerKey(jadwal) {
        const now = new Date();
        const currentMin = now.getHours() * 60 + now.getMinutes();
        const keys = ['subuh', 'zuhur', 'asar', 'maghrib', 'isya'];
        for (const k of keys) {
            const val = jadwal?.[k];
            if (!val) continue;
            const [h, m] = val.split(':').map(Number);
            if (!isNaN(h) && (h * 60 + m) >= currentMin) return k;
        }
        return 'subuh';
    }

    async function loadJadwalSalat() {
        try {
            const res = await apiFetch('/jadwal-salat');
            const d = res.data;
            document.getElementById('nav-masjid-name').textContent = d.masjid.nama_masjid;
            const footerName = document.getElementById('portal-footer-name');
            if (footerName) footerName.textContent = d.masjid.nama_masjid;
            document.getElementById('hero-masjid-alamat').textContent = `Jadwal waktu salat di ${d.masjid.nama_masjid} (${d.masjid.alamat}). Semoga Allah memudahkan kita untuk salat tepat waktu dan berjamaah.`;
            document.getElementById('jadwal-tanggal-label').textContent = d.waktu_salat?.tanggal || formatTanggal(d.tanggal);

            const j = d.waktu_salat?.jadwal || {};
            const activeKey = getActivePrayerKey(j);
            const items = [
                ['subuh', 'Subuh', j.subuh || '-'],
                ['zuhur', 'Zuhur', j.zuhur || '-'],
                ['asar', 'Asar', j.asar || '-'],
                ['maghrib', 'Magrib', j.maghrib || '-'],
                ['isya', 'Isya', j.isya || '-'],
            ];

            document.getElementById('jadwal-salat-pills').innerHTML = items.map(([key, label, waktu]) => {
                const isNext = key === activeKey;
                return isNext
                    ? `<div class="bg-white/20 pulse-ring text-white rounded-2xl px-6 py-4 text-center shadow-sm min-w-[140px] border-2 border-white/40">
                        <div class="text-[11px] font-bold text-white/80 uppercase tracking-wide">${label}</div>
                        <div class="text-2xl font-extrabold mt-1">${waktu}</div>
                        <div class="text-[10px] mt-1 bg-white text-[#ec3d56] font-bold px-2 py-0.5 rounded-full inline-block">🔔 Segera</div>
                       </div>`
                    : `<div class="bg-white/10 hover:bg-white/20 text-white rounded-2xl px-5 py-3 text-center min-w-[100px] transition duration-200 cursor-default">
                        <div class="text-[11px] font-semibold text-white/70 uppercase tracking-wide">${label}</div>
                        <div class="text-lg font-extrabold mt-0.5">${waktu}</div>
                       </div>`;
            }).join('');

            const petugas = d.jadwal_petugas || [];
            document.getElementById('jadwal-petugas-list').innerHTML = petugas.length
                ? petugas.map(p => `<span class="px-3 py-1 rounded-full bg-white/20 text-white font-semibold">${p.waktu_salat.toUpperCase()} — ${p.jenis_tugas}: ${p.petugas?.nama_petugas || '-'}</span>`).join('')
                : '<span class="text-white/75 italic">— Semoga Allah memberkahi petugas ibadah kita —</span>';
        } catch (err) {
            showToast(err.message, 'error');
        }
    }

    async function loadBerandaFeed() {
        // Show skeletons while loading
        document.getElementById('beranda-kegiatan').innerHTML = [1,2,3].map(() => `
            <div class="bg-white rounded-3xl border border-[#ebebeb] p-5 space-y-3">
                <div class="skeleton h-32 w-full rounded-2xl"></div>
                <div class="skeleton h-4 w-3/4 mt-2"></div>
                <div class="skeleton h-3 w-1/2"></div>
            </div>
        `).join('');

        try {
            const [keg, peng, trans] = await Promise.all([
                apiFetch('/kegiatan'),
                apiFetch('/pengumuman'),
                apiFetch('/transparansi-keuangan'),
            ]);
            const kegList = keg.data?.data || [];
            const pengList = peng.data?.data || [];
            const transList = trans.data?.data || [];

            document.getElementById('beranda-kegiatan').innerHTML = kegList.length
                ? kegList.slice(0, 3).map((k, i) => `
                    <div class="card-lift bg-white rounded-3xl border border-[#ebebeb] p-5 flex flex-col justify-between gap-3 fade-up" style="animation-delay:${i*0.08}s">
                        <div>
                            <div class="w-full h-32 rounded-2xl bg-[#e5e5e5] overflow-hidden mb-3">
                                ${k.gambar ? `<img src="/storage/${k.gambar}" alt="${k.nama_kegiatan}" class="w-full h-full object-cover">` : ''}
                            </div>
                            <h3 class="font-bold text-sm text-[#0f0f3d]">${k.nama_kegiatan}</h3>
                            <p class="text-xs text-[#6e7382] mt-0.5">${formatTanggal(k.tanggal_mulai)} • ${k.lokasi}</p>
                        </div>
                        ${k.tautan_pendaftaran
                            ? `<a href="${k.tautan_pendaftaran}" target="_blank" class="text-xs font-bold text-[#0f0f3d] hover:underline">Daftar</a>`
                            : `<button onclick="switchSection('kegiatan')" class="text-left text-xs font-bold text-[#0f0f3d] hover:underline">Lihat Detail</button>`
                        }
                    </div>
                `).join('')
                : '<p class="text-sm text-[#6e7382] col-span-3">Belum ada kegiatan mendatang.</p>';

            document.getElementById('beranda-pengumuman').innerHTML = pengList.length
                ? pengList.slice(0, 3).map(p => `
                    <div class="py-2.5 first:pt-0 hover:bg-gray-50 rounded-xl px-2 -mx-2 transition cursor-default">
                        <div class="font-bold text-[#0f0f3d]">${p.judul}</div>
                        <div class="text-xs text-[#6e7382]">${formatTanggal(p.tanggal_publikasi)}</div>
                    </div>
                `).join('')
                : '<p class="text-xs text-[#6e7382] py-2">Belum ada pengumuman.</p>';

            if (transList.length) {
                const latest = transList[0];
                document.getElementById('beranda-transparansi').innerHTML = `
                    <div>
                        <div class="text-xs text-white/75">Pemasukan</div>
                        <div class="text-base sm:text-xl font-extrabold text-[#fec227] mt-1">${formatRupiah(latest.total_pemasukan)}</div>
                    </div>
                    <div>
                        <div class="text-xs text-white/75">Pengeluaran</div>
                        <div class="text-base sm:text-xl font-extrabold text-[#ec3d56] mt-1">${formatRupiah(latest.total_pengeluaran)}</div>
                    </div>
                    <div>
                        <div class="text-xs text-white/75">Saldo</div>
                        <div class="text-base sm:text-xl font-extrabold text-white mt-1">${formatRupiah(latest.saldo_akhir)}</div>
                    </div>
                `;
            }
        } catch {}
    }

    window._kegiatanCache = [];
    window._transCache = [];

    function showKegiatanDetail(idx) {
        const k = window._kegiatanCache[idx];
        if (!k) return;
        const body = document.createElement('div');
        const meta = document.createElement('div');
        meta.className = 'text-xs font-semibold text-[#ec3d56]';
        meta.textContent = `${formatTanggal(k.tanggal_mulai)} • ${k.lokasi}`;
        const desc = document.createElement('p');
        desc.className = 'mt-2 whitespace-pre-line';
        desc.textContent = k.deskripsi || 'Tidak ada deskripsi tambahan.';
        body.appendChild(meta);
        body.appendChild(desc);
        openPortalModal('Kegiatan Masjid', k.nama_kegiatan, body.innerHTML);
    }

    function showTransparansiDetail(idx) {
        const l = window._transCache[idx];
        if (!l) return;
        openPortalModal('Laporan Keuangan', `Periode ${formatTanggal(l.periode_mulai)} - ${formatTanggal(l.periode_selesai)}`, `
            <div class="space-y-2">
                <div class="flex justify-between p-3 rounded-xl bg-emerald-50"><span class="font-semibold">Total Pemasukan</span><span class="font-extrabold text-emerald-700">${formatRupiah(l.total_pemasukan)}</span></div>
                <div class="flex justify-between p-3 rounded-xl bg-rose-50"><span class="font-semibold">Total Pengeluaran</span><span class="font-extrabold text-rose-700">${formatRupiah(l.total_pengeluaran)}</span></div>
                <div class="flex justify-between p-3 rounded-xl bg-indigo-50"><span class="font-semibold">Saldo Akhir</span><span class="font-extrabold text-[#0f0f3d]">${formatRupiah(l.saldo_akhir)}</span></div>
            </div>
        `);
    }

    async function loadKegiatan() {
        const res = await apiFetch('/kegiatan');
        const list = res.data?.data || [];
        window._kegiatanCache = list;
        document.getElementById('list-kegiatan').innerHTML = list.length ? list.map((k, i) => `
            <div class="group card-lift bg-white rounded-3xl border border-[#ebebeb] p-5 flex flex-col justify-between gap-3 fade-up shadow-2xs" style="animation-delay:${i*0.06}s">
                <div>
                    <div class="w-full h-40 rounded-2xl bg-gradient-to-br from-rose-50 to-indigo-50 overflow-hidden mb-4 flex items-center justify-center">
                        ${k.gambar
                            ? `<img src="/storage/${k.gambar}" alt="${k.nama_kegiatan}" class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-105">`
                            : `<span class="text-3xl opacity-45">🕌</span>`}
                    </div>
                    <h3 class="text-base font-extrabold text-[#0f0f3d] group-hover:text-[#ec3d56] transition">${k.nama_kegiatan}</h3>
                    <p class="text-xs text-[#6e7382] mt-1">${formatTanggal(k.tanggal_mulai)} • ${k.lokasi}</p>
                </div>
                <div class="pt-2 border-t border-gray-100 flex items-center justify-between">
                    ${k.tautan_pendaftaran
                        ? `<a href="${k.tautan_pendaftaran}" target="_blank" class="text-xs font-extrabold text-[#ec3d56] hover:underline">Daftar Sekarang →</a>`
                        : `<button onclick="showKegiatanDetail(${i})" class="text-xs font-extrabold text-[#0f0f3d] hover:text-[#ec3d56] transition">Lihat Detail →</button>`
                    }
                </div>
            </div>
        `).join('') : '<p class="text-[#6e7382] col-span-3">Belum ada kegiatan.</p>';
    }

    async function loadPengumuman() {
        const res = await apiFetch('/pengumuman');
        const list = res.data?.data || [];
        document.getElementById('list-pengumuman').innerHTML = list.length ? list.map((p, i) => `
            <div class="card-lift bg-white rounded-3xl border border-[#ebebeb] p-6 space-y-2 fade-up shadow-2xs" style="animation-delay:${i*0.06}s">
                <div class="text-xs font-semibold text-[#ec3d56]">${formatTanggal(p.tanggal_publikasi)}</div>
                <h3 class="text-lg font-bold text-[#0f0f3d]">${p.judul}</h3>
                <p class="text-sm text-gray-600 whitespace-pre-line leading-relaxed">${p.isi}</p>
            </div>
        `).join('') : '<p class="text-[#6e7382]">Belum ada pengumuman.</p>';
    }

    async function loadTransparansi() {
        const res = await apiFetch('/transparansi-keuangan');
        const list = res.data?.data || [];
        window._transCache = list;
        if (list.length) {
            const latest = list[0];
            document.getElementById('trans-sum-masuk').textContent = formatRupiah(latest.total_pemasukan);
            document.getElementById('trans-sum-keluar').textContent = formatRupiah(latest.total_pengeluaran);
            document.getElementById('trans-sum-saldo').textContent = formatRupiah(latest.saldo_akhir);
        }
        document.getElementById('list-transparansi').innerHTML = list.length ? list.map((l, i) => `
            <tr class="hover:bg-gray-50/70 transition">
                <td class="py-3.5 pr-3 font-medium text-[#0f0f3d]">${formatTanggal(l.periode_mulai)} - ${formatTanggal(l.periode_selesai)}</td>
                <td class="py-3.5 px-3 text-[#16a34a] font-semibold">${formatRupiah(l.total_pemasukan)}</td>
                <td class="py-3.5 px-3 text-[#ec3d56] font-semibold">${formatRupiah(l.total_pengeluaran)}</td>
                <td class="py-3.5 px-3 font-bold text-[#0f0f3d]">${formatRupiah(l.saldo_akhir)}</td>
                <td class="py-3.5 pl-3">
                    <button onclick="showTransparansiDetail(${i})"
                        class="text-xs font-bold text-[#ec3d56] hover:underline">Lihat →</button>
                </td>
            </tr>
        `).join('') : '<tr><td colspan="5" class="py-6 text-center text-[#6e7382]">Belum ada laporan keuangan yang dipublikasikan.</td></tr>';
    }

    async function loadInfaqSection() {
        const user = getAuthUser();
        document.getElementById('infaq-guest-notice').classList.toggle('hidden', !!user);
        document.getElementById('infaq-auth-area').classList.toggle('hidden', !user);
        if (!user) return;

        const res = await apiFetch('/infaq/riwayat');
        const list = res.data?.data || [];
        document.getElementById('list-riwayat-infaq').innerHTML = list.length ? list.map(i => `
            <div class="p-3.5 rounded-2xl bg-[#f6f7fa] flex justify-between items-center gap-3">
                <div>
                    <div class="font-bold text-[#0f0f3d]">${formatRupiah(i.jumlah)}</div>
                    <div class="text-xs text-[#6e7382]">${i.kode_pembayaran} • ${i.metode_pembayaran.toUpperCase()}</div>
                </div>
                <span class="text-xs font-bold px-2.5 py-1 rounded-full ${i.status === 'berhasil' ? 'bg-emerald-100 text-emerald-700' : (i.status === 'pending' ? 'bg-amber-100 text-amber-700' : 'bg-red-100 text-red-700')}">
                    ${i.status}
                </span>
            </div>
        `).join('') : '<p class="text-[#6e7382]">Belum ada riwayat infaq.</p>';
    }

    async function submitInfaq() {
        const user = getAuthUser();
        if (!user) { showToast('Silakan masuk terlebih dahulu.', 'error'); return; }
        const jumlah = Number(document.getElementById('infaq-jumlah').value);
        if (!jumlah || jumlah < 1000) { showToast('Nominal minimal Rp 1.000', 'error'); return; }
        const metodeEl = document.querySelector('input[name="infaq-metode"]:checked');
        const metode = metodeEl ? metodeEl.value : 'qris';
        try {
            const res = await apiFetch('/infaq', {
                method: 'POST',
                body: JSON.stringify({ jumlah, metode_pembayaran: metode })
            });
            const inst = res.data.instruksi_pembayaran;
            const kode = res.data.infaq.kode_pembayaran;
            document.getElementById('infaq-instruction-box').classList.remove('hidden');
            document.getElementById('infaq-instruction-detail').innerHTML = `
                <div>Kode: <b>${kode}</b></div>
                <div>Tipe: <b>${inst.instruksi.tipe}</b></div>
                <div>${inst.instruksi.pesan}</div>
            `;
            document.getElementById('btn-simulasi-bayar').onclick = async () => {
                try {
                    await apiFetch('/infaq/simulate-callback', {
                        method: 'POST',
                        body: JSON.stringify({ kode_pembayaran: kode, status: 'berhasil' })
                    });
                    showToast('Pembayaran infaq berhasil dikonfirmasi!');
                    document.getElementById('infaq-instruction-box').classList.add('hidden');
                    document.getElementById('infaq-jumlah').value = '0';
                    updateInfaqButtonState();
                    loadInfaqSection();
                } catch (err) {
                    showToast(err.message, 'error');
                }
            };
            showToast('Infaq berhasil dibuat! Lanjutkan pembayaran sesuai instruksi.');
            loadInfaqSection();
        } catch (err) {
            showToast(err.message, 'error');
        }
    }

    async function loadPeminjamanSection() {
        const user = getAuthUser();
        document.getElementById('pinjam-guest-notice').classList.toggle('hidden', !!user);
        document.getElementById('pinjam-auth-area').classList.toggle('hidden', !user);
        if (!user) return;

        const [invRes, pinjamRes] = await Promise.all([
            apiFetch('/inventaris?dapat_dipinjam=1'),
            apiFetch('/peminjaman')
        ]);
        const invList = invRes.data?.data?.data || invRes.data?.data || [];
        document.getElementById('pinjam-barang-table').innerHTML = invList.length ? invList.map(b => `
            <tr>
                <td class="py-3.5 pr-3 font-semibold text-[#0f0f3d]">${b.nama_barang}</td>
                <td class="py-3.5 px-3 text-[#4a4a7a]">${b.kondisi}</td>
                <td class="py-3.5 px-3 text-[#4a4a7a]">${b.jumlah_tersedia}</td>
                <td class="py-3.5 pl-3">
                    <input type="number" min="0" max="${b.jumlah_tersedia}" value="0" data-inv-id="${b.id}"
                        class="pinjam-qty-input w-20 px-3 py-1.5 rounded-xl border border-gray-200 text-center text-sm font-semibold focus:outline-none focus:ring-2 focus:ring-[#ec3d56]">
                </td>
            </tr>
        `).join('') : '<tr><td colspan="4" class="py-6 text-center text-[#6e7382]">Tidak ada barang yang dapat dipinjam.</td></tr>';

        const list = pinjamRes.data?.data || [];
        document.getElementById('list-peminjaman-saya').innerHTML = list.length ? list.map(p => `
            <div class="p-3.5 rounded-2xl bg-[#f6f7fa] space-y-1">
                <div class="flex justify-between items-center">
                    <span class="font-bold text-[#0f0f3d]">${formatTanggal(p.tanggal_pinjam)} — ${formatTanggal(p.tanggal_rencana_kembali)}</span>
                    <span class="text-xs font-bold px-2.5 py-0.5 rounded-full bg-indigo-100 text-[#4e4b9f] capitalize">${p.status}</span>
                </div>
                <div class="text-xs text-[#6e7382]">
                    ${(p.detail_peminjaman || []).map(d => `${d.inventaris?.nama_barang} (${d.jumlah}x)`).join(', ')}
                </div>
            </div>
        `).join('') : '<p class="text-[#6e7382]">Belum ada pengajuan peminjaman.</p>';
    }

    document.getElementById('form-peminjaman').addEventListener('submit', async (e) => {
        e.preventDefault();
        const items = Array.from(document.querySelectorAll('.pinjam-qty-input'))
            .map(el => ({ inventaris_id: Number(el.dataset.invId), jumlah: Number(el.value || 0) }))
            .filter(it => it.jumlah > 0);

        if (!items.length) {
            showToast('Pilih minimal 1 barang dengan jumlah > 0 pada tabel sebelah kiri.', 'error');
            return;
        }

        try {
            await apiFetch('/peminjaman', {
                method: 'POST',
                body: JSON.stringify({
                    tanggal_pinjam: document.getElementById('pinjam-tgl-mulai').value,
                    tanggal_rencana_kembali: document.getElementById('pinjam-tgl-kembali').value,
                    keterangan: document.getElementById('pinjam-keterangan').value,
                    items,
                })
            });
            showToast('Pengajuan peminjaman berhasil dikirim!');
            e.target.reset();
            loadPeminjamanSection();
        } catch (err) {
            showToast(err.message, 'error');
        }
    });

    async function loadProfil() {
        try {
            const res = await apiFetch('/profile');
            document.getElementById('prof-name').value = res.data.name || '';
            document.getElementById('prof-telp').value = res.data.no_telepon || '';
            document.getElementById('prof-alamat').value = res.data.alamat || '';
            const av = document.getElementById('prof-avatar-big');
            if (av) av.textContent = (res.data.name || 'J').charAt(0).toUpperCase();
            const em = document.getElementById('prof-email-label');
            if (em) em.textContent = res.data.email || 'Kelola data akun jamaah Anda.';
        } catch {}
    }

    document.getElementById('form-profil').addEventListener('submit', async (e) => {
        e.preventDefault();
        try {
            const res = await apiFetch('/profile', {
                method: 'PUT',
                body: JSON.stringify({
                    name: document.getElementById('prof-name').value,
                    no_telepon: document.getElementById('prof-telp').value,
                    alamat: document.getElementById('prof-alamat').value,
                })
            });
            localStorage.setItem('impact_user', JSON.stringify(res.data));
            renderAuthNavbar();
            showToast('Profil berhasil diperbarui.');
        } catch (err) {
            showToast(err.message, 'error');
        }
    });

    // Init
    renderAuthNavbar();
    loadJadwalSalat();
    loadBerandaFeed();
</script>
@endpush

