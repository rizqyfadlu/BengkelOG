@extends('layouts.app')
@section('title', 'Garasi & Jadwal Servis | Bengkel OG')

@section('content')
@php
    $lang = session('locale', 'id');
    $overdueItems = $activeVehicle ? $activeVehicle->reminders->where('status', 'jatuh_tempo') : collect();
@endphp

<div class="mx-auto flex max-w-6xl flex-col gap-6 px-4 py-6 md:px-6 md:py-8">

    <!-- Executive Broadcast dari Owner (Real-Time Auto Hide + Bisa Ditutup Per User) -->
    <div id="broadcastAlert" data-broadcast-id="{{ $broadcast?->id ?? '' }}"
        class="{{ $broadcast ? '' : 'hidden' }} flex flex-col gap-3 rounded-xl border border-amber/40 bg-amber-wash p-4 md:flex-row md:items-center md:justify-between">
        <div class="min-w-0 flex-1">
            <p class="font-mono text-[11px] font-semibold uppercase tracking-wider text-amber-dark">PENGUMUMAN RESMI BENGKEL OG</p>
            <p id="broadcastTitle" class="mt-0.5 text-sm font-semibold text-ink">{{ $broadcast?->title }}</p>
            <p id="broadcastMessage" class="text-sm text-ink-2">{{ $broadcast?->message }}</p>
        </div>
        <div class="flex shrink-0 items-center gap-2">
            <button type="button" onclick="triggerVibrate('broadcastAlert')" class="rounded-lg border border-amber/40 bg-paper px-3 py-1.5 text-xs font-medium text-amber-dark hover:bg-amber-soft">
                Tes Getar
            </button>
            <button type="button" onclick="dismissBroadcast()" title="Tutup pengumuman di perangkat ini"
                class="rounded-lg border border-line-strong bg-paper px-2.5 py-1.5 text-xs font-semibold text-muted hover:bg-canvas hover:text-ink">
                Tutup ×
            </button>
        </div>
    </div>

    <!-- Header Garasi + Switcher Kendaraan + Tombol SOS Mogok -->
    <div class="flex flex-wrap items-end justify-between gap-3">
        <div>
            <h1 class="text-xl font-semibold tracking-tight md:text-2xl">
                {{ $lang === 'id' ? 'Garasi & Buku Perawatan' : 'Garage & Maintenance Ledger' }}
            </h1>
            <p class="mt-1 text-sm text-muted">
                {{ $lang === 'id' ? 'Pantau odometer, prediksi tanggal servis, pajak STNK, dan konsumsi BBM.' : 'Track odometer, predicted service dates, registration tax, and fuel economy.' }}
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            @if($vehicles->count() > 0)
            <div class="inline-flex rounded-lg border border-line bg-paper p-0.5 text-sm">
                @foreach($vehicles as $v)
                <a href="{{ route('dashboard', ['vehicle_id' => $v->id]) }}"
                   class="whitespace-nowrap rounded-md px-3 py-1.5 {{ $activeVehicle && $v->id === $activeVehicle->id ? 'bg-ink font-medium text-white' : 'text-muted hover:text-ink' }}">
                    {{ $v->brand_model }}
                </a>
                @endforeach
            </div>
            @endif

            <button onclick="document.getElementById('modalAddVehicle').classList.remove('hidden')"
                class="rounded-lg bg-amber px-3.5 py-2 text-sm font-medium text-white hover:bg-amber-dark">
                + {{ $lang === 'id' ? 'Kendaraan' : 'Vehicle' }}
            </button>

            <button onclick="openSosModal()"
                class="rounded-lg border border-danger-line bg-danger-soft px-3.5 py-2 text-sm font-semibold text-danger hover:bg-danger hover:text-white">
                SOS Mogok
            </button>
        </div>
    </div>

    @if($activeVehicle)
        <!-- Banner Peringatan Jatuh Tempo + Tombol Getar -->
        @if($overdueItems->count() > 0)
        @php $firstDue = $overdueItems->first(); @endphp
        <div id="urgentAlert" role="alert" class="flex flex-col gap-4 rounded-xl border border-danger-line bg-danger-soft p-4 md:flex-row md:items-center md:p-5">
            <div class="flex min-w-0 flex-1 gap-3">
                <span class="grid size-9 shrink-0 place-items-center rounded-lg bg-danger font-mono text-base font-bold text-white">!</span>
                <div class="min-w-0">
                    <p class="text-sm font-semibold text-danger-dark">
                        {{ $lang === 'id' ? 'Jatuh Tempo' : 'Due Now' }}: {{ $overdueItems->map(fn($r) => $lang === 'id' ? $r->standard->service_name_id : $r->standard->service_name_en)->implode(', ') }} — {{ $activeVehicle->brand_model }} (<span class="font-mono">{{ $activeVehicle->plate_number }}</span>)
                    </p>
                    <p class="mt-0.5 text-sm text-ink-2">
                        {{ $lang === 'id' ? 'Odometer saat ini' : 'Current odometer' }} {{ number_format($activeVehicle->current_odometer, 0, ',', '.') }} km. Segera lakukan servis dan catat ke logbook.
                    </p>
                </div>
            </div>
            <div class="flex flex-wrap gap-2 md:shrink-0">
                <button onclick="openCompleteModal({{ $firstDue->id }}, '{{ $firstDue->standard->service_name_id }}')"
                    class="inline-flex items-center gap-2 whitespace-nowrap rounded-lg bg-amber px-3.5 py-2 text-sm font-medium text-white hover:bg-amber-dark">
                    {{ $lang === 'id' ? 'Tandai Sudah Servis' : 'Mark as Serviced' }}
                </button>
                <button onclick="triggerVibrate('urgentAlert')"
                    class="inline-flex items-center gap-2 whitespace-nowrap rounded-lg border border-line-strong bg-paper px-3.5 py-2 text-sm font-medium text-ink hover:bg-canvas">
                    {{ $lang === 'id' ? 'Tes Notifikasi Getar' : 'Test Vibration Alert' }}
                </button>
            </div>
        </div>
        @endif

        <!-- Panel Utama Kendaraan: Identitas, Odometer, Gauge Kesehatan SVG, & Kartu STNK -->
        @php
            $hs = $activeVehicle->health_score;
            $circumference = 2 * 3.14159 * 26;
            $dashOffset = $circumference - ($hs / 100) * $circumference;
            $gaugeStroke = $hs >= 80 ? '#15803D' : ($hs >= 50 ? '#D97706' : '#DC2626');

            $stnkDays = $activeVehicle->stnk_due_date
                ? (int) now()->startOfDay()->diffInDays(\Carbon\Carbon::parse($activeVehicle->stnk_due_date)->startOfDay(), false)
                : null;
        @endphp

        <section class="grid grid-cols-1 overflow-hidden rounded-xl border border-line bg-paper md:grid-cols-2 lg:grid-cols-[1.1fr_1.45fr_1fr_1.15fr]">
            <!-- Kolom 1: Identitas Kendaraan -->
            <div class="border-b border-line p-4 md:border-r md:p-5 lg:border-b-0">
                <div class="flex items-center justify-between">
                    <span class="font-mono text-[11px] font-semibold uppercase tracking-wider text-muted">{{ strtoupper($activeVehicle->vehicle_type) }} · {{ $activeVehicle->year ?? '-' }}</span>
                    <span class="rounded border border-line-strong bg-canvas px-1.5 py-0.5 font-mono text-xs font-semibold tracking-wide">
                        {{ $activeVehicle->plate_number }}
                    </span>
                </div>
                <p class="mt-2 text-lg font-bold tracking-tight">{{ $activeVehicle->brand_model }}</p>
                <div class="mt-1 flex items-center justify-between gap-2">
                    <p class="truncate text-xs text-muted">{{ $activeVehicle->specs_note ?: ($lang === 'id' ? 'Standar Pabrikan' : 'Factory Standard') }}</p>
                    <button type="button" onclick="document.getElementById('modalEditVehicle').classList.remove('hidden')"
                        class="shrink-0 rounded-md border border-line-strong bg-sunken px-2.5 py-1 text-[11px] font-medium text-ink transition-colors hover:bg-canvas">
                        {{ $lang === 'id' ? 'Edit' : 'Edit' }}
                    </button>
                </div>
            </div>

            <!-- Kolom 2: Odometer Digital & Update KM -->
            <div class="border-b border-line p-4 md:p-5 lg:border-b-0 lg:border-r">
                <div class="flex items-center justify-between">
                    <p class="text-xs text-muted">{{ $lang === 'id' ? 'Odometer Saat Ini' : 'Current Odometer' }}</p>
                    <span class="font-mono text-[11px] text-muted">~{{ $activeVehicle->daily_km }} km/{{ $lang === 'id' ? 'hari' : 'day' }}</span>
                </div>
                <div class="mt-1.5 flex flex-wrap items-end justify-between gap-2">
                    <p class="tnum font-mono text-3xl font-bold tracking-tight">
                        {{ number_format($activeVehicle->current_odometer, 0, ',', '.') }}
                        <span class="text-sm font-medium text-muted">km</span>
                    </p>
                    <form method="POST" action="{{ route('vehicles.odometer', $activeVehicle) }}" class="flex items-center gap-1.5">
                        @csrf
                        <input type="number" name="current_odometer" min="{{ $activeVehicle->current_odometer + 1 }}"
                            placeholder="{{ $activeVehicle->current_odometer + 100 }}" required
                            class="tnum w-28 rounded-lg border border-line-strong bg-sunken px-2.5 py-1.5 font-mono text-sm outline-none focus:border-amber focus:bg-paper">
                        <button type="submit" class="rounded-lg bg-ink px-3 py-1.5 text-xs font-semibold text-white hover:bg-ink-2">+ KM</button>
                    </form>
                </div>
            </div>

            <!-- Kolom 3: Gauge Lingkaran SVG Kesehatan Kendaraan -->
            <div class="flex items-center gap-3.5 border-b border-line p-4 md:border-b-0 md:border-r md:p-5">
                <div class="relative size-16 shrink-0">
                    <svg class="size-16 -rotate-90" viewBox="0 0 64 64">
                        <circle cx="32" cy="32" r="26" fill="none" stroke="#E5E7EB" stroke-width="6" />
                        <circle cx="32" cy="32" r="26" fill="none" stroke="{{ $gaugeStroke }}" stroke-width="6"
                            stroke-dasharray="{{ $circumference }}" stroke-dashoffset="{{ $dashOffset }}" stroke-linecap="round" />
                    </svg>
                    <span class="tnum absolute inset-0 grid place-items-center font-mono text-sm font-bold">{{ $hs }}%</span>
                </div>
                <div>
                    <p class="text-xs text-muted">{{ $lang === 'id' ? 'Indeks Kesehatan' : 'Health Index' }}</p>
                    <p class="mt-0.5 text-sm font-semibold {{ $hs >= 80 ? 'text-ok' : 'text-danger' }}">
                        {{ $hs >= 80 ? ($lang === 'id' ? 'Kondisi Prima' : 'Prime Condition') : ($lang === 'id' ? 'Perlu Perawatan' : 'Needs Attention') }}
                    </p>
                    <p class="mt-0.5 text-[11px] text-muted">{{ $overdueItems->count() }} {{ $lang === 'id' ? 'komponen lewat' : 'overdue' }}</p>
                </div>
            </div>

            <!-- Kolom 4: Kartu Mini STNK & Countdown Pajak -->
            <div class="bg-sunken/60 p-4 md:p-5">
                <div class="flex items-center justify-between">
                    <span class="font-mono text-[11px] font-semibold uppercase tracking-wider text-ink-2">PAJAK STNK</span>
                    @if($stnkDays !== null)
                        <span class="rounded px-1.5 py-0.5 font-mono text-[11px] font-semibold {{ $stnkDays < 0 ? 'bg-danger-soft text-danger' : ($stnkDays <= 30 ? 'bg-amber-soft text-amber-dark' : 'bg-ok-soft text-ok') }}">
                            {{ $stnkDays < 0 ? 'Telat ' . abs($stnkDays) . ' hr' : $stnkDays . ' hr lagi' }}
                        </span>
                    @endif
                </div>
                @if($activeVehicle->stnk_due_date)
                    <p class="tnum mt-1.5 font-mono text-base font-bold text-ink">
                        {{ \Carbon\Carbon::parse($activeVehicle->stnk_due_date)->format('d M Y') }}
                    </p>
                    <p class="mt-0.5 text-[11px] text-muted">
                        Plat 5 Thn: {{ $activeVehicle->plate_due_date ? \Carbon\Carbon::parse($activeVehicle->plate_due_date)->format('M Y') : '-' }}
                    </p>
                @else
                    <p class="mt-1.5 text-xs text-muted">Tanggal STNK belum diisi.</p>
                @endif
            </div>
        </section>

        <!-- Tabel Interval & Status Perawatan (Dengan Prediksi Tanggal Otomatis) -->
        <section class="overflow-hidden rounded-xl border border-line bg-paper">
            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-line px-4 py-3.5 md:px-5">
                <div>
                    <h2 class="font-semibold">{{ $lang === 'id' ? 'Interval & Prediksi Jadwal Servis' : 'Maintenance Intervals & Predicted Schedule' }}</h2>
                    <p class="text-xs text-muted">{{ $lang === 'id' ? 'Estimasi tanggal servis dihitung otomatis dari sisa jarak dibagi rata-rata harian (' . $activeVehicle->daily_km . ' km/hari).' : 'Estimated due dates calculated automatically from daily mileage.' }}</p>
                </div>
                <span class="rounded-md bg-canvas px-3 py-1 font-mono text-xs font-medium text-ink">
                    {{ $activeVehicle->reminders->count() }} {{ $lang === 'id' ? 'Komponen' : 'Items' }}
                </span>
            </div>

            <div class="hidden grid-cols-[minmax(0,1.4fr)_minmax(0,1fr)_minmax(0,1.3fr)_minmax(0,1.25fr)_8rem] gap-4 border-b border-line bg-sunken px-5 py-2.5 text-xs font-medium text-muted lg:grid">
                <span>{{ $lang === 'id' ? 'Komponen Servis' : 'Service Component' }}</span>
                <span>{{ $lang === 'id' ? 'Interval Acuan' : 'Reference Interval' }}</span>
                <span>{{ $lang === 'id' ? 'Catatan Teknis' : 'Technical Note' }}</span>
                <span>{{ $lang === 'id' ? 'Sisa & Estimasi Tanggal' : 'Remaining & Est. Date' }}</span>
                <span class="text-right">{{ $lang === 'id' ? 'Aksi' : 'Action' }}</span>
            </div>

            <ul class="divide-y divide-line">
                @foreach($activeVehicle->reminders as $rem)
                @php
                    $std = $rem->standard;
                    $remKm = $rem->next_service_km ? ($rem->next_service_km - $activeVehicle->current_odometer) : null;
                    $estDays = ($remKm !== null && $remKm > 0 && $activeVehicle->daily_km > 0)
                        ? (int) ceil($remKm / $activeVehicle->daily_km)
                        : null;

                    $pct = 100;
                    if ($remKm !== null && $std->interval_km) {
                        $pct = max(5, min(100, round(($remKm / $std->interval_km) * 100)));
                    }
                    if ($rem->status === 'jatuh_tempo') $pct = 100;

                    $barColor = $rem->status === 'jatuh_tempo' ? 'bg-danger' : ($rem->status === 'segera' ? 'bg-amber' : 'bg-ink');
                    $textColor = $rem->status === 'jatuh_tempo' ? 'text-danger' : ($rem->status === 'segera' ? 'text-amber-dark' : 'text-ink-2');
                @endphp
                <li class="grid grid-cols-1 gap-3 px-4 py-3.5 md:px-5 lg:grid-cols-[minmax(0,1.4fr)_minmax(0,1fr)_minmax(0,1.3fr)_minmax(0,1.25fr)_8rem] lg:items-center">
                    <div>
                        <p class="text-sm font-medium">{{ $lang === 'id' ? $std->service_name_id : $std->service_name_en }}</p>
                        <p class="mt-0.5 text-xs text-muted lg:hidden">{{ $lang === 'id' ? $std->notes_id : $std->notes_en }}</p>
                    </div>
                    <p class="text-xs text-ink-2 md:text-sm">{{ $lang === 'id' ? $std->interval_label_id : $std->interval_label_en }}</p>
                    <p class="hidden text-sm text-muted lg:block">{{ $lang === 'id' ? $std->notes_id : $std->notes_en }}</p>
                    <div>
                        <div class="flex items-baseline justify-between gap-2">
                            <span class="tnum text-xs font-semibold {{ $textColor }}">
                                @if($remKm !== null)
                                    {{ $remKm <= 0 ? ($lang === 'id' ? 'Lewat ' . abs($remKm) . ' km' : 'Over by ' . abs($remKm) . ' km') : number_format($remKm, 0, ',', '.') . ' km lagi' }}
                                @else
                                    {{ $rem->next_service_date ? \Carbon\Carbon::parse($rem->next_service_date)->format('d M Y') : 'Aman' }}
                                @endif
                            </span>
                            @if($estDays !== null)
                                <span class="font-mono text-[11px] text-muted">~{{ now()->addDays($estDays)->format('d M') }}</span>
                            @elseif($rem->status === 'jatuh_tempo')
                                <span class="text-[11px] font-semibold text-danger">{{ $lang === 'id' ? 'Terlambat' : 'Overdue' }}</span>
                            @endif
                        </div>
                        <div class="mt-1.5 h-1.5 overflow-hidden rounded-full bg-canvas">
                            <div class="h-full rounded-full {{ $barColor }}" style="width: {{ $pct }}%"></div>
                        </div>
                    </div>
                    <div class="flex justify-end">
                        <button onclick="openCompleteModal({{ $rem->id }}, '{{ $std->service_name_id }}')"
                            class="whitespace-nowrap rounded-lg px-3 py-1.5 text-xs font-medium transition-colors {{ $rem->status === 'jatuh_tempo' ? 'bg-amber text-white hover:bg-amber-dark' : 'border border-line px-3 py-1.5 text-ink-2 hover:bg-canvas' }}">
                            {{ $rem->status === 'jatuh_tempo' ? ($lang === 'id' ? 'Tandai servis' : 'Mark serviced') : ($lang === 'id' ? 'Catat' : 'Log') }}
                        </button>
                    </div>
                </li>
                @endforeach
            </ul>
        </section>

        <!-- Modul Kalkulator & Catatan BBM (Fuel Economy Log) -->
        <section class="grid overflow-hidden rounded-xl border border-line bg-paper lg:grid-cols-[20rem_minmax(0,1fr)]">
            <x-fuel-summary-card :fuel-stats="$fuelStats" :lang="$lang" />

            <div class="min-w-0">
                <div class="flex flex-wrap items-center justify-between gap-3 border-b border-line px-4 py-3.5 md:px-5">
                    <h3 class="text-sm font-semibold">{{ $lang === 'id' ? 'Riwayat Pengisian Bensin' : 'Refuel History' }}</h3>
                    <button onclick="document.getElementById('modalAddFuel').classList.remove('hidden')"
                        class="rounded-lg bg-ink px-3 py-1.5 text-xs font-medium text-white hover:bg-ink-2">
                        + {{ $lang === 'id' ? 'Catat Isi BBM' : 'Log Refuel' }}
                    </button>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[680px] text-sm">
                        <thead>
                            <tr class="border-b border-line bg-sunken text-left text-xs font-medium text-muted">
                                <th class="px-4 py-2.5 md:px-5">Tanggal</th>
                                <th class="px-3 py-2.5">Jenis BBM</th>
                                <th class="px-3 py-2.5 text-right">Liter</th>
                                <th class="px-3 py-2.5 text-right">Odometer</th>
                                <th class="px-3 py-2.5 text-right">Efisiensi</th>
                                <th class="px-3 py-2.5 text-right">Biaya/km</th>
                                <th class="px-3 py-2.5 text-right">Total Bayar</th>
                                <th class="px-4 py-2.5 text-right md:px-5">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-line">
                            @forelse($activeVehicle->fuelLogs->sortByDesc('odometer') as $fuel)
                            @php
                                $metric = $fuelStats['perLogMetrics'][$fuel->id] ?? null;
                            @endphp
                            <tr>
                                <td class="whitespace-nowrap px-4 py-3 text-muted md:px-5">{{ \Carbon\Carbon::parse($fuel->fill_date)->format('d M Y') }}</td>
                                <td class="px-3 py-3 font-medium">{{ $fuel->fuel_type }}</td>
                                <td class="tnum whitespace-nowrap px-3 py-3 text-right font-mono">{{ number_format($fuel->liters, 2, ',', '.') }} L</td>
                                <td class="tnum whitespace-nowrap px-3 py-3 text-right font-mono text-ink-2">{{ number_format($fuel->odometer, 0, ',', '.') }} km</td>
                                <td class="tnum whitespace-nowrap px-3 py-3 text-right font-mono text-ink-2">
                                    {{ ($metric && $metric['km_per_liter'] !== null) ? number_format($metric['km_per_liter'], 1, ',', '.') . ' km/L' : '--' }}
                                </td>
                                <td class="tnum whitespace-nowrap px-3 py-3 text-right font-mono text-ink-2">
                                    {{ ($metric && $metric['cost_per_km'] !== null) ? 'Rp ' . number_format($metric['cost_per_km'], 0, ',', '.') : '--' }}
                                </td>
                                <td class="tnum whitespace-nowrap px-3 py-3 text-right font-mono font-medium">Rp {{ number_format($fuel->total_price, 0, ',', '.') }}</td>
                                <td class="whitespace-nowrap px-4 py-3 text-right md:px-5">
                                    <form method="POST" action="{{ route('fuel.destroy', $fuel) }}" onsubmit="return confirm('Hapus catatan pengisian BBM ini?');" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="rounded-md border border-danger-line bg-danger-soft px-2.5 py-1 text-xs font-medium text-danger transition-colors hover:bg-danger hover:text-white">
                                            Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr><td colspan="8" class="px-5 py-6 text-center text-xs text-muted">Belum ada catatan pengisian BBM. Klik "+ Catat Isi BBM" untuk mulai memantau konsumsi bensin.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </section>

        <!-- Buku Biaya Servis (Expense Logbook) -->
        <section class="grid overflow-hidden rounded-xl border border-line bg-paper lg:grid-cols-[18rem_minmax(0,1fr)]">
            <div class="border-b border-line p-4 md:p-5 lg:border-b-0 lg:border-r">
                <h2 class="font-semibold">{{ $lang === 'id' ? 'Buku Biaya Servis' : 'Service Expense Logbook' }}</h2>
                <p class="mt-4 text-xs text-muted">{{ $lang === 'id' ? 'Pengeluaran Servis Bulan Ini' : 'Service Spend This Month' }}</p>
                <p class="tnum mt-1 font-mono text-2xl font-semibold tracking-tight">Rp {{ number_format($monthlySpend, 0, ',', '.') }}</p>
                <p class="mt-2 text-xs text-muted">{{ $lang === 'id' ? 'Total semua riwayat:' : 'All-time total:' }} <span class="font-mono font-medium text-ink">Rp {{ number_format($activeVehicle->serviceLogs->sum('cost'), 0, ',', '.') }}</span></p>
            </div>
            <div class="min-w-0">
                <div class="flex flex-wrap items-center justify-between gap-3 border-b border-line px-4 py-3.5 md:px-5">
                    <h3 class="text-sm font-semibold">{{ $lang === 'id' ? 'Riwayat Servis & Suku Cadang' : 'Service & Parts History' }}</h3>
                    <a href="{{ route('logbook.print') }}" target="_blank" class="no-print inline-flex items-center gap-2 whitespace-nowrap rounded-lg border border-line-strong px-3 py-1.5 text-sm font-medium hover:bg-canvas">
                        {{ $lang === 'id' ? 'Cetak Buku Servis' : 'Print Service Book' }}
                    </a>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[600px] text-sm">
                        <thead>
                            <tr class="border-b border-line bg-sunken text-left text-xs font-medium text-muted">
                                <th class="px-4 py-2.5 md:px-5">Tanggal</th>
                                <th class="px-3 py-2.5">Servis</th>
                                <th class="px-3 py-2.5">Bengkel</th>
                                <th class="px-3 py-2.5 text-right">KM</th>
                                <th class="px-4 py-2.5 text-right md:px-5">Biaya</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-line">
                            @forelse($activeVehicle->serviceLogs->sortByDesc('service_date') as $log)
                            <tr>
                                <td class="whitespace-nowrap px-4 py-3 text-muted md:px-5">{{ \Carbon\Carbon::parse($log->service_date)->format('d M Y') }}</td>
                                <td class="px-3 py-3 font-medium">{{ $log->service_title }}</td>
                                <td class="px-3 py-3 text-ink-2">{{ $log->workshop_name ?? '-' }}</td>
                                <td class="whitespace-nowrap px-3 py-3 text-right font-mono text-ink-2">{{ number_format($log->odometer_at_service, 0, ',', '.') }}</td>
                                <td class="whitespace-nowrap px-4 py-3 text-right font-mono font-medium md:px-5">Rp {{ number_format($log->cost, 0, ',', '.') }}</td>
                            </tr>
                            @empty
                            <tr><td colspan="5" class="px-5 py-6 text-center text-xs text-muted">Belum ada catatan servis untuk kendaraan ini.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </section>
    @else
        <div class="rounded-xl border border-line bg-paper p-10 text-center">
            <h2 class="text-base font-semibold">Garasi Anda Masih Kosong</h2>
            <p class="mt-1 text-sm text-muted">Tambahkan motor atau mobil pertama Anda untuk mulai memantau jadwal servis, pajak STNK, dan konsumsi bensin.</p>
            <button onclick="document.getElementById('modalAddVehicle').classList.remove('hidden')" class="mt-4 rounded-lg bg-amber px-4 py-2 text-sm font-medium text-white">+ Tambah Kendaraan</button>
        </div>
    @endif
