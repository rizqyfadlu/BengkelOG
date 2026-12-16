<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk | Bengkel OG</title>
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('favicon.png') }}">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        .og-eye-btn .pupil { transition: transform 0.35s cubic-bezier(0.34, 1.56, 0.64, 1), fill 0.25s ease; transform-origin: 12px 12px; }
        .og-eye-btn.peeking .pupil { transform: scale(1.35) rotate(135deg); fill: #D97706; }
        .og-eye-btn .lid { transition: opacity 0.2s ease, transform 0.25s ease; transform-origin: 12px 12px; }
        .og-eye-btn.peeking .lid { opacity: 0; transform: scaleY(0.2); }
    </style>
</head>
<body class="flex min-h-screen items-center justify-center bg-[#F5F5F4] p-4 font-['Inter'] text-[#18181B] antialiased">
    <div class="relative w-full max-w-md rounded-2xl border border-[#E5E7EB] bg-white p-6 md:p-8 shadow-sm">
        <a href="{{ route('home') }}" aria-label="Tutup" class="absolute right-5 top-5 text-[#71717A] hover:text-[#18181B]">
            <svg class="size-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </a>

        <a href="{{ route('home') }}" class="inline-flex items-center gap-2.5">
            <svg width="32" height="32" viewBox="0 0 32 32" fill="none">
                <rect width="32" height="32" rx="7" fill="#18181B" />
                <path d="M7.5 21a8.5 8.5 0 1 1 17 0" stroke="#FFFFFF" stroke-width="2" stroke-linecap="round" />
                <path d="M16 21l5-6.2" stroke="#D97706" stroke-width="2.4" stroke-linecap="round" />
                <circle cx="16" cy="21" r="1.8" fill="#D97706" />
            </svg>
            <span class="text-lg font-bold tracking-tight">Bengkel <span class="text-[#D97706]">OG</span></span>
        </a>

        <h1 class="mt-5 text-2xl font-bold tracking-tight">Masuk ke Garasi Anda</h1>
        <p class="mt-1 text-sm text-[#71717A]">Pantau jadwal servis motor & mobil secara berkala.</p>

        <!-- Tab Switcher Masuk | Daftar -->
        <div class="mt-5 grid grid-cols-2 rounded-xl bg-[#F5F5F4] p-1 text-sm font-medium">
            <span class="rounded-lg bg-white py-2 text-center font-semibold text-[#18181B] shadow-sm">Masuk</span>
            <a href="{{ route('register') }}" class="rounded-lg py-2 text-center text-[#71717A] hover:text-[#18181B]">Daftar</a>
        </div>

        @if(session('success'))
            <div class="mt-4 rounded-lg border border-green-200 bg-green-50 p-3 text-xs font-medium text-green-700">{{ session('success') }}</div>
        @endif
        @if($errors->any())
            <div id="serverErrorBox" class="mt-4 rounded-lg border border-red-200 bg-red-50 p-3 text-xs font-medium text-red-600">{{ $errors->first() }}</div>
        @endif
        <div id="loginLockBox" class="mt-4 hidden rounded-lg border border-red-200 bg-red-50 p-3 text-xs font-medium text-red-600"></div>

        <form id="loginForm" method="POST" action="{{ route('login') }}" class="mt-5 space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-semibold text-[#18181B]">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" required
                    placeholder="nama@gmail.com"
                    class="mt-1.5 w-full rounded-xl border border-[#D4D4D8] px-3.5 py-2.5 text-sm placeholder-[#A1A1AA] outline-none focus:border-[#D97706]">
            </div>
            <div>
                <label class="block text-xs font-semibold text-[#18181B]">Kata sandi</label>
                <div class="relative mt-1.5">
                    <input type="password" id="loginPassword" name="password" required
                        placeholder="Masukkan kata sandi"
                        class="w-full rounded-xl border border-[#D4D4D8] py-2.5 pl-3.5 pr-11 text-sm placeholder-[#A1A1AA] outline-none focus:border-[#D97706]">
                    <!-- Tombol Lensa Speedometer Bengkel OG -->
                    <button type="button" onclick="toggleOgEye('loginPassword', this)"
                        title="Intip / Sembunyikan Kata Sandi"
                        class="og-eye-btn absolute inset-y-0 right-1.5 my-auto flex size-8 items-center justify-center rounded-lg text-[#71717A] transition-colors hover:bg-[#F5F5F4] hover:text-[#18181B]">
                        <svg class="size-5" viewBox="0 0 24 24" fill="none">
                            <path d="M2.5 12C4.8 7.5 8.2 5.5 12 5.5C15.8 5.5 19.2 7.5 21.5 12C19.2 16.5 15.8 18.5 12 18.5C8.2 18.5 4.8 16.5 2.5 12Z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/>
                            <circle class="pupil" cx="12" cy="12" r="2.7" fill="#18181B"/>
                            <path d="M12 12L14.2 9.8" stroke="#D97706" stroke-width="1.6" stroke-linecap="round"/>
                            <path class="lid" d="M4 20L20 4" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
                        </svg>
                    </button>
                </div>

                <div class="mt-2.5 flex items-center justify-between">
                    <div class="flex items-center gap-1.5">
                        <label class="inline-flex cursor-pointer items-center gap-2 text-xs text-[#3F3F46] select-none">
                            <input type="checkbox" name="remember" value="1" {{ old('remember') ? 'checked' : '' }}
                                class="size-3.5 rounded border-[#D4D4D8] accent-[#D97706]">
                            <span>Tetap login</span>
                        </label>

                        <!-- Ikon (?) dengan Balon Info saat Disentuh Mouse -->
                        <div class="group relative inline-flex items-center">
                            <button type="button" aria-label="Info Tetap Login"
                                class="grid size-4 place-items-center rounded-full border border-[#A1A1AA] text-[10px] font-bold text-[#71717A] transition-colors group-hover:border-[#D97706] group-hover:text-[#D97706] focus:outline-none">
                                ?
                            </button>
                            <div class="pointer-events-none invisible absolute left-1/2 top-full z-30 mt-2.5 w-64 -translate-x-1/2 rounded-xl border border-[#E5E7EB] bg-white p-3.5 text-xs leading-relaxed text-[#3F3F46] opacity-0 shadow-lg transition-all duration-150 group-hover:visible group-hover:opacity-100 group-focus-within:visible group-focus-within:opacity-100">
                                <div class="absolute -top-1.5 left-1/2 size-3 -translate-x-1/2 rotate-45 border-l border-t border-[#E5E7EB] bg-white"></div>
                                Jika dipilih, kamu akan tetap login di website <strong class="font-semibold text-[#18181B]">Bengkel OG</strong> setelah menutup tab browser.
                            </div>
                        </div>
                    </div>

                    <a href="{{ route('password.request') }}" class="text-xs font-medium text-[#D97706] hover:underline">Lupa kata sandi?</a>
                </div>
            </div>
            <button type="submit" id="btnLoginSubmit" class="w-full rounded-xl bg-[#D97706] py-3 text-sm font-semibold text-white transition-colors hover:bg-[#B45309]">
                Masuk
            </button>
        </form>

        <p class="mt-5 text-center text-xs text-[#71717A]">
            Belum punya akun? <a href="{{ route('register') }}" class="font-semibold text-[#D97706] hover:underline">Daftar di sini</a>
        </p>
    </div>

    <script>
        const LOGIN_LIMIT_KEY   = 'og_login_failed_attempts_v1';
        const MAX_LOGIN_TRIES   = 5;
        const LOGIN_LOCK_MS     = 3 * 60 * 1000; // 3 menit
        let wasLoginLocked      = false;

        function toggleOgEye(inputId, btn) {
            const input = document.getElementById(inputId);
            const isHidden = input.type === 'password';
            input.type = isHidden ? 'text' : 'password';
            btn.classList.toggle('peeking', isHidden);
        }

        function getActiveLoginAttempts() {
            try {
                const raw = JSON.parse(localStorage.getItem(LOGIN_LIMIT_KEY) || '[]');
                const now = Date.now();
                const valid = raw.filter(ts => (now - ts) < LOGIN_LOCK_MS);
                localStorage.setItem(LOGIN_LIMIT_KEY, JSON.stringify(valid));
                return valid;
            } catch (e) {
                return [];
            }
        }

        function recordFailedLoginAttempt() {
            try {
                const list = getActiveLoginAttempts();
                list.push(Date.now());
                localStorage.setItem(LOGIN_LIMIT_KEY, JSON.stringify(list));
            } catch (e) {}
        }

        function forceLockLogin() {
            try {
                const now = Date.now();
                localStorage.setItem(LOGIN_LIMIT_KEY, JSON.stringify([now, now, now, now, now]));
            } catch (e) {}
        }

        function formatLoginWait(oldestTs) {
            const remSecs = Math.max(1, Math.ceil((LOGIN_LOCK_MS - (Date.now() - oldestTs)) / 1000));
            const mins = Math.floor(remSecs / 60);
            const secs = remSecs % 60;
            if (mins > 0 && secs > 0) return `${mins} menit ${secs} detik`;
            if (mins > 0) return `${mins} menit`;
            return `${secs} detik`;
        }

        function syncLoginLockState() {
            const attempts  = getActiveLoginAttempts();
            const btn       = document.getElementById('btnLoginSubmit');
            const lockBox   = document.getElementById('loginLockBox');
            const serverErr = document.getElementById('serverErrorBox');

            if (attempts.length >= MAX_LOGIN_TRIES) {
                wasLoginLocked = true;
                const waitText = formatLoginWait(attempts[0]);
                if (serverErr) serverErr.classList.add('hidden');
                if (lockBox) {
                    lockBox.innerText = `Terlalu banyak percobaan masuk yang gagal (maksimal 5 kali). Silakan tunggu ${waitText} lagi atau gunakan menu Lupa Kata Sandi.`;
                    lockBox.classList.remove('hidden');
                }
                if (btn) {
                    btn.disabled = true;
                    btn.classList.add('opacity-50', 'cursor-not-allowed');
                    btn.innerText = `Terkunci (${waitText} lagi)`;
                }
                return true;
            }

            if (wasLoginLocked) {
                wasLoginLocked = false;
                if (lockBox) lockBox.classList.add('hidden');
                if (btn) {
                    btn.disabled = false;
                    btn.classList.remove('opacity-50', 'cursor-not-allowed');
                    btn.innerText = 'Masuk';
                }
            }
            return false;
        }

        @if(session('success'))
            try { localStorage.removeItem(LOGIN_LIMIT_KEY); } catch (e) {}
        @endif

        @if($errors->any())
            (function () {
                const msg = @json($errors->first());
                if (msg.includes('Terlalu banyak percobaan')) {
                    forceLockLogin();
                } else if (msg.includes('salah')) {
                    recordFailedLoginAttempt();
                }
            })();
        @endif

        document.getElementById('loginForm')?.addEventListener('submit', function (e) {
            if (syncLoginLockState()) {
                e.preventDefault();
            }
        });

        syncLoginLockState();
        setInterval(syncLoginLockState, 1000);
    </script>

    <!-- Global Top Progress Bar & Button Loading Animation -->
    <div id="ogTopLoader" class="pointer-events-none fixed left-0 top-0 z-[9999] h-[3px] w-0 bg-[#D97706] shadow-[0_0_8px_#D97706] transition-all duration-300 ease-out"></div>

    <script>
        (function () {
            const loader = document.getElementById('ogTopLoader');
            let loadInterval = null;

            function startTopLoader() {
                if (!loader) return;
                clearInterval(loadInterval);
                loader.style.opacity = '1';
                loader.style.width = '25%';
                let progress = 25;
                loadInterval = setInterval(() => {
                    if (progress < 88) {
                        progress += Math.random() * 8;
                        loader.style.width = progress + '%';
                    }
                }, 250);
            }

            // Jalankan top bar saat berpindah halaman lewat link <a>
            document.addEventListener('click', function (e) {
                const link = e.target.closest('a[href]');
                if (!link) return;
                const href = link.getAttribute('href');
                if (!href || href.startsWith('#') || href.startsWith('javascript:') || link.target === '_blank' || e.ctrlKey || e.metaKey) return;
                startTopLoader();
            });

            // Jalankan top bar + animasi spinner pada tombol saat form disubmit
            document.addEventListener('submit', function (e) {
                const form = e.target;
                if (e.defaultPrevented) return;
                startTopLoader();

                const btn = form.querySelector('button[type="submit"], button:not([type])');
                if (btn && !btn.dataset.loadingAttached) {
                    btn.dataset.loadingAttached = '1';
                    btn.disabled = true;
                    btn.classList.add('opacity-80', 'cursor-not-allowed');
                    const originalHtml = btn.innerHTML;
                    btn.innerHTML = `
                        <span class="inline-flex items-center justify-center gap-2">
                            <svg class="size-3.5 animate-spin" viewBox="0 0 24 24" fill="none">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3"></circle>
                                <path class="opacity-90" fill="currentColor" d="M4 12a8 8 0 018-8v3a5 5 0 00-5 5H4z"></path>
                            </svg>
                            <span>Memproses...</span>
                        </span>
                    `;
                    // Fallback kembalikan tombol jika batal navigasi
                    setTimeout(() => {
                        btn.disabled = false;
                        btn.classList.remove('opacity-80', 'cursor-not-allowed');
                        btn.innerHTML = originalHtml;
                        delete btn.dataset.loadingAttached;
                    }, 12000);
                }
            });

            window.addEventListener('pageshow', function () {
                clearInterval(loadInterval);
                if (loader) {
                    loader.style.width = '100%';
                    setTimeout(() => {
                        loader.style.opacity = '0';
                        loader.style.width = '0%';
                    }, 200);
                }
            });
        })();
    </script>

</body>
</html>