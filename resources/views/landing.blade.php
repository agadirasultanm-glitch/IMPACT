@extends('layouts.app')

@section('title', 'IMPACT Masjid — Menyatukan Jamaah, Memakmurkan Masjid')

@section('content')
<div class="relative min-h-screen w-full overflow-hidden bg-white flex flex-col justify-between">
    <!-- Background Layers Persis Figma -->
    <img src="{{ asset('assets/landing/bg-base.svg') }}" alt="" class="pointer-events-none select-none absolute inset-0 w-full h-full object-cover z-0">
    <div class="pointer-events-none select-none absolute inset-0 overflow-hidden z-0">
        <img src="{{ asset('assets/landing/bg-ilustrasi.svg') }}" alt="" class="absolute left-[-21.5%] top-[-32.2%] w-[143.75%] h-[167.8%] max-w-none object-cover">
    </div>

    <!-- Header -->
    <header class="relative z-10 w-full max-w-[1440px] mx-auto px-6 sm:px-14 pt-8 sm:pt-11 flex items-center justify-between fade-up">
        <a href="/" class="flex items-center gap-3.5 group">
            <img src="{{ asset('assets/landing/logo-icon.svg') }}" alt="Logo Masjid" class="w-11 h-11 sm:w-12 sm:h-12 shrink-0 transition duration-300 group-hover:scale-110 group-hover:rotate-3">
            <span id="landing-masjid-name" class="text-lg sm:text-xl font-bold text-[#0f0f3d] tracking-tight">
                IMPACT Masjid
            </span>
        </a>

        <!-- Optional quick link kalau sudah login -->
        <div id="landing-session-badge" class="hidden items-center gap-2">
            <a id="landing-session-link" href="/portal"
                class="px-4 py-2 rounded-xl bg-[#fec227] text-[#0f0f3d] text-xs sm:text-sm font-bold shadow-sm hover:opacity-90 transition btn-press">
                Buka Portal →
            </a>
        </div>
    </header>

    <!-- Main Hero Section -->
    <main class="relative z-10 w-full max-w-[1440px] mx-auto px-6 sm:px-14 py-10 flex-1 flex flex-col lg:flex-row items-center justify-between gap-12">
        <!-- Left Text & CTA -->
        <div class="w-full lg:w-[48%] space-y-7">
            <div class="fade-up">
                <span class="inline-block bg-[#fec227] text-[#0f0f3d] text-xs sm:text-sm font-bold px-5 py-2.5 rounded-full shadow-sm">
                    Assalamu'alaikum, selamat datang
                </span>
            </div>

            <h1 class="text-4xl sm:text-5xl xl:text-[58px] font-extrabold text-[#0f0f3d] leading-[1.15] tracking-tight fade-up fade-up-d1">
                <span class="block">Menyatukan jamaah,</span>
                <span class="block mt-1">memakmurkan</span>
                <span class="inline-block relative mt-1.5 px-4 py-1 rounded-2xl bg-[#ececec]/85">
                    masjid.
                </span>
            </h1>

            <p class="text-base sm:text-lg text-[#4a4a7a] max-w-md leading-relaxed fade-up fade-up-d2">
                Sistem informasi <span id="landing-desc-name">IMPACT Masjid</span>. Masuk atau daftar untuk memulai.
            </p>

            <div class="flex flex-wrap items-center gap-4 pt-1 fade-up fade-up-d3">
                <a href="/login"
                    class="btn-press inline-flex items-center justify-center min-w-[136px] px-8 py-3.5 rounded-2xl bg-[#ec3d56] hover:bg-[#d82e46] text-white font-bold text-base shadow-md hover:shadow-lg transition duration-200">
                    Masuk
                </a>
                <a href="/register"
                    class="btn-press inline-flex items-center justify-center min-w-[136px] px-8 py-3.5 rounded-2xl bg-white hover:bg-gray-50 text-[#0f0f3d] border-2 border-[#ec3d56] font-bold text-base transition duration-200 shadow-sm">
                    Daftar
                </a>
            </div>

            <!-- Feature pills -->
            <div class="flex flex-wrap gap-2 fade-up fade-up-d4">
                <span class="text-xs font-semibold px-3 py-1.5 rounded-full bg-white/70 text-[#4a4a7a] border border-[#e5e7eb]">📅 Jadwal Salat</span>
                <span class="text-xs font-semibold px-3 py-1.5 rounded-full bg-white/70 text-[#4a4a7a] border border-[#e5e7eb]">💰 Transparansi Keuangan</span>
                <span class="text-xs font-semibold px-3 py-1.5 rounded-full bg-white/70 text-[#4a4a7a] border border-[#e5e7eb]">📦 Inventaris</span>
                <span class="text-xs font-semibold px-3 py-1.5 rounded-full bg-white/70 text-[#4a4a7a] border border-[#e5e7eb]">🕌 Kegiatan Masjid</span>
            </div>
        </div>

        <!-- Right Mosque Illustration (Persis Figma + float animation) -->
        <div class="w-full lg:w-[48%] flex items-center justify-center hero-fade">
            <div class="relative w-full max-w-[540px] aspect-[540/560]">
                <!-- Lingkaran kuning kecil kiri bawah -->
                <img src="{{ asset('assets/landing/art-circle-yellow.svg') }}" alt=""
                    class="pointer-events-none select-none absolute left-[-4%] bottom-[2%] w-[28%] h-auto z-0 float-mid">

                <!-- Lingkaran outline kuning kanan atas -->
                <img src="{{ asset('assets/landing/art-circle-outline.svg') }}" alt=""
                    class="pointer-events-none select-none absolute right-[-4%] top-[-2%] w-[19%] h-auto z-0 float-slow" style="animation-delay:1s">

                <!-- Lingkaran utama ilustrasi masjid -->
                <div class="relative w-[86%] aspect-square mx-auto mt-[4%] z-10 float-slow">
                    <img src="{{ asset('assets/landing/art-mosque-bg.svg') }}" alt="" class="absolute inset-0 w-full h-full object-contain">
                    <div class="absolute inset-0 w-full h-full" style="-webkit-mask-image: url('{{ asset('assets/landing/art-mosque-mask.svg') }}'); mask-image: url('{{ asset('assets/landing/art-mosque-mask.svg') }}'); -webkit-mask-size: 100% 100%; mask-size: 100% 100%; -webkit-mask-repeat: no-repeat; mask-repeat: no-repeat;">
                        <img src="{{ asset('assets/landing/art-mosque.svg') }}" alt="Ilustrasi Masjid" class="w-full h-full object-cover object-top">
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer class="relative z-10 w-full max-w-[1440px] mx-auto px-6 sm:px-14 pb-6 pt-4 flex flex-col sm:flex-row items-center justify-between gap-2 text-xs text-[#4a4a7a]">
        <span id="landing-masjid-alamat">Surakarta, Jawa Tengah</span>
        <span>© {{ date('Y') }} <span id="landing-footer-name">IMPACT Masjid</span></span>
    </footer>
</div>
@endsection

@push('scripts')
<script>
    // Cek jika user sudah login, tampilkan tombol akses cepat ke portal/admin
    const user = getAuthUser();
    if (user) {
        const badge = document.getElementById('landing-session-badge');
        const link = document.getElementById('landing-session-link');
        badge.classList.remove('hidden');
        badge.classList.add('flex');
        link.href = user.role === 'admin' ? '/admin' : '/portal';
        link.textContent = user.role === 'admin' ? `Dashboard (${user.name}) →` : `Portal Jamaah (${user.name}) →`;
    }

    // Ambil nama dan alamat masjid dinamis dari API
    apiFetch('/jadwal-salat').then(res => {
        const m = res.data?.masjid;
        if (!m) return;
        if (m.nama_masjid) {
            document.getElementById('landing-masjid-name').textContent = m.nama_masjid;
            document.getElementById('landing-desc-name').textContent = m.nama_masjid;
            document.getElementById('landing-footer-name').textContent = m.nama_masjid;
        }
        if (m.alamat) {
            document.getElementById('landing-masjid-alamat').textContent = m.alamat;
        }
    }).catch(() => {});
</script>
@endpush
