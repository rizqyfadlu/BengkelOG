<!DOCTYPE html>
<html lang="{{ session('locale', 'id') }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Bengkel OG')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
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
            20%, 60% { transform: translateX(-3px); }
            40%, 80% { transform: translateX(3px); }
        }
        .buzz { animation: buzz 90ms linear 3; }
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
<header class="no-print sticky top-0 z-40 border-b border-line bg-paper">
    <div class="mx-auto flex h-14 max-w-6xl items-center justify-between px-4 md:px-6">
        <!-- Logo Kiri -->
        <a href="{{ route('home') }}" class="flex items-center gap-2.5" aria-label="Bengkel OG">
            <svg width="28" height="28" viewBox="0 0 32 32" fill="none">
                <rect width="32" height="32" rx="7" fill="#18181B" />
                <path d="M7.5 21a8.5 8.5 0 1 1 17 0" stroke="#FFFFFF" stroke-width="2" stroke-linecap="round" />
                <path d="M9.6 15.2l1.3.8M16 10.5v1.5M22.4 15.2l-1.3.8" stroke="#FFFFFF" stroke-width="1.6" stroke-linecap="round" />
                <path d="M16 21l5-6.2" stroke="#D97706" stroke-width="2.4" stroke-linecap="round" />
                <circle cx="16" cy="21" r="1.8" fill="#D97706" />
            </svg>
            <span class="text-[15px] font-semibold tracking-tight text-ink whitespace-nowrap">
                Bengkel <span class="text-amber">OG</span>
            </span>
        </a>

        <!-- Kontrol Kanan: Saklar Bahasa + Dropdown Menu Garis Tiga / Profil -->
        <div class="flex items-center gap-2.5">
            <div class="inline-flex rounded-full border border-line bg-canvas p-0.5 text-xs font-medium">
                <a href="{{ route('lang.switch', 'id') }}" class="rounded-full px-2.5 py-1 transition-colors {{ $lang === 'id' ? 'bg-paper text-ink shadow-sm' : 'text-muted hover:text-ink' }}">ID</a>
                <a href="{{ route('lang.switch', 'en') }}" class="rounded-full px-2.5 py-1 transition-colors {{ $lang === 'en' ? 'bg-paper text-ink shadow-sm' : 'text-muted hover:text-ink' }}">EN</a>
            </div>

            <!-- Tombol Trigger Dropdown di Sebelah Kanan -->
            <div class="relative">
                <button id="userMenuBtn" onclick="toggleUserMenu(event)" type="button"
                    class="flex items-center gap-2.5 rounded-xl border border-line bg-sunken px-2.5 py-1.5 text-sm transition-colors hover:bg-canvas">
                    <span class="grid size-7 place-items-center rounded-full bg-ink text-xs font-semibold text-white">{{ $initials }}</span>
                    <span class="hidden font-medium sm:inline">{{ explode(' ', $u->name)[0] }}</span>
                    @if($u->role !== 'user')
                        <span class="rounded bg-amber-soft px-1.5 py-0.5 font-mono text-[10px] font-bold uppercase text-amber-dark">{{ $u->role }}</span>
                    @endif
                    <!-- Ikon Garis Tiga di Sebelah Kanan -->
                    <svg class="size-4 text-ink-2" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>

                <!-- Popover Dropdown Menu (Muncul hanya saat diklik) -->
                <div id="userMenuDropdown" class="hidden absolute right-0 mt-2 w-64 origin-top-right rounded-2xl border border-line bg-paper p-2 shadow-lg">
                    <!-- Header Info Akun -->
                    <div class="flex items-center gap-3 border-b border-line px-3 py-3">
                        <span class="grid size-10 shrink-0 place-items-center rounded-full bg-ink text-sm font-semibold text-white">{{ $initials }}</span>
                        <div class="min-w-0">
                            <div class="flex items-center gap-1.5">
                                <p class="truncate text-sm font-semibold text-ink">{{ $u->name }}</p>
                                @if($u->role !== 'user')
                                    <span class="rounded bg-amber-soft px-1.5 py-0.5 font-mono text-[10px] font-bold uppercase text-amber-dark">{{ $u->role }}</span>
                                @endif
                            </div>
                            <p class="truncate text-xs text-muted">{{ $u->email }}</p>
                        </div>
                    </div>

                    <!-- Daftar Menu -->
                    <div class="py-1.5 space-y-0.5">
                        <a href="{{ route('dashboard') }}" class="flex items-center gap-2.5 rounded-lg px-3 py-2 text-sm {{ request()->routeIs('dashboard') ? 'bg-canvas font-semibold text-ink' : 'text-ink-2 hover:bg-canvas' }}">
                            <span>{{ $lang === 'id' ? 'Garasi & Jadwal Servis' : 'Garage & Service Schedule' }}</span>
                        </a>
                        <a href="{{ route('logbook.print') }}" target="_blank" class="flex items-center gap-2.5 rounded-lg px-3 py-2 text-sm text-ink-2 hover:bg-canvas">
                            <span>{{ $lang === 'id' ? 'Cetak Buku Servis' : 'Print Service Book' }}</span>
                        </a>
                        <a href="{{ route('profile') }}" class="flex items-center gap-2.5 rounded-lg px-3 py-2 text-sm {{ request()->routeIs('profile') ? 'bg-canvas font-semibold text-ink' : 'text-ink-2 hover:bg-canvas' }}">
                            <span>{{ $lang === 'id' ? 'Profil & Pengaturan' : 'Profile & Settings' }}</span>
                        </a>

                        @if($u->role === 'owner')
                        <a href="{{ route('owner.index') }}" class="flex items-center gap-2.5 rounded-lg px-3 py-2 text-sm {{ request()->routeIs('owner.*') ? 'bg-amber-wash font-semibold text-amber-dark' : 'text-amber-dark hover:bg-amber-wash' }}">
                            <span>{{ $lang === 'id' ? 'Ruang Owner / CEO' : 'Owner / CEO Room' }}</span>
                        </a>
                        @endif

                        @if(in_array($u->role, ['admin', 'owner']))
                        <a href="{{ route('admin.index') }}" class="flex items-center gap-2.5 rounded-lg px-3 py-2 text-sm {{ request()->routeIs('admin.*') ? 'bg-canvas font-semibold text-ink' : 'text-ink-2 hover:bg-canvas' }}">
                            <span>{{ $lang === 'id' ? 'Panel Admin Bengkel' : 'Workshop Admin Panel' }}</span>
                        </a>
                        @endif
                    </div>

                    <!-- Tombol Keluar -->
                    <div class="border-t border-line pt-1.5">
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="flex w-full items-center gap-2.5 rounded-lg px-3 py-2 text-left text-sm font-medium text-danger hover:bg-danger-soft">
                                <span>{{ $lang === 'id' ? 'Keluar' : 'Log Out' }}</span>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</header>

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
            navigator.vibrate([150, 70, 150, 70, 250]);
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
</body>
</html>