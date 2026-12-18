<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Bengkel OG')</title>
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('favicon.png') }}">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@500;600&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                        mono: ['JetBrains Mono', 'monospace'],
                    },
                    colors: {
                        canvas: '#F5F5F4',
                        paper: '#FFFFFF',
                        sunken: '#FAFAF9',
                        line: '#E5E7EB',
                        'line-strong': '#D4D4D8',
                        ink: '#18181B',
                        'ink-2': '#3F3F46',
                        muted: '#71717A',
                        faint: '#A1A1AA',
                        amber: '#D97706',
                        'amber-dark': '#B45309',
                        'amber-soft': '#FEF3C7',
                        'amber-wash': '#FFFBEB',
                        danger: '#DC2626',
                        'danger-dark': '#B91C1C',
                        'danger-soft': '#FEF2F2',
                        'danger-line': '#FECACA',
                        ok: '#15803D',
                        'ok-soft': '#F0FDF4',
                    }
                }
            }
        }
    </script>
    <style>
        [x-cloak] { display: none !important; }
        .tnum { font-variant-numeric: tabular-nums; }
        @keyframes buzz {
            0%, 100% { transform: translateX(0); }
            20%, 60% { transform: translateX(-6px); }
            40%, 80% { transform: translateX(6px); }
        }
        .buzz { animation: buzz 110ms linear 8; }
        /* Sembunyikan banner biru atas & tooltip bawaan Google Translate agar UI tetap bersih */
        .goog-te-banner-frame.skiptranslate,
        iframe.skiptranslate,
        #goog-gt-tt,
        .goog-te-balloon-frame,
        .goog-tooltip,
        .goog-tooltip:hover {
            display: none !important;
        }
        html, body {
            max-width: 100%;
            overflow-x: hidden;
        }
        body {
            top: 0px !important;
            position: static !important;
        }
        .goog-text-highlight {
            background-color: transparent !important;
            box-shadow: none !important;
        }
        @media print {
            .no-print { display: none !important; }
            body { background: #FFFFFF !important; }
        }
        .og-eye-btn .pupil { transition: transform 0.35s cubic-bezier(0.34, 1.56, 0.64, 1), fill 0.25s ease; transform-origin: 12px 12px; }
        .og-eye-btn.peeking .pupil { transform: scale(1.35) rotate(135deg); fill: #D97706; }
        .og-eye-btn .lid { transition: opacity 0.2s ease, transform 0.25s ease; transform-origin: 12px 12px; }
        .og-eye-btn.peeking .lid { opacity: 0; transform: scaleY(0.2); }
    </style>
</head>
<body class="min-h-screen overflow-x-hidden bg-canvas text-ink antialiased">
@php
    $lang = session('locale', 'id');
    $u = auth()->user();
    $initials = collect(explode(' ', $u->name))->map(fn($w) => strtoupper(substr($w, 0, 1)))->take(2)->implode('');
@endphp

<!-- Top Navbar -->
@include('partials.navbar')

<!-- Konten Utama Full Width -->
<main class="overflow-x-hidden pb-12">
    @if(session('success'))
        <div class="mx-auto mt-4 max-w-6xl px-4 md:px-6">
            <div class="rounded-lg border border-ok/30 bg-ok-soft px-4 py-3 text-sm font-medium text-ok">
                {{ session('success') }}
            </div>
        </div>
    @endif
    @yield('content')
</main>

<!-- Modal Konfirmasi Logout -->
<div id="modalConfirmLogout" class="fixed inset-0 z-[100] hidden flex items-center justify-center bg-black/50 p-4 backdrop-blur-[1px]">
    <div class="w-full max-w-sm rounded-2xl border border-line bg-paper p-6 shadow-xl">
        <div class="mx-auto grid size-12 place-items-center rounded-full bg-danger-soft text-danger">
            <svg class="size-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
            </svg>
        </div>
        <h3 class="mt-4 text-center text-base font-semibold text-ink">Keluar dari Bengkel OG?</h3>
        <p class="mt-1.5 text-center text-xs leading-relaxed text-muted">
            Kamu perlu masuk kembali dengan email dan kata sandi untuk mengakses garasi dan riwayat perawatanmu.
        </p>
        <div class="mt-5 grid grid-cols-2 gap-2.5">
            <button type="button" onclick="closeLogoutModal()"
                class="rounded-xl border border-line-strong bg-paper px-4 py-2.5 text-sm font-medium text-ink transition-colors hover:bg-canvas">
                Batal
            </button>
            <button type="button" id="btnConfirmLogout" onclick="confirmLogoutSubmit()"
                class="rounded-xl bg-danger px-4 py-2.5 text-sm font-semibold text-white transition-colors hover:bg-danger-dark">
                Ya, Keluar
            </button>
        </div>
    </div>
</div>

<!-- Hidden Google Translate Engine -->
<div id="google_translate_element" class="hidden"></div>

<script>
    let pendingLogoutForm = null;

    function openLogoutModal(form) {
        pendingLogoutForm = form;
        const modal = document.getElementById('modalConfirmLogout');
        if (modal) modal.classList.remove('hidden');
    }

    function closeLogoutModal() {
        pendingLogoutForm = null;
        const modal = document.getElementById('modalConfirmLogout');
        if (modal) modal.classList.add('hidden');
    }

    function confirmLogoutSubmit() {
        if (!pendingLogoutForm) return;
        const btn = document.getElementById('btnConfirmLogout');
        if (btn) {
            btn.disabled = true;
            btn.innerHTML = 'Keluar...';
        }
        pendingLogoutForm.dataset.logoutConfirmed = '1';
        pendingLogoutForm.submit();
    }

    // Tutup modal logout jika klik area luar gelap
    document.getElementById('modalConfirmLogout')?.addEventListener('click', function (e) {
        if (e.target === this) closeLogoutModal();
    });

    function toggleUserMenu(e) {
        e.stopPropagation();
        document.getElementById('userMenuDropdown').classList.toggle('hidden');
    }
    document.addEventListener('click', function (e) {
        const menu = document.getElementById('userMenuDropdown');
        const btn = document.getElementById('userMenuBtn');
        if (menu && btn && !menu.contains(e.target) && !btn.contains(e.target)) {
            menu.classList.add('hidden');
        }
    });
    function triggerVibrate(elId) {
        if (navigator.vibrate) {
            navigator.vibrate([700, 200, 700, 200, 900, 200, 900]);
        }
        if (elId) {
            const el = document.getElementById(elId);
            if (el) {
                el.classList.remove('buzz');
                void el.offsetWidth;
                el.classList.add('buzz');
            }
        }
    }

    // Auto-Translate (Hanya Indonesia & English)
    function googleTranslateElementInit() {
        new google.translate.TranslateElement({
            pageLanguage: 'id',
            includedLanguages: 'id,en',
            autoDisplay: false
        }, 'google_translate_element');
    }

    function applyOgLanguage(lang) {
        if (lang !== 'id' && lang !== 'en') lang = 'id';
        localStorage.setItem('og_selected_lang', lang);

        if (lang === 'id') {
            document.cookie = 'googtrans=; expires=Thu, 01 Jan 1970 00:00:00 UTC; path=/;';
            document.cookie = `googtrans=; expires=Thu, 01 Jan 1970 00:00:00 UTC; path=/; domain=${window.location.hostname};`;
            window.location.reload();
            return;
        }

        const val = `/id/${lang}`;
        document.cookie = `googtrans=${val}; path=/`;
        document.cookie = `googtrans=${val}; path=/; domain=${window.location.hostname}`;

        const combo = document.querySelector('.goog-te-combo');
        if (combo) {
            combo.value = lang;
            combo.dispatchEvent(new Event('change'));
        } else {
            window.location.reload();
        }
    }

    // Otomatis sambungkan saklar ID / EN di navbar ke dropdown ID & EN
    document.addEventListener('DOMContentLoaded', function () {
        let savedLang = localStorage.getItem('og_selected_lang') || 'id';
        if (savedLang !== 'id' && savedLang !== 'en') {
            savedLang = 'id';
            localStorage.setItem('og_selected_lang', 'id');
        }

        const oldLangLink = document.querySelector('a[href*="/lang/"]');
        if (oldLangLink) {
            const wrapper = oldLangLink.parentElement;
            if (wrapper) {
                wrapper.innerHTML = `
                    <div class="notranslate relative inline-flex shrink-0 items-center">
                        <select id="ogLangSelect" onchange="applyOgLanguage(this.value)" aria-label="Pilih Bahasa"
                            class="max-w-[78px] sm:max-w-none cursor-pointer appearance-none rounded-full border border-line bg-paper py-1 pl-2.5 pr-6 sm:pl-3 sm:pr-7 font-mono text-[11px] sm:text-xs font-semibold text-ink outline-none transition-colors hover:border-amber focus:border-amber truncate">
                            <option value="id">ID · Indonesia</option>
                            <option value="en">EN · English</option>
                        </select>
                        <svg class="pointer-events-none absolute right-2 sm:right-2.5 size-3 text-muted" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                        </svg>
                    </div>
                `;
                const sel = document.getElementById('ogLangSelect');
                if (sel) sel.value = savedLang;
            }
        }

        // Lindungi merek Bengkel OG agar tidak diterjemahkan aneh & tidak pecah 2 baris
        document.querySelectorAll('a[href="{{ route('home') }}"] span').forEach(el => {
            if (el.textContent.includes('Bengkel')) {
                el.classList.add('notranslate', 'whitespace-nowrap');
            }
        });
    });
</script>
<script src="//translate.google.com/translate_a/element.js?cb=googleTranslateElementInit"></script>
@stack('scripts')

<!-- Global Top Progress Bar & Button Loading Animation -->
<div id="ogTopLoader" class="pointer-events-none fixed left-0 top-0 z-[9999] h-[3px] w-0 bg-[#D97706] shadow-[0_0_8px_#D97706] transition-all duration-300 ease-out"></div>

<script>
    (function () {
        const loader = document.getElementById('ogTopLoader');
        let loadInterval = null;
        let loadTimeout = null;

        function stopTopLoader() {
            clearInterval(loadInterval);
            clearTimeout(loadTimeout);
            if (loader) {
                loader.style.width = '100%';
                setTimeout(() => {
                    loader.style.opacity = '0';
                    loader.style.width = '0%';
                }, 200);
            }
        }

        function startTopLoader(onTimeoutReset) {
            if (!loader) return;
            clearInterval(loadInterval);
            clearTimeout(loadTimeout);
            loader.style.opacity = '1';
            loader.style.width = '20%';
            let progress = 20;

            loadInterval = setInterval(() => {
                if (progress < 92) {
                    progress += (92 - progress) * 0.08;
                    loader.style.width = progress.toFixed(1) + '%';
                }
            }, 300);

            loadTimeout = setTimeout(() => {
                stopTopLoader();
                if (typeof onTimeoutReset === 'function') onTimeoutReset();
            }, 35000);
        }

        document.addEventListener('click', function (e) {
            const link = e.target.closest('a[href]');
            if (!link) return;
            const href = link.getAttribute('href');
            if (!href || href.startsWith('#') || href.startsWith('javascript:') || link.target === '_blank' || e.ctrlKey || e.metaKey) return;
            startTopLoader();
        });

        document.addEventListener('submit', function (e) {
            const form = e.target;
            if (e.defaultPrevented) return;

            // Tahan submit form logout & tampilkan pop-up konfirmasi dulu
            const action = (form.getAttribute('action') || '').toLowerCase();
            if (action.includes('/logout') && form.dataset.logoutConfirmed !== '1') {
                e.preventDefault();
                openLogoutModal(form);
                return;
            }

            const btn = form.querySelector('button[type="submit"], button:not([type])');
            let resetBtnFn = null;

            if (btn && !btn.dataset.loadingAttached) {
                btn.dataset.loadingAttached = '1';
                btn.disabled = true;
                btn.classList.add('opacity-80', 'cursor-not-allowed', 'animate-pulse');
                const originalHtml = btn.innerHTML;
                btn.innerHTML = `
                    <span class="notranslate inline-flex items-center justify-center gap-2">
                        <svg class="size-3.5 animate-spin" viewBox="0 0 24 24" fill="none">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3"></circle>
                            <path class="opacity-90" fill="currentColor" d="M4 12a8 8 0 018-8v3a5 5 0 00-5 5H4z"></path>
                        </svg>
                        <span>Memproses...</span>
                    </span>
                `;
                resetBtnFn = () => {
                    btn.disabled = false;
                    btn.classList.remove('opacity-80', 'cursor-not-allowed', 'animate-pulse');
                    btn.innerHTML = originalHtml;
                    delete btn.dataset.loadingAttached;
                };
            }

            startTopLoader(resetBtnFn);
        });

        window.addEventListener('pageshow', stopTopLoader);
    })();
</script>
</body>
</html>