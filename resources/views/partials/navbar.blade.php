@php $lang = session('locale', 'id'); @endphp

<header class="sticky top-0 z-30 border-b border-[#E5E7EB] bg-white">
    <div class="mx-auto flex h-16 max-w-6xl items-center justify-between gap-2 px-3 sm:px-4 md:px-6">
        <!-- Logo -->
        <a href="{{ route('home') }}" class="flex shrink-0 items-center gap-2 sm:gap-2.5">
            <svg width="30" height="30" viewBox="0 0 32 32" fill="none" class="shrink-0">
                <rect width="32" height="32" rx="7" fill="#18181B" />
                <path d="M7.5 21a8.5 8.5 0 1 1 17 0" stroke="#FFFFFF" stroke-width="2" stroke-linecap="round" />
                <path d="M16 21l5-6.2" stroke="#D97706" stroke-width="2.4" stroke-linecap="round" />
                <circle cx="16" cy="21" r="1.8" fill="#D97706" />
            </svg>
            <span class="notranslate whitespace-nowrap text-base font-bold tracking-tight text-[#18181B]">Bengkel <span class="text-[#D97706]">OG</span></span>
        </a>

        <!-- Kanan: Bahasa + Lonceng Notifikasi + Menu Akun -->
        <div class="flex shrink-0 items-center gap-2 sm:gap-3">
            <!-- Saklar Bahasa ID / EN -->
            <div class="flex shrink-0 items-center rounded-full border border-[#E5E7EB] bg-[#F5F5F4] p-0.5 text-xs font-semibold">
                <a href="{{ route('lang.switch', 'id') }}"
                   class="rounded-full px-2.5 py-1 transition-colors {{ $lang === 'id' ? 'bg-white text-[#18181B] shadow-sm' : 'text-[#71717A] hover:text-[#18181B]' }}">ID</a>
                <a href="{{ route('lang.switch', 'en') }}"
                   class="rounded-full px-2.5 py-1 transition-colors {{ $lang === 'en' ? 'bg-white text-[#18181B] shadow-sm' : 'text-[#71717A] hover:text-[#18181B]' }}">EN</a>
            </div>

            @auth
                @php
                    // Cek semua kendaraan milik user untuk jadwal oli & servis yang jatuh_tempo / segera
                    $navVehicles = \App\Models\Vehicle::with(['reminders.standard'])
                        ->where('user_id', Auth::id())
                        ->get();

                    $serviceAlerts = [];
                    $hasOverdue = false;

                    foreach ($navVehicles as $v) {
                        foreach ($v->reminders as $rem) {
                            $kmLeft = $rem->next_service_km !== null ? ($rem->next_service_km - $v->current_odometer) : null;
                            $daysLeft = $rem->next_service_date
                                ? \Carbon\Carbon::now()->startOfDay()->diffInDays(\Carbon\Carbon::parse($rem->next_service_date)->startOfDay(), false)
                                : null;

                            $isOverdue = $rem->status === 'jatuh_tempo'
                                || ($kmLeft !== null && $kmLeft <= 0)
                                || ($daysLeft !== null && $daysLeft < 0);

                            $isSoon = $rem->status === 'segera'
                                || ($kmLeft !== null && $kmLeft > 0 && $kmLeft <= 500)
                                || ($daysLeft !== null && $daysLeft >= 0 && $daysLeft <= 7);

                            if ($isOverdue || $isSoon) {
                                if ($isOverdue) $hasOverdue = true;

                                if ($kmLeft !== null && $kmLeft <= 0) {
                                    $badgeText = ($lang === 'id' ? 'Lewat ' : 'Overdue ') . number_format(abs($kmLeft), 0, ',', '.') . ' km!';
                                } elseif ($kmLeft !== null) {
                                    $badgeText = ($lang === 'id' ? 'Sisa ' : 'Left ') . number_format($kmLeft, 0, ',', '.') . ' km';
                                } elseif ($daysLeft !== null && $daysLeft < 0) {
                                    $badgeText = ($lang === 'id' ? 'Lewat ' : 'Overdue ') . abs($daysLeft) . ($lang === 'id' ? ' hari!' : 'd!');
                                } else {
                                    $badgeText = ($lang === 'id' ? 'Sisa ' : 'In ') . ($daysLeft ?? 0) . ($lang === 'id' ? ' hari' : 'd');
                                }

                                $serviceAlerts[] = [
                                    'vehicle_id' => $v->id,
                                    'vehicle'    => $v->brand_model . ' (' . $v->plate_number . ')',
                                    'service'    => $lang === 'id'
                                        ? ($rem->standard->service_name_id ?? 'Servis Berkala')
                                        : ($rem->standard->service_name_en ?? 'Periodic Service'),
                                    'overdue'    => $isOverdue,
                                    'badge'      => $badgeText,
                                ];
                            }
                        }
                    }
                    $alertCount = count($serviceAlerts);
                @endphp

                <!-- Lonceng Notifikasi Oli & Servis -->
                <div class="relative shrink-0" id="globalNotifMenu">
                    <button type="button" onclick="document.getElementById('globalNotifDropdown').classList.toggle('hidden')"
                        class="relative flex size-9 items-center justify-center rounded-xl border border-[#E5E7EB] bg-white text-[#3F3F46] transition-colors hover:bg-[#FAFAF9] hover:text-[#18181B]"
                        title="{{ $lang === 'id' ? 'Notifikasi Ganti Oli & Servis' : 'Oil & Service Notifications' }}">
                        <svg class="size-4 {{ $hasOverdue ? 'text-[#DC2626]' : '' }}" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                        </svg>
                        @if($alertCount > 0)
                            <span class="absolute -right-1.5 -top-1.5 flex size-4 items-center justify-center rounded-full {{ $hasOverdue ? 'bg-[#DC2626] animate-pulse' : 'bg-[#D97706]' }} font-['JetBrains_Mono'] text-[10px] font-bold text-white">
                                {{ $alertCount }}
                            </span>
                        @endif
                    </button>

                    <!-- Dropdown Daftar Pengingat Servis -->
                    <div id="globalNotifDropdown" class="absolute right-0 z-50 mt-2 hidden w-[min(20rem,calc(100vw-2rem))] rounded-xl border border-[#E5E7EB] bg-white p-1.5 shadow-lg">
                        <div class="flex items-center justify-between border-b border-[#F4F4F5] px-3 py-2">
                            <span class="text-xs font-bold text-[#18181B]">
                                {{ $lang === 'id' ? 'Pengingat Ganti Oli & Servis' : 'Oil & Service Alerts' }}
                            </span>
                            @if($alertCount > 0)
                                <span class="rounded bg-[#FEF2F2] px-1.5 py-0.5 font-['JetBrains_Mono'] text-[10px] font-bold text-[#DC2626]">
                                    {{ $alertCount }} {{ $lang === 'id' ? 'PERLU CEK' : 'DUE' }}
                                </span>
                            @endif
                        </div>

                        <div class="max-h-72 divide-y divide-[#F4F4F5] overflow-y-auto py-1">
                            @forelse($serviceAlerts as $alert)
                                <a href="{{ route('dashboard', ['vehicle_id' => $alert['vehicle_id']]) }}"
                                   class="block rounded-lg px-3 py-2.5 transition-colors hover:bg-[#FAFAF9]">
                                    <div class="flex items-center justify-between gap-2">
                                        <p class="truncate text-xs font-semibold text-[#18181B]">{{ $alert['vehicle'] }}</p>
                                        <span class="shrink-0 rounded px-1.5 py-0.5 font-['JetBrains_Mono'] text-[10px] font-bold {{ $alert['overdue'] ? 'bg-[#FEF2F2] text-[#DC2626]' : 'bg-[#FEF3C7] text-[#B45309]' }}">
                                            {{ $alert['badge'] }}
                                        </span>
                                    </div>
                                    <p class="mt-0.5 text-xs text-[#71717A]">
                                        {{ $lang === 'id' ? 'Wajib servis:' : 'Service due:' }}
                                        <span class="font-medium text-[#18181B]">{{ $alert['service'] }}</span>
                                    </p>
                                </a>
                            @empty
                                <div class="px-3 py-6 text-center text-xs text-[#71717A]">
                                    {{ $lang === 'id' ? 'Semua kendaraan aman! Belum ada jadwal ganti oli terdekat.' : 'All vehicles are in good shape!' }}
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>

                <!-- Dropdown Akun -->
                <div class="relative shrink-0" id="globalAccountMenu">
                    <button type="button" onclick="document.getElementById('globalDropdown').classList.toggle('hidden')"
                        class="flex items-center gap-1.5 sm:gap-2.5 rounded-xl border border-[#E5E7EB] bg-white py-1.5 pl-1.5 pr-2 sm:pl-2 sm:pr-3 text-sm font-medium text-[#18181B] transition-colors hover:bg-[#FAFAF9]">
                        <span class="flex size-7 shrink-0 items-center justify-center rounded-full bg-[#18181B] text-xs font-bold uppercase text-white">
                            {{ substr(Auth::user()->name, 0, 1) }}
                        </span>
                        <span class="hidden max-w-[110px] truncate sm:inline">{{ Auth::user()->name }}</span>
                        @if(Auth::user()->role !== 'user')
                            <span class="hidden rounded bg-[#FEF3C7] px-1.5 py-0.5 font-['JetBrains_Mono'] text-[10px] font-bold uppercase text-[#B45309] sm:inline-flex">
                                {{ Auth::user()->role }}
                            </span>
                        @endif
                        <svg class="size-4 shrink-0 text-[#71717A]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </button>

                    <div id="globalDropdown" class="absolute right-0 z-50 mt-2 hidden w-[min(16rem,calc(100vw-2rem))] rounded-xl border border-[#E5E7EB] bg-white p-1.5 shadow-lg">
                        <div class="flex items-center gap-3 border-b border-[#F4F4F5] px-3 py-2.5">
                            <span class="flex size-9 shrink-0 items-center justify-center rounded-full bg-[#18181B] text-xs font-bold uppercase text-white">
                                {{ substr(Auth::user()->name, 0, 1) }}
                            </span>
                            <div class="min-w-0">
                                <div class="flex items-center gap-1.5">
                                    <p class="truncate text-sm font-semibold text-[#18181B]">{{ Auth::user()->name }}</p>
                                    @if(Auth::user()->role !== 'user')
                                        <span class="shrink-0 rounded bg-[#FEF3C7] px-1.5 py-0.5 font-['JetBrains_Mono'] text-[10px] font-bold uppercase text-[#B45309]">
                                            {{ Auth::user()->role }}
                                        </span>
                                    @endif
                                </div>
                                <p class="truncate text-xs text-[#71717A]">{{ Auth::user()->email }}</p>
                            </div>
                        </div>

                        <div class="space-y-0.5 py-1.5 text-sm">
                            <a href="{{ route('dashboard') }}"
                               class="block rounded-lg px-3 py-2 transition-colors {{ request()->routeIs('dashboard') ? 'bg-[#F5F5F4] font-semibold text-[#18181B]' : 'font-normal text-[#3F3F46] hover:bg-[#F5F5F4] hover:text-[#18181B]' }}">
                                {{ $lang === 'id' ? 'Garasi & Jadwal Servis' : 'Garage & Service Schedule' }}
                            </a>
                            <a href="{{ route('logbook.print') }}"
                               class="block rounded-lg px-3 py-2 transition-colors {{ request()->routeIs('logbook.print') ? 'bg-[#F5F5F4] font-semibold text-[#18181B]' : 'font-normal text-[#3F3F46] hover:bg-[#F5F5F4] hover:text-[#18181B]' }}">
                                {{ $lang === 'id' ? 'Cetak Buku Servis' : 'Print Service Logbook' }}
                            </a>
                            <a href="{{ route('profile') }}"
                               class="block rounded-lg px-3 py-2 transition-colors {{ request()->routeIs('profile') ? 'bg-[#F5F5F4] font-semibold text-[#18181B]' : 'font-normal text-[#3F3F46] hover:bg-[#F5F5F4] hover:text-[#18181B]' }}">
                                {{ $lang === 'id' ? 'Profil & Pengaturan' : 'Profile & Settings' }}
                            </a>

                            @if(Auth::user()->role === 'owner')
                                <a href="{{ route('owner.index') }}"
                                   class="block rounded-lg px-3 py-2 transition-colors {{ request()->routeIs('owner.*') ? 'bg-[#FFFBEB] font-semibold text-[#B45309]' : 'font-normal text-[#B45309] hover:bg-[#FFFBEB]' }}">
                                    {{ $lang === 'id' ? 'Ruang Owner / CEO' : 'Owner / CEO Room' }}
                                </a>
                            @endif

                            @if(in_array(Auth::user()->role, ['admin', 'owner']))
                                <a href="{{ route('admin.index') }}"
                                   class="block rounded-lg px-3 py-2 transition-colors {{ request()->routeIs('admin.*') ? 'bg-[#F5F5F4] font-semibold text-[#18181B]' : 'font-normal text-[#3F3F46] hover:bg-[#F5F5F4] hover:text-[#18181B]' }}">
                                    {{ $lang === 'id' ? 'Panel Admin' : 'Workshop Admin Panel' }}
                                </a>
                            @endif
                        </div>

                        <form method="POST" action="{{ route('logout') }}" class="border-t border-[#F4F4F5] pt-1.5">
                            @csrf
                            <button type="submit" class="block w-full rounded-lg px-3 py-2 text-left text-sm font-medium text-red-600 transition-colors hover:bg-red-50">
                                {{ $lang === 'id' ? 'Keluar' : 'Logout' }}
                            </button>
                        </form>
                    </div>
                </div>
            @else
                <a href="{{ route('login') }}" class="whitespace-nowrap px-2 py-2 text-sm font-medium text-[#18181B] hover:text-[#D97706] sm:px-3">
                    {{ $lang === 'id' ? 'Masuk' : 'Sign In' }}
                </a>
                <a href="{{ route('register') }}" class="whitespace-nowrap rounded-xl bg-[#18181B] px-3 py-2 text-sm font-semibold text-white hover:bg-[#3F3F46] sm:px-4">
                    {{ $lang === 'id' ? 'Daftar' : 'Register' }}
                </a>
            @endauth
        </div>
    </div>
