<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buku Panduan & Jadwal Perawatan Kendaraan | Bengkel OG</title>
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('favicon.png') }}">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        .goog-te-banner-frame.skiptranslate,
        iframe.skiptranslate,
        #goog-gt-tt,
        .goog-te-balloon-frame,
        .goog-tooltip,
        .goog-tooltip:hover {
            display: none !important;
        }
        body {
            top: 0px !important;
            position: static !important;
        }
        .goog-text-highlight {
            background-color: transparent !important;
            box-shadow: none !important;
        }
    </style>
</head>
<body class="bg-[#F5F5F4] font-['Inter'] text-[#18181B] antialiased">
    @php $lang = 'id'; @endphp

    <!-- Header -->
    @include('partials.navbar')

    <main class="mx-auto max-w-6xl px-4 py-8 md:px-6 md:py-12">
        <!-- Grid Utama: Kiri Info Teknis, Kanan Kalkulator Simulasi Odometer -->
        <div class="grid gap-8 lg:grid-cols-[1.15fr_1fr] lg:items-center">
            <div>
                <div class="inline-flex items-center gap-2 rounded border border-[#D4D4D8] bg-white px-2.5 py-1 font-['JetBrains_Mono'] text-xs font-medium text-[#3F3F46]">
                    <span class="size-2 rounded-full bg-[#D97706]"></span>
                    <span>LOGBOOK PERAWATAN & BBM KENDARAAN</span>
                </div>
                <h1 class="mt-4 text-3xl font-bold tracking-tight text-[#18181B] md:text-4xl">
                    Catatan servis, odometer, pajak STNK, dan konsumsi bensin dalam satu buku.
                </h1>
                <p class="mt-3 text-base leading-relaxed text-[#71717A]">
                    Dirancang untuk pemilik motor dan mobil harian agar jadwal ganti oli, kampas rem, V-belt, hingga perpanjangan STNK tidak pernah terlewat.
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
                        Buat Buku Servis Kendaraan
                    </a>
                    <a href="#tabel-acuan" class="rounded-lg border border-[#D4D4D8] bg-white px-5 py-2.5 text-sm font-medium text-[#18181B] hover:bg-[#FAFAF9]">
                        Tabel Interval Acuan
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
                        <p class="font-['JetBrains_Mono'] text-2xl font-bold text-[#18181B]"><span id="simKmText" class="notranslate">10.000</span> <span class="text-sm font-normal text-[#71717A]">km</span></p>
                    </div>
                    <input id="odoSlider" type="range" min="1000" max="60000" step="500" value="10000" oninput="updateSim()"
                        class="mt-2 h-2 w-full cursor-pointer appearance-none rounded-lg bg-[#E5E7EB] accent-[#D97706]">
                    <div class="notranslate mt-1 flex justify-between font-['JetBrains_Mono'] text-[10px] text-[#A1A1AA]">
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
                <h2 class="font-semibold">Daftar Standar Interval Perawatan Berkala</h2>
                <p class="text-xs text-[#71717A]">Acuan kilometer dan waktu penggantian komponen untuk motor dan mobil.</p>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="border-b border-[#E5E7EB] bg-[#FAFAF9] text-left text-xs font-medium text-[#71717A]">
                            <th class="px-5 py-3">Komponen / Servis</th>
                            <th class="px-4 py-3">Tipe</th>
                            <th class="px-4 py-3">Interval Acuan</th>
                            <th class="px-5 py-3">Catatan Teknis</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#E5E7EB]">
                        @foreach($standards as $std)
                        <tr>
                            <td class="px-5 py-3.5 font-medium">{{ $std->service_name_id }}</td>
                            <td class="px-4 py-3.5"><span class="rounded bg-[#F5F5F4] px-2 py-0.5 font-['JetBrains_Mono'] text-[11px] uppercase">{{ $std->vehicle_type }}</span></td>
                            <td class="whitespace-nowrap px-4 py-3.5 text-[#3F3F46]">{{ $std->interval_label_id }}</td>
                            <td class="px-5 py-3.5 text-[#71717A]">{{ $std->notes_id }}</td>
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
                        <img src="{{ asset('favicon.png') }}" alt="Logo Bengkel OG" class="size-8 rounded-lg object-cover">
                        <span class="notranslate text-base font-bold tracking-tight text-white">Bengkel <span class="text-[#D97706]">OG</span></span>
                    </a>
                    <p class="mt-3 max-w-sm text-xs leading-relaxed text-[#A1A1AA]">
                        Buku saku perawatan kendaraan digital untuk memantau jadwal ganti oli, masa berlaku pajak STNK, riwayat odometer, dan efisiensi konsumsi BBM harian.
                    </p>
                    <div class="mt-4 inline-flex items-center gap-2 rounded-md border border-[#27272A] bg-[#27272A]/60 px-2.5 py-1 font-['JetBrains_Mono'] text-[11px] text-[#E4E4E7]">
                        <span class="size-2 rounded-full bg-emerald-500"></span>
                        <span>MOTOR & MOBIL LOGBOOK</span>
                    </div>
                </div>

                <!-- Kolom 2: Navigasi -->
                <div>
                    <h3 class="font-['JetBrains_Mono'] text-xs font-semibold uppercase tracking-wider text-white">
                        Navigasi
                    </h3>
                    <ul class="mt-3.5 space-y-2.5 text-xs">
                        <li>
                            <a href="{{ route('home') }}" class="transition-colors hover:text-white">Beranda & Simulator</a>
                        </li>
                        <li>
                            <a href="#tabel-acuan" class="transition-colors hover:text-white">Tabel Standar Interval</a>
                        </li>
                        @auth
                            <li>
                                <a href="{{ route('dashboard') }}" class="transition-colors hover:text-[#D97706]">Garasi & Jadwal Servis</a>
                            </li>
                            <li>
                                <a href="{{ route('logbook.print') }}" class="transition-colors hover:text-white">Cetak Buku Servis</a>
                            </li>
                        @else
                            <li>
                                <a href="{{ route('login') }}" class="transition-colors hover:text-white">Masuk ke Akun</a>
                            </li>
                            <li>
                                <a href="{{ route('register') }}" class="transition-colors hover:text-[#D97706]">Daftar Akun Baru</a>
                            </li>
                        @endauth
                    </ul>
                </div>

                <!-- Kolom 3: Fitur Utama -->
                <div>
                    <h3 class="font-['JetBrains_Mono'] text-xs font-semibold uppercase tracking-wider text-white">
                        Modul Sistem
                    </h3>
                    <ul class="mt-3.5 space-y-2.5 text-xs text-[#A1A1AA]">
                        <li>• Prediksi Jadwal Servis Otomatis</li>
                        <li>• Kalkulator Rasio BBM (KM/Liter)</li>
                        <li>• Pengingat Pajak STNK & Plat 5 Tahunan</li>
                        <li>• Tombol Darurat SOS Bengkel Terdekat</li>
                    </ul>
                </div>
            </div>

            <!-- Baris Bawah Copyright & Saklar Bahasa Cepat -->
            <div class="mt-10 flex flex-col items-center justify-between gap-3 border-t border-[#27272A] pt-6 text-xs text-[#71717A] sm:flex-row">
                <p>&copy; {{ date('Y') }} <span class="notranslate font-semibold text-[#E4E4E7]">Bengkel OG</span>. Seluruh hak cipta dilindungi.</p>
                <div class="notranslate flex items-center gap-3 font-['JetBrains_Mono'] text-[11px]">
                    <button type="button" onclick="applyOgLanguage('id')" class="hover:text-white">Bahasa Indonesia</button>
                    <span>•</span>
                    <button type="button" onclick="applyOgLanguage('en')" class="hover:text-white">English</button>
                    <span>•</span>
                    <button type="button" onclick="applyOgLanguage('ms')" class="hover:text-white">Melayu</button>
                    <span>•</span>
                    <button type="button" onclick="applyOgLanguage('ar')" class="hover:text-white">العربية</button>
                </div>
            </div>
        </div>
    </footer>

    <!-- Hidden Google Translate Engine -->
    <div id="google_translate_element" class="hidden"></div>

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

        document.addEventListener('click', function (e) {
            const menu = document.getElementById('homeAccountMenu');
            const drop = document.getElementById('homeDropdown');
            if (menu && drop && !menu.contains(e.target)) {
                drop.classList.add('hidden');
            }
        });

        // Auto-Translate Multi-Bahasa untuk Seluruh Halaman
        function googleTranslateElementInit() {
            new google.translate.TranslateElement({
                pageLanguage: 'id',
                includedLanguages: 'id,en,ms,ar,ja,ko,zh-CN,de,fr,es',
                autoDisplay: false
            }, 'google_translate_element');
        }

        function applyOgLanguage(lang) {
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

        document.addEventListener('DOMContentLoaded', function () {
            const savedLang = localStorage.getItem('og_selected_lang') || 'id';

            const oldLangLink = document.querySelector('a[href*="/lang/"]');
            if (oldLangLink) {
                const wrapper = oldLangLink.parentElement;
                if (wrapper) {
                    wrapper.innerHTML = `
                        <div class="notranslate relative inline-flex items-center">
                            <select id="ogLangSelect" onchange="applyOgLanguage(this.value)" aria-label="Pilih Bahasa"
                                class="cursor-pointer appearance-none rounded-full border border-[#E5E7EB] bg-white py-1 pl-3 pr-7 font-['JetBrains_Mono'] text-xs font-semibold text-[#18181B] outline-none transition-colors hover:border-[#D97706] focus:border-[#D97706]">
                                <option value="id">ID · Indonesia</option>
                                <option value="en">EN · English</option>
                                <option value="ms">MS · Melayu</option>
                                <option value="ar">AR · العربية</option>
                                <option value="ja">JA · 日本語</option>
                                <option value="ko">KO · 한국어</option>
                                <option value="zh-CN">ZH · 中文</option>
                            </select>
                            <svg class="pointer-events-none absolute right-2.5 size-3 text-[#71717A]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                            </svg>
                        </div>
                    `;
                    const sel = document.getElementById('ogLangSelect');
                    if (sel) sel.value = savedLang;
                }
            }

            document.querySelectorAll('a[href="{{ route('home') }}"] span').forEach(el => {
                if (el.textContent.includes('Bengkel')) el.classList.add('notranslate');
            });
        });
    </script>
    <script src="//translate.google.com/translate_a/element.js?cb=googleTranslateElementInit"></script>
</body>
</html>