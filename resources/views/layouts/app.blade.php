<!DOCTYPE html>
<html lang="{{ session('locale', 'id') }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Bengkel OG')</title>
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('favicon.png') }}">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@500;600&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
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
        .tnum { font-variant-numeric: tabular-nums; }
        @keyframes buzz {
    0%, 100% { transform: translateX(0); }
    20%, 60% { transform: translateX(-6px); }
    40%, 80% { transform: translateX(6px); }
}
.buzz { animation: buzz 110ms linear 8; }
        @media print {
            .no-print { display: none !important; }
            body { background: #FFFFFF !important; }
        }
    </style>
</head>
<body class="min-h-screen bg-canvas text-ink antialiased">
@php
    $lang = session('locale', 'id');
    $u = auth()->user();
    $initials = collect(explode(' ', $u->name))->map(fn($w) => strtoupper(substr($w, 0, 1)))->take(2)->implode('');
@endphp

<!-- Top Navbar -->
@include('partials.navbar')

<!-- Konten Utama Full Width -->
<main class="pb-12">
    @if(session('success'))
        <div class="mx-auto mt-4 max-w-6xl px-4 md:px-6">
            <div class="rounded-lg border border-ok/30 bg-ok-soft px-4 py-3 text-sm font-medium text-ok">
                {{ session('success') }}
            </div>
        </div>
    @endif
    @yield('content')
</main>

<script>
    function toggleUserMenu(e) {
        e.stopPropagation();
        document.getElementById('userMenuDropdown').classList.toggle('hidden');
    }
    document.addEventListener('click', function (e) {
        const menu = document.getElementById('userMenuDropdown');
        const btn = document.getElementById('userMenuBtn');
        if (menu && !menu.contains(e.target) && !btn.contains(e.target)) {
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
</script>
@stack('scripts')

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