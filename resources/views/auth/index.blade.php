<x-layouts.guest title="Masuk - EduSpace">
    <div x-data="authCard()" x-cloak class="w-full flex items-center justify-center min-h-screen">

        {{-- Auth Container --}}
        <div class="neo-card" id="auth-wrapper" :class="{ 'is-switching': transitioning }">

            {{-- Panel wrapper: hanya satu panel yang di-render pada satu waktu --}}
            <div id="panel-root">

                {{-- ═══════════ LOGIN PANEL ═══════════ --}}
                <div x-show="activePanel === 'login'" class="panel-content" style="display:none">
                    <div class="text-center mb-8">
                        <h1 class="auth-heading">Selamat Datang</h1>
                        <p class="auth-sub">Masuk ke akun EduSpace Anda</p>
                    </div>

                    <form method="POST" action="{{ route('login.process') }}" class="space-y-4" @submit="handleLoginSubmit($event)">
                        @csrf

                        <div class="field-group">
                            <label for="login-email" class="neo-label">Email</label>
                            <div class="neo-input-wrap" :class="{ 'is-error': loginErrors.email, 'is-valid': login.email && !loginErrors.email }">
                                <svg class="input-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,12 2,6"/></svg>
                                <input type="email" name="email" id="login-email"
                                    x-model="login.email"
                                    @input.debounce.400ms="validateLogin('email')"
                                    @blur="validateLogin('email')"
                                    class="neo-input"
                                    placeholder="nama@email.com"
                                    value="{{ old('email', '') }}">
                                <span class="valid-check" x-show="login.email && !loginErrors.email">✓</span>
                            </div>
                            <p x-show="loginErrors.email" x-text="loginErrors.email" class="field-error"></p>
                            @error('email')<p class="field-error">{{ $message }}</p>@enderror
                        </div>

                        <div class="field-group">
                            <label for="login-password" class="neo-label">Password</label>
                            <div class="neo-input-wrap" :class="{ 'is-error': loginErrors.password, 'is-valid': login.password && !loginErrors.password }">
                                <svg class="input-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                                <input type="password" name="password" id="login-password"
                                    x-model="login.password"
                                    @input.debounce.400ms="validateLogin('password')"
                                    @blur="validateLogin('password')"
                                    class="neo-input"
                                    placeholder="••••••••">
                                <span class="valid-check" x-show="login.password && !loginErrors.password">✓</span>
                            </div>
                            <p x-show="loginErrors.password" x-text="loginErrors.password" class="field-error"></p>
                            @error('password')<p class="field-error">{{ $message }}</p>@enderror
                        </div>

                        <button type="submit" class="neo-btn-primary w-full">
                            <span>Masuk</span>
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="btn-arrow"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                        </button>
                    </form>

                    <div class="neo-divider my-5"><span>atau</span></div>

                    <a href="{{ route('auth.google') }}" class="neo-btn-google w-full">
                        <svg class="w-5 h-5 flex-shrink-0" viewBox="0 0 24 24"><path d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92a5.06 5.06 0 0 1-2.2 3.32v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.1z" fill="#4285F4"/><path d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z" fill="#34A853"/><path d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z" fill="#FBBC05"/><path d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z" fill="#EA4335"/></svg>
                        Masuk dengan Google
                    </a>

                    <p class="text-center text-sm mt-5" style="color: var(--text-muted);">
                        Belum punya akun?
                        <button type="button" @click="switchTo('register')" class="neo-link">Daftar sekarang</button>
                    </p>
                </div>

                {{-- ═══════════ REGISTER PANEL ═══════════ --}}
                <div x-show="activePanel === 'register'" class="panel-content" style="display:none">
                    <div class="text-center mb-8">
                        <h1 class="auth-heading">Buat Akun Baru</h1>
                        <p class="auth-sub">Bergabung dengan komunitas EduSpace</p>
                    </div>

                    <form method="POST" action="{{ route('register.process') }}" class="space-y-4" @submit="handleRegisterSubmit($event)">
                        @csrf

                        <div class="field-group">
                            <label for="reg-name" class="neo-label">Nama Lengkap</label>
                            <div class="neo-input-wrap" :class="{ 'is-error': registerErrors.name, 'is-valid': register.name && !registerErrors.name }">
                                <svg class="input-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                                <input type="text" name="name" id="reg-name"
                                    x-model="register.name"
                                    @input.debounce.400ms="validateRegister('name')"
                                    @blur="validateRegister('name')"
                                    class="neo-input"
                                    placeholder="Nama lengkap Anda">
                                <span class="valid-check" x-show="register.name && !registerErrors.name">✓</span>
                            </div>
                            <p x-show="registerErrors.name" x-text="registerErrors.name" class="field-error"></p>
                        </div>

                        <div class="field-group">
                            <label for="reg-email" class="neo-label">Email</label>
                            <div class="neo-input-wrap" :class="{ 'is-error': registerErrors.email, 'is-valid': register.email && !registerErrors.email }">
                                <svg class="input-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,12 2,6"/></svg>
                                <input type="email" name="email" id="reg-email"
                                    x-model="register.email"
                                    @input.debounce.400ms="validateRegister('email')"
                                    @blur="validateRegister('email')"
                                    class="neo-input"
                                    placeholder="nama@email.com">
                                <span class="valid-check" x-show="register.email && !registerErrors.email">✓</span>
                            </div>
                            <p x-show="registerErrors.email" x-text="registerErrors.email" class="field-error"></p>
                        </div>

                        <div class="field-group">
                            <label for="reg-password" class="neo-label">Password</label>
                            <div class="neo-input-wrap" :class="{ 'is-error': registerErrors.password, 'is-valid': register.password && !registerErrors.password }">
                                <svg class="input-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                                <input type="password" name="password" id="reg-password"
                                    x-model="register.password"
                                    @input.debounce.400ms="validateRegister('password')"
                                    @blur="validateRegister('password')"
                                    class="neo-input"
                                    placeholder="Minimal 8 karakter">
                                <span class="valid-check" x-show="register.password && !registerErrors.password">✓</span>
                            </div>
                            <p x-show="registerErrors.password" x-text="registerErrors.password" class="field-error"></p>
                        </div>

                        <div class="field-group">
                            <label for="reg-password-confirm" class="neo-label">Konfirmasi Password</label>
                            <div class="neo-input-wrap" :class="{ 'is-error': registerErrors.password_confirmation, 'is-valid': register.password_confirmation && !registerErrors.password_confirmation }">
                                <svg class="input-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                                <input type="password" name="password_confirmation" id="reg-password-confirm"
                                    x-model="register.password_confirmation"
                                    @input.debounce.400ms="validateRegister('password_confirmation')"
                                    @blur="validateRegister('password_confirmation')"
                                    class="neo-input"
                                    placeholder="Ulangi password">
                                <span class="valid-check" x-show="register.password_confirmation && !registerErrors.password_confirmation">✓</span>
                            </div>
                            <p x-show="registerErrors.password_confirmation" x-text="registerErrors.password_confirmation" class="field-error"></p>
                        </div>

                        <button type="submit" class="neo-btn-primary w-full">
                            <span>Buat Akun</span>
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="btn-arrow"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                        </button>
                    </form>

                    <div class="neo-divider my-5"><span>atau</span></div>

                    <a href="{{ route('auth.google') }}" class="neo-btn-google w-full">
                        <svg class="w-5 h-5 flex-shrink-0" viewBox="0 0 24 24"><path d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92a5.06 5.06 0 0 1-2.2 3.32v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.1z" fill="#4285F4"/><path d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z" fill="#34A853"/><path d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z" fill="#FBBC05"/><path d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z" fill="#EA4335"/></svg>
                        Daftar dengan Google
                    </a>

                    <p class="text-center text-sm mt-5" style="color: var(--text-muted);">
                        Sudah punya akun?
                        <button type="button" @click="switchTo('login')" class="neo-link">Masuk di sini</button>
                    </p>
                </div>

            </div>{{-- end panel-root --}}
        </div>{{-- end neo-card --}}
    </div>

    <style>
        /* ── Card ── */
        .neo-card {
            background: var(--bg);
            border-radius: 32px;
            padding: 48px 44px;
            width: 428px;
            max-width: calc(100vw - 32px);
            box-shadow:
                12px 12px 30px var(--shadow-dark),
                -12px -12px 30px var(--shadow-light),
                inset 0 0 0 1px rgba(255,255,255,0.5);
            transition: box-shadow 0.4s ease, height 0.4s ease;
            position: relative;
            overflow: hidden;
        }

        /* Shadow expand saat switch */
        .neo-card.is-switching {
            box-shadow:
                16px 16px 40px var(--shadow-dark),
                -16px -16px 40px var(--shadow-light),
                0 0 0 3px rgba(203,185,164,0.25),
                inset 0 0 0 1px rgba(255,255,255,0.6);
        }

        /* ── Panel Transitions ── */
        /*
            Logika: Alpine mengontrol x-show pada masing-masing panel.
            Kita pakai CSS animation class yang ditambah via JS (lihat script).
            x-show akan hide/show; animasi ditambah saat panel masuk/keluar.
        */
        .panel-content {
            width: 100%;
        }

        /* Kelas animasi yang di-inject via JS */
        .anim-enter {
            animation: panelIn 0.4s cubic-bezier(0.4, 0, 0.2, 1) both;
        }
        .anim-leave {
            animation: panelOut 0.3s ease both;
        }
        .anim-ready {
            opacity: 0 !important;
            transform: translateY(14px) !important;
        }

        @keyframes panelIn {
            from { opacity: 0; transform: translateY(14px); }
            to   { opacity: 1; transform: translateY(0); }
        }
        @keyframes panelOut {
            from { opacity: 1; transform: translateY(0); }
            to   { opacity: 0; transform: translateY(-10px); }
        }

        .icon-letter {
            color: #fff;
            font-size: 27px;
            font-weight: 800;
            letter-spacing: -1px;
        }

        /* ── Typography ── */
        .auth-heading {
            font-size: 25px;
            font-weight: 700;
            color: var(--text-main);
            letter-spacing: -0.4px;
            margin: 0;
        }

        .auth-sub {
            font-size: 13.5px;
            color: var(--text-muted);
            margin: 6px 0 0;
        }

        /* ── Field Error ── */
        .field-error {
            color: #c47070;
            font-size: 11.5px;
            margin: 4px 0 0 3px;
            min-height: 16px;
        }
        
        /* ── Input Icons & Checks ── */
        .input-icon {
            width: 17px;
            height: 17px;
            color: var(--text-sub);
            margin-left: 15px;
            flex-shrink: 0;
        }
        
        .valid-check {
            color: #8aad8a;
            font-size: 13px;
            font-weight: 700;
            margin-right: 13px;
            flex-shrink: 0;
        }

        /* ── Responsive ── */
        @media (max-width: 500px) {
            .neo-card {
                padding: 36px 26px;
                border-radius: 24px;
            }
        }
    </style>

    <script>
        function authCard() {
            return {
                /**
                 * FIX: Gunakan satu properti `activePanel` ('login' | 'register').
                 * Tidak ada dua boolean yang bisa konflik — hanya satu panel
                 * yang pernah x-show=true pada satu waktu.
                 */
                activePanel: '{{ $errors->has("name") ? "register" : "login" }}',
                transitioning: false,

                init() {
                    this.updateBodyScroll(this.activePanel);
                },

                updateBodyScroll(panel) {
                    if (panel === 'login') {
                        document.body.style.overflowY = 'hidden';
                        document.body.style.height = '100vh';
                    } else {
                        document.body.style.overflowY = 'auto';
                        document.body.style.height = 'auto';
                        document.body.style.minHeight = '100vh';
                    }
                },

                login: { email: '{{ old("email", "") }}', password: '' },
                loginErrors: { email: '', password: '' },

                register: { name: '', email: '', password: '', password_confirmation: '' },
                registerErrors: { name: '', email: '', password: '', password_confirmation: '' },

                switchTo(target) {
                    if (this.transitioning || target === this.activePanel) return;
                    this.transitioning = true;

                    const card = document.getElementById('auth-wrapper');

                    /* 1. Tambah kelas ring expand ke card */
                    card.classList.add('is-switching');

                    // Kunci tinggi card saat ini sebelum panel diganti
                    // Matikan transisi saat mengunci awal agar tidak glitch
                    card.style.transition = 'none';
                    const currentHeight = card.offsetHeight;
                    card.style.height = currentHeight + 'px';
                    card.offsetHeight; // force reflow
                    card.style.transition = ''; // kembalikan transisi

                    const panels = document.querySelectorAll('#panel-root .panel-content');
                    panels.forEach(p => {
                        p.classList.remove('anim-leave', 'anim-enter', 'anim-ready');
                        if (p.style.display !== 'none') {
                            p.classList.add('anim-leave');
                        }
                    });

                    /* 3. Setelah animasi leave selesai (~300ms) */
                    setTimeout(() => {
                        this.activePanel = target;
                        this.updateBodyScroll(target);
                        card.classList.remove('is-switching');

                        /* 4. Mulai proses ekspansi tinggi card */
                        this.$nextTick(() => {
                            // Matikan transisi saat mengukur
                            card.style.transition = 'none';
                            card.style.height = 'auto';
                            const newHeight = card.offsetHeight;
                            
                            // Kembalikan ke tinggi lama
                            card.style.height = currentHeight + 'px';

                            const newPanels = document.querySelectorAll('#panel-root .panel-content');
                            newPanels.forEach(p => {
                                // Gunakan pengecekan eksplisit ke nama panel (target)
                                if (p.getAttribute('x-show').includes(target)) {
                                    p.classList.remove('anim-leave', 'anim-enter');
                                    // Beri class anim-ready (transparan & pos di bawah) selama card expand
                                    p.classList.add('anim-ready');
                                }
                            });

                            // Force reflow agar browser mendaftarkan tinggi lama tanpa transisi
                            card.offsetHeight;
                            
                            // Gunakan requestAnimationFrame untuk memastikan browser melakukan paint 
                            // pada tinggi lama sebelum memulai transisi ke tinggi baru
                            requestAnimationFrame(() => {
                                // Nyalakan transisi kembali secara eksplisit
                                card.style.transition = 'height 0.35s ease, box-shadow 0.4s ease';
                                
                                // Mulai transisi tinggi ke tinggi konten baru
                                card.style.height = newHeight + 'px';

                                /* 5. Setelah expand tinggi selesai (~350ms), baru lakukan Fade In */
                                setTimeout(() => {
                                    // Saat melepas inline height, matikan transisi sesaat
                                    card.style.transition = 'none';
                                    card.style.height = 'auto'; 
                                    card.offsetHeight; // force reflow
                                    card.style.transition = ''; // kembalikan ke transisi bawaan CSS

                                    newPanels.forEach(p => {
                                        if (p.getAttribute('x-show').includes(target)) {
                                            p.classList.remove('anim-ready');
                                            p.classList.add('anim-enter'); // Fade in dimulai
                                        }
                                    });

                                    /* 6. Setelah Fade in selesai (~400ms), transisi tuntas */
                                    setTimeout(() => {
                                        this.transitioning = false;
                                    }, 400); 

                                }, 350); // Waktu yang dibutuhkan untuk transisi tinggi
                            });
                        }); // Memastikan Alpine selesai update DOM menggunakan $nextTick
                    }, 300); // Menyesuaikan animasi panelOut 0.3s
                },

                async validateLogin(field) {
                    const value = this.login[field];
                    if (!value) {
                        this.loginErrors[field] = field === 'email' ? 'Email wajib diisi.' : 'Password wajib diisi.';
                        return;
                    }
                    if (field === 'email' && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(value)) {
                        this.loginErrors[field] = 'Format email tidak valid.';
                        return;
                    }
                    this.loginErrors[field] = '';
                },

                async validateRegister(field) {
                    const value = this.register[field];

                    if (field === 'password_confirmation') {
                        if (!value) { this.registerErrors[field] = 'Konfirmasi password wajib diisi.'; return; }
                        if (value !== this.register.password) { this.registerErrors[field] = 'Konfirmasi password tidak cocok.'; return; }
                        this.registerErrors[field] = '';
                        return;
                    }

                    if (!value) {
                        const labels = { name: 'Nama', email: 'Email', password: 'Password' };
                        this.registerErrors[field] = `${labels[field]} wajib diisi.`;
                        return;
                    }

                    if (field === 'email' && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(value)) {
                        this.registerErrors[field] = 'Format email tidak valid.';
                        return;
                    }

                    if (field === 'password' && value.length < 8) {
                        this.registerErrors[field] = 'Password minimal 8 karakter.';
                        return;
                    }

                    if (field === 'email') {
                        try {
                            const res = await fetch('{{ route("auth.validate") }}', {
                                method: 'POST',
                                headers: {
                                    'Content-Type': 'application/json',
                                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                    'Accept': 'application/json',
                                },
                                body: JSON.stringify({ field, value, isRegister: true }),
                            });
                            const data = await res.json();
                            if (!data.valid) { this.registerErrors[field] = data.message; return; }
                        } catch (e) {}
                    }

                    this.registerErrors[field] = '';

                    if (field === 'password' && this.register.password_confirmation) {
                        this.validateRegister('password_confirmation');
                    }
                },

                handleLoginSubmit(e) {
                    let hasError = false;
                    if (!this.login.email) { this.loginErrors.email = 'Email wajib diisi.'; hasError = true; }
                    if (!this.login.password) { this.loginErrors.password = 'Password wajib diisi.'; hasError = true; }
                    if (hasError) e.preventDefault();
                },

                handleRegisterSubmit(e) {
                    let hasError = false;
                    if (!this.register.name) { this.registerErrors.name = 'Nama wajib diisi.'; hasError = true; }
                    if (!this.register.email) { this.registerErrors.email = 'Email wajib diisi.'; hasError = true; }
                    if (!this.register.password) { this.registerErrors.password = 'Password wajib diisi.'; hasError = true; }
                    if (this.register.password && this.register.password.length < 8) { this.registerErrors.password = 'Password minimal 8 karakter.'; hasError = true; }
                    if (this.register.password !== this.register.password_confirmation) { this.registerErrors.password_confirmation = 'Konfirmasi password tidak cocok.'; hasError = true; }
                    if (hasError) e.preventDefault();
                },
            };
        }
    </script>
</x-layouts.guest>