</div>

<!-- Modal Tambah Kendaraan (Lengkap dengan Tanggal STNK & Plat) -->
<div id="modalAddVehicle" class="fixed inset-0 z-50 hidden flex items-center justify-center bg-black/50 p-4">
    <div class="w-full max-w-md rounded-xl border border-line bg-paper p-6">
        <h3 class="text-base font-semibold">Tambah Kendaraan Baru</h3>
        <form method="POST" action="{{ route('vehicles.store') }}" class="mt-4 space-y-3">
            @csrf
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-medium">Jenis Kendaraan</label>
                    <select name="vehicle_type" class="mt-1 w-full rounded-lg border border-line-strong px-3 py-2 text-sm">
                        <option value="motor">Sepeda Motor</option>
                        <option value="mobil">Mobil</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-medium">Tahun Pembuatan</label>
                    <input type="number" name="year" value="2023" class="mt-1 w-full rounded-lg border border-line-strong px-3 py-2 text-sm">
                </div>
            </div>
            <div>
                <label class="block text-xs font-medium">Merek & Tipe (Contoh: Honda Vario 150 / Avanza)</label>
                <input type="text" name="brand_model" required class="mt-1 w-full rounded-lg border border-line-strong px-3 py-2 text-sm">
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-medium">Nomor Polisi</label>
                    <input type="text" name="plate_number" placeholder="BL 1234 XX" required class="mt-1 w-full rounded-lg border border-line-strong px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-medium">Odometer Saat Ini (KM)</label>
                    <input type="number" name="current_odometer" value="0" required class="mt-1 w-full rounded-lg border border-line-strong px-3 py-2 text-sm">
                </div>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-medium">Jatuh Tempo Pajak STNK</label>
                    <input type="date" name="stnk_due_date" class="mt-1 w-full rounded-lg border border-line-strong px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-medium">Ganti Plat 5 Tahunan</label>
                    <input type="date" name="plate_due_date" class="mt-1 w-full rounded-lg border border-line-strong px-3 py-2 text-sm">
                </div>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-medium">Rata-rata KM/Hari</label>
                    <input type="number" name="daily_km" value="15" required class="mt-1 w-full rounded-lg border border-line-strong px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-medium">Spek Oli / Ban (Opsional)</label>
                    <input type="text" name="specs_note" placeholder="Oli 0.8L / Ban 90/80" class="mt-1 w-full rounded-lg border border-line-strong px-3 py-2 text-sm">
                </div>
            </div>
            <div class="flex justify-end gap-2 pt-3">
                <button type="button" onclick="document.getElementById('modalAddVehicle').classList.add('hidden')" class="rounded-lg border border-line-strong px-4 py-2 text-sm">Batal</button>
                <button type="submit" class="rounded-lg bg-amber px-4 py-2 text-sm font-medium text-white">Simpan Kendaraan</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Edit & Hapus Kendaraan -->
