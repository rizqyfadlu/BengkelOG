<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Buku Servis Digital — Bengkel OG</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @media print {
            .no-print { display: none !important; }
            @page { margin: 14mm; }
        }
    </style>
</head>
<body class="bg-white p-8 text-[#18181B] print:p-0">
    <div class="mx-auto max-w-4xl">
        <div class="no-print mb-6 flex items-center justify-between rounded-lg border border-[#E5E7EB] bg-[#FAFAF9] p-4">
            <p class="text-sm text-[#3F3F46]">Pratinjau Cetak Buku Servis Resmi <strong>Bengkel OG</strong></p>
            <button type="button" onclick="window.print()" class="rounded-lg bg-[#D97706] px-4 py-2 text-sm font-medium text-white hover:bg-[#B45309]">Cetak / Simpan PDF</button>
        </div>

        <div class="flex items-center justify-between border-b-2 border-[#18181B] pb-4">
            <div>
                <h1 class="text-2xl font-bold tracking-tight">BENGKEL <span class="text-[#D97706]">OG</span></h1>
                <p class="text-xs text-[#71717A]">Buku Riwayat Perawatan & Logbook Servis Kendaraan</p>
            </div>
            <div class="text-right text-xs text-[#3F3F46]">
                <p>Pemilik: <strong>{{ auth()->user()->name }}</strong></p>
                <p>Dicetak: {{ now()->format('d M Y, H:i') }} WIB</p>
            </div>
        </div>

        @foreach($vehicles as $v)
        <div class="mt-8">
            <div class="mb-3 flex items-center justify-between rounded bg-[#F5F5F4] px-4 py-2.5">
                <div>
                    <h2 class="font-semibold">{{ $v->brand_model }} ({{ strtoupper($v->vehicle_type) }})</h2>
                    <p class="text-xs text-[#71717A]">Odometer Terakhir: {{ number_format($v->current_odometer, 0, ',', '.') }} km</p>
                </div>
                <span class="rounded border border-[#D4D4D8] bg-white px-2.5 py-1 font-mono text-xs font-bold">{{ $v->plate_number }}</span>
            </div>

            <table class="w-full border-collapse border border-[#E5E7EB] text-xs">
                <thead>
                    <tr class="bg-[#FAFAF9] text-left">
                        <th class="border border-[#E5E7EB] px-3 py-2">Tanggal</th>
                        <th class="border border-[#E5E7EB] px-3 py-2">Jenis Servis</th>
                        <th class="border border-[#E5E7EB] px-3 py-2">Bengkel</th>
                        <th class="border border-[#E5E7EB] px-3 py-2">Catatan</th>
                        <th class="border border-[#E5E7EB] px-3 py-2 text-right">KM</th>
                        <th class="border border-[#E5E7EB] px-3 py-2 text-right">Biaya</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($v->serviceLogs->sortByDesc('service_date') as $log)
                    <tr>
                        <td class="border border-[#E5E7EB] px-3 py-2">{{ \Carbon\Carbon::parse($log->service_date)->format('d/m/Y') }}</td>
                        <td class="border border-[#E5E7EB] px-3 py-2 font-medium">{{ $log->service_title }}</td>
                        <td class="border border-[#E5E7EB] px-3 py-2">{{ $log->workshop_name ?? '-' }}</td>
                        <td class="border border-[#E5E7EB] px-3 py-2 text-[#71717A]">{{ $log->notes ?? '-' }}</td>
                        <td class="border border-[#E5E7EB] px-3 py-2 text-right font-mono">{{ number_format($log->odometer_at_service, 0, ',', '.') }}</td>
                        <td class="border border-[#E5E7EB] px-3 py-2 text-right font-mono">Rp {{ number_format($log->cost, 0, ',', '.') }}</td>
                    </tr>
                    @empty
                    <tr><td colspan="6" class="border border-[#E5E7EB] px-3 py-4 text-center text-[#71717A]">Belum ada riwayat servis.</td></tr>
                    @endforelse
                </tbody>
                <tfoot>
                    <tr class="bg-[#FAFAF9] font-semibold">
                        <td colspan="5" class="border border-[#E5E7EB] px-3 py-2 text-right">Total Pengeluaran Perawatan</td>
                        <td class="border border-[#E5E7EB] px-3 py-2 text-right font-mono">Rp {{ number_format($v->serviceLogs->sum('cost'), 0, ',', '.') }}</td>
                    </tr>
                </tfoot>
            </table>
        </div>
        @endforeach
    </div>
</body>
</html>