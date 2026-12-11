@extends('layouts.app')
@section('title', 'Panel Owner / CEO — Bengkel OG')

@section('content')
<div class="mx-auto flex max-w-6xl flex-col gap-6 px-4 py-6 md:px-8 md:py-8">
    <div>
        <span class="rounded bg-amber-soft px-2 py-0.5 font-mono text-[11px] font-semibold text-amber-dark">EXECUTIVE COMMAND</span>
        <h1 class="mt-1 text-xl font-semibold tracking-tight md:text-2xl">Panel Owner — Bengkel OG</h1>
        <p class="mt-1 text-sm text-muted">Ringkasan kesehatan armada global, kontrol akses admin, siaran darurat getar, dan audit log sistem.</p>
    </div>

    <!-- 4 Executive KPI Cards -->
    <section class="grid grid-cols-2 overflow-hidden rounded-xl border border-line bg-paper lg:grid-cols-4">
        <div class="border-b border-r border-line p-4 md:p-5 lg:border-b-0">
            <p class="text-xs text-muted">Total Pengguna</p>
            <p class="tnum mt-1.5 font-mono text-2xl font-semibold">{{ $totalUsers }}</p>
        </div>
        <div class="border-b border-line p-4 md:p-5 lg:border-b-0 lg:border-r">
            <p class="text-xs text-muted">Armada (Motor / Mobil)</p>
            <p class="tnum mt-1.5 font-mono text-2xl font-semibold">{{ $motorCount }} <span class="text-sm font-normal text-muted">Mtr</span> · {{ $mobilCount }} <span class="text-sm font-normal text-muted">Mbl</span></p>
        </div>
        <div class="border-r border-line p-4 md:p-5">
            <p class="text-xs text-muted">Fleet Health Index</p>
            <div class="mt-1.5 flex items-baseline gap-2">
                <p class="tnum font-mono text-2xl font-semibold">{{ $fleetHealth }}%</p>
                <span class="rounded bg-ok-soft px-1.5 py-0.5 text-xs font-medium text-ok">Sehat</span>
            </div>
        </div>
        <div class="p-4 md:p-5">
            <p class="text-xs text-muted">Rata-rata Biaya Servis</p>
            <p class="tnum mt-1.5 font-mono text-2xl font-semibold">Rp {{ number_format($avgSpend, 0, ',', '.') }}</p>
        </div>
    </section>

    <!-- Executive Broadcast Box + Role Management -->
    <div class="grid gap-6 lg:grid-cols-2">
        <!-- Broadcast Peringatan Massal -->
        <section class="rounded-xl border border-line bg-paper p-5">
            <h2 class="font-semibold">Executive Broadcast & Pemicu Getar Massal</h2>
            <p class="mt-0.5 text-xs text-muted">Kirim pengumuman penting ke seluruh dashboard pengguna (misal: peringatan cuaca/mudik).</p>

            <form method="POST" action="{{ route('owner.broadcast') }}" class="mt-4 space-y-3">
                @csrf
                <div>
                    <label class="block text-xs font-medium">Judul Pengumuman</label>
                    <input type="text" name="title" placeholder="Contoh: Peringatan Musim Hujan — Cek Alur Ban & Rem!" required class="mt-1 w-full rounded-lg border border-line-strong px-3 py-2 text-sm outline-none focus:border-amber">
                </div>
                <div>
                    <label class="block text-xs font-medium">Isi Pesan Broadcast</label>
                    <textarea name="message" rows="3" placeholder="Pastikan ketebalan kampas rem dan tekanan angin ban dalam kondisi optimal sebelum berkendara..." required class="mt-1 w-full rounded-lg border border-line-strong px-3 py-2 text-sm outline-none focus:border-amber"></textarea>
                </div>
                <button type="submit" class="rounded-lg bg-amber px-4 py-2 text-sm font-medium text-white hover:bg-amber-dark">Kirim Broadcast ke Semua User</button>
            </form>
        </section>

        <!-- Manajemen Role Admin -->
        <section class="overflow-hidden rounded-xl border border-line bg-paper">
            <div class="border-b border-line px-5 py-3.5">
                <h2 class="font-semibold">Kontrol Akses & Promosi Admin</h2>
                <p class="text-xs text-muted">Hanya Owner yang dapat mengangkat atau mencabut hak akses Admin.</p>
            </div>
            <ul class="divide-y divide-line">
                @foreach($users as $usr)
                <li class="flex items-center justify-between gap-3 px-5 py-3">
                    <div class="min-w-0">
                        <p class="truncate text-sm font-medium">{{ $usr->name }}</p>
                        <p class="truncate font-mono text-xs text-muted">{{ $usr->email }}</p>
                    </div>
                    @if($usr->role === 'owner')
                        <span class="rounded bg-ink px-2.5 py-1 font-mono text-xs font-semibold text-white">OWNER</span>
                    @else
                        <form method="POST" action="{{ route('owner.users.role', $usr) }}" class="flex items-center gap-1.5">
                            @csrf
                            <select name="role" class="rounded border border-line-strong bg-canvas px-2 py-1 font-mono text-xs">
                                <option value="user" {{ $usr->role === 'user' ? 'selected' : '' }}>USER</option>
                                <option value="admin" {{ $usr->role === 'admin' ? 'selected' : '' }}>ADMIN</option>
                            </select>
                            <button type="submit" class="rounded bg-ink px-2.5 py-1 text-xs font-medium text-white hover:bg-ink-2">Ubah</button>
                        </form>
                    @endif
                </li>
                @endforeach
            </ul>
        </section>
    </div>

    <!-- Audit Log Aktivitas Sistem -->
    <section class="overflow-hidden rounded-xl border border-line bg-paper">
        <div class="border-b border-line px-4 py-3.5 md:px-5">
            <h2 class="font-semibold">Live Audit Log Aktivitas Pengelola</h2>
            <p class="text-xs text-muted">Rekam jejak otomatis setiap perubahan data master oleh Admin maupun Owner.</p>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full min-w-[600px] text-sm">
                <thead>
                    <tr class="border-b border-line bg-sunken text-left text-xs font-medium text-muted">
                        <th class="px-4 py-2.5 md:px-5">Waktu</th>
                        <th class="px-3 py-2.5">Pengelola</th>
                        <th class="px-3 py-2.5">Aktivitas</th>
                        <th class="px-3 py-2.5">Target</th>
                        <th class="px-4 py-2.5 text-right md:px-5">IP Address</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-line">
                    @foreach($auditLogs as $log)
                    <tr>
                        <td class="whitespace-nowrap px-4 py-3 font-mono text-xs text-muted md:px-5">{{ $log->created_at->format('d M Y H:i') }}</td>
                        <td class="px-3 py-3 font-medium">{{ $log->user->name ?? 'System' }}</td>
                        <td class="px-3 py-3 text-ink-2">{{ $log->action }}</td>
                        <td class="px-3 py-3 font-mono text-xs text-muted">{{ $log->target }}</td>
                        <td class="px-4 py-3 text-right font-mono text-xs text-muted md:px-5">{{ $log->ip_address }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>
</div>
@endsection