@if($activeVehicle)
<div id="modalEditVehicle" class="fixed inset-0 z-50 hidden flex items-center justify-center bg-black/50 p-4">
    <div class="w-full max-w-md rounded-xl border border-line bg-paper p-6">
        <div class="flex items-center justify-between">
            <h3 class="text-base font-semibold">{{ $lang === 'id' ? 'Edit Data Kendaraan' : 'Edit Vehicle Details' }}</h3>
            <button type="button" onclick="document.getElementById('modalEditVehicle').classList.add('hidden')" class="text-sm text-muted hover:text-ink">Tutup</button>
        </div>
        <form method="POST" action="{{ route('vehicles.update', $activeVehicle) }}" class="mt-4 space-y-3">
            @csrf
            @method('PUT')
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-medium">Jenis Kendaraan</label>
                    <select name="vehicle_type" class="mt-1 w-full rounded-lg border border-line-strong px-3 py-2 text-sm">
                        <option value="motor" {{ $activeVehicle->vehicle_type === 'motor' ? 'selected' : '' }}>Sepeda Motor</option>
                        <option value="mobil" {{ $activeVehicle->vehicle_type === 'mobil' ? 'selected' : '' }}>Mobil</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-medium">Tahun Pembuatan</label>
                    <input type="number" name="year" value="{{ $activeVehicle->year }}" class="mt-1 w-full rounded-lg border border-line-strong px-3 py-2 text-sm">
                </div>
            </div>
            <div>
                <label class="block text-xs font-medium">Merek & Tipe</label>
                <input type="text" name="brand_model" value="{{ $activeVehicle->brand_model }}" required class="mt-1 w-full rounded-lg border border-line-strong px-3 py-2 text-sm">
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-medium">Nomor Polisi</label>
                    <input type="text" name="plate_number" value="{{ $activeVehicle->plate_number }}" required class="mt-1 w-full rounded-lg border border-line-strong px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-medium">Odometer Saat Ini (KM)</label>
                    <input type="number" name="current_odometer" value="{{ $activeVehicle->current_odometer }}" min="0" required class="mt-1 w-full rounded-lg border border-line-strong px-3 py-2 text-sm">
                </div>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-medium">Jatuh Tempo Pajak STNK</label>
                    <input type="date" name="stnk_due_date" value="{{ $activeVehicle->stnk_due_date ? \Carbon\Carbon::parse($activeVehicle->stnk_due_date)->format('Y-m-d') : '' }}" class="mt-1 w-full rounded-lg border border-line-strong px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-medium">Ganti Plat 5 Tahunan</label>
                    <input type="date" name="plate_due_date" value="{{ $activeVehicle->plate_due_date ? \Carbon\Carbon::parse($activeVehicle->plate_due_date)->format('Y-m-d') : '' }}" class="mt-1 w-full rounded-lg border border-line-strong px-3 py-2 text-sm">
                </div>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-medium">Rata-rata KM/Hari</label>
                    <input type="number" name="daily_km" value="{{ $activeVehicle->daily_km }}" min="1" required class="mt-1 w-full rounded-lg border border-line-strong px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-medium">Spek Oli / Ban (Opsional)</label>
                    <input type="text" name="specs_note" value="{{ $activeVehicle->specs_note }}" placeholder="Oli 0.8L / Ban 90/80" class="mt-1 w-full rounded-lg border border-line-strong px-3 py-2 text-sm">
                </div>
            </div>
            <div class="flex items-center justify-between gap-2 pt-3">
                <button type="submit" form="formDeleteVehicle" onclick="return confirm('Hapus kendaraan {{ $activeVehicle->brand_model }} beserta seluruh riwayat servis & BBM-nya?');"
                    class="rounded-lg border border-danger-line bg-danger-soft px-3.5 py-2 text-sm font-medium text-danger hover:bg-danger hover:text-white">
                    Hapus
                </button>
                <div class="flex gap-2">
                    <button type="button" onclick="document.getElementById('modalEditVehicle').classList.add('hidden')" class="rounded-lg border border-line-strong px-4 py-2 text-sm">Batal</button>
                    <button type="submit" class="rounded-lg bg-amber px-4 py-2 text-sm font-medium text-white hover:bg-amber-dark">Simpan Perubahan</button>
                </div>
            </div>
        </form>
        <form id="formDeleteVehicle" method="POST" action="{{ route('vehicles.destroy', $activeVehicle) }}" class="hidden">
            @csrf
            @method('DELETE')
        </form>
    </div>
