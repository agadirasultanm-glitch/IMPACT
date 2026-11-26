@extends('layouts.app')

@section('title', 'Dashboard Pengurus — IMPACT Masjid')

@section('content')
<div class="min-h-screen flex flex-col lg:flex-row bg-[#f6f7fa]">
    <!-- Mobile Top Bar -->
    <header class="lg:hidden bg-[#ffc227] text-white px-4 py-3 flex items-center justify-between sticky top-0 z-30 shadow-xs">
        <span id="mobile-masjid-name" class="text-lg font-extrabold tracking-tight">IMPACT Masjid</span>
        <button type="button" onclick="toggleAdminSidebar()" class="btn-press px-3 py-1.5 rounded-xl bg-black/15 text-white text-xs font-bold">
            ☰ Menu
        </button>
    </header>

    <!-- Mobile Backdrop -->
    <div id="admin-sidebar-backdrop" onclick="toggleAdminSidebar(false)" class="hidden fixed inset-0 bg-black/40 backdrop-blur-xs z-30 lg:hidden"></div>

    <!-- Sidebar Kuning Emas (Persis Figma #ffc227) -->
    <aside id="admin-sidebar" class="fixed lg:sticky top-0 left-0 z-40 w-64 lg:w-60 bg-[#ffc227] text-white flex flex-col justify-between p-4 shrink-0 h-screen overflow-y-auto -translate-x-full lg:translate-x-0 transition-transform duration-300 shadow-lg lg:shadow-none">
        <div class="space-y-1.5">
            <div class="px-3 pb-5 pt-2 flex items-center justify-between">
                <div id="sidebar-masjid-name" class="text-xl font-extrabold leading-snug tracking-tight">IMPACT Masjid</div>
                <button type="button" onclick="toggleAdminSidebar(false)" class="lg:hidden text-white/90 hover:text-white text-lg font-bold px-1">✕</button>
            </div>

            <nav class="space-y-1.5 text-[15px] font-semibold">
                <button onclick="switchAdminTab('dashboard')" data-tab="dashboard" class="admin-tab w-full text-left px-3.5 py-2.5 rounded-xl bg-[#e6a600] transition">Dashboard</button>
                <button onclick="switchAdminTab('keuangan')" data-tab="keuangan" class="admin-tab w-full text-left px-3.5 py-2.5 rounded-xl hover:bg-black/10 transition">Keuangan</button>
                <button onclick="switchAdminTab('infaq')" data-tab="infaq" class="admin-tab w-full text-left px-3.5 py-2.5 rounded-xl hover:bg-black/10 transition">Infaq</button>
                <button onclick="switchAdminTab('kegiatan')" data-tab="kegiatan" class="admin-tab w-full text-left px-3.5 py-2.5 rounded-xl hover:bg-black/10 transition">Kegiatan</button>
                <button onclick="switchAdminTab('inventaris')" data-tab="inventaris" class="admin-tab w-full text-left px-3.5 py-2.5 rounded-xl hover:bg-black/10 transition">Inventaris</button>
                <button onclick="switchAdminTab('peminjaman')" data-tab="peminjaman" class="admin-tab w-full text-left px-3.5 py-2.5 rounded-xl hover:bg-black/10 transition">Peminjaman</button>
                <button onclick="switchAdminTab('jadwal')" data-tab="jadwal" class="admin-tab w-full text-left px-3.5 py-2.5 rounded-xl hover:bg-black/10 transition">Jadwal Petugas</button>
                <button onclick="switchAdminTab('pengumuman')" data-tab="pengumuman" class="admin-tab w-full text-left px-3.5 py-2.5 rounded-xl hover:bg-black/10 transition">Pengumuman</button>
                <button onclick="switchAdminTab('pengguna')" data-tab="pengguna" class="admin-tab w-full text-left px-3.5 py-2.5 rounded-xl hover:bg-black/10 transition">Pengguna</button>
            </nav>
        </div>

        <div class="pt-4 border-t border-white/25 space-y-2">
            <a href="/portal" class="btn-press block text-center py-2 rounded-xl bg-white/20 hover:bg-white/30 text-xs font-bold transition">Portal Jamaah</a>
            <button onclick="logoutAdmin()" class="btn-press w-full py-2 rounded-xl bg-[#ec3d56] text-white text-xs font-bold hover:opacity-90 transition">Keluar</button>
        </div>
    </aside>

    <!-- Main Content -->
    <main class="flex-1 p-6 lg:p-8 overflow-y-auto space-y-6">
        <!-- ==================== TAB: DASHBOARD (PERSIS FIGMA) ==================== -->
        <section id="tab-dashboard" class="admin-section active-section space-y-6">
            <div class="flex flex-wrap items-center justify-between gap-4">
                <div>
                    <h1 class="text-2xl font-extrabold text-[#0f0f3d]">Dashboard Pengurus</h1>
                    <p class="text-sm text-[#6e7382]">Ringkasan aktivitas dan kondisi keuangan masjid</p>
                </div>
                <button onclick="openTransaksiModal()" class="px-5 py-2.5 rounded-xl bg-[#fec227] hover:bg-[#e6a600] text-white font-bold text-sm shadow-xs transition">
                    + Catat Transaksi
                </button>
            </div>

            <!-- Jadwal Sholat Pill Bar -->
            <div class="bg-[#ececec]/75 rounded-3xl px-6 py-4 flex flex-col xl:flex-row items-center justify-between gap-4">
                <div class="text-center xl:text-left shrink-0">
                    <h2 class="text-2xl font-extrabold text-black leading-tight">Jadwal Sholat</h2>
                    <p id="dash-lokasi" class="text-sm font-bold text-[#6e7382]">Surakarta dan Sekitarnya</p>
                    <p id="dash-tanggal" class="text-[11px] font-semibold text-[#6e7382] uppercase mt-0.5">-</p>
                </div>
                <div id="dash-jadwal-pills" class="grid grid-cols-2 sm:grid-cols-5 gap-3 w-full xl:w-auto flex-1 max-w-4xl"></div>
            </div>

            <!-- Grid Tengah: Grafik + 2 Card Ungu (Kiri) & Kegiatan Terdekat (Kanan) -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-stretch">
                <div class="lg:col-span-8 flex flex-col gap-5">
                    <!-- Grafik Tren Pemasukan & Pengeluaran -->
                    <div class="bg-white rounded-[28px] border-2 border-[#ebebeb] p-6 space-y-3">
                        <div class="flex flex-wrap items-start justify-between gap-2">
                            <div>
                                <h3 class="text-lg font-bold text-[#0f0f3d]">Tren Pemasukan & Pengeluaran</h3>
                                <p class="text-xs text-[#6b7080]">Pemasukan dan pengeluaran bulanan</p>
                            </div>
                            <span id="dash-chart-range" class="text-xs font-medium text-[#6e7382]">6 Bulan Terakhir</span>
                        </div>
                        <div class="flex items-center justify-between pt-1">
                            <span class="text-xs font-bold text-[#0f0f3d]">Ringkasan per bulan</span>
                            <div class="flex items-center gap-4 text-xs font-semibold text-[#4a4a7a]">
                                <span class="flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-[#16a34a] inline-block"></span> Pemasukan</span>
                                <span class="flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-[#ef4444] inline-block"></span> Pengeluaran</span>
                            </div>
                        </div>
                        <div class="h-56 w-full">
                            <canvas id="chart-dashboard"></canvas>
                        </div>
                    </div>

                    <!-- 2 Card Ungu Sejajar -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <div class="card-lift bg-[#4e4b9f] rounded-[28px] p-6 flex flex-col justify-center items-center text-center shadow-sm min-h-[130px]">
                            <span class="text-xs font-bold tracking-wider uppercase text-white/70">TOTAL PEMASUKAN</span>
                            <span id="dash-pemasukan" class="text-2xl sm:text-3xl font-extrabold text-[#22c55e] mt-2">Rp 0</span>
                        </div>
                        <div class="card-lift bg-[#4e4b9f] rounded-[28px] p-6 flex flex-col justify-center items-center text-center shadow-sm min-h-[130px]">
                            <span class="text-xs font-bold tracking-wider uppercase text-white/70">TOTAL PENGELUARAN</span>
                            <span id="dash-pengeluaran" class="text-2xl sm:text-3xl font-extrabold text-[#ef4444] mt-2">Rp 0</span>
                        </div>
                    </div>
                </div>

                <!-- Kegiatan Terdekat -->
                <div class="lg:col-span-4 bg-white rounded-[28px] border-2 border-[#ebebeb] p-6 flex flex-col">
                    <div class="flex items-center justify-between mb-3">
                        <h3 class="text-lg font-bold text-[#0f0f3d]">Kegiatan Terdekat</h3>
                        <button onclick="switchAdminTab('kegiatan')" class="text-xs font-bold text-[#4e4b9f] hover:underline">Kelola</button>
                    </div>
                    <div id="dash-kegiatan" class="divide-y divide-gray-100 flex-1 space-y-1 text-sm"></div>
                </div>
            </div>

            <!-- Grid Bawah: Riwayat Infaq Terbaru & Permintaan Peminjaman -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
                <div class="lg:col-span-7 bg-white rounded-[28px] border-2 border-[#ebebeb] p-6 space-y-4">
                    <div>
                        <h3 class="text-lg font-bold text-[#0f0f3d]">Riwayat Infaq Terbaru</h3>
                        <p class="text-xs text-[#6e7382]">Pembayaran jamaah terbaru</p>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-xs sm:text-sm">
                            <thead>
                                <tr class="text-[11px] font-bold text-[#6e7382] uppercase border-b border-gray-100">
                                    <th class="pb-2.5">Jamaah</th>
                                    <th class="pb-2.5">Tanggal</th>
                                    <th class="pb-2.5">Nominal</th>
                                    <th class="pb-2.5 text-right">Status</th>
                                </tr>
                            </thead>
                            <tbody id="dash-infaq" class="divide-y divide-gray-100"></tbody>
                        </table>
                    </div>
                </div>

                <div class="lg:col-span-5 bg-white rounded-[28px] border-2 border-[#ebebeb] p-6 space-y-4">
                    <div>
                        <h3 class="text-lg font-bold text-[#0f0f3d]">Permintaan Peminjaman</h3>
                        <p class="text-xs text-[#6e7382]">Perlu ditinjau pengurus</p>
                    </div>
                    <div id="dash-pinjam" class="divide-y divide-gray-100"></div>
                </div>
            </div>
        </section>

        <!-- ==================== TAB: KEUANGAN (PERSIS FIGMA) ==================== -->
        <section id="tab-keuangan" class="admin-section space-y-6">
            <div class="flex flex-wrap items-center justify-between gap-4">
                <h1 class="text-2xl font-extrabold text-[#0f0f3d]">Keuangan</h1>
                <div class="flex flex-wrap items-center gap-3">
                    <button onclick="openKategoriModal()" class="px-5 py-2.5 rounded-xl bg-[#fec227] hover:bg-[#e6a600] text-white font-bold text-sm shadow-xs transition">
                        Kelola Kategori
                    </button>
                    <button onclick="openTransaksiModal()" class="px-5 py-2.5 rounded-xl bg-[#fec227] hover:bg-[#e6a600] text-white font-bold text-sm shadow-xs transition">
                        + Catat Transaksi
                    </button>
                </div>
            </div>

            <!-- Top Grid: Grafik Kiri + 3 Card Ungu Vertikal Kanan -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-stretch">
                <div class="lg:col-span-9 bg-white rounded-3xl border border-[#ebebeb] p-6 flex flex-col justify-between space-y-3">
                    <div class="flex flex-wrap items-start justify-between gap-3">
                        <div>
                            <h2 class="text-lg font-bold text-[#0f0f3d]">Grafik Pemasukan dan Pengeluaran</h2>
                            <p class="text-xs text-[#6e7382]">Perbandingan arus kas berdasarkan periode</p>
                        </div>
                        <select id="keu-chart-bulan" onchange="loadKeuangan()" class="px-3 py-1.5 rounded-xl border border-gray-200 text-xs font-semibold text-[#0f0f3d]">
                            <option value="6">6 Bulan Terakhir</option>
                            <option value="3">3 Bulan Terakhir</option>
                            <option value="12">12 Bulan Terakhir</option>
                        </select>
                    </div>
                    <div class="flex items-center gap-5 text-xs font-semibold text-[#4a4a7a]">
                        <span class="flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-[#16a34a] inline-block"></span> Pemasukan</span>
                        <span class="flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-[#ef4444] inline-block"></span> Pengeluaran</span>
                    </div>
                    <div class="h-60 w-full">
                        <canvas id="chart-keuangan"></canvas>
                    </div>
                </div>

                <!-- 3 Card Ungu Vertikal -->
                <div class="lg:col-span-3 flex flex-col gap-4 justify-between">
                    <div class="bg-[#4e4b9f] rounded-2xl p-5 flex-1 flex flex-col justify-center">
                        <div class="text-xs font-semibold text-white/90">Total Pemasukan</div>
                        <div id="keu-total-masuk" class="text-xl font-extrabold text-[#22c55e] mt-1">Rp 0</div>
                    </div>
                    <div class="bg-[#4e4b9f] rounded-2xl p-5 flex-1 flex flex-col justify-center">
                        <div class="text-xs font-semibold text-white/90">Total Pengeluaran</div>
                        <div id="keu-total-keluar" class="text-xl font-extrabold text-[#ef4444] mt-1">Rp 0</div>
                    </div>
                    <div class="bg-[#4e4b9f] rounded-2xl p-5 flex-1 flex flex-col justify-center">
                        <div class="text-xs font-semibold text-white/90">Saldo Total</div>
                        <div id="keu-saldo-total" class="text-xl font-extrabold text-white mt-1">Rp 0</div>
                    </div>
                </div>
            </div>

            <!-- Filter Bar + Tabel Transaksi -->
            <div class="bg-white rounded-3xl border border-[#ebebeb] p-6 space-y-4">
                <div class="flex flex-wrap items-center gap-3">
                    <input type="text" id="keu-search" placeholder="Cari..." onkeyup="debounceKeuangan()"
                        class="w-full sm:w-56 px-3.5 py-2 rounded-xl border border-gray-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#fec227]">
                    <select id="keu-filter-jenis" onchange="loadKeuangan()" class="px-3.5 py-2 rounded-xl border border-gray-200 text-sm font-medium">
                        <option value="">Semua Jenis</option>
                        <option value="pemasukan">Pemasukan</option>
                        <option value="pengeluaran">Pengeluaran</option>
                    </select>
                    <select id="keu-filter-kategori" onchange="loadKeuangan()" class="px-3.5 py-2 rounded-xl border border-gray-200 text-sm font-medium">
                        <option value="">Semua Kategori</option>
                    </select>
                    <input type="date" id="keu-filter-dari" onchange="loadKeuangan()" title="Dari Tanggal" class="px-3 py-2 rounded-xl border border-gray-200 text-sm">
                    <input type="date" id="keu-filter-sampai" onchange="loadKeuangan()" title="Sampai Tanggal" class="px-3 py-2 rounded-xl border border-gray-200 text-sm">
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead>
                            <tr class="text-xs font-bold text-[#6e7382] border-b border-gray-200">
                                <th class="py-3 pr-3">Tanggal</th>
                                <th class="py-3 px-3">Kategori</th>
                                <th class="py-3 px-3">Jenis</th>
                                <th class="py-3 px-3">Jumlah</th>
                                <th class="py-3 px-3">Kegiatan</th>
                                <th class="py-3 px-3">Bukti</th>
                                <th class="py-3 pl-3 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="keuangan-table" class="divide-y divide-gray-100"></tbody>
                    </table>
                </div>

                <div class="pt-3 flex flex-wrap items-center justify-between gap-3 border-t border-gray-100">
                    <span id="keu-count-label" class="text-xs text-[#6e7382] font-medium">Menampilkan 0 transaksi</span>
                    <button onclick="openLaporanModal()" class="px-5 py-2.5 rounded-xl bg-[#fec227] hover:bg-[#e6a600] text-white font-bold text-sm shadow-xs transition">
                        Terbitkan Laporan Keuangan
                    </button>
                </div>
            </div>
        </section>

        <!-- ==================== TAB: INFAQ ADMIN (PERSIS FIGMA) ==================== -->
        <section id="tab-infaq" class="admin-section space-y-5">
            <div class="flex flex-wrap items-center justify-between gap-4">
                <div>
                    <h1 class="text-2xl font-extrabold text-[#0f0f3d]">Infaq</h1>
                    <p class="text-sm text-[#6e7382]">Pantau infaq jamaah dan status pembayarannya</p>
                </div>
                <button onclick="exportInfaqCsv()" class="px-5 py-2.5 rounded-full bg-[#fec227] hover:bg-[#e6a600] text-white font-bold text-sm shadow-xs transition">
                    Unduh Rekap
                </button>
            </div>

            <!-- 3 Summary Cards Abu-abu -->
            <div id="admin-infaq-summary" class="grid grid-cols-1 md:grid-cols-3 gap-4"></div>

            <!-- Row Grafik: Bar Chart 7 Hari + Doughnut Status Infaq -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-stretch">
                <div class="lg:col-span-8 bg-white rounded-3xl border border-[#ebebeb] p-6 space-y-4">
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <h2 class="text-base font-bold text-[#0f0f3d]">Infaq 7 Hari Terakhir</h2>
                            <p class="text-xs text-[#6e7382]">Total infaq berhasil per hari</p>
                        </div>
                        <select id="infaq-chart-hari" onchange="loadAdminInfaq()" class="px-3 py-1.5 rounded-xl border border-gray-200 text-xs font-semibold text-[#0f0f3d]">
                            <option value="7">7 hari</option>
                            <option value="14">14 hari</option>
                            <option value="30">30 hari</option>
                        </select>
                    </div>
                    <div class="h-52 w-full">
                        <canvas id="chart-infaq-bar"></canvas>
                    </div>
                </div>

                <div class="lg:col-span-4 bg-white rounded-3xl border border-[#ebebeb] p-6 flex flex-col justify-between space-y-3">
                    <div>
                        <h2 class="text-base font-bold text-[#0f0f3d]">Status Infaq</h2>
                        <p class="text-xs text-[#6e7382]">Persentase per status</p>
                    </div>
                    <div class="flex items-center gap-4 my-auto">
                        <div class="relative w-36 h-36 shrink-0">
                            <canvas id="chart-infaq-donut"></canvas>
                            <div class="absolute inset-0 flex flex-col items-center justify-center pointer-events-none">
                                <span id="infaq-donut-total" class="text-lg font-extrabold text-[#0f0f3d]">0</span>
                                <span class="text-[11px] text-[#6e7382]">transaksi</span>
                            </div>
                        </div>
                        <div id="infaq-donut-legend" class="flex-1 space-y-2 text-xs"></div>
                    </div>
                </div>
            </div>

            <!-- Filter Bar -->
            <div class="space-y-3">
                <div class="flex flex-wrap items-center gap-2.5">
                    <input type="text" id="infaq-search" placeholder="Cari kode atau jamaah..." onkeyup="debounceAdminInfaq()"
                        class="w-full sm:w-52 px-3.5 py-2 rounded-xl bg-white border border-gray-200 text-xs focus:outline-none focus:ring-2 focus:ring-[#fec227]">
                    <div id="infaq-status-pills" class="flex flex-wrap items-center gap-1.5"></div>
                    <select id="infaq-filter-metode" onchange="loadAdminInfaq()" class="px-3 py-2 rounded-xl bg-white border border-gray-200 text-xs font-medium">
                        <option value="">Metode pembayaran</option>
                        <option value="qris">QRIS</option>
                        <option value="va_bca">VA BCA</option>
                        <option value="va_bri">VA BRI</option>
                        <option value="ewallet">E-Wallet</option>
                    </select>
                    <select id="infaq-filter-periode" onchange="loadAdminInfaq()" class="px-3 py-2 rounded-xl bg-white border border-gray-200 text-xs font-medium">
                        <option value="">Periode</option>
                        <option value="hari_ini">Hari Ini</option>
                        <option value="7_hari">7 Hari Terakhir</option>
                        <option value="30_hari">30 Hari Terakhir</option>
                    </select>
                </div>

                <!-- Tabel Infaq -->
                <div class="bg-white rounded-3xl border border-[#ebebeb] p-5 overflow-x-auto">
                    <table class="w-full text-left text-xs sm:text-sm">
                        <thead>
                            <tr class="text-xs font-bold text-[#6e7382] border-b border-gray-100">
                                <th class="pb-3 pr-3">Jamaah</th>
                                <th class="pb-3 px-3">Jumlah</th>
                                <th class="pb-3 px-3">Metode</th>
                                <th class="pb-3 px-3">Status</th>
                                <th class="pb-3 px-3">Tanggal</th>
                                <th class="pb-3 pl-3 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="admin-infaq-list" class="divide-y divide-gray-100"></tbody>
                    </table>
                </div>
            </div>
        </section>

        <!-- ==================== TAB: KEGIATAN (PERSIS FIGMA) ==================== -->
        <section id="tab-kegiatan" class="admin-section space-y-5 relative pb-16">
            <h1 class="text-2xl font-extrabold text-[#0f0f3d]">Kegiatan</h1>

            <!-- Search & Status Bar -->
            <div class="flex flex-wrap items-center gap-3">
                <input type="text" id="keg-search" placeholder="Cari..." onkeyup="debounceAdminKegiatan()"
                    class="flex-1 min-w-[220px] px-4 py-2.5 rounded-xl bg-white border border-gray-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#fec227]">
                <select id="keg-filter-status" onchange="loadAdminKegiatan()" class="px-4 py-2.5 rounded-xl bg-white border border-gray-200 text-sm font-medium text-[#0f0f3d]">
                    <option value="">Semua status</option>
                    <option value="publikasi">Publikasi</option>
                    <option value="draft">Draft</option>
                    <option value="selesai">Selesai</option>
                </select>
            </div>

            <!-- Grid 3 Kolom Card Kegiatan -->
            <div id="admin-kegiatan-list" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6"></div>

            <!-- Floating + Button Pojok Kanan Bawah -->
            <button onclick="openKegiatanModal()" title="Tambah Kegiatan"
                class="fixed bottom-8 right-8 w-14 h-14 rounded-full bg-[#fec227] hover:bg-[#e6a600] text-white text-3xl font-bold shadow-lg flex items-center justify-center transition z-30">
                +
            </button>
        </section>

        <!-- ==================== TAB: INVENTARIS (PERSIS FIGMA) ==================== -->
        <section id="tab-inventaris" class="admin-section space-y-5">
            <div class="flex flex-wrap items-center justify-between gap-4">
                <div>
                    <h1 class="text-2xl font-extrabold text-[#0f0f3d]">Inventaris</h1>
                    <p class="text-sm text-[#6e7382]">Kelola perlengkapan dan aset masjid</p>
                </div>
                <button onclick="openInventarisModal()" class="px-5 py-2.5 rounded-xl bg-[#fec227] hover:bg-[#e6a600] text-white font-bold text-sm shadow-xs transition">
                    + Tambah Barang
                </button>
            </div>

            <!-- Filter Bar -->
            <div class="flex flex-wrap items-center gap-3">
                <input type="text" id="inv-search" placeholder="Cari barang..." onkeyup="debounceAdminInventaris()"
                    class="w-full sm:w-64 px-4 py-2 rounded-xl bg-white border border-gray-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#fec227]">
                <select id="inv-filter-kondisi" onchange="loadAdminInventaris()" class="px-4 py-2 rounded-xl bg-white border border-gray-200 text-sm font-medium">
                    <option value="">Semua kondisi</option>
                    <option value="baik">Baik</option>
                    <option value="perbaikan">Perlu perbaikan</option>
                </select>
                <select id="inv-filter-pinjam" onchange="loadAdminInventaris()" class="px-4 py-2 rounded-xl bg-white border border-gray-200 text-sm font-medium">
                    <option value="">Dapat dipinjam</option>
                    <option value="1">Ya, dapat dipinjam</option>
                    <option value="0">Tidak dapat dipinjam</option>
                </select>
            </div>

            <!-- 3 Summary Cards Abu-abu -->
            <div id="admin-inventaris-summary" class="grid grid-cols-1 md:grid-cols-3 gap-4"></div>

            <!-- Grid Bawah: List Barang (Kiri) + Total Seluruh Aset & Permintaan Pinjam (Kanan) -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-start">
                <div id="admin-inventaris-list" class="lg:col-span-8 space-y-3"></div>

                <div class="lg:col-span-4 space-y-5">
                    <!-- Card Ungu Total Seluruh Aset -->
                    <div id="admin-inventaris-aset-card" class="bg-[#4e4b9f] rounded-3xl p-6 text-white space-y-4"></div>

                    <!-- Card Permintaan Pinjam -->
                    <div class="bg-white rounded-3xl border border-[#ebebeb] p-5 space-y-4">
                        <div class="flex items-center justify-between gap-2">
                            <h3 class="font-bold text-[#0f0f3d] text-sm">Permintaan Pinjam</h3>
                            <span id="inv-pinjam-badge" class="px-2.5 py-0.5 rounded-full bg-[#2563eb] text-white text-[11px] font-bold">0 Menunggu</span>
                        </div>
                        <div id="inv-pinjam-mini" class="space-y-3 text-xs"></div>
                        <button onclick="switchAdminTab('peminjaman')" class="text-xs font-bold text-[#2563eb] hover:underline">Lihat semua permintaan →</button>
                    </div>
                </div>
            </div>
        </section>

        <!-- ==================== TAB: PEMINJAMAN (PERSIS FIGMA) ==================== -->
        <section id="tab-peminjaman" class="admin-section space-y-5">
            <h1 class="text-2xl font-extrabold text-[#0f0f3d]">Peminjaman</h1>

            <!-- Status Tabs Bar -->
            <div id="peminjaman-status-tabs" class="flex flex-wrap items-center gap-3"></div>

            <!-- Tabel Peminjaman -->
            <div class="bg-white rounded-3xl border border-[#ebebeb] p-6 overflow-x-auto">
                <table class="w-full text-left text-xs sm:text-sm">
                    <thead>
                        <tr class="text-xs font-bold text-[#6e7382] border-b border-gray-100">
                            <th class="pb-3 pr-3">Pemohon</th>
                            <th class="pb-3 px-3">Barang</th>
                            <th class="pb-3 px-3">Tgl Pinjam</th>
                            <th class="pb-3 px-3">Rencana Kembali</th>
                            <th class="pb-3 px-3">Status</th>
                            <th class="pb-3 pl-3">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="admin-peminjaman-list" class="divide-y divide-gray-100"></tbody>
                </table>
            </div>
        </section>

        <!-- ==================== TAB: JADWAL PETUGAS (PERSIS FIGMA) ==================== -->
        <section id="tab-jadwal" class="admin-section space-y-5">
            <div class="flex flex-wrap items-center justify-between gap-4">
                <h1 class="text-2xl font-extrabold text-[#0f0f3d]">Jadwal Petugas</h1>
                <div class="flex flex-wrap items-center gap-3">
                    <button onclick="openPetugasModal()" class="px-5 py-2.5 rounded-xl bg-[#e5e7eb] hover:bg-gray-300 text-[#0f0f3d] font-bold text-sm transition">
                        Kelola Petugas
                    </button>
                    <button onclick="openJadwalModal()" class="px-5 py-2.5 rounded-xl bg-[#fec227] hover:bg-[#e6a600] text-white font-bold text-sm shadow-xs transition">
                        + Tambah Jadwal
                    </button>
                </div>
            </div>

            <!-- Filter Pekan -->
            <div class="flex flex-wrap items-center gap-3">
                <input type="date" id="jadwal-pekan-date" onchange="loadAdminJadwal()"
                    class="px-4 py-2 rounded-xl bg-white border border-gray-200 text-sm font-medium">
                <span id="jadwal-pekan-label" class="text-xs font-semibold text-[#6e7382]">Pekan ...</span>
            </div>

            <!-- Tabel Matriks Jadwal (Tanggal | Subuh | Zuhur | Asar | Magrib | Isya) -->
            <div class="bg-white rounded-3xl border border-[#ebebeb] p-6 overflow-x-auto">
                <table class="w-full text-left text-xs sm:text-sm min-w-[760px]">
                    <thead>
                        <tr class="text-xs font-bold text-[#0f0f3d] border-b border-gray-100">
                            <th class="pb-3 pr-3">Tanggal</th>
                            <th class="pb-3 px-3">Subuh</th>
                            <th class="pb-3 px-3">Zuhur</th>
                            <th class="pb-3 px-3">Asar</th>
                            <th class="pb-3 px-3">Magrib</th>
                            <th class="pb-3 pl-3">Isya</th>
                        </tr>
                    </thead>
                    <tbody id="admin-jadwal-matrix" class="divide-y divide-gray-100"></tbody>
                </table>
            </div>

            <!-- Card Daftar Petugas -->
            <div class="bg-white rounded-3xl border border-[#ebebeb] p-6 space-y-3">
                <h2 class="text-sm font-bold text-[#0f0f3d]">Daftar Petugas</h2>
                <div id="admin-petugas-inline" class="flex flex-wrap gap-x-6 gap-y-2 text-xs text-[#4a4a7a]"></div>
            </div>
        </section>

        <!-- ==================== TAB: PENGUMUMAN (PERSIS FIGMA) ==================== -->
        <section id="tab-pengumuman" class="admin-section space-y-5">
            <div class="flex flex-wrap items-center justify-between gap-4">
                <h1 class="text-2xl font-extrabold text-[#0f0f3d]">Pengumuman</h1>
                <button onclick="resetFormPengumuman(true)" class="px-5 py-2.5 rounded-xl bg-[#fec227] hover:bg-[#e6a600] text-white font-bold text-sm shadow-xs transition">
                    + Buat Pengumuman
                </button>
            </div>

            <!-- Filter Bar -->
            <div class="flex flex-wrap items-center gap-3">
                <input type="text" id="peng-search" placeholder="Cari..." onkeyup="debounceAdminPengumuman()"
                    class="w-full sm:w-64 px-4 py-2 rounded-xl bg-white border border-gray-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#fec227]">
                <select id="peng-filter-status" onchange="loadAdminPengumuman()" class="px-4 py-2 rounded-xl bg-white border border-gray-200 text-sm font-medium">
                    <option value="">Semua status</option>
                    <option value="publikasi">Publikasi</option>
                    <option value="draft">Draft</option>
                </select>
            </div>

            <!-- Tabel Pengumuman -->
            <div class="bg-white rounded-3xl border border-[#ebebeb] p-6 overflow-x-auto">
                <table class="w-full text-left text-xs sm:text-sm">
                    <thead>
                        <tr class="text-xs font-bold text-[#0f0f3d] border-b border-gray-100">
                            <th class="pb-3 pr-3">Judul</th>
                            <th class="pb-3 px-3">Tanggal Publikasi</th>
                            <th class="pb-3 px-3">Status</th>
                            <th class="pb-3 pl-3">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="admin-pengumuman-list" class="divide-y divide-gray-100"></tbody>
                </table>
            </div>

            <!-- Card Bawah: Form Pengumuman -->
            <div id="pengumuman-form-card" class="bg-white rounded-3xl border border-[#ebebeb] p-6 space-y-4">
                <div class="flex items-center justify-between">
                    <h2 id="peng-form-title" class="text-sm font-bold text-[#0f0f3d]">Form Pengumuman</h2>
                    <button type="button" id="peng-cancel-edit" onclick="resetFormPengumuman(false)" class="hidden text-xs font-bold text-[#6e7382] hover:underline">Batal Ubah</button>
                </div>
                <form id="form-pengumuman" class="space-y-4 text-sm">
                    <input type="hidden" id="peng-id">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-[#4a4a7a] mb-1">Judul</label>
                            <input type="text" id="peng-judul" placeholder="Judul pengumuman" required class="w-full px-3.5 py-2.5 rounded-xl border border-[#c9ccef]">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-[#4a4a7a] mb-1">Gambar (opsional)</label>
                            <input type="file" id="peng-gambar" accept="image/*" class="w-full px-3 py-2 rounded-xl border border-[#c9ccef] text-xs">
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-[#4a4a7a] mb-1">Isi Pengumuman</label>
                        <textarea id="peng-isi" rows="3" placeholder="Tulis isi pengumuman di sini..." required class="w-full px-3.5 py-2.5 rounded-xl border border-[#c9ccef]"></textarea>
                    </div>
                    <div class="flex flex-wrap gap-3">
                        <button type="button" onclick="submitPengumuman('draft')" class="px-5 py-2.5 rounded-xl bg-[#e5e7eb] hover:bg-gray-300 text-[#0f0f3d] font-bold text-xs transition">
                            Simpan Draft
                        </button>
                        <button type="button" onclick="submitPengumuman('publikasi')" class="px-5 py-2.5 rounded-xl bg-[#fec227] hover:bg-[#e6a600] text-white font-bold text-xs transition">
                            Publikasikan
                        </button>
                    </div>
                </form>
            </div>
        </section>

        <!-- ==================== TAB: PENGGUNA (PERSIS FIGMA) ==================== -->
        <section id="tab-pengguna" class="admin-section space-y-5">
            <div class="flex flex-wrap items-center justify-between gap-4">
                <div>
                    <h1 class="text-2xl font-extrabold text-[#0f0f3d]">Pengguna</h1>
                    <p class="text-sm text-[#6e7382]">Kelola akun admin dan jamaah masjid.</p>
                </div>
                <button onclick="openPenggunaModal()" class="px-5 py-2.5 rounded-xl bg-[#fec227] hover:bg-[#e6a600] text-white font-bold text-sm shadow-xs transition">
                    + Tambah Pengguna
                </button>
            </div>

            <!-- 4 Summary Cards -->
            <div id="pengguna-stats" class="grid grid-cols-2 lg:grid-cols-4 gap-4"></div>

            <!-- Search & Role Pills -->
            <div class="flex flex-wrap items-center gap-3">
                <input type="text" id="usr-search" placeholder="Cari nama atau email..." onkeyup="debounceAdminPengguna()"
                    class="w-full sm:w-64 px-4 py-2 rounded-xl bg-white border border-gray-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#fec227]">
                <div id="usr-role-pills" class="flex flex-wrap items-center gap-2"></div>
            </div>

            <!-- Grid 3 Kolom Card Pengguna -->
            <div id="admin-pengguna-list" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5"></div>

            <!-- Pagination Footer -->
            <div class="flex flex-wrap items-center justify-between gap-3 pt-2 text-xs">
                <span id="usr-pagination-label" class="text-[#6e7382] font-medium">Menampilkan 0 pengguna</span>
                <div class="flex items-center gap-2">
                    <button type="button" id="usr-btn-prev" onclick="changePenggunaPage(-1)" class="px-4 py-2 rounded-xl bg-white border border-gray-200 font-semibold text-[#0f0f3d] disabled:opacity-40">Sebelumnya</button>
                    <button type="button" id="usr-btn-next" onclick="changePenggunaPage(1)" class="px-4 py-2 rounded-xl bg-white border border-gray-200 font-semibold text-[#0f0f3d] disabled:opacity-40">Berikutnya</button>
                </div>
            </div>
        </section>
    </main>
</div>

<!-- ==================== MODAL: CATAT / UBAH TRANSAKSI ==================== -->
<div id="modal-transaksi" class="hidden fixed inset-0 bg-black/45 backdrop-blur-xs z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl max-w-lg w-full p-6 space-y-4 shadow-xl">
        <div class="flex items-center justify-between">
            <h3 id="modal-trx-title" class="text-lg font-extrabold text-[#0f0f3d]">Catat Transaksi</h3>
            <button onclick="closeModal('modal-transaksi')" class="text-gray-400 hover:text-gray-600 text-xl font-bold">&times;</button>
        </div>
        <form id="form-transaksi" class="space-y-3 text-sm">
            <input type="hidden" id="trx-id">
            <div>
                <label class="block font-semibold mb-1">Kategori</label>
                <select id="trx-kategori" required class="w-full px-3 py-2.5 rounded-xl border border-[#c9ccef]"></select>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block font-semibold mb-1">Nominal (Rp)</label>
                    <input type="number" id="trx-jumlah" min="1" required class="w-full px-3 py-2.5 rounded-xl border border-[#c9ccef]">
                </div>
                <div>
                    <label class="block font-semibold mb-1">Tanggal</label>
                    <input type="date" id="trx-tanggal" required class="w-full px-3 py-2.5 rounded-xl border border-[#c9ccef]">
                </div>
            </div>
            <div>
                <label class="block font-semibold mb-1">Kegiatan Terkait (Opsional)</label>
                <select id="trx-kegiatan" class="w-full px-3 py-2.5 rounded-xl border border-[#c9ccef]">
                    <option value="">— Tidak ada —</option>
                </select>
            </div>
            <div>
                <label class="block font-semibold mb-1">Keterangan</label>
                <input type="text" id="trx-keterangan" placeholder="Catatan transaksi..." class="w-full px-3 py-2.5 rounded-xl border border-[#c9ccef]">
            </div>
            <div>
                <label class="block font-semibold mb-1">Bukti Transaksi (Opsional: JPG/PNG/PDF)</label>
                <input type="file" id="trx-bukti" accept=".jpg,.jpeg,.png,.pdf" class="w-full text-xs">
            </div>
            <div class="flex justify-end gap-2 pt-2">
                <button type="button" onclick="closeModal('modal-transaksi')" class="px-4 py-2 rounded-xl bg-gray-100 font-semibold">Batal</button>
                <button type="submit" class="px-5 py-2 rounded-xl bg-[#fec227] hover:bg-[#e6a600] text-white font-bold">Simpan Transaksi</button>
            </div>
        </form>
    </div>
</div>

<!-- ==================== MODAL: KELOLA KATEGORI ==================== -->
<div id="modal-kategori" class="hidden fixed inset-0 bg-black/45 backdrop-blur-xs z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl max-w-lg w-full p-6 space-y-4 shadow-xl">
        <div class="flex items-center justify-between">
            <h3 class="text-lg font-extrabold text-[#0f0f3d]">Kelola Kategori Keuangan</h3>
            <button onclick="closeModal('modal-kategori')" class="text-gray-400 hover:text-gray-600 text-xl font-bold">&times;</button>
        </div>
        <form id="form-kategori" class="grid grid-cols-1 sm:grid-cols-3 gap-2 text-sm">
            <input type="text" id="kat-nama" placeholder="Nama kategori" required class="sm:col-span-2 px-3 py-2 rounded-xl border border-[#c9ccef]">
            <select id="kat-jenis" class="px-3 py-2 rounded-xl border border-[#c9ccef]">
                <option value="pemasukan">Pemasukan</option>
                <option value="pengeluaran">Pengeluaran</option>
            </select>
            <button type="submit" class="sm:col-span-3 py-2 rounded-xl bg-[#fec227] text-white font-bold">+ Tambah Kategori</button>
        </form>
        <div id="list-kategori-modal" class="max-h-60 overflow-y-auto divide-y divide-gray-100 text-sm"></div>
    </div>
</div>

<!-- ==================== MODAL: TERBITKAN LAPORAN KEUANGAN ==================== -->
<div id="modal-laporan" class="hidden fixed inset-0 bg-black/45 backdrop-blur-xs z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl max-w-lg w-full p-6 space-y-4 shadow-xl">
        <div class="flex items-center justify-between">
            <h3 class="text-lg font-extrabold text-[#0f0f3d]">Terbitkan Laporan Keuangan</h3>
            <button onclick="closeModal('modal-laporan')" class="text-gray-400 hover:text-gray-600 text-xl font-bold">&times;</button>
        </div>
        <form id="form-laporan" class="space-y-3 text-sm">
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block font-semibold mb-1">Periode Mulai</label>
                    <input type="date" id="lap-mulai" required class="w-full px-3 py-2 rounded-xl border border-[#c9ccef]">
                </div>
                <div>
                    <label class="block font-semibold mb-1">Periode Selesai</label>
                    <input type="date" id="lap-selesai" required class="w-full px-3 py-2 rounded-xl border border-[#c9ccef]">
                </div>
            </div>
            <div>
                <label class="block font-semibold mb-1">Status Publikasi</label>
                <select id="lap-status" class="w-full px-3 py-2 rounded-xl border border-[#c9ccef]">
                    <option value="publikasi">Publikasi (Tampil ke Jamaah)</option>
                    <option value="draft">Simpan sebagai Draft</option>
                </select>
            </div>
            <div id="lap-preview-box" class="hidden p-3.5 rounded-2xl bg-[#f6f7fa] text-xs space-y-1"></div>
            <div class="flex justify-between gap-2 pt-2">
                <button type="button" onclick="previewLaporan()" class="px-4 py-2 rounded-xl bg-gray-100 font-bold text-[#0f0f3d]">Preview</button>
                <button type="submit" class="px-5 py-2 rounded-xl bg-[#4e4b9f] text-white font-bold">Simpan Snapshot</button>
            </div>
        </form>
    </div>
</div>

<!-- ==================== MODAL: DETAIL INFAQ ==================== -->
<div id="modal-infaq-detail" class="hidden fixed inset-0 bg-black/45 backdrop-blur-xs z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl max-w-md w-full p-6 space-y-4 shadow-xl">
        <div class="flex items-center justify-between">
            <h3 class="text-lg font-extrabold text-[#0f0f3d]">Detail Transaksi Infaq</h3>
            <button onclick="closeModal('modal-infaq-detail')" class="text-gray-400 hover:text-gray-600 text-xl font-bold">&times;</button>
        </div>
        <div id="infaq-detail-body" class="space-y-2.5 text-sm"></div>
        <div class="flex justify-end pt-2">
            <button onclick="closeModal('modal-infaq-detail')" class="px-4 py-2 rounded-xl bg-gray-100 font-bold text-xs">Tutup</button>
        </div>
    </div>
</div>

<!-- ==================== MODAL: TAMBAH / UBAH KEGIATAN ==================== -->
<div id="modal-kegiatan" class="hidden fixed inset-0 bg-black/45 backdrop-blur-xs z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl max-w-lg w-full p-6 space-y-4 shadow-xl max-h-[92vh] overflow-y-auto">
        <div class="flex items-center justify-between">
            <h3 id="modal-keg-title" class="text-lg font-extrabold text-[#0f0f3d]">Tambah Kegiatan</h3>
            <button onclick="closeModal('modal-kegiatan')" class="text-gray-400 hover:text-gray-600 text-xl font-bold">&times;</button>
        </div>
        <form id="form-kegiatan" class="space-y-3 text-sm">
            <input type="hidden" id="keg-id">
            <div>
                <label class="block font-semibold mb-1">Nama Kegiatan</label>
                <input type="text" id="keg-nama" required class="w-full px-3 py-2 rounded-xl border border-[#c9ccef]">
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label class="block font-semibold mb-1">Waktu Mulai</label>
                    <input type="datetime-local" id="keg-mulai" required class="w-full px-3 py-2 rounded-xl border border-[#c9ccef]">
                </div>
                <div>
                    <label class="block font-semibold mb-1">Waktu Selesai</label>
                    <input type="datetime-local" id="keg-selesai" required class="w-full px-3 py-2 rounded-xl border border-[#c9ccef]">
                </div>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label class="block font-semibold mb-1">Lokasi</label>
                    <input type="text" id="keg-lokasi" required class="w-full px-3 py-2 rounded-xl border border-[#c9ccef]">
                </div>
                <div>
                    <label class="block font-semibold mb-1">Status</label>
                    <select id="keg-status" class="w-full px-3 py-2 rounded-xl border border-[#c9ccef]">
                        <option value="publikasi">Publikasi</option>
                        <option value="draft">Draft</option>
                        <option value="selesai">Selesai</option>
                    </select>
                </div>
            </div>
            <div>
                <label class="block font-semibold mb-1">Tautan Pendaftaran Eksternal (Opsional)</label>
                <input type="url" id="keg-tautan" placeholder="https://..." class="w-full px-3 py-2 rounded-xl border border-[#c9ccef]">
            </div>
            <div>
                <label class="block font-semibold mb-1">Deskripsi</label>
                <textarea id="keg-deskripsi" rows="3" required class="w-full px-3 py-2 rounded-xl border border-[#c9ccef]"></textarea>
            </div>
            <div>
                <label class="block font-semibold mb-1">Gambar Kegiatan (Opsional)</label>
                <input type="file" id="keg-gambar" accept="image/*" class="w-full text-xs">
            </div>
            <div class="flex justify-end gap-2 pt-2">
                <button type="button" onclick="closeModal('modal-kegiatan')" class="px-4 py-2 rounded-xl bg-gray-100 font-semibold">Batal</button>
                <button type="submit" class="px-5 py-2 rounded-xl bg-[#fec227] hover:bg-[#e6a600] text-white font-bold">Simpan Kegiatan</button>
            </div>
        </form>
    </div>
</div>

<!-- ==================== MODAL: TAMBAH / UBAH INVENTARIS ==================== -->
<div id="modal-inventaris" class="hidden fixed inset-0 bg-black/45 backdrop-blur-xs z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl max-w-lg w-full p-6 space-y-4 shadow-xl">
        <div class="flex items-center justify-between">
            <h3 id="modal-inv-title" class="text-lg font-extrabold text-[#0f0f3d]">Tambah Barang Inventaris</h3>
            <button onclick="closeModal('modal-inventaris')" class="text-gray-400 hover:text-gray-600 text-xl font-bold">&times;</button>
        </div>
        <form id="form-inventaris" class="space-y-3 text-sm">
            <input type="hidden" id="inv-id">
            <div>
                <label class="block font-semibold mb-1">Nama Barang</label>
                <input type="text" id="inv-nama" required class="w-full px-3 py-2 rounded-xl border border-[#c9ccef]">
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block font-semibold mb-1">Jumlah Total</label>
                    <input type="number" id="inv-total" min="0" required class="w-full px-3 py-2 rounded-xl border border-[#c9ccef]">
                </div>
                <div>
                    <label class="block font-semibold mb-1">Jumlah Tersedia</label>
                    <input type="number" id="inv-tersedia" min="0" required class="w-full px-3 py-2 rounded-xl border border-[#c9ccef]">
                </div>
            </div>
            <div>
                <label class="block font-semibold mb-1">Kondisi</label>
                <input type="text" id="inv-kondisi" value="Baik" placeholder="Baik / Sangat Baik / Perlu perbaikan" required class="w-full px-3 py-2 rounded-xl border border-[#c9ccef]">
            </div>
            <div>
                <label class="block font-semibold mb-1">Deskripsi</label>
                <textarea id="inv-deskripsi" rows="2" class="w-full px-3 py-2 rounded-xl border border-[#c9ccef]"></textarea>
            </div>
            <label class="flex items-center gap-2 font-semibold">
                <input type="checkbox" id="inv-pinjam" checked> Dapat dipinjam oleh jamaah
            </label>
            <div class="flex justify-end gap-2 pt-2">
                <button type="button" onclick="closeModal('modal-inventaris')" class="px-4 py-2 rounded-xl bg-gray-100 font-semibold">Batal</button>
                <button type="submit" class="px-5 py-2 rounded-xl bg-[#fec227] hover:bg-[#e6a600] text-white font-bold">Simpan Barang</button>
            </div>
        </form>
    </div>
</div>

<!-- ==================== MODAL: PENGEMBALIAN PEMINJAMAN (AD 12) ==================== -->
<div id="modal-pengembalian" class="hidden fixed inset-0 bg-black/45 backdrop-blur-xs z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl max-w-lg w-full p-6 space-y-4 shadow-xl">
        <div class="flex items-center justify-between">
            <h3 class="text-lg font-extrabold text-[#0f0f3d]">Catat Pengembalian Barang</h3>
            <button onclick="closeModal('modal-pengembalian')" class="text-gray-400 hover:text-gray-600 text-xl font-bold">&times;</button>
        </div>
        <p class="text-xs text-[#6e7382]">Pengembalian diproses keseluruhan. Catat jumlah layak kembali & kondisi tiap barang.</p>
        <form id="form-pengembalian" class="space-y-3 text-sm">
            <input type="hidden" id="kembali-pinjam-id">
            <div id="kembali-items-container" class="space-y-3 max-h-72 overflow-y-auto"></div>
            <div class="flex justify-end gap-2 pt-2">
                <button type="button" onclick="closeModal('modal-pengembalian')" class="px-4 py-2 rounded-xl bg-gray-100 font-semibold">Batal</button>
                <button type="submit" class="px-5 py-2 rounded-xl bg-[#16a34a] text-white font-bold">Konfirmasi Dikembalikan</button>
            </div>
        </form>
    </div>
</div>

<!-- ==================== MODAL: KELOLA PETUGAS & LOKASI MASJID ==================== -->
<div id="modal-petugas" class="hidden fixed inset-0 bg-black/45 backdrop-blur-xs z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl max-w-2xl w-full p-6 space-y-5 shadow-xl max-h-[92vh] overflow-y-auto">
        <div class="flex items-center justify-between">
            <h3 class="text-lg font-extrabold text-[#0f0f3d]">Kelola Petugas & Lokasi Masjid</h3>
            <button onclick="closeModal('modal-petugas')" class="text-gray-400 hover:text-gray-600 text-xl font-bold">&times;</button>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5 text-sm">
            <!-- Tambah Petugas -->
            <div class="space-y-3">
                <h4 class="font-bold text-[#0f0f3d]">Master Data Petugas</h4>
                <form id="form-petugas" class="space-y-2">
                    <input type="text" id="pet-nama" placeholder="Nama Petugas" required class="w-full px-3 py-2 rounded-xl border border-[#c9ccef]">
                    <input type="text" id="pet-telp" placeholder="No. Telepon" class="w-full px-3 py-2 rounded-xl border border-[#c9ccef]">
                    <input type="text" id="pet-ket" placeholder="Keterangan (Imam/Muazin/Khatib)" class="w-full px-3 py-2 rounded-xl border border-[#c9ccef]">
                    <button type="submit" class="w-full py-2 rounded-xl bg-[#fec227] text-white font-bold">+ Tambah Petugas</button>
                </form>
                <div id="list-petugas-modal" class="max-h-44 overflow-y-auto divide-y divide-gray-100 text-xs"></div>
            </div>

            <!-- Pengaturan Lokasi Masjid (Aladhan API) -->
            <div class="space-y-3">
                <h4 class="font-bold text-[#0f0f3d]">Lokasi Masjid (Aladhan API)</h4>
                <form id="form-lokasi" class="space-y-2">
                    <input type="text" id="lok-nama" placeholder="Nama Masjid" required class="w-full px-3 py-2 rounded-xl border border-[#c9ccef]">
                    <input type="text" id="lok-alamat" placeholder="Alamat" required class="w-full px-3 py-2 rounded-xl border border-[#c9ccef]">
                    <div class="grid grid-cols-2 gap-2">
                        <input type="text" id="lok-lat" placeholder="Latitude" required class="px-3 py-2 rounded-xl border border-[#c9ccef]">
                        <input type="text" id="lok-lng" placeholder="Longitude" required class="px-3 py-2 rounded-xl border border-[#c9ccef]">
                    </div>
                    <input type="text" id="lok-tz" value="Asia/Jakarta" required class="w-full px-3 py-2 rounded-xl border border-[#c9ccef]">
                    <button type="submit" class="w-full py-2 rounded-xl bg-[#4e4b9f] text-white font-bold">Simpan & Sinkron API</button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- ==================== MODAL: TAMBAH / UBAH JADWAL PETUGAS ==================== -->
<div id="modal-jadwal" class="hidden fixed inset-0 bg-black/45 backdrop-blur-xs z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl max-w-md w-full p-6 space-y-4 shadow-xl">
        <div class="flex items-center justify-between">
            <h3 class="text-lg font-extrabold text-[#0f0f3d]">Tambah Jadwal Petugas</h3>
            <button onclick="closeModal('modal-jadwal')" class="text-gray-400 hover:text-gray-600 text-xl font-bold">&times;</button>
        </div>
        <form id="form-jadwal-petugas" class="space-y-3 text-sm">
            <div>
                <label class="block font-semibold mb-1">Petugas</label>
                <select id="jp-petugas" required class="w-full px-3 py-2 rounded-xl border border-[#c9ccef]"></select>
            </div>
            <div>
                <label class="block font-semibold mb-1">Tanggal</label>
                <input type="date" id="jp-tanggal" required class="w-full px-3 py-2 rounded-xl border border-[#c9ccef]">
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block font-semibold mb-1">Waktu Salat</label>
                    <select id="jp-waktu" class="w-full px-3 py-2 rounded-xl border border-[#c9ccef]">
                        <option value="subuh">Subuh</option><option value="zuhur">Zuhur</option><option value="asar">Asar</option><option value="maghrib">Maghrib</option><option value="isya">Isya</option>
                    </select>
                </div>
                <div>
                    <label class="block font-semibold mb-1">Jenis Tugas</label>
                    <select id="jp-tugas" class="w-full px-3 py-2 rounded-xl border border-[#c9ccef]">
                        <option value="imam">Imam</option><option value="muazin">Muazin</option><option value="khatib">Khatib</option>
                    </select>
                </div>
            </div>
            <div class="flex justify-end gap-2 pt-2">
                <button type="button" onclick="closeModal('modal-jadwal')" class="px-4 py-2 rounded-xl bg-gray-100 font-semibold">Batal</button>
                <button type="submit" class="px-5 py-2 rounded-xl bg-[#fec227] text-white font-bold">Simpan Jadwal</button>
            </div>
        </form>
    </div>
</div>

<!-- ==================== MODAL: TAMBAH / UBAH PENGGUNA ==================== -->
<div id="modal-pengguna" class="hidden fixed inset-0 bg-black/45 backdrop-blur-xs z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl max-w-lg w-full p-6 space-y-4 shadow-xl">
        <div class="flex items-center justify-between">
            <h3 id="modal-usr-title" class="text-lg font-extrabold text-[#0f0f3d]">Tambah Pengguna</h3>
            <button onclick="closeModal('modal-pengguna')" class="text-gray-400 hover:text-gray-600 text-xl font-bold">&times;</button>
        </div>
        <form id="form-pengguna" class="space-y-3 text-sm">
            <input type="hidden" id="usr-id">
            <div>
                <label class="block font-semibold mb-1">Nama Lengkap</label>
                <input type="text" id="usr-name" required class="w-full px-3 py-2 rounded-xl border border-[#c9ccef]">
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label class="block font-semibold mb-1">Email</label>
                    <input type="email" id="usr-email" required class="w-full px-3 py-2 rounded-xl border border-[#c9ccef]">
                </div>
                <div>
                    <label class="block font-semibold mb-1">Role</label>
                    <select id="usr-role" class="w-full px-3 py-2 rounded-xl border border-[#c9ccef]">
                        <option value="jamaah">Jamaah</option>
                        <option value="admin">Admin / Pengurus</option>
                    </select>
                </div>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label class="block font-semibold mb-1">Password <span id="usr-pass-hint" class="text-xs font-normal text-[#6e7382]">(min 8)</span></label>
                    <input type="password" id="usr-pass" minlength="8" class="w-full px-3 py-2 rounded-xl border border-[#c9ccef]">
                </div>
                <div>
                    <label class="block font-semibold mb-1">No. Telepon</label>
                    <input type="text" id="usr-telp" placeholder="08..." class="w-full px-3 py-2 rounded-xl border border-[#c9ccef]">
                </div>
            </div>
            <div>
                <label class="block font-semibold mb-1">Alamat</label>
                <textarea id="usr-alamat" rows="2" class="w-full px-3 py-2 rounded-xl border border-[#c9ccef]"></textarea>
            </div>
            <div class="flex justify-end gap-2 pt-2">
                <button type="button" onclick="closeModal('modal-pengguna')" class="px-4 py-2 rounded-xl bg-gray-100 font-semibold">Batal</button>
                <button type="submit" class="px-5 py-2 rounded-xl bg-[#fec227] hover:bg-[#e6a600] text-white font-bold">Simpan Pengguna</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const currentUser = getAuthUser();
    if (!currentUser || currentUser.role !== 'admin') {
        window.location.href = '/login';
    }

    let dashboardChart = null;
    let keuanganChart = null;
    let keuSearchTimer = null;

    function openModal(id) { document.getElementById(id).classList.remove('hidden'); }
    function localDateStr(dt = new Date()) {
        const y = dt.getFullYear();
        const m = String(dt.getMonth() + 1).padStart(2, '0');
        const d = String(dt.getDate()).padStart(2, '0');
        return `${y}-${m}-${d}`;
    }

    function closeModal(id) { document.getElementById(id).classList.add('hidden'); }

    function renderLineChart(canvasId, existingChart, labels, pemasukanData, pengeluaranData) {
        const ctx = document.getElementById(canvasId).getContext('2d');
        if (existingChart) existingChart.destroy();
        return new Chart(ctx, {
            type: 'line',
            data: {
                labels,
                datasets: [
                    {
                        label: 'Pemasukan',
                        data: pemasukanData,
                        borderColor: '#16a34a',
                        backgroundColor: '#ffffff',
                        borderWidth: 2,
                        pointRadius: 4,
                        pointBorderWidth: 2,
                        pointBackgroundColor: '#ffffff',
                        pointBorderColor: '#16a34a',
                        tension: 0.15,
                    },
                    {
                        label: 'Pengeluaran',
                        data: pengeluaranData,
                        borderColor: '#ef4444',
                        backgroundColor: '#ffffff',
                        borderWidth: 2,
                        pointRadius: 4,
                        pointBorderWidth: 2,
                        pointBackgroundColor: '#ffffff',
                        pointBorderColor: '#ef4444',
                        tension: 0.15,
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    x: { grid: { display: false }, ticks: { color: '#6e7382', font: { size: 11, weight: '600' } } },
                    y: {
                        beginAtZero: true,
                        grid: { color: '#f1f5f9' },
                        ticks: {
                            color: '#6e7382',
                            font: { size: 10 },
                            callback: (v) => v === 0 ? '0' : (v >= 1000000 ? (v / 1000000) + 'jt' : (v / 1000) + 'rb')
                        }
                    }
                }
            }
        });
    }

    async function logoutAdmin() {
        try { await apiFetch('/auth/logout', { method: 'POST' }); } catch {}
        clearAuth();
        window.location.href = '/login';
    }

    function toggleAdminSidebar(force) {
        const sb = document.getElementById('admin-sidebar');
        const bd = document.getElementById('admin-sidebar-backdrop');
        const open = typeof force === 'boolean' ? force : sb.classList.contains('-translate-x-full');
        sb.classList.toggle('-translate-x-full', !open);
        bd.classList.toggle('hidden', !open);
    }

    function switchAdminTab(tab) {
        toggleAdminSidebar(false);
        document.querySelectorAll('.admin-section').forEach(s => {
            s.classList.remove('active-section');
        });
        const target = document.getElementById(`tab-${tab}`);
        if (target) target.classList.add('active-section');

        document.querySelectorAll('.admin-tab').forEach(b => {
            b.className = b.dataset.tab === tab
                ? 'admin-tab w-full text-left px-3.5 py-2.5 rounded-xl bg-[#e6a600] transition font-semibold'
                : 'admin-tab w-full text-left px-3.5 py-2.5 rounded-xl hover:bg-black/10 transition font-medium';
        });

        if (tab === 'dashboard') loadDashboard();
        if (tab === 'keuangan') loadKeuangan();
        if (tab === 'infaq') loadAdminInfaq();
        if (tab === 'kegiatan') loadAdminKegiatan();
        if (tab === 'inventaris') loadAdminInventaris();
        if (tab === 'peminjaman') loadAdminPeminjaman();
        if (tab === 'jadwal') loadAdminJadwal();
        if (tab === 'pengumuman') loadAdminPengumuman();
        if (tab === 'pengguna') loadAdminPengguna();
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

    async function loadDashboard() {
        const res = await apiFetch('/admin/dashboard');
        const d = res.data;
        if (d.masjid) {
            document.getElementById('sidebar-masjid-name').textContent = d.masjid.nama_masjid;
            const mobName = document.getElementById('mobile-masjid-name');
            if (mobName) mobName.textContent = d.masjid.nama_masjid;
            document.getElementById('dash-lokasi').textContent = d.masjid.alamat;
        }
        document.getElementById('dash-tanggal').textContent = d.jadwal_salat?.tanggal || new Date().toLocaleDateString('id-ID', { weekday: 'long', day: 'numeric', month: 'long', year: 'numeric' });
        const j = d.jadwal_salat?.jadwal || {};
        const activeKey = getActivePrayerKey(j);

        const prayers = [
            ['subuh', 'SUBUH', j.subuh || '-'],
            ['zuhur', 'ZUHUR', j.zuhur || '-'],
            ['asar', 'ASAR', j.asar || '-'],
            ['maghrib', 'MAGRIB', j.maghrib || '-'],
            ['isya', 'ISYA', j.isya || '-'],
        ];
        document.getElementById('dash-jadwal-pills').innerHTML = prayers.map(([key, label, waktu]) => {
            const isActive = key === activeKey;
            return `
                <div class="${isActive ? 'bg-[#c2c2c2] text-[#0f0f3d] pulse-ring border-2 border-white/40' : 'bg-[#f7f5ef] border border-[#e9e5dc] text-[#0f0f3d] hover:bg-[#f0ece2]'} rounded-full py-3.5 px-3 text-center transition duration-200">
                    <div class="text-[10px] font-bold tracking-wider uppercase ${isActive ? 'text-[#4a4a7a]' : 'text-[#6e7382]'}">${label}</div>
                    <div class="text-xl font-extrabold mt-0.5">${waktu}</div>
                    ${isActive ? '<div class="text-[9px] font-bold text-[#ec3d56] mt-0.5">▶ Berikutnya</div>' : ''}
                </div>
            `;
        }).join('');

        // Grafik Dashboard 6 Bulan
        const tren = d.tren_keuangan_6_bulan || [];
        dashboardChart = renderLineChart(
            'chart-dashboard',
            dashboardChart,
            tren.map(t => t.label),
            tren.map(t => t.pemasukan),
            tren.map(t => t.pengeluaran)
        );

        document.getElementById('dash-pemasukan').textContent = formatRupiah(d.ringkasan_keuangan.total_pemasukan);
        document.getElementById('dash-pengeluaran').textContent = formatRupiah(d.ringkasan_keuangan.total_pengeluaran);

        document.getElementById('dash-kegiatan').innerHTML = (d.kegiatan_terdekat || []).length
            ? d.kegiatan_terdekat.map(k => `
                <div class="py-3 first:pt-0">
                    <div class="font-bold text-[#0f0f3d]">${k.nama_kegiatan}</div>
                    <div class="text-xs text-[#6e7382] mt-0.5">${formatTanggal(k.tanggal_mulai)}</div>
                    <div class="text-xs text-[#6e7382]">Lokasi: ${k.lokasi}</div>
                </div>
            `).join('')
            : '<div class="py-4 text-xs text-[#6e7382]">Belum ada kegiatan mendatang.</div>';

        const statusBadge = (st) => {
            if (st === 'berhasil') return '<span class="font-bold text-[#16a34a]">Berhasil</span>';
            if (st === 'pending') return '<span class="font-bold text-[#2563eb]">Pending</span>';
            return `<span class="font-bold text-[#ef4444] capitalize">${st}</span>`;
        };
        document.getElementById('dash-infaq').innerHTML = (d.riwayat_infaq_terbaru || []).length
            ? d.riwayat_infaq_terbaru.map(i => `
                <tr>
                    <td class="py-2.5 font-semibold text-[#0f0f3d]">${i.user?.name || '-'}</td>
                    <td class="py-2.5 text-[#6e7382]">${formatTanggal(i.tanggal_infaq)}</td>
                    <td class="py-2.5 font-bold text-[#0f0f3d]">${formatRupiah(i.jumlah)}</td>
                    <td class="py-2.5 text-right">${statusBadge(i.status)}</td>
                </tr>
            `).join('')
            : '<tr><td colspan="4" class="py-4 text-[#6e7382]">Belum ada riwayat infaq.</td></tr>';

        document.getElementById('dash-pinjam').innerHTML = (d.permintaan_peminjaman || []).length
            ? d.permintaan_peminjaman.map(p => {
                const barang = (p.detail_peminjaman || []).map(x => `${x.inventaris?.nama_barang} • ${x.jumlah} Unit`).join(', ');
                return `
                    <div class="py-3 first:pt-0 flex items-center justify-between gap-2">
                        <div>
                            <div class="font-bold text-sm text-[#0f0f3d]">${p.peminjam?.name || '-'}</div>
                            <div class="text-xs text-[#6e7382]">${barang}</div>
                        </div>
                        <button onclick="switchAdminTab('peminjaman')" class="text-xs font-semibold text-[#6e7382] hover:text-[#4e4b9f]">Menunggu</button>
                    </div>
                `;
            }).join('')
            : '<div class="py-4 text-xs text-[#6e7382]">Tidak ada pengajuan menunggu.</div>';
    }

    // ==================== KEUANGAN ====================
    function debounceKeuangan() {
        clearTimeout(keuSearchTimer);
        keuSearchTimer = setTimeout(loadKeuangan, 300);
    }

    async function populateTransaksiSelects() {
        const [katRes, kegRes] = await Promise.all([apiFetch('/admin/kategori-keuangan'), apiFetch('/admin/kegiatan')]);
        const katList = katRes.data || [];
        document.getElementById('trx-kategori').innerHTML = katList.map(k =>
            `<option value="${k.id}">[${k.jenis.toUpperCase()}] ${k.nama_kategori}</option>`
        ).join('');

        const filterKat = document.getElementById('keu-filter-kategori');
        const prevVal = filterKat.value;
        filterKat.innerHTML = `<option value="">Semua Kategori</option>` + katList.map(k =>
            `<option value="${k.id}">${k.nama_kategori}</option>`
        ).join('');
        filterKat.value = prevVal;

        const kegList = kegRes.data?.data || [];
        document.getElementById('trx-kegiatan').innerHTML = `<option value="">— Tidak ada —</option>` + kegList.map(k =>
            `<option value="${k.id}">${k.nama_kegiatan}</option>`
        ).join('');
    }

    async function loadKeuangan() {
        await populateTransaksiSelects();

        const params = new URLSearchParams({
            bulan: document.getElementById('keu-chart-bulan').value || 6,
            search: document.getElementById('keu-search').value || '',
            jenis: document.getElementById('keu-filter-jenis').value || '',
            kategori_id: document.getElementById('keu-filter-kategori').value || '',
            dari_tanggal: document.getElementById('keu-filter-dari').value || '',
            sampai_tanggal: document.getElementById('keu-filter-sampai').value || '',
        });

        const res = await apiFetch(`/admin/keuangan?${params.toString()}`);
        const d = res.data;

        document.getElementById('keu-total-masuk').textContent = formatRupiah(d.saldo.total_pemasukan);
        document.getElementById('keu-total-keluar').textContent = formatRupiah(d.saldo.total_pengeluaran);
        document.getElementById('keu-saldo-total').textContent = formatRupiah(d.saldo.saldo_akhir);

        const tren = d.tren || [];
        keuanganChart = renderLineChart(
            'chart-keuangan',
            keuanganChart,
            tren.map(t => t.label),
            tren.map(t => t.pemasukan),
            tren.map(t => t.pengeluaran)
        );

        const pag = d.transaksi;
        const list = pag?.data || [];
        document.getElementById('keu-count-label').textContent = `Menampilkan ${list.length} dari ${pag?.total || 0} transaksi`;

        document.getElementById('keuangan-table').innerHTML = list.length ? list.map(t => {
            const isMasuk = t.kategori?.jenis === 'pemasukan';
            const badge = isMasuk
                ? '<span class="px-3 py-1 rounded-full bg-[#16a34a] text-white text-xs font-bold">Pemasukan</span>'
                : '<span class="px-3 py-1 rounded-full bg-[#ef4444] text-white text-xs font-bold">Pengeluaran</span>';
            const bukti = t.bukti_transaksi
                ? `<a href="/storage/${t.bukti_transaksi}" target="_blank" class="text-[#4e4b9f] font-semibold hover:underline">Lihat</a>`
                : '<span class="text-gray-400">-</span>';
            return `
                <tr class="hover:bg-gray-50/70">
                    <td class="py-3 pr-3 text-[#0f0f3d]">${formatTanggal(t.tanggal)}</td>
                    <td class="py-3 px-3 font-semibold text-[#0f0f3d]">${t.kategori?.nama_kategori || '-'}</td>
                    <td class="py-3 px-3">${badge}</td>
                    <td class="py-3 px-3 font-bold text-[#0f0f3d]">${formatRupiah(t.jumlah)}</td>
                    <td class="py-3 px-3 text-[#6e7382]">${t.kegiatan?.nama_kegiatan || '-'}</td>
                    <td class="py-3 px-3">${bukti}</td>
                    <td class="py-3 pl-3 text-right">
                        <button onclick='openTransaksiModal(${JSON.stringify(t)})' class="text-xs font-bold text-[#4e4b9f] hover:underline">Ubah</button>
                    </td>
                </tr>
            `;
        }).join('') : '<tr><td colspan="7" class="py-6 text-center text-[#6e7382]">Belum ada transaksi keuangan.</td></tr>';
    }

    async function openTransaksiModal(trx = null) {
        await populateTransaksiSelects();
        document.getElementById('modal-trx-title').textContent = trx ? 'Ubah Transaksi' : 'Catat Transaksi';
        document.getElementById('trx-id').value = trx?.id || '';
        if (trx) {
            document.getElementById('trx-kategori').value = trx.kategori_id;
            document.getElementById('trx-jumlah').value = trx.jumlah;
            document.getElementById('trx-tanggal').value = (trx.tanggal || '').slice(0, 10);
            document.getElementById('trx-kegiatan').value = trx.kegiatan_id || '';
            document.getElementById('trx-keterangan').value = trx.keterangan || '';
        } else {
            document.getElementById('form-transaksi').reset();
            document.getElementById('trx-tanggal').value = localDateStr();
        }
        openModal('modal-transaksi');
    }

    document.getElementById('form-transaksi').addEventListener('submit', async (e) => {
        e.preventDefault();
        const id = document.getElementById('trx-id').value;
        const fd = new FormData();
        fd.append('kategori_id', document.getElementById('trx-kategori').value);
        fd.append('jumlah', document.getElementById('trx-jumlah').value);
        fd.append('tanggal', document.getElementById('trx-tanggal').value);
        const kegId = document.getElementById('trx-kegiatan').value;
        if (kegId) fd.append('kegiatan_id', kegId);
        fd.append('keterangan', document.getElementById('trx-keterangan').value || '');
        const file = document.getElementById('trx-bukti').files[0];
        if (file) fd.append('bukti_transaksi', file);

        try {
            await apiFetch(id ? `/admin/keuangan/${id}` : '/admin/keuangan', {
                method: 'POST',
                body: fd,
            });
            showToast(id ? 'Transaksi diperbarui!' : 'Transaksi dicatat!');
            closeModal('modal-transaksi');
            loadDashboard();
            if (!document.getElementById('tab-keuangan').classList.contains('hidden')) {
                loadKeuangan();
            }
        } catch (err) { showToast(err.message, 'error'); }
    });

    async function openKategoriModal() {
        const res = await apiFetch('/admin/kategori-keuangan');
        document.getElementById('list-kategori-modal').innerHTML = (res.data || []).map(k => `
            <div class="py-2.5 flex justify-between items-center">
                <div><b>${k.nama_kategori}</b> <span class="text-xs px-2 py-0.5 rounded-full ${k.jenis === 'pemasukan' ? 'bg-emerald-100 text-emerald-700' : 'bg-red-100 text-red-700'}">${k.jenis}</span></div>
                <button onclick="hapusKategori(${k.id})" class="text-xs font-bold text-[#ec3d56]">Hapus</button>
            </div>
        `).join('');
        openModal('modal-kategori');
    }

    document.getElementById('form-kategori').addEventListener('submit', async (e) => {
        e.preventDefault();
        try {
            await apiFetch('/admin/kategori-keuangan', {
                method: 'POST',
                body: JSON.stringify({
                    nama_kategori: document.getElementById('kat-nama').value,
                    jenis: document.getElementById('kat-jenis').value,
                })
            });
            e.target.reset();
            showToast('Kategori ditambahkan!');
            openKategoriModal();
            populateTransaksiSelects();
        } catch (err) { showToast(err.message, 'error'); }
    });

    async function hapusKategori(id) {
        try {
            await apiFetch(`/admin/kategori-keuangan/${id}`, { method: 'DELETE' });
            showToast('Kategori dihapus.');
            openKategoriModal();
        } catch (err) { showToast(err.message, 'error'); }
    }

    function openLaporanModal() {
        const now = new Date();
        const firstDay = localDateStr(new Date(now.getFullYear(), now.getMonth(), 1));
        const lastDay = localDateStr(new Date(now.getFullYear(), now.getMonth() + 1, 0));
        document.getElementById('lap-mulai').value = firstDay;
        document.getElementById('lap-selesai').value = lastDay;
        document.getElementById('lap-preview-box').classList.add('hidden');
        openModal('modal-laporan');
    }

    async function previewLaporan() {
        const m = document.getElementById('lap-mulai').value;
        const s = document.getElementById('lap-selesai').value;
        try {
            const res = await apiFetch(`/admin/laporan-keuangan/preview?periode_mulai=${m}&periode_selesai=${s}`);
            const r = res.data.ringkasan;
            const box = document.getElementById('lap-preview-box');
            box.classList.remove('hidden');
            box.innerHTML = `
                <div class="flex justify-between"><span>Pemasukan:</span><b class="text-emerald-600">${formatRupiah(r.total_pemasukan)}</b></div>
                <div class="flex justify-between"><span>Pengeluaran:</span><b class="text-[#ec3d56]">${formatRupiah(r.total_pengeluaran)}</b></div>
                <div class="flex justify-between border-t pt-1 font-bold"><span>Saldo Akhir:</span><span>${formatRupiah(r.saldo_akhir)}</span></div>
            `;
        } catch (err) { showToast(err.message, 'error'); }
    }

    document.getElementById('form-laporan').addEventListener('submit', async (e) => {
        e.preventDefault();
        try {
            await apiFetch('/admin/laporan-keuangan', {
                method: 'POST',
                body: JSON.stringify({
                    periode_mulai: document.getElementById('lap-mulai').value,
                    periode_selesai: document.getElementById('lap-selesai').value,
                    status: document.getElementById('lap-status').value,
                })
            });
            showToast('Snapshot laporan berhasil diterbitkan!');
            closeModal('modal-laporan');
        } catch (err) { showToast(err.message, 'error'); }
    });

    // ==================== INFAQ ADMIN (PERSIS FIGMA) ====================
    let infaqBarChart = null;
    let infaqDonutChart = null;
    let activeInfaqStatus = '';
    let infaqSearchTimer = null;
    let kegiatanSearchTimer = null;
    let lastInfaqItems = [];

    function debounceAdminInfaq() {
        clearTimeout(infaqSearchTimer);
        infaqSearchTimer = setTimeout(loadAdminInfaq, 300);
    }

    function setInfaqStatusFilter(status) {
        activeInfaqStatus = status;
        loadAdminInfaq();
    }

    async function loadAdminInfaq() {
        const params = new URLSearchParams({
            hari: document.getElementById('infaq-chart-hari').value || 7,
            status: activeInfaqStatus,
            search: document.getElementById('infaq-search').value || '',
            metode_pembayaran: document.getElementById('infaq-filter-metode').value || '',
            periode: document.getElementById('infaq-filter-periode').value || '',
        });

        const res = await apiFetch(`/admin/infaq?${params.toString()}`);
        const d = res.data;
        const r = d.ringkasan;
        const p = d.persentase_status;

        // 3 Summary Cards Abu-abu
        document.getElementById('admin-infaq-summary').innerHTML = `
            <div class="bg-[#e5e7eb]/75 rounded-2xl p-5">
                <div class="text-xs font-semibold text-[#4a4a7a]">Total Infaq Berhasil</div>
                <div class="text-2xl font-extrabold text-[#0f0f3d] mt-1">${formatRupiah(r.total_infaq_berhasil)}</div>
                <div class="text-[11px] text-[#6e7382] mt-1">${r.jumlah_berhasil} transaksi berhasil</div>
            </div>
            <div class="bg-[#e5e7eb]/75 rounded-2xl p-5">
                <div class="text-xs font-semibold text-[#4a4a7a]">Menunggu Pembayaran</div>
                <div class="text-2xl font-extrabold text-[#0f0f3d] mt-1">${r.jumlah_pending}</div>
                <div class="text-[11px] text-[#6e7382] mt-1">transaksi pending</div>
            </div>
            <div class="bg-[#e5e7eb]/75 rounded-2xl p-5">
                <div class="text-xs font-semibold text-[#4a4a7a]">Gagal / Kedaluwarsa</div>
                <div class="text-2xl font-extrabold text-[#0f0f3d] mt-1">${r.jumlah_gagal_kedaluwarsa}</div>
                <div class="text-[11px] text-[#6e7382] mt-1">perlu ditinjau</div>
            </div>
        `;

        // Bar Chart Infaq 7 Hari Terakhir (batang hijau + batang terakhir biru)
        const tren = d.tren_7_hari || [];
        const barCtx = document.getElementById('chart-infaq-bar').getContext('2d');
        if (infaqBarChart) infaqBarChart.destroy();
        infaqBarChart = new Chart(barCtx, {
            type: 'bar',
            data: {
                labels: tren.map(x => x.hari),
                datasets: [{
                    data: tren.map(x => x.total),
                    backgroundColor: tren.map((_, idx) => idx === tren.length - 1 ? '#2563eb' : '#16e616'),
                    borderRadius: 6,
                    barPercentage: 0.48,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    x: { grid: { display: false }, ticks: { color: '#6e7382', font: { size: 11 } } },
                    y: {
                        beginAtZero: true,
                        grid: { color: '#f1f5f9' },
                        ticks: {
                            color: '#6e7382',
                            font: { size: 10 },
                            callback: (v) => v === 0 ? 'Rp 0' : (v >= 1000000 ? 'Rp ' + (v / 1000000) + 'jt' : 'Rp ' + (v / 1000) + 'rb')
                        }
                    }
                }
            }
        });

        // Doughnut Status Infaq
        document.getElementById('infaq-donut-total').textContent = r.total_semua ?? 0;
        const donutCtx = document.getElementById('chart-infaq-donut').getContext('2d');
        if (infaqDonutChart) infaqDonutChart.destroy();
        const counts = [r.jumlah_berhasil, r.jumlah_pending, r.jumlah_gagal, r.jumlah_kedaluwarsa];
        const hasAny = counts.some(c => c > 0);
        infaqDonutChart = new Chart(donutCtx, {
            type: 'doughnut',
            data: {
                labels: ['Berhasil', 'Pending', 'Gagal', 'Kedaluwarsa'],
                datasets: [{
                    data: hasAny ? counts : [1, 0, 0, 0],
                    backgroundColor: hasAny ? ['#16a34a', '#2563eb', '#ef4444', '#f59e0b'] : ['#e5e7eb', '#e5e7eb', '#e5e7eb', '#e5e7eb'],
                    borderWidth: 2,
                    borderColor: '#ffffff',
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '68%',
                plugins: { legend: { display: false }, tooltip: { enabled: hasAny } }
            }
        });

        document.getElementById('infaq-donut-legend').innerHTML = [
            ['Berhasil', '#16a34a', p.berhasil],
            ['Pending', '#2563eb', p.pending],
            ['Gagal', '#ef4444', p.gagal],
            ['Kedaluwarsa', '#f59e0b', p.kedaluwarsa],
        ].map(([label, color, pct]) => `
            <div class="flex items-center justify-between gap-2">
                <span class="flex items-center gap-1.5 text-[#4a4a7a] font-medium">
                    <span class="w-2.5 h-2.5 rounded-full inline-block" style="background:${color}"></span>${label}
                </span>
                <span class="font-bold text-[#0f0f3d]">${pct}%</span>
            </div>
        `).join('');

        // Status Filter Pills
        const pills = [
            ['', `Semua ${r.total_semua ?? 0}`],
            ['berhasil', `Berhasil ${r.jumlah_berhasil}`],
            ['pending', `Pending ${r.jumlah_pending}`],
            ['gagal', `Gagal ${r.jumlah_gagal}`],
            ['kedaluwarsa', `Kedaluwarsa ${r.jumlah_kedaluwarsa}`],
        ];
        document.getElementById('infaq-status-pills').innerHTML = pills.map(([val, lbl]) => `
            <button type="button" onclick="setInfaqStatusFilter('${val}')"
                class="px-3.5 py-1.5 rounded-full text-xs font-semibold border transition ${activeInfaqStatus === val ? 'bg-[#b8b8b8] text-white border-[#b8b8b8]' : 'bg-white text-[#4a4a7a] border-gray-200 hover:bg-gray-50'}">
                ${lbl}
            </button>
        `).join('');

        // Tabel Infaq
        lastInfaqItems = d.infaq?.data || [];
        const badgeHtml = (st) => {
            if (st === 'berhasil') return '<span class="px-3 py-1 rounded-full bg-[#16a34a] text-white text-[11px] font-bold">Berhasil</span>';
            if (st === 'pending') return '<span class="px-3 py-1 rounded-full bg-[#2563eb] text-white text-[11px] font-bold">Pending</span>';
            if (st === 'gagal') return '<span class="px-3 py-1 rounded-full bg-[#ef4444] text-white text-[11px] font-bold">Gagal</span>';
            return '<span class="px-3 py-1 rounded-full bg-[#f59e0b] text-white text-[11px] font-bold">Kedaluwarsa</span>';
        };

        document.getElementById('admin-infaq-list').innerHTML = lastInfaqItems.length ? lastInfaqItems.map(i => `
            <tr class="hover:bg-gray-50/70">
                <td class="py-3 pr-3">
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-full bg-[#e5e7eb] text-[#4a4a7a] flex items-center justify-center font-bold text-xs shrink-0">
                            ${(i.user?.name || 'J').charAt(0).toUpperCase()}
                        </div>
                        <div>
                            <div class="font-bold text-[#0f0f3d]">${i.user?.name || '-'}</div>
                            <div class="text-[11px] text-[#6e7382]">${i.kode_pembayaran}</div>
                        </div>
                    </div>
                </td>
                <td class="py-3 px-3 font-bold text-[#0f0f3d]">${formatRupiah(i.jumlah)}</td>
                <td class="py-3 px-3 uppercase text-xs font-semibold text-[#4a4a7a]">${i.metode_pembayaran}</td>
                <td class="py-3 px-3">${badgeHtml(i.status)}</td>
                <td class="py-3 px-3 text-[#6e7382]">${formatTanggal(i.tanggal_infaq)}</td>
                <td class="py-3 pl-3 text-right">
                    <button onclick='openInfaqDetail(${JSON.stringify(i)})' class="text-xs font-bold text-[#4e4b9f] hover:underline">Detail</button>
                </td>
            </tr>
        `).join('') : '<tr><td colspan="6" class="py-6 text-center text-[#6e7382]">Belum ada data infaq.</td></tr>';
    }

    function openInfaqDetail(item) {
        document.getElementById('infaq-detail-body').innerHTML = `
            <div class="flex justify-between py-1.5 border-b"><span class="text-[#6e7382]">Jamaah</span><b>${item.user?.name || '-'}</b></div>
            <div class="flex justify-between py-1.5 border-b"><span class="text-[#6e7382]">Kode Pembayaran</span><b>${item.kode_pembayaran}</b></div>
            <div class="flex justify-between py-1.5 border-b"><span class="text-[#6e7382]">Nominal</span><b>${formatRupiah(item.jumlah)}</b></div>
            <div class="flex justify-between py-1.5 border-b"><span class="text-[#6e7382]">Metode</span><b class="uppercase">${item.metode_pembayaran}</b></div>
            <div class="flex justify-between py-1.5 border-b"><span class="text-[#6e7382]">Status</span><b class="capitalize">${item.status}</b></div>
            <div class="flex justify-between py-1.5"><span class="text-[#6e7382]">Tanggal</span><b>${formatTanggal(item.tanggal_infaq)}</b></div>
        `;
        openModal('modal-infaq-detail');
    }

    function exportInfaqCsv() {
        if (!lastInfaqItems.length) {
            showToast('Tidak ada data infaq untuk diunduh.', 'warning');
            return;
        }
        const rows = [['Kode Pembayaran', 'Jamaah', 'Nominal', 'Metode', 'Status', 'Tanggal']];
        lastInfaqItems.forEach(i => rows.push([i.kode_pembayaran, i.user?.name || '-', i.jumlah, i.metode_pembayaran, i.status, i.tanggal_infaq]));
        const csv = rows.map(r => r.map(v => `"${String(v).replace(/"/g, '""')}"`).join(',')).join('\n');
        const blob = new Blob([csv], { type: 'text/csv;charset=utf-8;' });
        const a = document.createElement('a');
        a.href = URL.createObjectURL(blob);
        a.download = `rekap-infaq-${localDateStr()}.csv`;
        a.click();
    }

    // ==================== KEGIATAN (PERSIS FIGMA) ====================
    function debounceAdminKegiatan() {
        clearTimeout(kegiatanSearchTimer);
        kegiatanSearchTimer = setTimeout(loadAdminKegiatan, 300);
    }

    async function loadAdminKegiatan() {
        const params = new URLSearchParams({
            search: document.getElementById('keg-search').value || '',
            status: document.getElementById('keg-filter-status').value || '',
        });
        const res = await apiFetch(`/admin/kegiatan?${params.toString()}`);
        const list = res.data?.data || [];

        const badgeColor = (st) => {
            if (st === 'publikasi') return 'bg-[#ef4444] text-white';
            if (st === 'selesai') return 'bg-[#16a34a] text-white';
            return 'bg-gray-400 text-white';
        };

        document.getElementById('admin-kegiatan-list').innerHTML = list.length ? list.map(k => `
            <div class="bg-white rounded-3xl border border-[#ebebeb] p-5 flex flex-col justify-between gap-3 shadow-2xs">
                <div>
                    <div class="w-full h-36 rounded-2xl bg-[#e5e5e5] overflow-hidden mb-3">
                        ${k.gambar ? `<img src="/storage/${k.gambar}" alt="${k.nama_kegiatan}" class="w-full h-full object-cover">` : ''}
                    </div>
                    <span class="inline-block px-3 py-0.5 rounded-full text-[11px] font-bold capitalize ${badgeColor(k.status)}">
                        ${k.status}
                    </span>
                    <h3 class="text-base font-extrabold text-[#0f0f3d] mt-2">${k.nama_kegiatan}</h3>
                    <p class="text-xs text-[#6e7382] mt-0.5">${formatTanggal(k.tanggal_mulai)} - ${formatTanggal(k.tanggal_selesai)} • ${k.lokasi}</p>
                </div>
                <div class="pt-2 flex items-center justify-between">
                    <div class="flex items-center gap-3 text-xs font-semibold text-[#4a4a7a]">
                        <button onclick='openKegiatanModal(${JSON.stringify(k)})' class="hover:text-[#0f0f3d] hover:underline">Ubah</button>
                        <button onclick="hapusKegiatan(${k.id})" class="hover:text-[#ec3d56] hover:underline">Hapus</button>
                    </div>
                    ${k.tautan_pendaftaran
                        ? `<a href="${k.tautan_pendaftaran}" target="_blank" title="Tautan Pendaftaran" class="w-7 h-7 rounded-full bg-[#d4d4d4] hover:bg-[#fec227] flex items-center justify-center text-white text-xs font-bold transition">↗</a>`
                        : `<span class="w-7 h-7 rounded-full bg-[#d4d4d4] inline-block"></span>`
                    }
                </div>
            </div>
        `).join('') : '<div class="col-span-full bg-white rounded-3xl border border-[#ebebeb] p-8 text-center text-sm text-[#6e7382]">Belum ada kegiatan. Klik tombol + di kanan bawah untuk menambah.</div>';
    }

    function openKegiatanModal(k = null) {
        document.getElementById('modal-keg-title').textContent = k ? 'Ubah Kegiatan' : 'Tambah Kegiatan';
        document.getElementById('keg-id').value = k?.id || '';
        if (k) {
            document.getElementById('keg-nama').value = k.nama_kegiatan || '';
            document.getElementById('keg-lokasi').value = k.lokasi || '';
            document.getElementById('keg-mulai').value = (k.tanggal_mulai || '').slice(0, 16);
            document.getElementById('keg-selesai').value = (k.tanggal_selesai || '').slice(0, 16);
            document.getElementById('keg-tautan').value = k.tautan_pendaftaran || '';
            document.getElementById('keg-status').value = k.status || 'publikasi';
            document.getElementById('keg-deskripsi').value = k.deskripsi || '';
        } else {
            document.getElementById('form-kegiatan').reset();
        }
        openModal('modal-kegiatan');
    }

    async function hapusKegiatan(id) {
        if (!confirm('Hapus kegiatan ini?')) return;
        await apiFetch(`/admin/kegiatan/${id}`, { method: 'DELETE' });
        showToast('Kegiatan dihapus.');
        loadAdminKegiatan();
    }

    document.getElementById('form-kegiatan').addEventListener('submit', async (e) => {
        e.preventDefault();
        const id = document.getElementById('keg-id').value;
        const fd = new FormData();
        if (id) fd.append('_method', 'PUT');
        fd.append('nama_kegiatan', document.getElementById('keg-nama').value);
        fd.append('lokasi', document.getElementById('keg-lokasi').value);
        fd.append('tanggal_mulai', document.getElementById('keg-mulai').value);
        fd.append('tanggal_selesai', document.getElementById('keg-selesai').value);
        const tautan = document.getElementById('keg-tautan').value;
        if (tautan) fd.append('tautan_pendaftaran', tautan);
        fd.append('status', document.getElementById('keg-status').value);
        fd.append('deskripsi', document.getElementById('keg-deskripsi').value);
        const file = document.getElementById('keg-gambar').files[0];
        if (file) fd.append('gambar', file);

        try {
            await apiFetch(id ? `/admin/kegiatan/${id}` : '/admin/kegiatan', {
                method: 'POST',
                body: fd,
            });
            showToast(id ? 'Kegiatan diperbarui!' : 'Kegiatan ditambahkan!');
            closeModal('modal-kegiatan');
            loadAdminKegiatan();
        } catch (err) { showToast(err.message, 'error'); }
    });

    // ==================== INVENTARIS (PERSIS FIGMA) ====================
    let invSearchTimer = null;
    let activePeminjamanStatus = 'menunggu';

    function debounceAdminInventaris() {
        clearTimeout(invSearchTimer);
        invSearchTimer = setTimeout(loadAdminInventaris, 300);
    }

    async function loadAdminInventaris() {
        const params = new URLSearchParams({
            search: document.getElementById('inv-search').value || '',
            kondisi: document.getElementById('inv-filter-kondisi').value || '',
            dapat_dipinjam: document.getElementById('inv-filter-pinjam').value || '',
        });

        const [res, pinjamRes] = await Promise.all([
            apiFetch(`/admin/inventaris?${params.toString()}`),
            apiFetch('/admin/peminjaman?status=menunggu'),
        ]);

        const st = res.data.statistik || { total_aset: 0, kondisi_baik: 0, perlu_perbaikan: 0, sedang_dipinjam: 0 };
        const list = res.data.data?.data || [];

        // 3 Summary Cards Abu-abu
        document.getElementById('admin-inventaris-summary').innerHTML = `
            <div class="bg-[#e5e7eb]/75 rounded-2xl p-5">
                <div class="text-xs font-semibold text-[#4a4a7a]">Kondisi Baik</div>
                <div class="text-2xl font-extrabold text-[#0f0f3d] mt-1">${st.kondisi_baik}</div>
                <div class="text-[11px] text-[#6e7382] mt-1">Barang siap dipakai</div>
            </div>
            <div class="bg-[#e5e7eb]/75 rounded-2xl p-5">
                <div class="text-xs font-semibold text-[#4a4a7a]">Perlu Perbaikan</div>
                <div class="text-2xl font-extrabold text-[#0f0f3d] mt-1">${st.perlu_perbaikan}</div>
                <div class="text-[11px] text-[#6e7382] mt-1">Barang rusak ringan</div>
            </div>
            <div class="bg-[#e5e7eb]/75 rounded-2xl p-5">
                <div class="text-xs font-semibold text-[#4a4a7a]">Sedang Dipinjam</div>
                <div class="text-2xl font-extrabold text-[#0f0f3d] mt-1">${st.sedang_dipinjam}</div>
                <div class="text-[11px] text-[#6e7382] mt-1">Barang dipegang jamaah</div>
            </div>
        `;

        // List Item Card Kiri
        document.getElementById('admin-inventaris-list').innerHTML = list.length ? list.map(b => {
            const pct = b.jumlah_total > 0 ? Math.round((b.jumlah_tersedia / b.jumlah_total) * 100) : 0;
            const isBaik = (b.kondisi || '').toLowerCase().includes('baik');
            const sedangPinjam = b.jumlah_tersedia < b.jumlah_total;
            return `
                <div class="bg-white rounded-2xl border border-[#ebebeb] p-4 flex flex-wrap sm:flex-nowrap items-center justify-between gap-4">
                    <div class="flex items-center gap-3.5 min-w-0 flex-1">
                        <div class="w-14 h-14 rounded-2xl bg-[#ececec] flex items-center justify-center shrink-0">
                            <span class="w-5 h-5 rounded-full bg-white inline-block shadow-2xs"></span>
                        </div>
                        <div class="min-w-0">
                            <div class="font-bold text-sm text-[#0f0f3d] truncate">${b.nama_barang}</div>
                            <div class="text-xs text-[#6e7382] truncate">${b.deskripsi || '-'}</div>
                            <div class="flex flex-wrap items-center gap-1.5 mt-2">
                                <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold ${isBaik ? 'bg-[#16a34a] text-white' : 'bg-[#ef4444] text-white'}">${b.kondisi}</span>
                                <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold ${b.dapat_dipinjam ? 'bg-indigo-100 text-[#4e4b9f]' : 'bg-red-100 text-[#ef4444]'}">
                                    ${b.dapat_dipinjam ? (sedangPinjam ? 'Sedang dipinjam' : 'Dapat dipinjam') : 'Tidak dapat dipinjam'}
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="w-36 shrink-0">
                        <div class="text-[11px] text-[#6e7382]">Tersedia</div>
                        <div class="text-xs font-bold text-[#0f0f3d] mb-1.5">${b.jumlah_tersedia} <span class="font-normal text-[#6e7382]">dari ${b.jumlah_total}</span></div>
                        <div class="w-full h-2 rounded-full bg-gray-200 overflow-hidden">
                            <div class="h-full rounded-full bg-[#fec227]" style="width:${pct}%"></div>
                        </div>
                    </div>

                    <div class="flex sm:flex-col gap-2 text-xs font-semibold text-[#4a4a7a] shrink-0 text-right">
                        <button onclick='openInventarisModal(${JSON.stringify(b)})' class="hover:text-[#0f0f3d] hover:underline">Ubah</button>
                        <button onclick="hapusInventaris(${b.id})" class="hover:text-[#ec3d56] hover:underline">Hapus</button>
                    </div>
                </div>
            `;
        }).join('') : '<div class="bg-white rounded-2xl border p-6 text-center text-sm text-[#6e7382]">Belum ada barang inventaris.</div>';

        // Card Ungu Total Seluruh Aset
        const totalSum = Math.max(1, st.kondisi_baik + st.perlu_perbaikan + st.sedang_dipinjam);
        const wBaik = Math.round((st.kondisi_baik / totalSum) * 100);
        const wRusak = Math.round((st.perlu_perbaikan / totalSum) * 100);
        const wPinjam = Math.max(0, 100 - wBaik - wRusak);
        document.getElementById('admin-inventaris-aset-card').innerHTML = `
            <div>
                <div class="text-xs font-semibold text-white/85">Total Seluruh Aset</div>
                <div class="text-4xl font-extrabold mt-1">${st.total_aset}</div>
                <div class="text-xs text-white/75 mt-1">item terdaftar</div>
            </div>
            <div class="w-full h-2.5 rounded-full bg-white/20 overflow-hidden flex">
                <div class="bg-[#16a34a] h-full" style="width:${wBaik}%"></div>
                <div class="bg-[#ef4444] h-full" style="width:${wRusak}%"></div>
                <div class="bg-[#2563eb] h-full" style="width:${wPinjam}%"></div>
            </div>
            <div class="space-y-2 text-xs">
                <div class="flex justify-between"><span class="flex items-center gap-2"><span class="w-2.5 h-2.5 rounded-full bg-[#16a34a]"></span>Kondisi baik</span><b>${st.kondisi_baik}</b></div>
                <div class="flex justify-between"><span class="flex items-center gap-2"><span class="w-2.5 h-2.5 rounded-full bg-[#ef4444]"></span>Perlu perbaikan</span><b>${st.perlu_perbaikan}</b></div>
                <div class="flex justify-between"><span class="flex items-center gap-2"><span class="w-2.5 h-2.5 rounded-full bg-[#2563eb]"></span>Sedang dipinjam</span><b>${st.sedang_dipinjam}</b></div>
            </div>
        `;

        // Mini Card Permintaan Pinjam
        const pendingList = pinjamRes.data?.data || [];
        document.getElementById('inv-pinjam-badge').textContent = `${pendingList.length} Menunggu`;
        document.getElementById('inv-pinjam-mini').innerHTML = pendingList.slice(0, 3).map(p => {
            const brg = (p.detail_peminjaman || []).map(d => `${d.inventaris?.nama_barang} (${d.jumlah})`).join(', ');
            return `
                <div class="flex items-center justify-between gap-2 pb-2 border-b border-gray-100 last:border-0">
                    <div class="flex items-center gap-2 min-w-0">
                        <div class="w-7 h-7 rounded-full bg-[#e5e7eb] flex items-center justify-center font-bold text-[#4a4a7a] shrink-0">${(p.peminjam?.name || 'J').charAt(0)}</div>
                        <div class="min-w-0">
                            <div class="font-bold text-[#0f0f3d] truncate">${p.peminjam?.name || '-'}</div>
                            <div class="text-[11px] text-[#6e7382] truncate">${brg}</div>
                        </div>
                    </div>
                    <div class="flex gap-1 shrink-0">
                        <button onclick="setujuiPinjam(${p.id}, true)" class="px-2.5 py-1 rounded-lg bg-[#16a34a] text-white text-[10px] font-bold">Setujui</button>
                        <button onclick="tolakPinjam(${p.id}, true)" class="px-2.5 py-1 rounded-lg bg-[#ef4444] text-white text-[10px] font-bold">Tolak</button>
                    </div>
                </div>
            `;
        }).join('') || '<div class="text-[#6e7382]">Tidak ada permintaan menunggu.</div>';
    }

    function openInventarisModal(b = null) {
        document.getElementById('modal-inv-title').textContent = b ? 'Ubah Barang Inventaris' : 'Tambah Barang Inventaris';
        document.getElementById('inv-id').value = b?.id || '';
        if (b) {
            document.getElementById('inv-nama').value = b.nama_barang || '';
            document.getElementById('inv-total').value = b.jumlah_total ?? 0;
            document.getElementById('inv-tersedia').value = b.jumlah_tersedia ?? 0;
            document.getElementById('inv-kondisi').value = b.kondisi || 'Baik';
            document.getElementById('inv-deskripsi').value = b.deskripsi || '';
            document.getElementById('inv-pinjam').checked = !!b.dapat_dipinjam;
        } else {
            document.getElementById('form-inventaris').reset();
            document.getElementById('inv-kondisi').value = 'Baik';
            document.getElementById('inv-pinjam').checked = true;
        }
        openModal('modal-inventaris');
    }

    async function hapusInventaris(id) {
        if (!confirm('Hapus barang inventaris ini?')) return;
        try {
            await apiFetch(`/admin/inventaris/${id}`, { method: 'DELETE' });
            showToast('Barang dihapus.');
            loadAdminInventaris();
        } catch (err) { showToast(err.message, 'error'); }
    }

    document.getElementById('form-inventaris').addEventListener('submit', async (e) => {
        e.preventDefault();
        const id = document.getElementById('inv-id').value;
        const payload = {
            nama_barang: document.getElementById('inv-nama').value,
            jumlah_total: Number(document.getElementById('inv-total').value),
            jumlah_tersedia: Number(document.getElementById('inv-tersedia').value),
            kondisi: document.getElementById('inv-kondisi').value,
            deskripsi: document.getElementById('inv-deskripsi').value,
            dapat_dipinjam: document.getElementById('inv-pinjam').checked,
        };
        try {
            await apiFetch(id ? `/admin/inventaris/${id}` : '/admin/inventaris', {
                method: id ? 'PUT' : 'POST',
                body: JSON.stringify(payload),
            });
            showToast(id ? 'Barang diperbarui!' : 'Barang ditambahkan!');
            closeModal('modal-inventaris');
            loadAdminInventaris();
        } catch (err) { showToast(err.message, 'error'); }
    });

    // ==================== PEMINJAMAN (PERSIS FIGMA) ====================
    function setPeminjamanTab(status) {
        activePeminjamanStatus = status;
        loadAdminPeminjaman();
    }

    async function loadAdminPeminjaman() {
        const tabs = [
            ['', 'Semua'],
            ['menunggu', 'Menunggu'],
            ['disetujui', 'Disetujui'],
            ['dipinjam', 'Dipinjam'],
            ['dikembalikan', 'Dikembalikan'],
            ['ditolak', 'Ditolak'],
        ];
        document.getElementById('peminjaman-status-tabs').innerHTML = tabs.map(([val, lbl]) => `
            <button type="button" onclick="setPeminjamanTab('${val}')"
                class="px-5 py-2.5 rounded-xl text-xs font-bold transition ${activePeminjamanStatus === val ? 'bg-[#fec227] text-white shadow-xs' : 'bg-[#e5e7eb] text-[#4a4a7a] hover:bg-gray-300'}">
                ${lbl}
            </button>
        `).join('');

        const qs = activePeminjamanStatus ? `?status=${activePeminjamanStatus}` : '';
        const res = await apiFetch(`/admin/peminjaman${qs}`);
        const list = res.data?.data || [];

        const badgeStatus = (st) => {
            if (st === 'menunggu') return '<span class="px-3 py-1 rounded-full bg-indigo-100 text-[#4e4b9f] text-xs font-bold">Menunggu</span>';
            if (st === 'disetujui') return '<span class="px-3 py-1 rounded-full bg-[#2563eb] text-white text-xs font-bold">Disetujui</span>';
            if (st === 'dipinjam') return '<span class="px-3 py-1 rounded-full bg-[#2563eb] text-white text-xs font-bold">Dipinjam</span>';
            if (st === 'dikembalikan') return '<span class="px-3 py-1 rounded-full bg-[#16a34a] text-white text-xs font-bold">Dikembalikan</span>';
            return '<span class="px-3 py-1 rounded-full bg-[#ef4444] text-white text-xs font-bold">Ditolak</span>';
        };

        document.getElementById('admin-peminjaman-list').innerHTML = list.length ? list.map(p => {
            const items = (p.detail_peminjaman || []).map(d => `${d.inventaris?.nama_barang} (${d.jumlah}x)`).join(', ');
            let actions = `<span class="text-xs font-semibold text-[#6e7382]">Selesai</span>`;
            if (p.status === 'menunggu') {
                actions = `<div class="flex gap-2">
                    <button onclick="setujuiPinjam(${p.id})" class="px-3.5 py-1.5 rounded-xl bg-[#16a34a] text-white text-xs font-bold">Setujui</button>
                    <button onclick="tolakPinjam(${p.id})" class="px-3.5 py-1.5 rounded-xl bg-[#ef4444] text-white text-xs font-bold">Tolak</button>
                </div>`;
            } else if (p.status === 'disetujui') {
                actions = `<button onclick="serahkanPinjam(${p.id})" class="px-4 py-1.5 rounded-xl bg-[#16a34a] text-white text-xs font-bold">Serahkan</button>`;
            } else if (p.status === 'dipinjam') {
                actions = `<button onclick='openPengembalianModal(${p.id}, ${JSON.stringify(p.detail_peminjaman)})' class="px-4 py-1.5 rounded-xl bg-[#16a34a] text-white text-xs font-bold">Catat Pengembalian</button>`;
            }
            return `
                <tr class="hover:bg-gray-50/70">
                    <td class="py-3.5 pr-3 font-bold text-[#0f0f3d]">${p.peminjam?.name || '-'}</td>
                    <td class="py-3.5 px-3 text-[#4a4a7a]">${items}</td>
                    <td class="py-3.5 px-3 text-[#6e7382]">${formatTanggal(p.tanggal_pinjam)}</td>
                    <td class="py-3.5 px-3 text-[#6e7382]">${formatTanggal(p.tanggal_rencana_kembali)}</td>
                    <td class="py-3.5 px-3">${badgeStatus(p.status)}</td>
                    <td class="py-3.5 pl-3">${actions}</td>
                </tr>
            `;
        }).join('') : '<tr><td colspan="6" class="py-6 text-center text-[#6e7382]">Tidak ada data peminjaman pada status ini.</td></tr>';
    }

    async function setujuiPinjam(id, fromInv = false) {
        try {
            await apiFetch(`/admin/peminjaman/${id}/setujui`, { method: 'POST' });
            showToast('Pengajuan disetujui & stok dialokasikan!');
            fromInv ? loadAdminInventaris() : loadAdminPeminjaman();
        } catch (err) { showToast(err.message, 'error'); }
    }

    async function tolakPinjam(id, fromInv = false) {
        const alasan = prompt('Masukkan alasan penolakan:');
        if (!alasan) return;
        try {
            await apiFetch(`/admin/peminjaman/${id}/tolak`, { method: 'POST', body: JSON.stringify({ alasan_penolakan: alasan }) });
            showToast('Pengajuan ditolak.');
            fromInv ? loadAdminInventaris() : loadAdminPeminjaman();
        } catch (err) { showToast(err.message, 'error'); }
    }

    async function serahkanPinjam(id) {
        try {
            await apiFetch(`/admin/peminjaman/${id}/serahkan`, { method: 'POST' });
            showToast('Barang berhasil diserahkan!');
            loadAdminPeminjaman();
        } catch (err) { showToast(err.message, 'error'); }
    }

    function openPengembalianModal(id, details) {
        document.getElementById('kembali-pinjam-id').value = id;
        document.getElementById('kembali-items-container').innerHTML = (details || []).map(d => `
            <div class="p-3 rounded-2xl bg-[#f6f7fa] space-y-2 kembali-row" data-inv-id="${d.inventaris_id}">
                <div class="font-bold text-[#0f0f3d]">${d.inventaris?.nama_barang} (Dipinjam: ${d.jumlah})</div>
                <div class="grid grid-cols-2 gap-2">
                    <div>
                        <label class="block text-[11px] font-semibold">Jumlah Layak Kembali</label>
                        <input type="number" min="0" max="${d.jumlah}" value="${d.jumlah}" class="kembali-qty w-full px-2.5 py-1.5 rounded-xl border border-[#c9ccef] text-xs" required>
                    </div>
                    <div>
                        <label class="block text-[11px] font-semibold">Kondisi Kembali</label>
                        <input type="text" value="Baik" class="kembali-kondisi w-full px-2.5 py-1.5 rounded-xl border border-[#c9ccef] text-xs" required>
                    </div>
                </div>
            </div>
        `).join('');
        openModal('modal-pengembalian');
    }

    document.getElementById('form-pengembalian').addEventListener('submit', async (e) => {
        e.preventDefault();
        const id = document.getElementById('kembali-pinjam-id').value;
        const items = Array.from(document.querySelectorAll('.kembali-row')).map(row => ({
            inventaris_id: Number(row.dataset.invId),
            jumlah_layak_kembali: Number(row.querySelector('.kembali-qty').value),
            kondisi_kembali: row.querySelector('.kembali-kondisi').value,
        }));
        try {
            await apiFetch(`/admin/peminjaman/${id}/kembalikan`, {
                method: 'POST',
                body: JSON.stringify({ items }),
            });
            showToast('Pengembalian selesai & stok diperbarui!');
            closeModal('modal-pengembalian');
            loadAdminPeminjaman();
        } catch (err) { showToast(err.message, 'error'); }
    });

    // ==================== JADWAL PETUGAS (PERSIS FIGMA) ====================
    function getWeekRange(baseDateStr) {
        const d = baseDateStr ? new Date(baseDateStr + 'T00:00:00') : new Date();
        const day = d.getDay();
        const diffToMon = (day === 0 ? -6 : 1 - day);
        const start = new Date(d);
        start.setDate(d.getDate() + diffToMon);
        const end = new Date(start);
        end.setDate(start.getDate() + 6);
        const fmt = (dt) => localDateStr(dt);
        return { start: fmt(start), end: fmt(end), startObj: start, endObj: end };
    }

    async function loadAdminJadwal() {
        const dateInput = document.getElementById('jadwal-pekan-date');
        if (!dateInput.value) dateInput.value = localDateStr();

        const week = getWeekRange(dateInput.value);
        document.getElementById('jadwal-pekan-label').textContent = `Pekan ${formatTanggal(week.start)} - ${formatTanggal(week.end)}`;

        const [pengRes, petRes, jadRes] = await Promise.all([
            apiFetch('/admin/pengaturan-masjid'),
            apiFetch('/admin/petugas'),
            apiFetch(`/admin/jadwal-petugas?dari_tanggal=${week.start}&sampai_tanggal=${week.end}&per_page=100`),
        ]);

        const lok = pengRes.data;
        if (lok) {
            document.getElementById('lok-nama').value = lok.nama_masjid;
            document.getElementById('lok-alamat').value = lok.alamat;
            document.getElementById('lok-lat').value = lok.latitude;
            document.getElementById('lok-lng').value = lok.longitude;
            document.getElementById('lok-tz').value = lok.zona_waktu;
        }

        const petugasList = petRes.data || [];
        document.getElementById('jp-petugas').innerHTML = petugasList.map(p => `<option value="${p.id}">${p.nama_petugas}</option>`).join('');
        document.getElementById('admin-petugas-inline').innerHTML = petugasList.length
            ? petugasList.map(p => `<span><b class="text-[#0f0f3d]">${p.nama_petugas}</b> (${p.no_telepon || '-'})</span>`).join('')
            : '<span class="text-[#6e7382]">Belum ada data petugas.</span>';

        document.getElementById('list-petugas-modal').innerHTML = petugasList.map(p => `
            <div class="py-2 flex justify-between items-center">
                <div><b>${p.nama_petugas}</b> <span class="text-[#6e7382]">(${p.no_telepon || '-'})</span></div>
                <button onclick="hapusPetugas(${p.id})" class="text-[#ec3d56] font-bold">Hapus</button>
            </div>
        `).join('') || '<div class="text-[#6e7382]">Kosong</div>';

        // Susun matrix berdasarkan tanggal
        const jadList = jadRes.data?.data || [];
        const byDate = {};
        jadList.forEach(j => {
            const tgl = (j.tanggal || '').slice(0, 10);
            if (!byDate[tgl]) byDate[tgl] = {};
            if (!byDate[tgl][j.waktu_salat]) byDate[tgl][j.waktu_salat] = [];
            byDate[tgl][j.waktu_salat].push(j);
        });

        const dates = Object.keys(byDate).sort();
        const slots = ['subuh', 'zuhur', 'asar', 'maghrib', 'isya'];

        document.getElementById('admin-jadwal-matrix').innerHTML = dates.length ? dates.map(tgl => {
            const cols = slots.map(w => {
                const items = byDate[tgl][w] || [];
                if (!items.length) return '<td class="py-3.5 px-3 text-gray-300">-</td>';
                return `<td class="py-3.5 px-3 align-top space-y-1">${items.map(it => `
                    <div class="group flex items-center justify-between gap-1 text-xs">
                        <span><span class="capitalize font-semibold text-[#4a4a7a]">${it.jenis_tugas}:</span> ${it.petugas?.nama_petugas || '-'}</span>
                        <button onclick="hapusJadwal(${it.id})" title="Hapus" class="opacity-0 group-hover:opacity-100 text-[#ec3d56] font-bold">&times;</button>
                    </div>
                `).join('')}</td>`;
            }).join('');
            return `
                <tr class="hover:bg-gray-50/70">
                    <td class="py-3.5 pr-3 font-semibold text-[#0f0f3d] whitespace-nowrap align-top">${formatTanggal(tgl)}</td>
                    ${cols}
                </tr>
            `;
        }).join('') : '<tr><td colspan="6" class="py-6 text-center text-[#6e7382]">Belum ada jadwal petugas pada pekan ini.</td></tr>';
    }

    function openPetugasModal() { openModal('modal-petugas'); }
    function openJadwalModal() {
        document.getElementById('jp-tanggal').value = document.getElementById('jadwal-pekan-date').value || localDateStr();
        openModal('modal-jadwal');
    }

    document.getElementById('form-petugas').addEventListener('submit', async (e) => {
        e.preventDefault();
        try {
            await apiFetch('/admin/petugas', {
                method: 'POST',
                body: JSON.stringify({
                    nama_petugas: document.getElementById('pet-nama').value,
                    no_telepon: document.getElementById('pet-telp').value,
                    keterangan: document.getElementById('pet-ket').value,
                })
            });
            e.target.reset();
            showToast('Petugas ditambahkan!');
            loadAdminJadwal();
        } catch (err) { showToast(err.message, 'error'); }
    });

    async function hapusPetugas(id) {
        if (!confirm('Hapus petugas ini?')) return;
        await apiFetch(`/admin/petugas/${id}`, { method: 'DELETE' });
        showToast('Petugas dihapus.');
        loadAdminJadwal();
    }

    async function hapusJadwal(id) {
        await apiFetch(`/admin/jadwal-petugas/${id}`, { method: 'DELETE' });
        showToast('Jadwal dihapus.');
        loadAdminJadwal();
    }

    document.getElementById('form-lokasi').addEventListener('submit', async (e) => {
        e.preventDefault();
        try {
            await apiFetch('/admin/pengaturan-masjid', {
                method: 'PUT',
                body: JSON.stringify({
                    nama_masjid: document.getElementById('lok-nama').value,
                    alamat: document.getElementById('lok-alamat').value,
                    latitude: Number(document.getElementById('lok-lat').value),
                    longitude: Number(document.getElementById('lok-lng').value),
                    zona_waktu: document.getElementById('lok-tz').value,
                })
            });
            showToast('Lokasi & waktu salat berhasil disinkronkan!');
        } catch (err) { showToast(err.message, 'error'); }
    });

    document.getElementById('form-jadwal-petugas').addEventListener('submit', async (e) => {
        e.preventDefault();
        try {
            await apiFetch('/admin/jadwal-petugas', {
                method: 'POST',
                body: JSON.stringify({
                    petugas_id: Number(document.getElementById('jp-petugas').value),
                    tanggal: document.getElementById('jp-tanggal').value,
                    waktu_salat: document.getElementById('jp-waktu').value,
                    jenis_tugas: document.getElementById('jp-tugas').value,
                })
            });
            showToast('Jadwal petugas ditambahkan!');
            closeModal('modal-jadwal');
            loadAdminJadwal();
        } catch (err) { showToast(err.message, 'error'); }
    });

    // ==================== PENGUMUMAN (PERSIS FIGMA) ====================
    let pengSearchTimer = null;
    function debounceAdminPengumuman() {
        clearTimeout(pengSearchTimer);
        pengSearchTimer = setTimeout(loadAdminPengumuman, 300);
    }

    async function loadAdminPengumuman() {
        const params = new URLSearchParams({
            search: document.getElementById('peng-search').value || '',
            status: document.getElementById('peng-filter-status').value || '',
        });
        const res = await apiFetch(`/admin/pengumuman?${params.toString()}`);
        const list = res.data?.data || [];

        document.getElementById('admin-pengumuman-list').innerHTML = list.length ? list.map(p => {
            const badge = p.status === 'publikasi'
                ? '<span class="px-3 py-1 rounded-full bg-[#16a34a] text-white text-xs font-bold">Publikasi</span>'
                : '<span class="px-3 py-1 rounded-full bg-indigo-100 text-[#4e4b9f] text-xs font-bold">Draft</span>';
            return `
                <tr class="hover:bg-gray-50/70">
                    <td class="py-3.5 pr-3 font-bold text-[#0f0f3d]">${p.judul}</td>
                    <td class="py-3.5 px-3 text-[#6e7382]">${p.tanggal_publikasi ? formatTanggal(p.tanggal_publikasi) : '-'}</td>
                    <td class="py-3.5 px-3">${badge}</td>
                    <td class="py-3.5 pl-3 space-x-3 text-xs font-bold">
                        <button onclick='editPengumuman(${JSON.stringify(p)})' class="text-[#0f0f3d] hover:underline">Ubah</button>
                        <button onclick="hapusPengumuman(${p.id})" class="text-[#ec3d56] hover:underline">Hapus</button>
                    </td>
                </tr>
            `;
        }).join('') : '<tr><td colspan="4" class="py-6 text-center text-[#6e7382]">Belum ada pengumuman.</td></tr>';
    }

    function resetFormPengumuman(scroll = false) {
        document.getElementById('form-pengumuman').reset();
        document.getElementById('peng-id').value = '';
        document.getElementById('peng-form-title').textContent = 'Form Pengumuman';
        document.getElementById('peng-cancel-edit').classList.add('hidden');
        if (scroll) {
            document.getElementById('pengumuman-form-card').scrollIntoView({ behavior: 'smooth' });
            document.getElementById('peng-judul').focus();
        }
    }

    function editPengumuman(p) {
        document.getElementById('peng-id').value = p.id;
        document.getElementById('peng-judul').value = p.judul || '';
        document.getElementById('peng-isi').value = p.isi || '';
        document.getElementById('peng-form-title').textContent = 'Ubah Pengumuman';
        document.getElementById('peng-cancel-edit').classList.remove('hidden');
        document.getElementById('pengumuman-form-card').scrollIntoView({ behavior: 'smooth' });
    }

    async function hapusPengumuman(id) {
        if (!confirm('Hapus pengumuman ini?')) return;
        await apiFetch(`/admin/pengumuman/${id}`, { method: 'DELETE' });
        showToast('Pengumuman dihapus.');
        loadAdminPengumuman();
    }

    async function submitPengumuman(status) {
        const judul = document.getElementById('peng-judul').value.trim();
        const isi = document.getElementById('peng-isi').value.trim();
        if (!judul || !isi) {
            showToast('Judul dan isi pengumuman wajib diisi.', 'error');
            return;
        }
        const id = document.getElementById('peng-id').value;
        const fd = new FormData();
        if (id) fd.append('_method', 'PUT');
        fd.append('judul', judul);
        fd.append('isi', isi);
        fd.append('status', status);
        const file = document.getElementById('peng-gambar').files[0];
        if (file) fd.append('gambar', file);

        try {
            await apiFetch(id ? `/admin/pengumuman/${id}` : '/admin/pengumuman', {
                method: 'POST',
                body: fd,
            });
            showToast(status === 'publikasi' ? 'Pengumuman dipublikasikan!' : 'Pengumuman disimpan sebagai draft!');
            resetFormPengumuman(false);
            loadAdminPengumuman();
        } catch (err) { showToast(err.message, 'error'); }
    }

    // ==================== PENGGUNA (PERSIS FIGMA) ====================
    let usrActiveRole = '';
    let usrCurrentPage = 1;
    let usrLastPage = 1;
    let usrSearchTimer = null;

    function debounceAdminPengguna() {
        clearTimeout(usrSearchTimer);
        usrSearchTimer = setTimeout(() => { usrCurrentPage = 1; loadAdminPengguna(); }, 300);
    }

    function setPenggunaRoleFilter(role) {
        usrActiveRole = role;
        usrCurrentPage = 1;
        loadAdminPengguna();
    }

    function changePenggunaPage(delta) {
        const next = usrCurrentPage + delta;
        if (next < 1 || next > usrLastPage) return;
        usrCurrentPage = next;
        loadAdminPengguna();
    }

    async function loadAdminPengguna() {
        const params = new URLSearchParams({
            role: usrActiveRole,
            search: document.getElementById('usr-search').value || '',
            page: usrCurrentPage,
            per_page: 9,
        });
        const res = await apiFetch(`/admin/pengguna?${params.toString()}`);
        const st = res.data.statistik;
        const pag = res.data.pengguna;
        const list = pag?.data || [];
        usrCurrentPage = pag?.current_page || 1;
        usrLastPage = pag?.last_page || 1;

        document.getElementById('pengguna-stats').innerHTML = `
            <div class="bg-[#e5e7eb]/70 rounded-2xl p-5"><div class="text-xs font-semibold text-[#4a4a7a]">Total Pengguna</div><div class="text-2xl font-extrabold text-[#0f0f3d] mt-1">${st.total_pengguna}</div><div class="text-[11px] text-[#6e7382] mt-1">akun terdaftar</div></div>
            <div class="bg-[#e5e7eb]/70 rounded-2xl p-5"><div class="text-xs font-semibold text-[#4a4a7a]">Admin</div><div class="text-2xl font-extrabold text-[#0f0f3d] mt-1">${st.total_admin}</div><div class="text-[11px] text-[#6e7382] mt-1">pengurus masjid</div></div>
            <div class="bg-[#e5e7eb]/70 rounded-2xl p-5"><div class="text-xs font-semibold text-[#4a4a7a]">Jamaah</div><div class="text-2xl font-extrabold text-[#0f0f3d] mt-1">${st.total_jamaah}</div><div class="text-[11px] text-[#6e7382] mt-1">akun jamaah</div></div>
            <div class="bg-[#e5e7eb]/70 rounded-2xl p-5"><div class="text-xs font-semibold text-[#4a4a7a]">Pengguna Baru</div><div class="text-2xl font-extrabold text-[#0f0f3d] mt-1">${st.pengguna_baru_bulan_ini}</div><div class="text-[11px] text-[#6e7382] mt-1">bulan ini</div></div>
        `;

        const pills = [
            ['', `Semua ${st.total_pengguna}`],
            ['admin', `Admin ${st.total_admin}`],
            ['jamaah', `Jamaah ${st.total_jamaah}`],
        ];
        document.getElementById('usr-role-pills').innerHTML = pills.map(([val, lbl]) => `
            <button type="button" onclick="setPenggunaRoleFilter('${val}')"
                class="px-4 py-2 rounded-full text-xs font-bold transition ${usrActiveRole === val ? 'bg-[#b8b8b8] text-[#0f0f3d]' : 'bg-[#ececec] text-[#4a4a7a] hover:bg-gray-200'}">
                ${lbl}
            </button>
        `).join('');

        document.getElementById('admin-pengguna-list').innerHTML = list.length ? list.map(u => {
            const isAdmin = u.role === 'admin';
            const cardBg = isAdmin ? 'bg-[#fec227]' : 'bg-[#ec3d56]';
            const avatarColor = isAdmin ? 'text-[#fec227]' : 'text-[#ec3d56]';
            const badgeText = isAdmin ? 'text-[#e6a600]' : 'text-[#0f0f3d]';
            return `
                <div class="${cardBg} card-lift rounded-3xl p-5 text-white shadow-sm flex flex-col justify-between gap-4">
                    <div class="flex items-start justify-between gap-2">
                        <div class="flex items-center gap-3 min-w-0">
                            <div class="w-12 h-12 rounded-full bg-white ${avatarColor} flex items-center justify-center font-extrabold text-lg shrink-0 shadow-2xs">
                                ${(u.name || 'U').charAt(0).toUpperCase()}
                            </div>
                            <div class="min-w-0">
                                <div class="font-bold text-base text-white truncate">${u.name}</div>
                                <div class="text-xs text-white/85 truncate">${u.email}</div>
                            </div>
                        </div>
                        <span class="px-3 py-1 rounded-full bg-white ${badgeText} text-[11px] font-bold capitalize shrink-0">
                            ${u.role}
                        </span>
                    </div>

                    <div class="pt-3 border-t border-white/25 flex items-center justify-between text-xs">
                        <div>
                            <div class="text-white/75 text-[11px]">No. Telepon</div>
                            <div class="font-semibold text-white mt-0.5">${u.no_telepon || '-'}</div>
                        </div>
                        <div class="text-right">
                            <div class="text-white/75 text-[11px]">Bergabung</div>
                            <div class="font-semibold text-white mt-0.5">${formatTanggal(u.created_at)}</div>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-3 pt-1">
                        <button onclick='openPenggunaModal(${JSON.stringify(u)})' class="py-2 rounded-xl bg-white hover:bg-gray-50 text-[#0f0f3d] text-xs font-bold transition shadow-2xs">
                            Ubah
                        </button>
                        <button onclick="hapusPengguna(${u.id})" class="py-2 rounded-xl bg-white hover:bg-gray-50 text-[#ec3d56] text-xs font-bold transition shadow-2xs">
                            Hapus
                        </button>
                    </div>
                </div>
            `;
        }).join('') : '<div class="col-span-full bg-white rounded-3xl border p-8 text-center text-sm text-[#6e7382]">Tidak ada pengguna ditemukan.</div>';

        document.getElementById('usr-pagination-label').textContent = `Menampilkan ${list.length} dari ${pag?.total || 0} pengguna`;
        document.getElementById('usr-btn-prev').disabled = usrCurrentPage <= 1;
        document.getElementById('usr-btn-next').disabled = usrCurrentPage >= usrLastPage;
    }

    function openPenggunaModal(u = null) {
        document.getElementById('modal-usr-title').textContent = u ? 'Ubah Pengguna' : 'Tambah Pengguna';
        document.getElementById('usr-id').value = u?.id || '';
        const passInput = document.getElementById('usr-pass');
        const passHint = document.getElementById('usr-pass-hint');
        if (u) {
            document.getElementById('usr-name').value = u.name || '';
            document.getElementById('usr-email').value = u.email || '';
            document.getElementById('usr-role').value = u.role || 'jamaah';
            document.getElementById('usr-telp').value = u.no_telepon || '';
            document.getElementById('usr-alamat').value = u.alamat || '';
            passInput.value = '';
            passInput.required = false;
            passHint.textContent = '(kosongkan jika tidak ubah)';
        } else {
            document.getElementById('form-pengguna').reset();
            passInput.required = true;
            passHint.textContent = '(min 8)';
        }
        openModal('modal-pengguna');
    }

    async function hapusPengguna(id) {
        if (!confirm('Hapus pengguna ini?')) return;
        try { await apiFetch(`/admin/pengguna/${id}`, { method: 'DELETE' }); showToast('Pengguna dihapus.'); loadAdminPengguna(); }
        catch (err) { showToast(err.message, 'error'); }
    }

    document.getElementById('form-pengguna').addEventListener('submit', async (e) => {
        e.preventDefault();
        const id = document.getElementById('usr-id').value;
        const pass = document.getElementById('usr-pass').value;
        const payload = {
            name: document.getElementById('usr-name').value,
            email: document.getElementById('usr-email').value,
            role: document.getElementById('usr-role').value,
            no_telepon: document.getElementById('usr-telp').value || null,
            alamat: document.getElementById('usr-alamat').value || null,
        };
        if (pass) {
            payload.password = pass;
            payload.password_confirmation = pass;
        }
        try {
            await apiFetch(id ? `/admin/pengguna/${id}` : '/admin/pengguna', {
                method: id ? 'PUT' : 'POST',
                body: JSON.stringify(payload),
            });
            showToast(id ? 'Pengguna diperbarui!' : 'Pengguna ditambahkan!');
            closeModal('modal-pengguna');
            loadAdminPengguna();
        } catch (err) { showToast(err.message, 'error'); }
    });

    // Init Dashboard
    loadDashboard();
</script>
@endpush

