<!DOCTYPE html>
<html lang="{{ session('locale', 'id') }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bengkel OG — Buku Panduan & Jadwal Perawatan Kendaraan</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#F5F5F4] font-['Inter'] text-[#18181B] antialiased">
    @php $lang = session('locale', 'id'); @endphp

    <!-- Header -->
    <header class="sticky top-0 z-30 border-b border-[#E5E7EB] bg-white">
        <div class="mx-auto flex h-16 max-w-6xl items-center justify-between px-4 md:px-6">
            <a href="{{ route('home') }}" class="flex items-center gap-2.5">
                <svg width="30" height="30" viewBox="0 0 32 32" fill="none">
                    <rect width="32" height="32" rx="7" fill="#18181B" />
                    <path d="M7.5 21a8.5 8.5 0 1 1 17 0" stroke="#FFFFFF" stroke-width="2" stroke-linecap="round" />
                    <path d="M16 21l5-6.2" stroke="#D97706" stroke-width="2.4" stroke-linecap="round" />
                    <circle cx="16" cy="21" r="1.8" fill="#D97706" />
                </svg>
                <span class="text-base font-bold tracking-tight">Bengkel <span class="text-[#D97706]">OG</span></span>
            </a>

            <div class="flex items-center gap-3">
                <!-- Toggle Bahasa ID / EN -->
                <div class="flex items-center rounded-full border border-[#E5E7EB] bg-[#F5F5F4] p-0.5 text-xs font-semibold">
                    <a href="{{ route('lang.switch', 'id') }}" class="rounded-full px-2.5 py-1 {{ $lang === 'id' ? 'bg-white text-[#18181B] shadow-sm' : 'text-[#71717A] hover:text-[#18181B]' }}">ID</a>
                    <a href="{{ route('lang.switch', 'en') }}" class="rounded-full px-2.5 py-1 {{ $lang === 'en' ? 'bg-white text-[#18181B] shadow-sm' : 'text-[#71717A] hover:text-[#18181B]' }}">EN</a>
                </div>

                @auth
                    <!-- Dropdown Akun Identik dengan Dashboard -->
                    <div class="relative" id="homeAccountMenu">
                        <button type="button" onclick="document.getElementById('homeDropdown').classList.toggle('hidden')"
                            class="flex items-center gap-2.5 rounded-full border border-[#E5E7EB] bg-white py-1.5 pl-2 pr-3.5 text-sm font-semibold text-[#18181B] transition-colors hover:bg-[#FAFAF9]">
                            <span class="flex size-7 items-center justify-center rounded-full bg-[#18181B] text-xs font-bold uppercase text-white">
                                {{ substr(Auth::user()->name, 0, 1) }}
                            </span>
                            <span class="max-w-[100px] truncate">{{ Auth::user()->name }}</span>
                            @if(Auth::user()->role !== 'user')
                                <span class="rounded bg-[#FEF3C7] px-1.5 py-0.5 font-['JetBrains_Mono'] text-[10px] font-bold uppercase text-[#B45309]">
                                    {{ Auth::user()->role }}
                                </span>
                            @endif
                            <svg class="size-4 text-[#71717A]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                            </svg>
                        </button>

                        <div id="homeDropdown" class="absolute right-0 z-50 mt-2 hidden w-64 rounded-2xl border border-[#E5E7EB] bg-white py-2 shadow-lg">
                            <!-- Info Profil Atas -->
                            <div class="flex items-center gap-3 border-b border-[#F4F4F5] px-4 py-3">
                                <span class="flex size-10 shrink-0 items-center justify-center rounded-full bg-[#18181B] text-sm font-bold uppercase text-white">
                                    {{ substr(Auth::user()->name, 0, 1) }}
                                </span>
                                <div class="min-w-0">
                                    <div class="flex items-center gap-1.5">
                                        <p class="truncate text-sm font-bold text-[#18181B]">{{ Auth::user()->name }}</p>
                                        @if(Auth::user()->role !== 'user')
                                            <span class="rounded bg-[#FEF3C7] px-1.5 py-0.5 font-['JetBrains_Mono'] text-[10px] font-bold uppercase text-[#B45309]">
                                                {{ Auth::user()->role }}
                                            </span>
                                        @endif
                                    </div>
                                    <p class="truncate text-xs text-[#71717A]">{{ Auth::user()->email }}</p>
                                </div>
                            </div>

                            <!-- Menu Navigasi -->
                            <div class="py-1.5 text-sm">
                                <a href="{{ route('dashboard') }}" class="block px-4 py-2 font-medium text-[#3F3F46] hover:bg-[#F5F5F4] hover:text-[#18181B]">
                                    Garasi & Jadwal Servis
                                </a>
                                <a href="{{ route('logbook.print') }}" class="block px-4 py-2 font-medium text-[#3F3F46] hover:bg-[#F5F5F4] hover:text-[#18181B]">
                                    Cetak Buku Servis
                                </a>
                                <a href="{{ route('profile') }}" class="block px-4 py-2 font-medium text-[#3F3F46] hover:bg-[#F5F5F4] hover:text-[#18181B]">
                                    Profil & Pengaturan
                                </a>

                                @if(Auth::user()->role === 'owner')
                                    <a href="{{ route('owner.index') }}" class="block px-4 py-2 font-semibold text-[#B45309] hover:bg-[#FFFBEB]">
                                        Ruang Owner / CEO
                                    </a>
                                @endif

                                @if(in_array(Auth::user()->role, ['admin', 'owner']))
                                    <a href="{{ route('admin.index') }}" class="block px-4 py-2 font-semibold text-[#18181B] hover:bg-[#F5F5F4]">
                                        Panel Admin Bengkel
                                    </a>
                                @endif
                            </div>

                            <!-- Tombol Keluar -->
                            <form method="POST" action="{{ route('logout') }}" class="border-t border-[#F4F4F5] pt-1.5">
                                @csrf
                                <button type="submit" class="block w-full px-4 py-2 text-left text-sm font-semibold text-red-600 hover:bg-red-50">
                                    Keluar
                                </button>
                            </form>
                        </div>
                    </div>
                @else
                    <a href="{{ route('login') }}" class="px-3 py-2 text-sm font-semibold text-[#18181B] hover:text-[#D97706]">Masuk</a>
                    <a href="{{ route('register') }}" class="rounded-xl bg-[#18181B] px-4 py-2 text-sm font-semibold text-white hover:bg-[#3F3F46]">Daftar</a>
                @endauth
            </div>
        </div>
    </header>

    <main class="mx-auto max-w-6xl px-4 py-8 md:px-6 md:py-12">
        <!-- Grid Utama: Kiri Info Teknis, Kanan Kalkulator Simulasi Odometer -->
        <div class="grid gap-8 lg:grid-cols-[1.15fr_1fr] lg:items-center">
            <div>
                <div class="inline-flex items-center gap-2 rounded border border-[#D4D4D8] bg-white px-2.5 py-1 font-['JetBrains_Mono'] text-xs font-medium text-[#3F3F46]">
                    <span class="size-2 rounded-full bg-[#D97706]"></span>
                    LOGBOOK PERAWATAN & BBM KENDARAAN
                </div>
                <h1 class="mt-4 text-3xl font-bold tracking-tight text-[#18181B] md:text-4xl">
                    {{ $lang === 'id' ? 'Catatan servis, odometer, pajak STNK, dan konsumsi bensin dalam satu buku.' : 'Service logbook, odometer, tax countdown, and fuel economy in one ledger.' }}
                </h1>
                <p class="mt-3 text-base leading-relaxed text-[#71717A]">
                    {{ $lang === 'id' ? 'Dirancang untuk pemilik motor dan mobil harian agar jadwal ganti oli, kampas rem, V-belt, hingga perpanjangan STNK tidak pernah terlewat.' : 'Built for daily riders and drivers so oil changes, brake pads, belts, and registration renewals never slip past due.' }}
                </p>

                <!-- 4 Poin Fitur Padat -->
                <div class="mt-6 grid grid-cols-2 gap-3 text-xs">
                    <div class="rounded-lg border border-[#E5E7EB] bg-white p-3">
                        <p class="font-semibold text-[#18181B]">Prediksi Tanggal Servis</p>
                        <p class="mt-0.5 text-[#71717A]">Dihitung otomatis dari rata-rata KM harian.</p>
                    </div>
                    <div class="rounded-lg border border-[#E5E7EB] bg-white p-3">
                        <p class="font-semibold text-[#18181B]">Kalkulator Irit BBM</p>
                        <p class="mt-0.5 text-[#71717A]">Pantau rasio KM/Liter & biaya bensin bulanan.</p>
                    </div>
                    <div class="rounded-lg border border-[#E5E7EB] bg-white p-3">
                        <p class="font-semibold text-[#18181B]">Kartu STNK & Pajak</p>
                        <p class="mt-0.5 text-[#71717A]">Hitung mundur pajak tahunan & ganti plat.</p>
                    </div>
                    <div class="rounded-lg border border-[#E5E7EB] bg-white p-3">
                        <p class="font-semibold text-[#18181B]">Tombol SOS Mogok</p>
                        <p class="mt-0.5 text-[#71717A]">Cari bengkel terdekat via GPS atau WA langganan.</p>
                    </div>
                </div>

                <div class="mt-6 flex flex-wrap gap-3">
                    <a href="{{ auth()->check() ? route('dashboard') : route('register') }}" class="rounded-lg bg-[#D97706] px-5 py-2.5 text-sm font-semibold text-white hover:bg-[#B45309]">
                        {{ $lang === 'id' ? 'Buat Buku Servis Kendaraan' : 'Create Vehicle Logbook' }}
                    </a>
                    <a href="#tabel-acuan" class="rounded-lg border border-[#D4D4D8] bg-white px-5 py-2.5 text-sm font-medium text-[#18181B] hover:bg-[#FAFAF9]">
                        {{ $lang === 'id' ? 'Tabel Interval Acuan' : 'Reference Table' }}
                    </a>
                </div>
            </div>

            <!-- Widget Interaktif: Simulasi Cek Servis Berdasarkan Odometer -->
            <div class="rounded-xl border border-[#D4D4D8] bg-white p-5 md:p-6 shadow-sm">
                <div class="flex items-center justify-between border-b border-[#E5E7EB] pb-3">
                    <div>
                        <p class="font-['JetBrains_Mono'] text-[11px] font-semibold uppercase tracking-wider text-[#D97706]">SIMULATOR ODOMETER</p>
                        <h2 class="text-base font-semibold">Cek Komponen Wajib Servis</h2>
                    </div>
                    <div class="inline-flex rounded-lg border border-[#E5E7EB] bg-[#F5F5F4] p-0.5 text-xs font-medium">
                        <button type="button" id="btnSimMotor" onclick="setSimType('motor')" class="rounded-md bg-[#18181B] px-2.5 py-1 text-white">Motor</button>
                        <button type="button" id="btnSimMobil" onclick="setSimType('mobil')" class="rounded-md px-2.5 py-1 text-[#71717A]">Mobil</button>
                    </div>
                </div>

                <div class="mt-4">
                    <div class="flex items-baseline justify-between">
                        <label for="odoSlider" class="text-xs font-medium text-[#71717A]">Geser Odometer Saat Ini:</label>
                        <p class="font-['JetBrains_Mono'] text-2xl font-bold text-[#18181B]"><span id="simKmText">10.000</span> <span class="text-sm font-normal text-[#71717A]">km</span></p>
                    </div>
                    <input id="odoSlider" type="range" min="1000" max="60000" step="500" value="10000" oninput="updateSim()"
                        class="mt-2 h-2 w-full cursor-pointer appearance-none rounded-lg bg-[#E5E7EB] accent-[#D97706]">
                    <div class="mt-1 flex justify-between font-['JetBrains_Mono'] text-[10px] text-[#A1A1AA]">
                        <span>1.000 km</span>
                        <span>30.000 km</span>
                        <span>60.000 km</span>
                    </div>
                </div>

                <div class="mt-4 rounded-lg border border-[#E5E7EB] bg-[#FAFAF9] p-3.5">
                    <p class="text-xs font-semibold text-[#3F3F46]">Rekomendasi Pengecekan pada Kilometer Ini:</p>
                    <ul id="simResultList" class="mt-2 space-y-1.5 text-xs text-[#18181B]"></ul>
                </div>
            </div>
        </div>

        <!-- Tabel Acuan Interval Servis -->
        <section id="tabel-acuan" class="mt-12 overflow-hidden rounded-xl border border-[#E5E7EB] bg-white">
            <div class="border-b border-[#E5E7EB] px-5 py-4">
                <h2 class="font-semibold">{{ $lang === 'id' ? 'Daftar Standar Interval Perawatan Berkala' : 'Standard Periodic Maintenance Intervals' }}</h2>
                <p class="text-xs text-[#71717A]">{{ $lang === 'id' ? 'Acuan kilometer dan waktu penggantian komponen untuk motor dan mobil.' : 'Mileage and time replacement intervals for motorcycles and cars.' }}</p>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="border-b border-[#E5E7EB] bg-[#FAFAF9] text-left text-xs font-medium text-[#71717A]">
                            <th class="px-5 py-3">{{ $lang === 'id' ? 'Komponen / Servis' : 'Component / Service' }}</th>
                            <th class="px-4 py-3">{{ $lang === 'id' ? 'Tipe' : 'Type' }}</th>
                            <th class="px-4 py-3">{{ $lang === 'id' ? 'Interval Acuan' : 'Reference Interval' }}</th>
                            <th class="px-5 py-3">{{ $lang === 'id' ? 'Catatan Teknis' : 'Technical Note' }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#E5E7EB]">
                        @foreach($standards as $std)
                        <tr>
                            <td class="px-5 py-3.5 font-medium">{{ $lang === 'id' ? $std->service_name_id : $std->service_name_en }}</td>
                            <td class="px-4 py-3.5"><span class="rounded bg-[#F5F5F4] px-2 py-0.5 font-['JetBrains_Mono'] text-[11px] uppercase">{{ $std->vehicle_type }}</span></td>
                            <td class="whitespace-nowrap px-4 py-3.5 text-[#3F3F46]">{{ $lang === 'id' ? $std->interval_label_id : $std->interval_label_en }}</td>
                            <td class="px-5 py-3.5 text-[#71717A]">{{ $lang === 'id' ? $std->notes_id : $std->notes_en }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>
    </main>

    <footer class="mt-20 border-t border-[#E5E7EB] bg-[#18181B] text-[#A1A1AA]">
    <div class="mx-auto max-w-6xl px-4 py-12 md:px-6">
        <div class="grid gap-10 md:grid-cols-[1.5fr_1fr_1fr]">
            <!-- Kolom 1: Brand & Deskripsi -->
            <div>
                <a href="{{ route('home') }}" class="inline-flex items-center gap-2.5">
                    <svg width="30" height="30" viewBox="0 0 32 32" fill="none">
                        <rect width="32" height="32" rx="7" fill="#27272A" />
                        <path d="M7.5 21a8.5 8.5 0 1 1 17 0" stroke="#FFFFFF" stroke-width="2" stroke-linecap="round" />
                        <path d="M16 21l5-6.2" stroke="#D97706" stroke-width="2.4" stroke-linecap="round" />
                        <circle cx="16" cy="21" r="1.8" fill="#D97706" />
                    </svg>
                    <span class="text-base font-bold tracking-tight text-white">Bengkel <span class="text-[#D97706]">OG</span></span>
                </a>
                <p class="mt-3 max-w-sm text-xs leading-relaxed text-[#A1A1AA]">
                    {{ $lang === 'id'
                        ? 'Buku saku perawatan kendaraan digital untuk memantau jadwal ganti oli, masa berlaku pajak STNK, riwayat odometer, dan efisiensi konsumsi BBM harian.'
                        : 'Digital vehicle maintenance logbook to track oil change schedules, registration tax countdowns, odometer history, and daily fuel efficiency.' }}
                </p>
                <div class="mt-4 inline-flex items-center gap-2 rounded-md border border-[#27272A] bg-[#27272A]/60 px-2.5 py-1 font-['JetBrains_Mono'] text-[11px] text-[#E4E4E7]">
                    <span class="size-2 rounded-full bg-emerald-500"></span>
                    <span>MOTOR & MOBIL LOGBOOK</span>
                </div>
            </div>

            <!-- Kolom 2: Navigasi -->
            <div>
                <h3 class="font-['JetBrains_Mono'] text-xs font-semibold uppercase tracking-wider text-white">
                    {{ $lang === 'id' ? 'Navigasi' : 'Navigation' }}
                </h3>
                <ul class="mt-3.5 space-y-2.5 text-xs">
                    <li>
                        <a href="{{ route('home') }}" class="transition-colors hover:text-white">
                            {{ $lang === 'id' ? 'Beranda & Simulator' : 'Home & Simulator' }}
                        </a>
                    </li>
                    <li>
                        <a href="#tabel-acuan" class="transition-colors hover:text-white">
                            {{ $lang === 'id' ? 'Tabel Standar Interval' : 'Standard Interval Table' }}
                        </a>
                    </li>
                    @auth
                        <li>
                            <a href="{{ route('dashboard') }}" class="transition-colors hover:text-[#D97706]">
                                {{ $lang === 'id' ? 'Garasi & Jadwal Servis' : 'Garage & Service Schedule' }}
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('logbook.print') }}" class="transition-colors hover:text-white">
                                {{ $lang === 'id' ? 'Cetak Buku Servis' : 'Print Service Logbook' }}
                            </a>
                        </li>
                    @else
                        <li>
                            <a href="{{ route('login') }}" class="transition-colors hover:text-white">
                                {{ $lang === 'id' ? 'Masuk ke Akun' : 'Sign In' }}
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('register') }}" class="transition-colors hover:text-[#D97706]">
                                {{ $lang === 'id' ? 'Daftar Akun Baru' : 'Create Account' }}
                            </a>
                        </li>
                    @endauth
                </ul>
            </div>

            <!-- Kolom 3: Fitur Utama -->
            <div>
                <h3 class="font-['JetBrains_Mono'] text-xs font-semibold uppercase tracking-wider text-white">
                    {{ $lang === 'id' ? 'Modul Sistem' : 'System Modules' }}
                </h3>
                <ul class="mt-3.5 space-y-2.5 text-xs text-[#A1A1AA]">
                    <li>• Prediksi Jadwal Servis Otomatis</li>
                    <li>• Kalkulator Rasio BBM (KM/Liter)</li>
                    <li>• Pengingat Pajak STNK & Plat 5 Tahunan</li>
                    <li>• Tombol Darurat SOS Bengkel Terdekat</li>
                </ul>
            </div>
        </div>

        <!-- Baris Bawah Copyright -->
        <div class="mt-10 flex flex-col items-center justify-between gap-3 border-t border-[#27272A] pt-6 text-xs text-[#71717A] sm:flex-row">
            <p>&copy; {{ date('Y') }} <span class="font-semibold text-[#E4E4E7]">Bengkel OG</span>. {{ $lang === 'id' ? 'Seluruh hak cipta dilindungi.' : 'All rights reserved.' }}</p>
            <div class="flex items-center gap-4 font-['JetBrains_Mono'] text-[11px]">
                <a href="{{ route('lang.switch', 'id') }}" class="{{ $lang === 'id' ? 'text-[#D97706] font-semibold' : 'hover:text-white' }}">Bahasa Indonesia</a>
                <span>•</span>
                <a href="{{ route('lang.switch', 'en') }}" class="{{ $lang === 'en' ? 'text-[#D97706] font-semibold' : 'hover:text-white' }}">English</a>
            </div>
        </div>
    </div>
</footer>

    <script>
        let simType = 'motor';
        function setSimType(type) {
            simType = type;
            document.getElementById('btnSimMotor').className = type === 'motor' ? 'rounded-md bg-[#18181B] px-2.5 py-1 text-white' : 'rounded-md px-2.5 py-1 text-[#71717A]';
            document.getElementById('btnSimMobil').className = type === 'mobil' ? 'rounded-md bg-[#18181B] px-2.5 py-1 text-white' : 'rounded-md px-2.5 py-1 text-[#71717A]';
            updateSim();
        }
        function updateSim() {
            const km = parseInt(document.getElementById('odoSlider').value);
            document.getElementById('simKmText').innerText = km.toLocaleString('id-ID');
            const items = [];
            if (simType === 'motor') {
                items.push('• Penggantian Oli Mesin (kelipatan 2.500 km)');
                if (km % 5000 === 0 || km >= 5000) items.push('• Ganti Oli Gardan / Transmisi Matic (kelipatan 5.000 km)');
                if (km >= 10000) items.push('• Cek Kampas Rem Depan/Belakang & Busi (kelipatan 10.000 km)');
                if (km >= 12000) items.push('• Bersihkan / Ganti Saringan Udara');
                if (km >= 24000) items.push('• Wajib Cek V-Belt & Roller CVT (24.000–25.000 km)');
            } else {
                items.push('• Penggantian Oli Mesin & Filter Oli (kelipatan 5.000–10.000 km)');
                if (km >= 10000) items.push('• Rotasi Ban, Spooring/Balancing & Cek Kampas Rem (10.000 km)');
                if (km >= 20000) items.push('• Ganti Filter Udara, Filter Kabin & Cek Air Radiator (20.000 km)');
                if (km >= 40000) items.push('• Kuras Minyak Rem, Oli Transmisi & Cek Sabuk Timing Belt (40.000 km)');
            }
            document.getElementById('simResultList').innerHTML = items.map(i => `<li>${i}</li>`).join('');
        }
        updateSim();

        // Tutup dropdown otomatis kalau klik di luar area menu
        document.addEventListener('click', function (e) {
            const menu = document.getElementById('homeAccountMenu');
            const drop = document.getElementById('homeDropdown');
            if (menu && drop && !menu.contains(e.target)) {
                drop.classList.add('hidden');
            }
        });
    </script>
</body>
</html>