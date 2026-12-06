@extends('layouts.app')

@section('title', 'Beranda Jamaah — IMPACT Masjid')

@section('content')
<div class="min-h-screen flex flex-col bg-[#f6f7fa]">
    <!-- Top Navbar Coral (Persis Figma Beranda Jamaah) -->
    <header class="bg-[#ec3d56] text-white sticky top-0 z-30 shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-4">
            <a href="/portal" class="flex items-center gap-2.5 font-extrabold text-base sm:text-lg shrink-0 group">
                <span class="w-8 h-8 rounded-full bg-white text-[#ec3d56] flex items-center justify-center shadow-xs transition-transform group-hover:scale-110">
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2c-.6 0-1 .4-1 1v1.1C8.2 4.6 6 7 6 10v2H4v9h16v-9h-2v-2c0-3-2.2-5.4-5-5.9V3c0-.6-.4-1-1-1zm-2 11h4v6h-4v-6z"/></svg>
                </span>
                <span id="nav-masjid-name">IMPACT Masjid</span>
            </a>

            <nav class="hidden md:flex items-center gap-1.5 text-sm font-semibold">
                <button onclick="switchSection('beranda')" data-nav="beranda" class="nav-btn px-5 py-1.5 rounded-full bg-white text-[#ec3d56] font-bold shadow-xs transition">Beranda</button>
                <button onclick="switchSection('kegiatan')" data-nav="kegiatan" class="nav-btn px-4 py-1.5 rounded-full text-white/95 hover:bg-white/15 transition">Kegiatan</button>
                <button onclick="switchSection('transparansi')" data-nav="transparansi" class="nav-btn px-4 py-1.5 rounded-full text-white/95 hover:bg-white/15 transition">Laporan Keuangan</button>
                <button onclick="switchSection('peminjaman')" data-nav="peminjaman" class="nav-btn px-4 py-1.5 rounded-full text-white/95 hover:bg-white/15 transition">Pinjam Inventaris</button>
                <button onclick="switchSection('infaq')" data-nav="infaq" class="nav-btn px-4 py-1.5 rounded-full text-white/95 hover:bg-white/15 transition">Berinfaq</button>
            </nav>

            <div class="flex items-center gap-3" id="auth-nav-actions">
                <a href="/login" class="btn-press px-4 py-1.5 rounded-xl bg-white text-[#ec3d56] font-bold text-xs sm:text-sm hover:bg-gray-50 transition shadow-xs">
                    Masuk / Daftar
                </a>
            </div>
        </div>

        <!-- Mobile Scrollable Nav -->
        <nav class="md:hidden border-t border-white/15 px-4 py-2 flex items-center gap-1.5 overflow-x-auto no-scrollbar text-xs font-semibold">
            <button onclick="switchSection('beranda')" data-nav="beranda" class="nav-btn shrink-0 px-4 py-1.5 rounded-full bg-white text-[#ec3d56] font-bold transition">Beranda</button>
            <button onclick="switchSection('kegiatan')" data-nav="kegiatan" class="nav-btn shrink-0 px-3.5 py-1.5 rounded-full text-white/95 hover:bg-white/15 transition">Kegiatan</button>
            <button onclick="switchSection('transparansi')" data-nav="transparansi" class="nav-btn shrink-0 px-3.5 py-1.5 rounded-full text-white/95 hover:bg-white/15 transition">Laporan Keuangan</button>
            <button onclick="switchSection('peminjaman')" data-nav="peminjaman" class="nav-btn shrink-0 px-3.5 py-1.5 rounded-full text-white/95 hover:bg-white/15 transition">Pinjam Inventaris</button>
            <button onclick="switchSection('infaq')" data-nav="infaq" class="nav-btn shrink-0 px-3.5 py-1.5 rounded-full text-white/95 hover:bg-white/15 transition">Berinfaq</button>
        </nav>
    </header>

    <!-- Main Content -->
    <main class="flex-1 max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-7 space-y-8">
        <!-- ==================== SECTION: BERANDA (PERSIS FIGMA) ==================== -->
        <section id="sec-beranda" class="portal-section active-section space-y-7">
            <!-- Hero Card Merah Coral Jadwal Salat Hari Ini -->
            <div class="relative overflow-hidden bg-[#ec3d56] rounded-3xl p-6 sm:p-8 text-white shadow-md">
                <div class="relative z-10 grid grid-cols-1 lg:grid-cols-12 gap-6 items-center">
                    <!-- Kiri: Tanggal, Judul, 5 Kartu Waktu Salat -->
                    <div class="lg:col-span-8 space-y-5">
                        <div>
                            <span id="jadwal-tanggal-label" class="inline-flex items-center gap-1.5 bg-white/20 text-white text-xs font-semibold px-3.5 py-1.5 rounded-full mb-3">
                                📅 Memuat tanggal...
                            </span>
                            <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight">Jadwal Salat Hari Ini</h1>
                            <p id="hero-masjid-alamat" class="text-white/85 text-xs sm:text-sm mt-1">
                                Waktu Sholat sesuai lokasi anda
                            </p>
                        </div>

                        <!-- 5 Kartu Waktu Salat (Putih, aktif Kuning dengan badge Berikut) -->
                        <div id="jadwal-salat-pills" class="flex flex-wrap items-center gap-3"></div>
                    </div>

                    <!-- Kanan: Salat Berikutnya Card -->
                    <div class="lg:col-span-4 bg-white/15 backdrop-blur-xs rounded-2xl p-5 border border-white/15 space-y-4">
                        <div class="flex items-start justify-between gap-2">
                            <div>
                                <div class="text-xs text-white/85 font-medium">Salat berikutnya</div>
                                <div id="next-prayer-name" class="text-2xl font-extrabold mt-0.5">Asar</div>
                            </div>
                            <div id="next-prayer-time" class="text-3xl sm:text-4xl font-extrabold text-[#fec227] tracking-tight">14:55</div>
                        </div>

                        <div>
                            <span id="next-prayer-countdown" class="inline-block bg-white text-[#ec3d56] text-xs font-bold px-3.5 py-1 rounded-full shadow-2xs">
                                dalam beberapa saat
                            </span>
                        </div>

                        <div class="space-y-1.5">
                            <div class="flex items-center justify-between text-[11px] text-white/85 font-medium">
                                <span id="prev-prayer-label">Zuhur 11:36</span>
                                <span id="next-prayer-label">Asar 14:55</span>
                            </div>
                            <div class="relative w-full h-1.5 bg-white/25 rounded-full overflow-visible">
                                <div id="prayer-progress-bar" class="h-full bg-white rounded-full" style="width: 65%"></div>
                                <span id="prayer-progress-dot" class="absolute top-1/2 -translate-y-1/2 w-3 h-3 rounded-full bg-[#fec227] border-2 border-white shadow-xs" style="left: calc(65% - 6px)"></span>
                            </div>
                        </div>

                        <div class="flex items-center gap-1.5 text-xs text-white/85 pt-1">
                            <span>📍</span>
                            <span id="hero-lokasi-label">Surakarta dan sekitarnya</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Kegiatan Mendatang -->
            <div class="space-y-4">
                <div class="flex items-end justify-between">
                    <div>
                        <h2 class="text-lg font-extrabold text-[#0f0f3d]">Kegiatan Mendatang</h2>
                        <p class="text-xs text-[#6e7382] mt-0.5">Ikuti dan daftarkan diri pada kegiatan masjid.</p>
                    </div>
                    <button onclick="switchSection('kegiatan')" class="text-xs font-bold text-[#ec3d56] hover:underline">Lihat semua</button>
                </div>
                <div id="beranda-kegiatan" class="grid grid-cols-1 md:grid-cols-3 gap-5"></div>
            </div>

            <!-- Row Bawah: Pengumuman (Kiri) + Transparansi Keuangan Ungu (Kanan) -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-stretch">
                <div class="card-lift lg:col-span-6 bg-white rounded-3xl border border-[#ebebeb] p-6 space-y-4">
                    <div class="flex items-center justify-between">
                        <h2 class="text-base font-extrabold text-[#0f0f3d]">Pengumuman</h2>
                        <button onclick="switchSection('pengumuman')" class="text-xs font-bold text-[#ec3d56] hover:underline">Lihat semua</button>
                    </div>
                    <div id="beranda-pengumuman" class="divide-y divide-gray-100 text-sm"></div>
                </div>

                <div class="card-lift relative overflow-hidden lg:col-span-6 bg-[#4e4b9f] rounded-3xl p-6 text-white flex flex-col justify-between space-y-4 shadow-sm">
                    <div class="relative z-10 flex items-start justify-between">
                        <div>
                            <h2 class="text-base font-extrabold">Transparansi Keuangan</h2>
                            <p class="text-[11px] text-white/75 mt-0.5">Ringkasan 6 bulan terakhir</p>
                        </div>
                        <button onclick="switchSection('transparansi')" class="text-xs font-bold text-[#fec227] hover:underline">Lihat laporan</button>
                    </div>
                    <div id="beranda-transparansi" class="relative z-10 grid grid-cols-3 gap-3">
                        <div>
                            <div class="text-xs text-white/80">Pemasukan</div>
                            <div class="text-base sm:text-xl font-extrabold text-[#00e600] mt-0.5">Rp 0</div>
                        </div>
                        <div>
                            <div class="text-xs text-white/80">Pengeluaran</div>
                            <div class="text-base sm:text-xl font-extrabold text-[#ff3b3b] mt-0.5">Rp 0</div>
                        </div>
                        <div>
                            <div class="text-xs text-white/80">Saldo</div>
                            <div class="text-base sm:text-xl font-extrabold text-white mt-0.5">Rp 0</div>
                        </div>
                    </div>
                    <!-- Mini Bar Chart -->
                    <div id="beranda-mini-chart" class="relative z-10 pt-2 flex items-end justify-between gap-3 h-24"></div>
                </div>
            </div>
        </section>

        <!-- SECTION: KEGIATAN (PERSIS FIGMA) -->
        <section id="sec-kegiatan" class="portal-section space-y-6">
            <div class="relative overflow-hidden bg-[#ec3d56] rounded-3xl px-7 py-8 text-white shadow-md space-y-5">
                <div class="relative z-10">
                    <h1 class="text-2xl sm:text-3xl font-extrabold">Kegiatan Masjid</h1>
                    <p class="text-xs sm:text-sm text-white/90 mt-1">Jadwal kegiatan dan acara yang akan datang.</p>
                </div>
                <div class="relative z-10 flex flex-wrap items-center gap-2" id="kegiatan-filter-pills">
                    <button type="button" onclick="filterKegiatan('Semua', this)" class="keg-filter-btn px-4 py-1.5 rounded-full text-xs font-bold bg-white text-[#ec3d56] shadow-2xs transition">Semua</button>
                    <button type="button" onclick="filterKegiatan('Kajian', this)" class="keg-filter-btn px-4 py-1.5 rounded-full text-xs font-semibold bg-white/20 text-white hover:bg-white/30 transition">Kajian</button>
                    <button type="button" onclick="filterKegiatan('Sosial', this)" class="keg-filter-btn px-4 py-1.5 rounded-full text-xs font-semibold bg-white/20 text-white hover:bg-white/30 transition">Sosial</button>
                    <button type="button" onclick="filterKegiatan('Pengajian', this)" class="keg-filter-btn px-4 py-1.5 rounded-full text-xs font-semibold bg-white/20 text-white hover:bg-white/30 transition">Pengajian</button>
                    <button type="button" onclick="filterKegiatan('Anak', this)" class="keg-filter-btn px-4 py-1.5 rounded-full text-xs font-semibold bg-white/20 text-white hover:bg-white/30 transition">Anak</button>
                </div>
            </div>
            <div class="flex items-center justify-between text-xs sm:text-sm">
                <span id="kegiatan-count-label" class="font-bold text-[#0f0f3d]">0 kegiatan mendatang</span>
                <span class="text-[#6e7382] font-medium">Urutkan: <strong class="text-[#0f0f3d]">Terdekat</strong></span>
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
            <div class="relative overflow-hidden bg-[#ec3d56] rounded-3xl px-7 py-8 text-white shadow-md space-y-5">
                <div class="relative z-10">
                    <h1 class="text-2xl sm:text-3xl font-extrabold">Laporan Keuangan</h1>
                    <p class="text-xs sm:text-sm text-white/90 mt-1">Transparansi pemasukan dan pengeluaran masjid.</p>
                </div>
                <div class="relative z-10 flex flex-wrap items-center justify-between gap-3">
                    <span class="inline-block bg-white text-[#ec3d56] text-xs font-bold px-4 py-1.5 rounded-full shadow-2xs">
                        Tahun {{ date('Y') }}
                    </span>
                    <button type="button" onclick="window.print()" class="btn-press inline-flex items-center gap-1.5 bg-white text-[#0f0f3d] text-xs font-bold px-4 py-2 rounded-xl shadow-2xs hover:bg-gray-50 transition">
                        <span>⬇</span> Unduh Laporan
                    </button>
                </div>
            </div>

            <!-- 3 Summary Cards: Hijau, Merah, Indigo -->
            <div id="transparansi-summary-cards" class="grid grid-cols-1 md:grid-cols-3 gap-5">
                <div class="card-lift bg-[#00d900] rounded-2xl p-5 text-white shadow-xs flex items-center justify-between gap-3">
                    <div class="flex items-center gap-3.5">
                        <div class="w-10 h-10 rounded-full bg-white/25 flex items-center justify-center text-lg font-bold shrink-0">↑</div>
                        <div>
                            <div class="text-xs font-semibold text-white/90">Total Pemasukan</div>
                            <div id="trans-sum-masuk" class="text-xl sm:text-2xl font-extrabold mt-0.5">Rp 0</div>
                        </div>
                    </div>
                    <span class="self-start bg-white/25 text-white text-[10px] font-bold px-2.5 py-0.5 rounded-full">+12%</span>
                </div>
                <div class="card-lift bg-[#ff1f1f] rounded-2xl p-5 text-white shadow-xs flex items-center justify-between gap-3">
                    <div class="flex items-center gap-3.5">
                        <div class="w-10 h-10 rounded-full bg-white/25 flex items-center justify-center text-lg font-bold shrink-0">↓</div>
                        <div>
                            <div class="text-xs font-semibold text-white/90">Total Pengeluaran</div>
                            <div id="trans-sum-keluar" class="text-xl sm:text-2xl font-extrabold mt-0.5">Rp 0</div>
                        </div>
                    </div>
                    <span class="self-start bg-white/25 text-white text-[10px] font-bold px-2.5 py-0.5 rounded-full">+3%</span>
                </div>
                <div class="card-lift bg-[#4e4b9f] rounded-2xl p-5 text-white shadow-xs flex items-center gap-3.5">
                    <div class="w-10 h-10 rounded-full bg-white/20 flex items-center justify-center text-lg shrink-0">💳</div>
                    <div>
                        <div class="text-xs font-semibold text-white/90">Saldo Akhir</div>
                        <div id="trans-sum-saldo" class="text-xl sm:text-2xl font-extrabold mt-0.5">Rp 0</div>
                        <div class="text-[10px] text-white/75 mt-0.5">Pemasukan dikurangi pengeluaran</div>
                    </div>
                </div>
            </div>

            <!-- Charts Row: Arus Kas + Alokasi Pengeluaran -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-5">
                <div class="lg:col-span-7 bg-white rounded-3xl border border-[#ebebeb] p-6 space-y-4">
                    <div class="flex items-start justify-between gap-2">
                        <div>
                            <h2 class="text-base font-extrabold text-[#0f0f3d]">Arus Kas Jun – Nov {{ date('Y') }}</h2>
                            <p class="text-xs text-[#6e7382]">Perbandingan pemasukan dan pengeluaran per bulan</p>
                        </div>
                        <div class="flex items-center gap-3 text-xs font-semibold text-[#0f0f3d]">
                            <span class="flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-[#00d900] inline-block"></span>Pemasukan</span>
                            <span class="flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-[#ff1f1f] inline-block"></span>Pengeluaran</span>
                        </div>
                    </div>
                    <div class="w-full h-44 flex items-center justify-center">
                        <svg viewBox="0 0 500 150" class="w-full h-full overflow-visible">
                            <line x1="35" y1="20" x2="480" y2="20" stroke="#f1f5f9" stroke-dasharray="4 4"/>
                            <line x1="35" y1="55" x2="480" y2="55" stroke="#f1f5f9" stroke-dasharray="4 4"/>
                            <line x1="35" y1="90" x2="480" y2="90" stroke="#f1f5f9" stroke-dasharray="4 4"/>
                            <line x1="35" y1="125" x2="480" y2="125" stroke="#e2e8f0"/>
                            <text x="0" y="24" font-size="10" fill="#94a3b8">8 jt</text>
                            <text x="0" y="59" font-size="10" fill="#94a3b8">6 jt</text>
                            <text x="0" y="94" font-size="10" fill="#94a3b8">4 jt</text>
                            <text x="0" y="129" font-size="10" fill="#94a3b8">Rp 0</text>
                            <path d="M 60 85 Q 140 60, 145 65 T 230 72 T 315 52 T 400 62 T 470 42" fill="none" stroke="#00d900" stroke-width="2.5"/>
                            <path d="M 60 110 Q 140 105, 145 106 T 230 108 T 315 102 T 400 106 T 470 104" fill="none" stroke="#ff1f1f" stroke-width="2"/>
                            <circle cx="60" cy="85" r="4" fill="#fff" stroke="#00d900" stroke-width="2"/>
                            <circle cx="145" cy="65" r="4" fill="#fff" stroke="#00d900" stroke-width="2"/>
                            <circle cx="230" cy="72" r="4" fill="#fff" stroke="#00d900" stroke-width="2"/>
                            <circle cx="315" cy="52" r="4" fill="#fff" stroke="#00d900" stroke-width="2"/>
                            <circle cx="400" cy="62" r="4" fill="#fff" stroke="#00d900" stroke-width="2"/>
                            <circle cx="470" cy="42" r="4" fill="#fff" stroke="#00d900" stroke-width="2"/>
                            <text x="52" y="143" font-size="10" fill="#6e7382">Jun</text>
                            <text x="137" y="143" font-size="10" fill="#6e7382">Jul</text>
                            <text x="220" y="143" font-size="10" fill="#6e7382">Agu</text>
                            <text x="305" y="143" font-size="10" fill="#6e7382">Sep</text>
                            <text x="392" y="143" font-size="10" fill="#6e7382">Okt</text>
                            <text x="462" y="143" font-size="10" fill="#6e7382">Nov</text>
                        </svg>
                    </div>
                </div>

                <div class="lg:col-span-5 bg-white rounded-3xl border border-[#ebebeb] p-6 space-y-4">
                    <div>
                        <h2 class="text-base font-extrabold text-[#0f0f3d]">Alokasi Pengeluaran</h2>
                        <p class="text-xs text-[#6e7382]">Berdasarkan kategori</p>
                    </div>
                    <div class="flex items-center gap-6 pt-2">
                        <div class="relative w-32 h-32 shrink-0">
                            <svg viewBox="0 0 36 36" class="w-full h-full -rotate-90">
                                <circle cx="18" cy="18" r="14" fill="none" stroke="#ff1f1f" stroke-width="4.5" stroke-dasharray="35 100"/>
                                <circle cx="18" cy="18" r="14" fill="none" stroke="#fec227" stroke-width="4.5" stroke-dasharray="22 100" stroke-dashoffset="-36"/>
                                <circle cx="18" cy="18" r="14" fill="none" stroke="#4e4b9f" stroke-width="4.5" stroke-dasharray="18 100" stroke-dashoffset="-59"/>
                                <circle cx="18" cy="18" r="14" fill="none" stroke="#00d900" stroke-width="4.5" stroke-dasharray="14 100" stroke-dashoffset="-78"/>
                            </svg>
                            <div class="absolute inset-0 flex flex-col items-center justify-center text-center">
                                <span class="text-xs font-extrabold text-[#0f0f3d]">Total</span>
                                <span class="text-[10px] text-[#6e7382]">100%</span>
                            </div>
                        </div>
                        <div class="flex-1 space-y-2.5 text-xs">
                            <div class="flex items-center justify-between"><span class="flex items-center gap-2 font-semibold text-[#0f0f3d]"><span class="w-2.5 h-1.5 rounded-full bg-[#ff1f1f]"></span>Operasional</span><span class="font-bold text-[#0f0f3d]">40%</span></div>
                            <div class="flex items-center justify-between"><span class="flex items-center gap-2 font-semibold text-[#0f0f3d]"><span class="w-2.5 h-1.5 rounded-full bg-[#fec227]"></span>Pemeliharaan</span><span class="font-bold text-[#0f0f3d]">25%</span></div>
                            <div class="flex items-center justify-between"><span class="flex items-center gap-2 font-semibold text-[#0f0f3d]"><span class="w-2.5 h-1.5 rounded-full bg-[#4e4b9f]"></span>Kegiatan</span><span class="font-bold text-[#0f0f3d]">20%</span></div>
                            <div class="flex items-center justify-between"><span class="flex items-center gap-2 font-semibold text-[#0f0f3d]"><span class="w-2.5 h-1.5 rounded-full bg-[#00d900]"></span>Kebersihan</span><span class="font-bold text-[#0f0f3d]">15%</span></div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tabel Laporan Publikasi -->
            <div class="bg-white rounded-3xl border border-[#ebebeb] p-6 overflow-x-auto shadow-2xs space-y-4">
                <div>
                    <h2 class="text-base font-extrabold text-[#0f0f3d]">Laporan per Periode</h2>
                    <p class="text-xs text-[#6e7382]">Rekap bulanan yang telah diaudit pengurus</p>
                </div>
                <table class="w-full text-left text-xs sm:text-sm">
                    <thead>
                        <tr class="text-xs font-bold text-[#6e7382] bg-[#f6f7fa] rounded-xl">
                            <th class="py-3 px-4 rounded-l-xl">Periode</th>
                            <th class="py-3 px-3">Pemasukan</th>
                            <th class="py-3 px-3">Pengeluaran</th>
                            <th class="py-3 px-3">Saldo Akhir</th>
                            <th class="py-3 px-4 rounded-r-xl">Dokumen</th>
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

            <!-- Auth area: 2-column layout -->
            <div id="infaq-auth-area" class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
                <!-- Left Column: Nominal + Metode Pembayaran + Lanjut -->
                <div class="lg:col-span-7 space-y-5">
                    <!-- Card 1: Nominal input -->
                    <div class="bg-white rounded-3xl border border-[#ebebeb] p-6 space-y-4 shadow-2xs">
                        <div class="text-xs font-semibold text-[#6e7382]">Nominal infaq</div>
                        <div class="flex items-end border-b-2 border-[#ec3d56] pb-2">
                            <span class="text-xl font-bold text-[#6e7382] mr-2">Rp</span>
                            <input type="number" id="infaq-jumlah" min="1000" step="1000" value="0" oninput="updateInfaqButtonState()"
                                class="flex-1 text-3xl font-extrabold bg-transparent border-0 focus:outline-none text-[#0f0f3d] placeholder-gray-400"
                                placeholder="0">
                        </div>
                        <div class="space-y-2">
                            <div class="text-[11px] font-semibold text-[#6e7382]">Pilih cepat</div>
                            <div class="flex flex-wrap gap-2">
                                <button type="button" onclick="setInfaqNominal(10000)" class="btn-press px-3.5 py-1.5 rounded-full border border-[#e5e7eb] bg-white hover:border-[#ec3d56] hover:text-[#ec3d56] text-xs font-bold text-[#0f0f3d] transition">Rp 10.000</button>
                                <button type="button" onclick="setInfaqNominal(25000)" class="btn-press px-3.5 py-1.5 rounded-full border border-[#e5e7eb] bg-white hover:border-[#ec3d56] hover:text-[#ec3d56] text-xs font-bold text-[#0f0f3d] transition">Rp 25.000</button>
                                <button type="button" onclick="setInfaqNominal(50000)" class="btn-press px-3.5 py-1.5 rounded-full border border-[#e5e7eb] bg-white hover:border-[#ec3d56] hover:text-[#ec3d56] text-xs font-bold text-[#0f0f3d] transition">Rp 50.000</button>
                                <button type="button" onclick="setInfaqNominal(100000)" class="btn-press px-3.5 py-1.5 rounded-full border border-[#e5e7eb] bg-white hover:border-[#ec3d56] hover:text-[#ec3d56] text-xs font-bold text-[#0f0f3d] transition">Rp 100.000</button>
                                <button type="button" onclick="setInfaqNominal(250000)" class="btn-press px-3.5 py-1.5 rounded-full border border-[#e5e7eb] bg-white hover:border-[#ec3d56] hover:text-[#ec3d56] text-xs font-bold text-[#0f0f3d] transition">Rp 250.000</button>
                            </div>
                        </div>
                        <button type="button" onclick="submitInfaq()"
                            class="btn-press w-full py-3 rounded-xl bg-[#eef0f5] hover:bg-[#e2e5ee] text-[#0f0f3d] font-bold text-sm transition">
                            Submit
                        </button>
                        <div id="infaq-instruction-box" class="hidden p-4 rounded-2xl bg-green-50 border border-green-200 space-y-2 text-sm modal-pop">
                            <div class="font-bold text-green-800">✅ Infaq Berhasil Dicatat</div>
                            <div id="infaq-instruction-detail" class="space-y-1 text-xs text-[#0f0f3d]"></div>
                        </div>
                    </div>

                    <!-- Card 2: Metode pembayaran -->
                    <div class="bg-white rounded-3xl border border-[#ebebeb] p-6 space-y-4 shadow-2xs">
                        <div>
                            <h2 class="text-base font-extrabold text-[#0f0f3d]">Metode pembayaran</h2>
                            <p class="text-xs text-[#6e7382]">Pilih salah satu metode</p>
                        </div>
                        <div id="infaq-metode-list" class="space-y-3">
                            <label class="flex items-center justify-between p-4 rounded-2xl border-2 border-[#ebebeb] bg-white has-[:checked]:border-[#ec3d56] has-[:checked]:bg-[#fde8eb]/40 cursor-pointer transition">
                                <div class="flex items-center gap-3.5">
                                    <span class="w-10 h-10 rounded-xl bg-[#f6f7fa] text-[#ec3d56] flex items-center justify-center text-lg">📱</span>
                                    <div>
                                        <div class="text-sm font-bold text-[#0f0f3d]">QRIS</div>
                                        <div class="text-xs text-[#6e7382]">Scan dengan aplikasi pembayaran apa pun</div>
                                    </div>
                                </div>
                                <input type="radio" name="infaq-metode" value="qris" checked class="accent-[#ec3d56] w-4 h-4">
                            </label>
                            <label class="flex items-center justify-between p-4 rounded-2xl border-2 border-[#ebebeb] bg-white has-[:checked]:border-[#ec3d56] has-[:checked]:bg-[#fde8eb]/40 cursor-pointer transition">
                                <div class="flex items-center gap-3.5">
                                    <span class="w-10 h-10 rounded-xl bg-[#f6f7fa] text-[#0f0f3d] flex items-center justify-center text-lg">🏛️</span>
                                    <div>
                                        <div class="text-sm font-bold text-[#0f0f3d]">Transfer Bank</div>
                                        <div class="text-xs text-[#6e7382]">BCA, BRI, Mandiri, BSI</div>
                                    </div>
                                </div>
                                <input type="radio" name="infaq-metode" value="va_bca" class="accent-[#ec3d56] w-4 h-4">
                            </label>
                            <label class="flex items-center justify-between p-4 rounded-2xl border-2 border-[#ebebeb] bg-white has-[:checked]:border-[#ec3d56] has-[:checked]:bg-[#fde8eb]/40 cursor-pointer transition">
                                <div class="flex items-center gap-3.5">
                                    <span class="w-10 h-10 rounded-xl bg-[#f6f7fa] text-[#0f0f3d] flex items-center justify-center text-lg">💳</span>
                                    <div>
                                        <div class="text-sm font-bold text-[#0f0f3d]">E-Wallet</div>
                                        <div class="text-xs text-[#6e7382]">GoPay, OVO, DANA, ShopeePay</div>
                                    </div>
                                </div>
                                <input type="radio" name="infaq-metode" value="ewallet" class="accent-[#ec3d56] w-4 h-4">
                            </label>
                        </div>
                    </div>

                    <button id="btn-infaq-cta" onclick="submitInfaq()"
                        class="btn-press w-full py-3.5 rounded-2xl bg-[#ec3d56] hover:bg-[#d82e46] text-white font-bold text-sm shadow-md transition flex items-center justify-center gap-2">
                        <span>→</span> Lanjut ke Pembayaran
                    </button>
                </div>

                <!-- Right Column: Ringkasan + Penyaluran Infaq + Riwayat -->
                <div class="lg:col-span-5 space-y-5">
                    <div class="bg-white rounded-3xl border border-[#ebebeb] p-6 space-y-4 shadow-2xs">
                        <div>
                            <h2 class="text-base font-extrabold text-[#0f0f3d]">Ringkasan</h2>
                            <p class="text-xs text-[#6e7382]">Rincian infaq Anda</p>
                        </div>
                        <div class="space-y-2.5 text-xs sm:text-sm">
                            <div class="flex items-center justify-between"><span class="text-[#6e7382]">Nominal</span><span id="infaq-sum-nominal" class="font-bold text-[#0f0f3d]">Rp 0</span></div>
                            <div class="flex items-center justify-between"><span class="text-[#6e7382]">Metode</span><span id="infaq-sum-metode" class="font-bold text-[#0f0f3d]">QRIS</span></div>
                            <div class="flex items-center justify-between"><span class="text-[#6e7382]">Biaya admin</span><span class="font-bold text-[#0f0f3d]">Rp 0</span></div>
                        </div>
                        <div class="pt-3 border-t border-gray-100 flex items-center justify-between">
                            <span class="font-extrabold text-[#0f0f3d]">Total</span>
                            <span id="infaq-sum-total" class="text-lg font-extrabold text-[#ec3d56]">Rp 0</span>
                        </div>
                        <div class="bg-[#e8f8ee] text-[#15803d] rounded-xl px-4 py-3 text-xs font-semibold flex items-center gap-2.5">
                            <span>✅</span>
                            <span>Tercatat otomatis di laporan keuangan</span>
                        </div>
                    </div>

                    <div class="bg-white rounded-3xl border border-[#ebebeb] p-6 space-y-4 shadow-2xs">
                        <div>
                            <h2 class="text-base font-extrabold text-[#0f0f3d]">Penyaluran Infaq</h2>
                            <p class="text-xs text-[#6e7382]">Bulan {{ date('F Y') }}</p>
                        </div>
                        <div class="space-y-3 text-xs">
                            <div class="space-y-1.5">
                                <div class="flex justify-between font-bold text-[#0f0f3d]"><span>Operasional masjid</span><span>40%</span></div>
                                <div class="w-full h-1.5 bg-gray-100 rounded-full overflow-hidden"><div class="h-full bg-[#ff1f1f] rounded-full" style="width:40%"></div></div>
                            </div>
                            <div class="space-y-1.5">
                                <div class="flex justify-between font-bold text-[#0f0f3d]"><span>Kegiatan dakwah</span><span>25%</span></div>
                                <div class="w-full h-1.5 bg-gray-100 rounded-full overflow-hidden"><div class="h-full bg-[#fec227] rounded-full" style="width:25%"></div></div>
                            </div>
                            <div class="space-y-1.5">
                                <div class="flex justify-between font-bold text-[#0f0f3d]"><span>Santunan sosial</span><span>20%</span></div>
                                <div class="w-full h-1.5 bg-gray-100 rounded-full overflow-hidden"><div class="h-full bg-[#4e4b9f] rounded-full" style="width:20%"></div></div>
                            </div>
                            <div class="space-y-1.5">
                                <div class="flex justify-between font-bold text-[#0f0f3d]"><span>Pemeliharaan</span><span>15%</span></div>
                                <div class="w-full h-1.5 bg-gray-100 rounded-full overflow-hidden"><div class="h-full bg-[#00d900] rounded-full" style="width:15%"></div></div>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white rounded-3xl border border-[#ebebeb] p-6 space-y-3 shadow-2xs">
                        <h3 class="text-sm font-bold text-[#0f0f3d]">Riwayat Infaq Saya</h3>
                        <div id="list-riwayat-infaq" class="space-y-3 text-sm"></div>
                    </div>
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
                btn.className = 'nav-btn shrink-0 px-4 sm:px-5 py-1.5 rounded-full bg-white text-[#ec3d56] font-bold shadow-xs transition';
            } else {
                btn.className = 'nav-btn shrink-0 px-3.5 sm:px-4 py-1.5 rounded-full text-white/95 hover:bg-white/15 font-semibold transition';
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
            document.getElementById('hero-masjid-alamat').textContent = `Waktu Sholat sesuai lokasi anda`;
            const lokasiEl = document.getElementById('hero-lokasi-label');
            if (lokasiEl && d.masjid?.alamat) lokasiEl.textContent = d.masjid.alamat;
            document.getElementById('jadwal-tanggal-label').textContent = `📅 ${d.waktu_salat?.tanggal || formatTanggal(d.tanggal)}`;

            const j = d.waktu_salat?.jadwal || {};
            const activeKey = getActivePrayerKey(j);
            const items = [
                ['subuh', 'Subuh', j.subuh || '-'],
                ['zuhur', 'Zuhur', j.zuhur || '-'],
                ['asar', 'Asar', j.asar || '-'],
                ['maghrib', 'Magrib', j.maghrib || '-'],
                ['isya', 'Isya', j.isya || '-'],
            ];

            const activeIdx = items.findIndex(([k]) => k === activeKey);
            const activeItem = items[activeIdx >= 0 ? activeIdx : 0];
            const prevItem = items[activeIdx > 0 ? activeIdx - 1 : 0];
            document.getElementById('next-prayer-name').textContent = activeItem[1];
            document.getElementById('next-prayer-time').textContent = activeItem[2];
            document.getElementById('prev-prayer-label').textContent = `${prevItem[1]} ${prevItem[2]}`;
            document.getElementById('next-prayer-label').textContent = `${activeItem[1]} ${activeItem[2]}`;
            if (activeItem[2] && activeItem[2].includes(':')) {
                const now = new Date();
                const [nh, nm] = activeItem[2].split(':').map(Number);
                let diff = (nh * 60 + nm) - (now.getHours() * 60 + now.getMinutes());
                if (diff < 0) diff += 24 * 60;
                const hrs = Math.floor(diff / 60);
                const mins = diff % 60;
                document.getElementById('next-prayer-countdown').textContent = hrs > 0
                    ? `dalam ${hrs} jam ${mins} menit`
                    : `dalam ${mins} menit`;
            }

            document.getElementById('jadwal-salat-pills').innerHTML = items.map(([key, label, waktu]) => {
                const isNext = key === activeKey;
                return isNext
                    ? `<div class="relative bg-[#fec227] text-[#0f0f3d] rounded-2xl px-4 py-3 min-w-[106px] shadow-md">
                        <span class="absolute -top-2.5 right-2 bg-[#0f0f3d] text-white text-[10px] font-bold px-2.5 py-0.5 rounded-full">Berikut</span>
                        <div class="flex items-center gap-1.5 text-[11px] font-bold text-[#0f0f3d]/80">
                            <span>☀️</span><span>${label}</span>
                        </div>
                        <div class="text-xl font-extrabold mt-1">${waktu}</div>
                       </div>`
                    : `<div class="bg-white text-[#0f0f3d] rounded-2xl px-4 py-3 min-w-[106px] shadow-sm transition duration-200 hover:-translate-y-0.5 cursor-default">
                        <div class="flex items-center gap-1.5 text-[11px] font-semibold text-[#6e7382]">
                            <span>${key === 'isya' || key === 'maghrib' ? '🌙' : '🌤️'}</span><span>${label}</span>
                        </div>
                        <div class="text-xl font-extrabold mt-1">${waktu}</div>
                       </div>`;
            }).join('');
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
                ? kegList.slice(0, 3).map((k, i) => {
                    const dt = k.tanggal_mulai ? new Date(k.tanggal_mulai) : null;
                    const day = dt && !isNaN(dt) ? dt.getDate() : '15';
                    const mon = dt && !isNaN(dt) ? dt.toLocaleDateString('id-ID', { month: 'short' }) : 'Nov';
                    return `
                    <div class="card-lift bg-white rounded-3xl border border-[#ebebeb] p-4 flex flex-col justify-between gap-3 fade-up" style="animation-delay:${i*0.08}s">
                        <div>
                            <div class="relative w-full h-36 rounded-2xl bg-[#e5e5e5] overflow-hidden mb-3">
                                ${k.gambar ? `<img src="/storage/${k.gambar}" alt="${k.nama_kegiatan}" class="w-full h-full object-cover">` : ''}
                                <span class="absolute top-2.5 left-2.5 bg-white text-[#ec3d56] text-[11px] font-bold px-3 py-0.5 rounded-full shadow-2xs">${k.kategori || 'Kajian'}</span>
                                <div class="absolute top-2.5 right-2.5 bg-white rounded-xl px-2.5 py-1 text-center shadow-2xs leading-tight">
                                    <div class="text-sm font-extrabold text-[#0f0f3d]">${day}</div>
                                    <div class="text-[10px] font-semibold text-[#6e7382]">${mon}</div>
                                </div>
                            </div>
                            <h3 class="font-bold text-sm text-[#0f0f3d]">${k.nama_kegiatan}</h3>
                            <p class="text-xs text-[#6e7382] mt-1">📅 ${formatTanggal(k.tanggal_mulai)}</p>
                            <p class="text-xs text-[#6e7382] mt-0.5">📍 ${k.lokasi || 'Ruang Utama'}</p>
                        </div>
                        <div class="pt-2 border-t border-gray-100 flex items-center justify-between">
                            <div class="flex items-center gap-2">
                                <div class="flex -space-x-1.5">
                                    <span class="w-5 h-5 rounded-full bg-gray-200 border border-white inline-block"></span>
                                    <span class="w-5 h-5 rounded-full bg-gray-300 border border-white inline-block"></span>
                                    <span class="w-5 h-5 rounded-full bg-gray-200 border border-white inline-block"></span>
                                </div>
                                <span class="text-[11px] text-[#6e7382] font-medium">${k.jumlah_peserta ?? 24} terdaftar</span>
                            </div>
                            ${k.tautan_pendaftaran
                                ? `<a href="${k.tautan_pendaftaran}" target="_blank" class="btn-press bg-[#ec3d56] hover:bg-[#d82e46] text-white text-xs font-bold px-4 py-1.5 rounded-xl transition">Daftar</a>`
                                : `<button onclick="switchSection('kegiatan')" class="btn-press bg-[#ec3d56] hover:bg-[#d82e46] text-white text-xs font-bold px-4 py-1.5 rounded-xl transition">Daftar</button>`
                            }
                        </div>
                    </div>
                `}).join('')
                : '<p class="text-sm text-[#6e7382] col-span-3">Belum ada kegiatan mendatang.</p>';

            document.getElementById('beranda-pengumuman').innerHTML = pengList.length
                ? pengList.slice(0, 3).map((p, idx) => `
                    <div class="py-3 first:pt-0 last:pb-0 flex items-center justify-between gap-3">
                        <div class="flex items-center gap-3 min-w-0">
                            <div class="w-10 h-10 rounded-xl bg-[#fde8eb] text-[#ec3d56] flex items-center justify-center shrink-0 text-base">📢</div>
                            <div class="min-w-0">
                                <div class="font-bold text-[#0f0f3d] truncate">${p.judul}</div>
                                <div class="text-xs text-[#6e7382]">Dipublikasikan ${formatTanggal(p.tanggal_publikasi)}</div>
                            </div>
                        </div>
                        ${idx === 0 ? '<span class="shrink-0 bg-[#ec3d56] text-white text-[10px] font-bold px-2.5 py-0.5 rounded-full">Baru</span>' : ''}
                    </div>
                `).join('')
                : '<p class="text-xs text-[#6e7382] py-2">Belum ada pengumuman.</p>';

            if (transList.length) {
                const latest = transList[0];
                document.getElementById('beranda-transparansi').innerHTML = `
                    <div>
                        <div class="text-xs text-white/80">Pemasukan</div>
                        <div class="text-base sm:text-xl font-extrabold text-[#00e600] mt-0.5">${formatRupiah(latest.total_pemasukan)}</div>
                    </div>
                    <div>
                        <div class="text-xs text-white/80">Pengeluaran</div>
                        <div class="text-base sm:text-xl font-extrabold text-[#ff3b3b] mt-0.5">${formatRupiah(latest.total_pengeluaran)}</div>
                    </div>
                    <div>
                        <div class="text-xs text-white/80">Saldo</div>
                        <div class="text-base sm:text-xl font-extrabold text-white mt-0.5">${formatRupiah(latest.saldo_akhir)}</div>
                    </div>
                `;
                const chartEl = document.getElementById('beranda-mini-chart');
                if (chartEl) {
                    const bars = transList.slice(0, 6).reverse();
                    const maxVal = Math.max(...bars.map(b => Math.max(Number(b.total_pemasukan || 0), Number(b.total_pengeluaran || 0))), 1);
                    chartEl.innerHTML = bars.map(b => {
                        const inH = Math.max(12, Math.round((Number(b.total_pemasukan || 0) / maxVal) * 64));
                        const outH = Math.max(8, Math.round((Number(b.total_pengeluaran || 0) / maxVal) * 64));
                        const lbl = (b.periode || '').slice(0, 3) || 'Bln';
                        return `
                            <div class="flex-1 flex flex-col items-center gap-1.5">
                                <div class="flex items-end gap-1 h-16">
                                    <div class="w-3 rounded-t-md bg-[#00e600]" style="height:${inH}px"></div>
                                    <div class="w-3 rounded-t-md bg-[#ff2e2e]" style="height:${outH}px"></div>
                                </div>
                                <span class="text-[10px] text-white/80 font-medium">${lbl}</span>
                            </div>
                        `;
                    }).join('');
                }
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
            const infaq = res.data.infaq;
            const kode = infaq.kode_pembayaran;
            document.getElementById('infaq-instruction-box').classList.remove('hidden');
            document.getElementById('infaq-instruction-detail').innerHTML = `
                <div>Kode Infaq: <b>${kode}</b></div>
                <div>Nominal: <b>Rp ${Number(infaq.jumlah).toLocaleString('id-ID')}</b></div>
                <div>Metode: <b>${metode.toUpperCase()}</b></div>
                <div class="text-green-700 font-semibold mt-1">Status: Berhasil dicatat ✅</div>
            `;
            showToast('Alhamdulillah, infaq Anda berhasil dicatat!');
            document.getElementById('infaq-jumlah').value = '0';
            updateInfaqButtonState();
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

