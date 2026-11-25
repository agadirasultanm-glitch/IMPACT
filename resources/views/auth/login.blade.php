@extends('layouts.app')

@section('title', 'Masuk / Daftar — IMPACT Masjid')

@section('content')
<div id="auth-wrapper" class="min-h-screen flex flex-col lg:flex-row bg-[#f7f8ff]">
    <!-- Hero Panel (Jamaah: Coral di Kanan | Pengurus: Kuning di Kiri) -->
    <div id="hero-panel" class="relative lg:w-[54%] bg-[#ec3d56] text-white p-8 lg:p-14 flex flex-col justify-between overflow-hidden min-h-[300px] lg:min-h-screen transition-colors duration-500">
        <!-- Decorative circles -->
        <div id="hero-circle-1" class="absolute -bottom-24 -right-24 w-72 h-72 rounded-full bg-[#4e4b9f] opacity-95 pointer-events-none transition-all duration-500"></div>
        <div id="hero-circle-2" class="absolute -bottom-12 right-36 w-32 h-32 rounded-full bg-[#fec227] pointer-events-none transition-all duration-500 float-mid"></div>
        <!-- Extra decorative top-left -->
        <div class="absolute -top-16 -left-16 w-48 h-48 rounded-full bg-white/5 pointer-events-none float-slow"></div>

        <div class="relative z-10 flex items-center justify-between">
            <a href="/" class="text-xl lg:text-2xl font-extrabold flex items-center gap-2.5 group">
                <span id="hero-brand-dot" class="w-3.5 h-3.5 rounded-full bg-[#4e4b9f] inline-block transition-all duration-500 group-hover:scale-125"></span>
                <span id="brand-masjid-name">IMPACT Masjid</span>
            </a>
            <a href="/" class="text-xs sm:text-sm font-semibold bg-white/20 hover:bg-white/30 px-4 py-2 rounded-full transition btn-press">
                ← Beranda Awal
            </a>
        </div>

        <div class="relative z-10 max-w-md my-10 fade-up">
            <span id="hero-badge" class="inline-block bg-[#4e4b9f] text-white text-xs sm:text-sm font-semibold px-4 py-1.5 rounded-full mb-4">
                Portal Jamaah
            </span>
            <h2 id="hero-heading" class="text-3xl lg:text-4xl font-extrabold leading-tight mb-3">
                Selamat datang kembali
            </h2>
            <p id="hero-desc" class="text-white/90 text-sm sm:text-base leading-relaxed">
                Masuk untuk berinfaq, mendaftar kegiatan, dan meminjam inventaris masjid.
            </p>
        </div>

        <div class="relative z-10 text-xs text-white/80">
            © {{ date('Y') }} <span id="hero-footer-name">IMPACT Masjid</span>
        </div>
    </div>

    <!-- Form Panel -->
    <div class="lg:w-[46%] flex items-center justify-center p-6 sm:p-12 bg-[#f7f8ff]">
        <div class="w-full max-w-md space-y-6 fade-up fade-up-d1">
            <!-- Toggle Jamaah / Pengurus -->
            <div class="bg-[#ececec] p-1.5 rounded-2xl flex gap-1.5">
                <button type="button" id="tab-jamaah" onclick="switchRoleTab('jamaah')"
                    class="flex-1 py-2.5 rounded-xl font-semibold text-base transition-all duration-300 bg-[#ec3d56] text-white shadow-sm">
                    Jamaah
                </button>
                <button type="button" id="tab-pengurus" onclick="switchRoleTab('admin')"
                    class="flex-1 py-2.5 rounded-xl font-semibold text-base transition-all duration-300 text-[#0f0f3d] hover:bg-white/50">
                    Pengurus
                </button>
            </div>

            <!-- Login Form -->
            <div id="login-box" class="space-y-5">
                <div>
                    <h1 id="login-title" class="text-2xl font-bold text-[#0f0f3d]">Masuk Jamaah</h1>
                    <p id="login-subtitle" class="text-sm text-[#4a4a7a] mt-1">Masuk dengan akun yang sudah terdaftar.</p>
                </div>

                <form id="login-form" class="space-y-4">
                    <div>
                        <label class="block text-sm font-semibold text-[#0f0f3d] mb-1.5">Email</label>
                        <input type="email" id="login-email" required placeholder="nama@email.com"
                            class="w-full px-4 py-3 rounded-xl bg-white border border-[#c9ccef] focus:outline-none focus:ring-2 focus:ring-[#ec3d56] focus:border-transparent transition">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-[#0f0f3d] mb-1.5">Password</label>
                        <div class="relative">
                            <input type="password" id="login-password" required placeholder="Masukkan password"
                                class="w-full px-4 py-3 rounded-xl bg-white border border-[#c9ccef] focus:outline-none focus:ring-2 focus:ring-[#ec3d56] focus:border-transparent transition pr-11">
                            <button type="button" onclick="togglePwd('login-password', this)"
                                class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600 text-xs font-bold px-1">
                                👁
                            </button>
                        </div>
                    </div>
                    <div class="flex items-center justify-between text-xs text-[#4a4a7a]">
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="checkbox" class="rounded border-gray-300 accent-[#ec3d56]"> Ingat saya
                        </label>
                        <span class="font-semibold text-[#0f0f3d]">Lupa password?</span>
                    </div>
                    <button type="submit" id="login-submit-btn"
                        class="btn-press w-full py-3.5 rounded-xl bg-[#e5e7eb] hover:bg-[#ec3d56] hover:text-white text-[#0f0f3d] font-bold text-base transition duration-200 flex items-center justify-center gap-2">
                        <span id="login-btn-text">Masuk</span>
                        <span id="login-btn-spin" class="hidden spin-loader" style="border-top-color:#ec3d56;border-color:rgba(0,0,0,0.15)"></span>
                    </button>
                </form>

                <!-- Quick Demo Credentials -->
                <div class="p-3.5 rounded-xl bg-white border border-[#e6e8f2] text-xs space-y-2">
                    <div class="font-bold text-[#0f0f3d]">Akun Demo Cepat (Klik untuk isi):</div>
                    <div class="flex flex-wrap gap-2">
                        <button type="button" onclick="fillDemo('ahmad.fauzi@impact.local', 'Jamaah123!', 'jamaah')"
                            class="btn-press px-3 py-1.5 rounded-lg bg-[#f6f7fa] border border-gray-200 hover:border-[#ec3d56] font-semibold text-[#ec3d56] transition">
                            Jamaah (Ahmad)
                        </button>
                        <button type="button" onclick="fillDemo('admin@impact.local', 'Admin123!', 'admin')"
                            class="btn-press px-3 py-1.5 rounded-lg bg-[#f6f7fa] border border-gray-200 hover:border-[#fec227] font-semibold text-[#e6a600] transition">
                            Pengurus (Admin)
                        </button>
                    </div>
                </div>

                <div id="jamaah-register-prompt" class="text-center text-sm text-[#4a4a7a]">
                    Belum punya akun?
                    <button type="button" onclick="toggleRegister(true)" class="font-bold text-[#0f0f3d] hover:underline">
                        Daftar sekarang
                    </button>
                </div>
                <div id="admin-note-prompt" class="hidden text-center text-sm text-[#4a4a7a]">
                    Akun pengurus dibuat oleh admin masjid.
                </div>
            </div>

            <!-- Register Form (Khusus Jamaah) -->
            <div id="register-box" class="hidden space-y-4">
                <div>
                    <h1 class="text-2xl font-bold text-[#0f0f3d]">Daftar Akun Jamaah</h1>
                    <p class="text-sm text-[#4a4a7a] mt-1">Buat akun baru untuk berinfaq dan meminjam inventaris masjid.</p>
                </div>
                <form id="register-form" class="space-y-3.5">
                    <div>
                        <label class="block text-sm font-semibold text-[#0f0f3d] mb-1">Nama Lengkap</label>
                        <input type="text" id="reg-name" required placeholder="Nama lengkap"
                            class="w-full px-4 py-2.5 rounded-xl bg-white border border-[#c9ccef] focus:outline-none focus:ring-2 focus:ring-[#ec3d56] focus:border-transparent transition">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-[#0f0f3d] mb-1">Email</label>
                        <input type="email" id="reg-email" required placeholder="nama@email.com"
                            class="w-full px-4 py-2.5 rounded-xl bg-white border border-[#c9ccef] focus:outline-none focus:ring-2 focus:ring-[#ec3d56] focus:border-transparent transition">
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block text-sm font-semibold text-[#0f0f3d] mb-1">Password</label>
                            <input type="password" id="reg-password" required minlength="8" placeholder="Min. 8 karakter"
                                class="w-full px-4 py-2.5 rounded-xl bg-white border border-[#c9ccef] focus:outline-none focus:ring-2 focus:ring-[#ec3d56] focus:border-transparent transition">
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-[#0f0f3d] mb-1">Konfirmasi Password</label>
                            <input type="password" id="reg-password-confirm" required minlength="8" placeholder="Ulangi password"
                                class="w-full px-4 py-2.5 rounded-xl bg-white border border-[#c9ccef] focus:outline-none focus:ring-2 focus:ring-[#ec3d56] focus:border-transparent transition">
                        </div>
                    </div>
                    <button type="submit"
                        class="btn-press w-full py-3 rounded-xl bg-[#ec3d56] hover:opacity-95 text-white font-bold text-base transition">
                        Daftar Sekarang
                    </button>
                </form>
                <div class="text-center text-sm text-[#4a4a7a]">
                    Sudah punya akun?
                    <button type="button" onclick="toggleRegister(false)" class="font-bold text-[#0f0f3d] hover:underline">
                        Masuk di sini
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function togglePwd(inputId, btn) {
        const inp = document.getElementById(inputId);
        if (inp.type === 'password') { inp.type = 'text'; btn.textContent = '🙈'; }
        else { inp.type = 'password'; btn.textContent = '👁'; }
    }

    let currentTab = 'jamaah';

    function switchRoleTab(role) {
        currentTab = role;
        toggleRegister(false);

        const wrapper = document.getElementById('auth-wrapper');
        const heroPanel = document.getElementById('hero-panel');
        const c2 = document.getElementById('hero-circle-2');
        const dot = document.getElementById('hero-brand-dot');
        const tabJ = document.getElementById('tab-jamaah');
        const tabP = document.getElementById('tab-pengurus');
        const badge = document.getElementById('hero-badge');
        const heading = document.getElementById('hero-heading');
        const desc = document.getElementById('hero-desc');
        const title = document.getElementById('login-title');
        const sub = document.getElementById('login-subtitle');
        const btn = document.getElementById('login-submit-btn');
        const txt = document.getElementById('login-btn-text');
        const regPrompt = document.getElementById('jamaah-register-prompt');
        const adminNote = document.getElementById('admin-note-prompt');

        if (role === 'admin') {
            // Hero Kuning di Kiri, Form di Kanan (Persis Figma Admin Login)
            wrapper.className = 'min-h-screen flex flex-col lg:flex-row bg-[#f7f8ff]';
            heroPanel.className = 'relative lg:w-[54%] bg-[#fec227] text-white p-8 lg:p-14 flex flex-col justify-between overflow-hidden min-h-[300px] lg:min-h-screen transition-colors duration-500';
            c2.className = 'absolute -bottom-12 right-36 w-32 h-32 rounded-full bg-[#ec3d56] pointer-events-none transition-all duration-500 float-mid';
            dot.className = 'w-3.5 h-3.5 rounded-full bg-[#ec3d56] inline-block transition-all duration-500';

            tabP.className = 'flex-1 py-2.5 rounded-xl font-semibold text-base transition-all duration-300 bg-[#fec227] text-white shadow-sm';
            tabJ.className = 'flex-1 py-2.5 rounded-xl font-semibold text-base transition-all duration-300 text-[#0f0f3d] hover:bg-white/50';
            badge.textContent = 'Portal Admin / Pengurus';
            heading.textContent = 'Kelola masjid dengan lebih mudah';
            desc.textContent = 'Akses keuangan, kegiatan, inventaris, jadwal petugas, dan pengumuman.';
            title.textContent = 'Masuk Pengurus';
            sub.textContent = 'Khusus akun dengan role admin.';
            if (txt) txt.textContent = 'Masuk sebagai Pengurus';
            btn.className = 'btn-press w-full py-3.5 rounded-xl bg-[#fec227] hover:bg-[#e6a600] text-white font-bold text-base transition duration-200 flex items-center justify-center gap-2';
            regPrompt.classList.add('hidden');
            adminNote.classList.remove('hidden');
        } else {
            // Form di Kiri, Hero Coral di Kanan (Persis Figma Jamaah Login)
            wrapper.className = 'min-h-screen flex flex-col lg:flex-row-reverse bg-[#f7f8ff]';
            heroPanel.className = 'relative lg:w-[54%] bg-[#ec3d56] text-white p-8 lg:p-14 flex flex-col justify-between overflow-hidden min-h-[300px] lg:min-h-screen transition-colors duration-500';
            c2.className = 'absolute -bottom-12 right-36 w-32 h-32 rounded-full bg-[#fec227] pointer-events-none transition-all duration-500 float-mid';
            dot.className = 'w-3.5 h-3.5 rounded-full bg-[#4e4b9f] inline-block transition-all duration-500';

            tabJ.className = 'flex-1 py-2.5 rounded-xl font-semibold text-base transition-all duration-300 bg-[#ec3d56] text-white shadow-sm';
            tabP.className = 'flex-1 py-2.5 rounded-xl font-semibold text-base transition-all duration-300 text-[#0f0f3d] hover:bg-white/50';
            badge.textContent = 'Portal Jamaah';
            heading.textContent = 'Selamat datang kembali';
            desc.textContent = 'Masuk untuk berinfaq, mendaftar kegiatan, dan meminjam inventaris masjid.';
            title.textContent = 'Masuk Jamaah';
            sub.textContent = 'Masuk dengan akun yang sudah terdaftar.';
            if (txt) txt.textContent = 'Masuk';
            btn.className = 'btn-press w-full py-3.5 rounded-xl bg-[#ec3d56] hover:opacity-95 text-white font-bold text-base transition duration-200 flex items-center justify-center gap-2';
            regPrompt.classList.remove('hidden');
            adminNote.classList.add('hidden');
        }
    }

    function toggleRegister(show) {
        document.getElementById('login-box').classList.toggle('hidden', show);
        document.getElementById('register-box').classList.toggle('hidden', !show);
    }

    function fillDemo(email, password, role) {
        switchRoleTab(role);
        document.getElementById('login-email').value = email;
        document.getElementById('login-password').value = password;
    }

    document.getElementById('login-form').addEventListener('submit', async (e) => {
        e.preventDefault();
        const btn = document.getElementById('login-submit-btn');
        const txt = document.getElementById('login-btn-text');
        const spin = document.getElementById('login-btn-spin');
        btn.disabled = true;
        txt.textContent = 'Memuat...';
        spin.classList.remove('hidden');
        try {
            const res = await apiFetch('/auth/login', {
                method: 'POST',
                body: JSON.stringify({
                    email: document.getElementById('login-email').value,
                    password: document.getElementById('login-password').value,
                })
            });
            setAuth(res.data.token, res.data.user);
            showToast('Login berhasil! Mengalihkan...');
            setTimeout(() => {
                window.location.href = res.data.role === 'admin' ? '/admin' : '/portal';
            }, 500);
        } catch (err) {
            showToast(err.message, 'error');
            btn.disabled = false;
            if (txt) txt.textContent = currentTab === 'admin' ? 'Masuk sebagai Pengurus' : 'Masuk';
            if (spin) spin.classList.add('hidden');
        }
    });

    document.getElementById('register-form').addEventListener('submit', async (e) => {
        e.preventDefault();
        try {
            const res = await apiFetch('/auth/register', {
                method: 'POST',
                body: JSON.stringify({
                    name: document.getElementById('reg-name').value,
                    email: document.getElementById('reg-email').value,
                    password: document.getElementById('reg-password').value,
                    password_confirmation: document.getElementById('reg-password-confirm').value,
                })
            });
            setAuth(res.data.token, res.data.user);
            showToast('Registrasi berhasil! Selamat datang.');
            setTimeout(() => { window.location.href = '/portal'; }, 600);
        } catch (err) {
            const detail = err.errors ? Object.values(err.errors).flat().join(', ') : err.message;
            showToast(detail, 'error');
        }
    });

    // Default state: Jamaah (Form Kiri, Hero Coral Kanan)
    switchRoleTab('jamaah');
    if (window.location.pathname === '/register') {
        toggleRegister(true);
    }

    // Load nama masjid di header
    apiFetch('/jadwal-salat').then(res => {
        if (res.data?.masjid?.nama_masjid) {
            document.getElementById('brand-masjid-name').textContent = res.data.masjid.nama_masjid;
            document.getElementById('hero-footer-name').textContent = res.data.masjid.nama_masjid;
        }
    }).catch(() => {});
</script>
@endpush