</header>

<!-- Banner Darurat Ganti Oli / Servis Jatuh Tempo (Muncul Kuat di Atas Layar) -->
@auth
    @if(!empty($serviceAlerts) && $hasOverdue)
        <div id="urgentOilBanner" class="border-b border-[#FECACA] bg-[#FEF2F2]">
            <div class="mx-auto flex max-w-6xl flex-wrap items-center justify-between gap-3 px-4 py-3 md:px-6">
                <div class="flex min-w-0 items-center gap-3">
                    <span class="flex size-8 shrink-0 items-center justify-center rounded-lg bg-[#DC2626] text-white">
                        <svg class="size-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                        </svg>
                    </span>
                    <div class="min-w-0 text-xs">
                        <p class="font-bold text-[#991B1B]">
                            {{ $lang === 'id' ? 'PERINGATAN SERVIS & GANTI OLI JATUH TEMPO!' : 'URGENT: OIL CHANGE / SERVICE OVERDUE!' }}
                        </p>
                        <p class="text-[#B91C1C]">
                            {{ $serviceAlerts[0]['vehicle'] }} — <strong>{{ $serviceAlerts[0]['service'] }}</strong> ({{ $serviceAlerts[0]['badge'] }})
                            @if($alertCount > 1)
                                <span>(+{{ $alertCount - 1 }} {{ $lang === 'id' ? 'komponen lainnya' : 'more items' }})</span>
                            @endif
                        </p>
                    </div>
                </div>
                <a href="{{ route('dashboard', ['vehicle_id' => $serviceAlerts[0]['vehicle_id']]) }}"
                   class="shrink-0 rounded-lg bg-[#DC2626] px-3.5 py-1.5 text-xs font-semibold text-white transition-colors hover:bg-[#B91C1C]">
                    {{ $lang === 'id' ? 'Cek & Catat Servis' : 'Review & Log Service' }}
                </a>
            </div>
        </div>
    @endif