</div>
@endif

<!-- Modal Catat Isi BBM -->
@if($activeVehicle)
<div id="modalAddFuel" class="fixed inset-0 z-50 hidden flex items-center justify-center bg-black/50 p-4">
    <div class="w-full max-w-md rounded-xl border border-line bg-paper p-6">
        <h3 class="text-base font-semibold">Catat Pengisian BBM</h3>
        <p class="mt-0.5 text-xs text-muted">{{ $activeVehicle->brand_model }} ({{ $activeVehicle->plate_number }})</p>
        <form method="POST" action="{{ route('vehicles.fuel', $activeVehicle) }}" class="mt-4 space-y-3">
            @csrf
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-medium">Tanggal Isi</label>
                    <input type="date" name="fill_date" value="{{ date('Y-m-d') }}" required class="mt-1 w-full rounded-lg border border-line-strong px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-medium">Jenis BBM</label>
                    <select name="fuel_type" class="mt-1 w-full rounded-lg border border-line-strong px-3 py-2 text-sm">
                        <option value="Pertalite">Pertalite</option>
                        <option value="Pertamax">Pertamax</option>
                        <option value="Pertamax Turbo">Pertamax Turbo</option>
                        <option value="Solar / Dexlite">Solar / Dexlite</option>
                    </select>
                </div>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-medium">Jumlah Liter</label>
                    <input type="number" step="0.01" name="liters" placeholder="3.5" required class="mt-1 w-full rounded-lg border border-line-strong px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-medium">Total Bayar (Rp)</label>
                    <input type="number" name="total_price" placeholder="35000" required class="mt-1 w-full rounded-lg border border-line-strong px-3 py-2 text-sm">
                </div>
            </div>
            <div>
                <label class="block text-xs font-medium">Odometer Saat Isi Bensin (KM)</label>
                <input type="number" name="odometer" min="{{ $activeVehicle->current_odometer }}" value="{{ $activeVehicle->current_odometer }}" required class="mt-1 w-full rounded-lg border border-line-strong px-3 py-2 text-sm">
            </div>
            <div class="flex justify-end gap-2 pt-3">
                <button type="button" onclick="document.getElementById('modalAddFuel').classList.add('hidden')" class="rounded-lg border border-line-strong px-4 py-2 text-sm">Batal</button>
                <button type="submit" class="rounded-lg bg-ink px-4 py-2 text-sm font-medium text-white">Simpan Catatan BBM</button>
            </div>
        </form>
    </div>
