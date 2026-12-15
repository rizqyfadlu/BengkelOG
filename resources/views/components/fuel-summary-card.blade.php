@props([
    'fuelStats',
    'lang' => 'id',
])

@php
    $avgKm = $fuelStats['avgKmPerLiter'] ?? null;
    $avgCost = $fuelStats['avgCostPerKm'] ?? null;
    $trend = $fuelStats['trend'] ?? ['status' => 'insufficient', 'delta' => null, 'percentage' => null];
    $monthlySpend = $fuelStats['monthlyFuelSpend'] ?? 0;
@endphp

<div class="border-b border-line p-4 md:p-5 lg:border-b-0 lg:border-r">
    <div class="flex items-center justify-between">
        <h2 class="font-semibold">{{ $lang === 'id' ? 'Konsumsi & Biaya BBM' : 'Fuel Economy & Cost' }}</h2>
        <span class="rounded bg-canvas px-2 py-0.5 font-mono text-[11px] font-medium text-ink-2">KM/L &amp; RP/KM</span>
    </div>

    <div class="mt-4 grid grid-cols-2 gap-3">
        <div class="rounded-lg border border-line bg-sunken p-3">
            <p class="text-[11px] text-muted">{{ $lang === 'id' ? 'Rata-rata Efisiensi' : 'Avg Efficiency' }}</p>
            <p class="tnum mt-1 font-mono text-2xl font-bold tracking-tight text-ink">
                {{ $avgKm !== null ? number_format($avgKm, 1, ',', '.') : '--' }}
                <span class="text-xs font-medium text-muted">km/L</span>
            </p>
        </div>
        <div class="rounded-lg border border-line bg-sunken p-3">
            <p class="text-[11px] text-muted">{{ $lang === 'id' ? 'Biaya per Km' : 'Cost per Km' }}</p>
            <p class="tnum mt-1 font-mono text-xl font-bold tracking-tight text-ink">
                {{ $avgCost !== null ? 'Rp ' . number_format($avgCost, 0, ',', '.') : '--' }}
                <span class="text-[11px] font-medium text-muted">/km</span>
            </p>
        </div>
    </div>

    <div class="mt-3">
        @if($trend['status'] === 'irit')
            <span class="inline-flex items-center gap-1.5 rounded-full border border-ok/30 bg-ok-soft px-2.5 py-1 text-xs font-medium text-ok">
                <span>&#9650;</span>
                {{ $lang === 'id' ? 'Lebih Irit' : 'More Efficient' }}
                (+{{ number_format(abs($trend['percentage']), 1, ',', '.') }}%)
            </span>
        @elseif($trend['status'] === 'boros')
            <span class="inline-flex items-center gap-1.5 rounded-full border border-danger-line bg-danger-soft px-2.5 py-1 text-xs font-medium text-danger">
                <span>&#9660;</span>
                {{ $lang === 'id' ? 'Lebih Boros' : 'Less Efficient' }}
                (-{{ number_format(abs($trend['percentage']), 1, ',', '.') }}%)
            </span>
        @elseif($trend['status'] === 'stabil')
            <span class="inline-flex items-center gap-1.5 rounded-full border border-line-strong bg-canvas px-2.5 py-1 text-xs font-medium text-ink-2">
                <span>&#8226;</span>
                {{ $lang === 'id' ? 'Stabil vs pengisian lalu' : 'Stable vs previous' }}
            </span>
        @else
            <p class="text-[11px] text-muted">
                {{ $lang === 'id' ? 'Catat minimal 2x isi BBM untuk hitung km/L & Rp/km (3x untuk tren).' : 'Log at least 2 fill-ups for km/L & cost/km (3 for trend).' }}
            </p>
        @endif
    </div>

    <div class="mt-4 border-t border-line pt-3">
        <p class="text-xs text-muted">{{ $lang === 'id' ? 'Total Pengeluaran BBM Bulan Ini:' : 'Fuel Spend This Month:' }}</p>
        <p class="tnum mt-0.5 font-mono text-sm font-semibold text-ink">Rp {{ number_format($monthlySpend, 0, ',', '.') }}</p>
    </div>
</div>