@endauth

<script>
    // Tutup dropdown akun & lonceng saat klik di luar
    document.addEventListener('click', function (e) {
        const accMenu = document.getElementById('globalAccountMenu');
        const accDrop = document.getElementById('globalDropdown');
        if (accMenu && accDrop && !accMenu.contains(e.target)) {
            accDrop.classList.add('hidden');
        }

        const notifMenu = document.getElementById('globalNotifMenu');
        const notifDrop = document.getElementById('globalNotifDropdown');
        if (notifMenu && notifDrop && !notifMenu.contains(e.target)) {
            notifDrop.classList.add('hidden');
        }
    });

    // Suara alarm chime 3 nada kuat (Web Audio API, tanpa file eksternal)
    function playStrongAlertSound() {
        try {
            const AudioCtx = window.AudioContext || window.webkitAudioContext;
            if (!AudioCtx) return;
            const ctx = new AudioCtx();
            const notes = [880, 1046.5, 1318.5]; // Nada tinggi A5 -> C6 -> E6
            notes.forEach((freq, idx) => {
                const osc = ctx.createOscillator();
                const gain = ctx.createGain();
                osc.type = 'triangle';
                osc.frequency.setValueAtTime(freq, ctx.currentTime + idx * 0.22);
                gain.gain.setValueAtTime(0.35, ctx.currentTime + idx * 0.22);
                gain.gain.exponentialRampToValueAtTime(0.001, ctx.currentTime + idx * 0.22 + 0.45);
                osc.connect(gain);
                gain.connect(ctx.destination);
                osc.start(ctx.currentTime + idx * 0.22);
                osc.stop(ctx.currentTime + idx * 0.22 + 0.46);
            });
        } catch (err) {}
    }

    // Getaran panjang & kuat (~3.5 detik pola berulang) + guncangan visual
    function fireHeavyVibrationAndNotif(title, body) {
        const vibEnabled = @json(auth()->check() ? (bool) auth()->user()->vibration_enabled : true);

        if (vibEnabled && navigator.vibrate) {
            // Pola getar panjang & kuat (total ~3.6 detik)
            navigator.vibrate([700, 200, 700, 200, 900, 200, 900]);
        }

        const banner = document.getElementById('urgentOilBanner');
        if (banner) {
            banner.classList.add('buzz');
        }

        playStrongAlertSound();

        // Pop-up Notifikasi Sistem Browser / HP
        if ('Notification' in window) {
            if (Notification.permission === 'granted') {
                new Notification(title, {
                    body: body,
                    vibrate: [700, 200, 700, 200, 900],
                    requireInteraction: true
                });
            } else if (Notification.permission !== 'denied') {
                Notification.requestPermission().then(perm => {
                    if (perm === 'granted') {
                        new Notification(title, {
                            body: body,
                            vibrate: [700, 200, 700, 200, 900],
                            requireInteraction: true
                        });
                    }
                });
            }
        }
    }

    @auth
        @if(!empty($serviceAlerts) && $hasOverdue)
            document.addEventListener('DOMContentLoaded', function () {
                const alertKey = 'bengkel_og_alert_{{ Auth::id() }}_{{ $alertCount }}_{{ date("YmdH") }}';
                const forceTrigger = @json((bool) session('oil_due_alert'));

                if (forceTrigger || !sessionStorage.getItem(alertKey)) {
                    sessionStorage.setItem(alertKey, '1');
                    fireHeavyVibrationAndNotif(
                        'Bengkel OG - Waktunya Ganti Oli / Servis!',
                        @json($serviceAlerts[0]['vehicle'] . ' — ' . $serviceAlerts[0]['service'] . ' (' . $serviceAlerts[0]['badge'] . ')')
                    );
                }
            });
        @endif
    @endauth
</script>