</div>
@endif

<!-- Modal Tandai Sudah Servis -->
<div id="modalCompleteService" class="fixed inset-0 z-50 hidden flex items-center justify-center bg-black/50 p-4">
    <div class="w-full max-w-md rounded-xl border border-line bg-paper p-6">
        <h3 class="text-base font-semibold">Catat Servis Selesai</h3>
        <p id="completeServiceTitle" class="mt-0.5 text-xs font-medium text-amber-dark"></p>
        <form id="formCompleteService" method="POST" class="mt-4 space-y-3">
            @csrf
            <div>
                <label class="block text-xs font-medium">Biaya Servis (Rp)</label>
                <input type="number" name="cost" value="75000" required class="mt-1 w-full rounded-lg border border-line-strong px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-medium">Nama Bengkel</label>
                <input type="text" name="workshop_name" value="{{ auth()->user()->favorite_workshop }}" class="mt-1 w-full rounded-lg border border-line-strong px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-medium">Catatan Sparepart / Oli</label>
                <input type="text" name="notes" placeholder="Contoh: Ganti oli MPX2 + ring baut" class="mt-1 w-full rounded-lg border border-line-strong px-3 py-2 text-sm">
            </div>
            <div class="flex justify-end gap-2 pt-3">
                <button type="button" onclick="document.getElementById('modalCompleteService').classList.add('hidden')" class="rounded-lg border border-line-strong px-4 py-2 text-sm">Batal</button>
                <button type="submit" class="rounded-lg bg-amber px-4 py-2 text-sm font-medium text-white">Simpan & Reset Jadwal</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Darurat SOS Mogok (GPS + Google Maps + WA Bengkel Langganan) -->
<div id="modalSos" class="fixed inset-0 z-50 hidden flex items-center justify-center bg-black/50 p-4">
    <div class="w-full max-w-md rounded-xl border border-danger-line bg-paper p-6">
        <div class="flex items-center justify-between">
            <span class="rounded bg-danger-soft px-2 py-0.5 font-mono text-xs font-bold text-danger">BANTUAN DARURAT MOGOK</span>
            <button onclick="document.getElementById('modalSos').classList.add('hidden')" class="text-sm text-muted hover:text-ink">Tutup</button>
        </div>
        <h3 class="mt-2 text-lg font-bold">Kendaraan Bermasalah di Jalan?</h3>
        <p class="mt-1 text-xs text-muted">Gunakan GPS perangkat untuk mencari bengkel terdekat atau hubungi mekanik langganan Anda.</p>

        <div class="mt-4 rounded-lg border border-line bg-sunken p-3 font-mono text-xs">
            <p class="text-muted">Status Koordinat GPS:</p>
            <p id="gpsStatus" class="mt-1 font-semibold text-ink">Mendeteksi lokasi perangkat...</p>
        </div>

        <div class="mt-4 space-y-2.5">
            <a id="btnMapsBengkel" href="https://www.google.com/maps/search/bengkel+terdekat" target="_blank"
                class="block w-full rounded-lg bg-danger py-2.5 text-center text-sm font-semibold text-white hover:bg-danger-dark">
                Buka Bengkel Terdekat di Google Maps
            </a>

            @if(auth()->user()->workshop_phone)
            @php
                $waPhone = preg_replace('/^0/', '62', preg_replace('/\D/', '', auth()->user()->workshop_phone));
                $waText = urlencode("Halo " . (auth()->user()->favorite_workshop ?? 'Bengkel') . ", kendaraan saya (" . ($activeVehicle->brand_model ?? '') . " - " . ($activeVehicle->plate_number ?? '') . ") sedang mogok di jalan. Mohon bantuan darurat.");
            @endphp
            <a href="https://wa.me/{{ $waPhone }}?text={{ $waText }}" target="_blank"
                class="block w-full rounded-lg border border-line-strong bg-paper py-2.5 text-center text-sm font-semibold text-ink hover:bg-canvas">
                Chat WA: {{ auth()->user()->favorite_workshop ?? 'Bengkel Langganan' }}
            </a>
            @else
            <a href="{{ route('profile') }}" class="block w-full rounded-lg border border-line bg-canvas py-2 text-center text-xs text-muted hover:text-ink">
                + Atur nomor WhatsApp bengkel langganan di Profil
            </a>
            @endif
        </div>
    </div>
</div>

@push('scripts')
<script>
    // Manajemen Broadcast: Bisa ditutup per user & hilang otomatis tanpa refresh jika dihentikan Owner
    const broadcastBox = document.getElementById('broadcastAlert');
    const broadcastTitleEl = document.getElementById('broadcastTitle');
    const broadcastMsgEl = document.getElementById('broadcastMessage');

    function isBroadcastDismissed(id) {
        return id && localStorage.getItem('dismissed_broadcast_' + id) === '1';
    }

    function dismissBroadcast() {
        const currentId = broadcastBox.dataset.broadcastId;
        if (currentId) {
            localStorage.setItem('dismissed_broadcast_' + currentId, '1');
        }
        broadcastBox.classList.add('hidden');
    }

    // Cek saat halaman pertama kali dibuka apakah user ini sudah menutup broadcast ID tersebut
    (function initBroadcastVisibility() {
        const initialId = broadcastBox.dataset.broadcastId;
        if (!initialId || isBroadcastDismissed(initialId)) {
            broadcastBox.classList.add('hidden');
        }
    })();

    // Polling ringan tiap 4 detik agar begitu Owner stop/kirim broadcast, langsung sinkron tanpa refresh
    setInterval(async () => {
        try {
            const res = await fetch('{{ route("api.broadcast.status") }}', {
                headers: { 'Accept': 'application/json' }
            });
            if (!res.ok) return;
            const data = await res.json();

            if (!data.active) {
                broadcastBox.dataset.broadcastId = '';
                broadcastBox.classList.add('hidden');
            } else {
                const newId = String(data.id);
                broadcastBox.dataset.broadcastId = newId;
                broadcastTitleEl.innerText = data.title;
                broadcastMsgEl.innerText = data.message;

                if (!isBroadcastDismissed(newId)) {
                    broadcastBox.classList.remove('hidden');
                }
            }
        } catch (e) {}
    }, 4000);

    function openCompleteModal(reminderId, serviceName) {
        document.getElementById('completeServiceTitle').innerText = serviceName;
        document.getElementById('formCompleteService').action = '/reminders/' + reminderId + '/complete';
        document.getElementById('modalCompleteService').classList.remove('hidden');
    }

    function openSosModal() {
        document.getElementById('modalSos').classList.remove('hidden');
        triggerVibrate('modalSos');
        const statusEl = document.getElementById('gpsStatus');
        const mapsBtn = document.getElementById('btnMapsBengkel');

        if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition(
                (pos) => {
                    const lat = pos.coords.latitude.toFixed(5);
                    const lng = pos.coords.longitude.toFixed(5);
                    statusEl.innerText = `Terdeteksi: ${lat}, ${lng}`;
                    mapsBtn.href = `https://www.google.com/maps/search/bengkel+terdekat/@${lat},${lng},15z`;
                },
                () => {
                    statusEl.innerText = 'Izin GPS ditolak - membuka pencarian umum.';
                }
            );
        } else {
            statusEl.innerText = 'Browser tidak mendukung GPS.';
        }
    }

    @if($overdueItems->count() > 0 && auth()->user()->vibration_enabled)
        window.addEventListener('load', () => triggerVibrate('urgentAlert'));
    @endif
</script>
@endpush
@endsection