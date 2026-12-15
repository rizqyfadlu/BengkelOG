@extends('layouts.app')
@section('title', 'Panel Owner | Bengkel OG')

@section('content')
@if($pinLocked ?? false)
    <!-- Gerbang Verifikasi PIN Owner -->
    <div class="mx-auto flex min-h-[70vh] max-w-md items-center px-4 py-10">
        <div class="w-full rounded-2xl border border-line bg-paper p-6 text-center shadow-sm md:p-8">
            <div class="mx-auto grid size-14 place-items-center rounded-2xl bg-ink text-amber">
                <svg class="size-7" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                </svg>
            </div>
            <span class="mt-4 inline-block rounded bg-amber-soft px-2 py-0.5 font-mono text-[11px] font-bold text-amber-dark">EXECUTIVE SECURITY GATE</span>
            <h1 class="mt-2 text-xl font-bold tracking-tight text-ink">Masukkan PIN Owner</h1>
            <p class="mt-1 text-xs text-muted">Verifikasi PIN khusus pemilik untuk mengakses kendali penuh Bengkel OG.</p>

            @if($errors->any())
                <div class="mt-4 rounded-lg border border-danger-line bg-danger-soft p-2.5 text-xs font-medium text-danger">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('owner.verify-pin') }}" class="mt-5 space-y-4">
                @csrf
                <input type="password" name="pin" maxlength="6" inputmode="numeric" autofocus required
                    placeholder="••••"
                    class="w-full rounded-xl border border-line-strong bg-sunken px-4 py-3 text-center font-mono text-2xl font-bold tracking-[0.5em] outline-none focus:border-amber focus:bg-paper">
                <button type="submit" class="w-full rounded-xl bg-ink py-3 text-sm font-semibold text-white transition-colors hover:bg-ink-2">
                    Buka Ruang Owner
                </button>
            </form>
        </div>
    </div>
@else
    <div class="mx-auto flex max-w-6xl flex-col gap-6 px-4 py-6 md:px-6 md:py-8">
        <div class="flex flex-wrap items-end justify-between gap-3">
            <div>
                <span class="rounded bg-amber-soft px-2 py-0.5 font-mono text-[11px] font-semibold text-amber-dark">EXECUTIVE COMMAND</span>
                <h1 class="mt-1 text-xl font-semibold tracking-tight md:text-2xl">Panel Owner Bengkel OG</h1>
                <p class="mt-1 text-sm text-muted">Ringkasan kesehatan armada global, kontrol kendaraan user, akses admin, dan audit log sistem.</p>
            </div>
            <form method="POST" action="{{ route('owner.lock-pin') }}">
                @csrf
                <button type="submit" class="inline-flex items-center gap-1.5 rounded-lg border border-line-strong bg-paper px-3.5 py-2 text-xs font-semibold text-ink hover:bg-canvas">
                    <svg class="size-3.5 text-amber-dark" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                    </svg>
                    <span>Kunci Ulang PIN</span>
                </button>
            </form>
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

        <!-- Analitik Ekstra: Perputaran Servis, BBM Global, & Top Bengkel Langganan -->
        <section class="grid gap-6 lg:grid-cols-2">
            <div class="rounded-xl border border-line bg-paper p-5">
                <h2 class="font-semibold">Perputaran Transaksi & BBM Pengguna</h2>
                <p class="mt-0.5 text-xs text-muted">Akumulasi catatan perawatan dan konsumsi bahan bakar seluruh armada.</p>
                <div class="mt-4 grid grid-cols-3 gap-3">
                    <div class="rounded-lg border border-line bg-sunken p-3">
                        <p class="text-[11px] text-muted">Total Biaya Servis</p>
                        <p class="tnum mt-1 font-mono text-sm font-bold text-ink">Rp {{ number_format($totalServiceRevenue, 0, ',', '.') }}</p>
                    </div>
                    <div class="rounded-lg border border-line bg-sunken p-3">
                        <p class="text-[11px] text-muted">Total Volume BBM</p>
                        <p class="tnum mt-1 font-mono text-sm font-bold text-ink">{{ number_format($totalFuelLiters, 1, ',', '.') }} L</p>
                    </div>
                    <div class="rounded-lg border border-line bg-sunken p-3">
                        <p class="text-[11px] text-muted">Total Belanja BBM</p>
                        <p class="tnum mt-1 font-mono text-sm font-bold text-ink">Rp {{ number_format($totalFuelSpend, 0, ',', '.') }}</p>
                    </div>
                </div>

                <!-- Ubah PIN Keamanan Owner -->
                <div class="mt-5 border-t border-line pt-4">
                    <h3 class="text-xs font-bold uppercase tracking-wider text-ink-2">Ubah PIN Keamanan Owner (4-6 Digit)</h3>
                    @if($errors->has('new_pin'))
                        <p class="mt-1 text-xs text-danger">{{ $errors->first('new_pin') }}</p>
                    @endif
                    <form method="POST" action="{{ route('owner.update-pin') }}" class="mt-2.5 flex flex-wrap items-center gap-2">
                        @csrf
                        <input type="password" name="new_pin" maxlength="6" inputmode="numeric" placeholder="PIN Baru" required
                            class="w-36 rounded-lg border border-line-strong px-3 py-1.5 font-mono text-xs outline-none focus:border-amber">
                        <input type="password" name="new_pin_confirmation" maxlength="6" inputmode="numeric" placeholder="Ulangi PIN" required
                            class="w-36 rounded-lg border border-line-strong px-3 py-1.5 font-mono text-xs outline-none focus:border-amber">
                        <button type="submit" class="rounded-lg bg-ink px-3.5 py-1.5 text-xs font-semibold text-white hover:bg-ink-2">
                            Simpan PIN
                        </button>
                    </form>
                </div>
            </div>

            <div class="rounded-xl border border-line bg-paper p-5">
                <h2 class="font-semibold">Bengkel Paling Sering Dikunjungi</h2>
                <p class="mt-0.5 text-xs text-muted">Peringkat bengkel berdasarkan catatan riwayat servis pengguna.</p>
                <div class="mt-4 divide-y divide-line">
                    @forelse($topWorkshops as $ws)
                        <div class="flex items-center justify-between py-2.5 text-xs">
                            <div>
                                <p class="font-semibold text-ink">{{ $ws->workshop_name }}</p>
                                <p class="text-muted">{{ $ws->visits }}x kunjungan tercatat</p>
                            </div>
                            <span class="font-mono font-semibold text-ink">Rp {{ number_format($ws->total_cost, 0, ',', '.') }}</span>
                        </div>
                    @empty
                        <p class="py-6 text-center text-xs text-muted">Belum ada data nama bengkel pada riwayat servis.</p>
                    @endforelse
                </div>
            </div>
        </section>

        <!-- Executive Broadcast Box + Role Management -->
        <div class="grid gap-6 lg:grid-cols-2">
            <!-- Broadcast Peringatan Massal -->
            <section class="rounded-xl border border-line bg-paper p-5">
                <div class="flex items-start justify-between gap-2">
                    <div>
                        <h2 class="font-semibold">Executive Broadcast & Pemicu Getar Massal</h2>
                        <p class="mt-0.5 text-xs text-muted">Kirim pengumuman penting ke seluruh dashboard pengguna.</p>
                    </div>
                    @if($activeBroadcast)
                        <form method="POST" action="{{ route('owner.broadcast.stop') }}">
                            @csrf
                            <button type="submit" class="rounded-lg border border-danger-line bg-danger-soft px-2.5 py-1 text-xs font-semibold text-danger hover:bg-danger hover:text-white">
                                Hentikan Broadcast
                            </button>
                        </form>
                    @endif
                </div>

                @if($activeBroadcast)
                    <div class="mt-3 rounded-lg border border-amber/30 bg-amber-wash px-3 py-2 text-xs">
                        <span class="font-semibold text-amber-dark">Sedang Tayang:</span> {{ $activeBroadcast->title }}
                    </div>
                @endif

                <form method="POST" action="{{ route('owner.broadcast') }}" class="mt-4 space-y-3">
                    @csrf
                    <div>
                        <label class="block text-xs font-medium">Judul Pengumuman</label>
                        <input type="text" name="title" placeholder="Contoh: Peringatan Musim Hujan - Cek Alur Ban & Rem!" required class="mt-1 w-full rounded-lg border border-line-strong px-3 py-2 text-sm outline-none focus:border-amber">
                    </div>
                    <div>
                        <label class="block text-xs font-medium">Isi Pesan Broadcast</label>
                        <textarea name="message" rows="3" placeholder="Pastikan ketebalan kampas rem dan tekanan angin ban dalam kondisi optimal sebelum berkendara..." required class="mt-1 w-full rounded-lg border border-line-strong px-3 py-2 text-sm outline-none focus:border-amber"></textarea>
                    </div>
                    <button type="submit" class="rounded-lg bg-amber px-4 py-2 text-sm font-medium text-white hover:bg-amber-dark">Kirim Broadcast ke Semua User</button>
                </form>
            </section>

            <!-- Manajemen Role Admin & Hapus Akun -->
            <section id="ownerUsersSection" class="overflow-hidden rounded-xl border border-line bg-paper">
                <div class="border-b border-line px-5 py-3.5">
                    <h2 class="font-semibold">Kontrol Akses, Promosi Admin & Akun</h2>
                    <p class="text-xs text-muted">Hanya Owner yang dapat mengangkat Admin atau menghapus akun pengguna.</p>
                </div>
                <ul class="max-h-96 divide-y divide-line overflow-y-auto">
                    @foreach($users as $usr)
                    <li id="owner-user-row-{{ $usr->id }}" x-data="{ editingName: false, editingPin: false }" class="px-5 py-3 transition-colors duration-300">
                        <div class="flex flex-wrap items-center justify-between gap-3">
                            <div class="min-w-0">
                                <p class="truncate text-sm font-medium">{{ $usr->name }} <span class="font-mono text-[11px] text-muted">({{ $usr->vehicles_count }} unit)</span></p>
                                <p class="truncate font-mono text-xs text-muted">{{ $usr->email }}</p>
                            </div>
                            <div class="flex flex-wrap items-center gap-1.5">
                                <button
                                    type="button"
                                    @click="editingName = !editingName; editingPin = false"
                                    class="rounded border border-line-strong bg-canvas px-2 py-1 text-xs font-medium text-ink-2 hover:bg-sunken"
                                >
                                    Edit Nama
                                </button>
                                @if($usr->role === 'admin')
                                    <button
                                        type="button"
                                        @click="editingPin = !editingPin; editingName = false"
                                        class="rounded border border-amber/40 bg-amber-soft px-2 py-1 text-xs font-medium text-amber-dark hover:bg-amber hover:text-white"
                                    >
                                        Ubah PIN
                                    </button>
                                @endif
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
                                    <form method="POST" action="{{ route('owner.users.destroy', $usr) }}" onsubmit="return confirm('Hapus permanen akun {{ $usr->name }} beserta seluruh data kendaraannya?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="rounded border border-danger-line bg-danger-soft px-2 py-1 text-xs font-medium text-danger hover:bg-danger hover:text-white" title="Hapus Pengguna">
                                            Hapus
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </div>

                        <form
                            x-show="editingName"
                            x-cloak
                            method="POST"
                            action="{{ route('owner.users.name', $usr) }}"
                            class="mt-2.5 flex flex-wrap items-center gap-2 rounded-lg border border-line bg-sunken p-2.5"
                        >
                            @csrf
                            @method('PATCH')
                            <input
                                type="text"
                                name="name"
                                value="{{ $usr->name }}"
                                required
                                maxlength="100"
                                placeholder="Nama lengkap baru..."
                                class="min-w-[180px] flex-1 rounded border border-line-strong bg-paper px-2.5 py-1 text-xs text-ink"
                            >
                            <button type="submit" class="rounded bg-ink px-3 py-1 text-xs font-medium text-white hover:bg-ink-2">Simpan Nama</button>
                            <button type="button" @click="editingName = false" class="rounded border border-line-strong bg-paper px-2.5 py-1 text-xs text-ink-2">Batal</button>
                        </form>

                        @if($usr->role === 'admin')
                            <form
                                x-show="editingPin"
                                x-cloak
                                method="POST"
                                action="{{ route('owner.users.admin-pin', $usr) }}"
                                class="mt-2.5 flex flex-wrap items-center gap-2 rounded-lg border border-amber/30 bg-amber-wash p-2.5"
                            >
                                @csrf
                                <input
                                    type="password"
                                    name="admin_pin"
                                    inputmode="numeric"
                                    pattern="[0-9]{4,6}"
                                    minlength="4"
                                    maxlength="6"
                                    required
                                    placeholder="PIN Admin baru (4-6 digit)"
                                    class="min-w-[180px] flex-1 rounded border border-line-strong bg-paper px-2.5 py-1 font-mono text-xs text-ink"
                                >
                                <button type="submit" class="rounded bg-amber px-3 py-1 text-xs font-medium text-white hover:bg-amber-dark">Simpan PIN</button>
                                <button type="button" @click="editingPin = false" class="rounded border border-line-strong bg-paper px-2.5 py-1 text-xs text-ink-2">Batal</button>
                            </form>
                        @endif
                    </li>
                    @endforeach
                </ul>
            </section>
        </div>

        <!-- Manajemen Kendaraan / Armada Seluruh Pengguna (Khusus Owner) -->
        <section class="overflow-hidden rounded-xl border border-line bg-paper">
            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-line px-4 py-3.5 md:px-5">
                <div>
                    <h2 class="font-semibold">Manajemen Kendaraan Seluruh Pengguna</h2>
                    <p class="text-xs text-muted">Hapus motor atau mobil milik pengguna jika terjadi salah input atau kendaraan sudah dijual.</p>
                </div>
                <span class="rounded bg-canvas px-2.5 py-1 font-mono text-xs font-semibold text-ink">{{ $allVehicles->count() }} Unit Terdaftar</span>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full min-w-[650px] text-sm">
                    <thead>
                        <tr class="border-b border-line bg-sunken text-left text-xs font-medium text-muted">
                            <th class="px-4 py-2.5 md:px-5">Pemilik</th>
                            <th class="px-3 py-2.5">Kendaraan</th>
                            <th class="px-3 py-2.5">Jenis</th>
                            <th class="px-3 py-2.5">No. Polisi</th>
                            <th class="px-3 py-2.5 text-right">Odometer</th>
                            <th class="px-4 py-2.5 text-right md:px-5">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-line">
                        @forelse($allVehicles as $veh)
                        <tr>
                            <td class="px-4 py-3 md:px-5">
                                <p class="font-medium text-ink">{{ $veh->user->name ?? 'User Terhapus' }}</p>
                                <p class="font-mono text-[11px] text-muted">{{ $veh->user->email ?? '-' }}</p>
                            </td>
                            <td class="px-3 py-3 font-medium">{{ $veh->brand_model }} <span class="text-xs text-muted">({{ $veh->year ?? '-' }})</span></td>
                            <td class="px-3 py-3 font-mono text-xs uppercase text-ink-2">{{ $veh->vehicle_type }}</td>
                            <td class="px-3 py-3 font-mono text-xs font-semibold">{{ $veh->plate_number }}</td>
                            <td class="tnum whitespace-nowrap px-3 py-3 text-right font-mono text-ink-2">{{ number_format($veh->current_odometer, 0, ',', '.') }} km</td>
                            <td class="whitespace-nowrap px-4 py-3 text-right md:px-5">
                                <form method="POST" action="{{ route('owner.vehicles.destroy', $veh) }}" onsubmit="return confirm('Hapus permanen {{ $veh->brand_model }} ({{ $veh->plate_number }}) milik {{ $veh->user->name ?? 'User' }} beserta semua log servis & BBM-nya?');" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="rounded-md border border-danger-line bg-danger-soft px-2.5 py-1 text-xs font-medium text-danger transition-colors hover:bg-danger hover:text-white">
                                        Hapus Unit
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="px-5 py-6 text-center text-xs text-muted">Belum ada kendaraan terdaftar dari pengguna mana pun.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

<!-- Audit Log Aktivitas Sistem (Proporsional & Nama di Aktivitas Bisa Dipencet) -->
        <section
            x-data="{
                diffModalOpen: false,
                selectedLog: null,
                targetModalOpen: false,
                selectedTargetUser: null,
                selectedIds: [],
                allIds: @js($auditLogs->pluck('id')->values()),
                openDiff(log) {
                    this.selectedLog = log;
                    this.diffModalOpen = true;
                },
                openTargetUser(userDetail) {
                    this.selectedTargetUser = userDetail;
                    this.targetModalOpen = true;
                },
                jumpToUserRow(userId) {
                    this.targetModalOpen = false;
                    const row = document.getElementById('owner-user-row-' + userId);
                    if (row) {
                        row.scrollIntoView({ behavior: 'smooth', block: 'center' });
                        row.classList.add('bg-amber-soft');
                        setTimeout(() => row.classList.remove('bg-amber-soft'), 2200);
                    }
                },
                diffKeys(log) {
                    const oldObj = (log && log.old_values && typeof log.old_values === 'object') ? log.old_values : {};
                    const newObj = (log && log.new_values && typeof log.new_values === 'object') ? log.new_values : {};
                    return Array.from(new Set([...Object.keys(oldObj), ...Object.keys(newObj)]));
                },
                formatVal(val) {
                    if (val === undefined || val === null || val === '') return '(kosong)';
                    if (typeof val === 'object') return JSON.stringify(val);
                    return String(val);
                },
                toggleAll() {
                    if (this.selectedIds.length === this.allIds.length) {
                        this.selectedIds = [];
                    } else {
                        this.selectedIds = [...this.allIds];
                    }
                },
                clearSelection() {
                    this.selectedIds = [];
                }
            }"
            class="overflow-hidden rounded-xl border border-line bg-paper"
        >
            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-line px-4 py-3.5 md:px-5">
                <div>
                    <h2 class="font-semibold">Live Audit Log Aktivitas Pengelola</h2>
                    <p class="text-xs text-muted">Klik nama user pada kolom aktivitas untuk melihat identitas email permanennya.</p>
                </div>

                @if($auditLogs->count() > 0)
                    <div class="flex flex-wrap items-center gap-2">
                        <template x-if="selectedIds.length > 0">
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="rounded-lg border border-amber/30 bg-amber-wash px-2.5 py-1.5 font-mono text-xs font-semibold text-amber-dark">
                                    <span x-text="selectedIds.length"></span> dipilih
                                </span>
                                <button
                                    type="button"
                                    @click="clearSelection()"
                                    class="rounded-lg border border-line-strong bg-canvas px-2.5 py-1.5 text-xs font-medium text-ink-2 transition-colors hover:bg-sunken"
                                >
                                    Batal
                                </button>
                                <form
                                    method="POST"
                                    action="{{ route('owner.audit-logs.bulk-destroy') }}"
                                    @submit="if (!confirm('Hapus ' + selectedIds.length + ' catatan Audit Log terpilih secara permanen?')) $event.preventDefault()"
                                    class="inline"
                                >
                                    @csrf
                                    @method('DELETE')
                                    <template x-for="id in selectedIds" :key="id">
                                        <input type="hidden" name="ids[]" :value="id">
                                    </template>
                                    <button
                                        type="submit"
                                        class="rounded-lg bg-danger px-3 py-1.5 text-xs font-semibold text-white transition-colors hover:bg-danger-dark"
                                    >
                                        Hapus Terpilih (<span x-text="selectedIds.length"></span>)
                                    </button>
                                </form>
                            </div>
                        </template>

                        <template x-if="selectedIds.length === 0">
                            <form method="POST" action="{{ route('owner.audit-logs.clear') }}" onsubmit="return confirm('Hapus SEMUA riwayat Audit Log secara permanen?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="rounded-lg border border-danger-line bg-danger-soft px-3 py-1.5 text-xs font-semibold text-danger transition-colors hover:bg-danger hover:text-white">
                                    Hapus Semua Log
                                </button>
                            </form>
                        </template>
                    </div>
                @endif
            </div>

            <div class="overflow-x-auto">
                <table class="w-full min-w-[680px] text-sm">
                    <thead>
                        <tr class="border-b border-line bg-sunken text-left text-xs font-medium text-muted">
                            <th class="w-10 px-3 py-2.5 text-center md:px-4">
                                @if($auditLogs->count() > 0)
                                    <input
                                        type="checkbox"
                                        aria-label="Pilih semua log"
                                        :checked="allIds.length > 0 && selectedIds.length === allIds.length"
                                        @change="toggleAll()"
                                        class="size-4 cursor-pointer rounded border-line-strong accent-amber"
                                    >
                                @endif
                            </th>
                            <th class="px-3 py-2.5">Waktu</th>
                            <th class="px-3 py-2.5">Pengelola</th>
                            <th class="px-3 py-2.5">Aktivitas</th>
                            <th class="px-3 py-2.5">Target</th>
                            <th class="px-3 py-2.5 text-right">IP Address</th>
                            <th class="px-3 py-2.5 text-right md:px-4">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-line">
                        @forelse($auditLogs as $log)
                        @php
                            // Bersihkan email yang mungkin ikut terekam di teks log lama agar ringkas
                            $cleanAction = preg_replace('/\s*\([^\s@]+@[^\s@]+\)/', '', $log->action);

                            $logPayload = [
                                'action' => $cleanAction,
                                'actor' => $log->user ? "{$log->user->name} ({$log->user->email})" : 'System',
                                'time' => $log->created_at->format('d M Y H:i:s'),
                                'ip' => $log->ip_address ?? '-',
                                'target' => $log->short_target ?? ($log->target ?? '-'),
                                'user_agent' => $log->user_agent ?? '-',
                                'old_values' => $log->old_values,
                                'new_values' => $log->new_values,
                            ];

                            $actorDetail = $log->user ? [
                                'id' => $log->user->id,
                                'name' => $log->user->name,
                                'email' => $log->user->email,
                                'phone' => $log->user->phone ?: '-',
                                'role' => strtoupper($log->user->role),
                                'vehicles_count' => $log->user->vehicles()->count(),
                                'joined_at' => $log->user->created_at ? $log->user->created_at->format('d M Y H:i') : '-',
                                'exists' => true,
                            ] : null;

                            // Buat nama user di dalam kalimat Aktivitas otomatis bisa dipencet
                            $actionHtml = e($cleanAction);
                            if ($log->target_user_detail) {
                                $candidates = array_filter(array_unique([
                                    $log->target_user_detail['name'] ?? null,
                                    is_array($log->old_values) ? ($log->old_values['name'] ?? null) : null,
                                    is_array($log->new_values) ? ($log->new_values['name'] ?? null) : null,
                                ]));
                                usort($candidates, fn($a, $b) => strlen($b) <=> strlen($a));

                                foreach ($candidates as $cand) {
                                    $escapedCand = e($cand);
                                    if ($escapedCand !== '' && str_contains($actionHtml, $escapedCand)) {
                                        $btnHtml = '<button type="button" @click=\'openTargetUser(' . e(json_encode($log->target_user_detail)) . ')\' title="Klik untuk melihat identitas pemilik akun" class="inline-flex items-center rounded bg-amber-soft px-1.5 py-0.5 font-semibold text-amber-dark underline decoration-amber/60 underline-offset-2 transition-colors hover:bg-amber hover:text-white">' . $escapedCand . '</button>';
                                        $actionHtml = preg_replace('/' . preg_quote($escapedCand, '/') . '/', $btnHtml, $actionHtml, 1);
                                        break;
                                    }
                                }
                            }
                        @endphp
                        <tr :class="selectedIds.includes({{ $log->id }}) ? 'bg-amber-wash/70' : ''" class="transition-colors">
                            <td class="px-3 py-3 text-center md:px-4">
                                <input
                                    type="checkbox"
                                    value="{{ $log->id }}"
                                    x-model.number="selectedIds"
                                    aria-label="Pilih log #{{ $log->id }}"
                                    class="size-4 cursor-pointer rounded border-line-strong accent-amber"
                                >
                            </td>
                            <td class="whitespace-nowrap px-3 py-3 font-mono text-xs text-muted">{{ $log->created_at->format('d M Y H:i') }}</td>
                            <td class="px-3 py-3">
                                @if($actorDetail)
                                    <button
                                        type="button"
                                        @click='openTargetUser(@json($actorDetail))'
                                        class="text-left group"
                                        title="Klik untuk lihat profil pengelola"
                                    >
                                        <p class="font-medium text-ink group-hover:text-amber-dark group-hover:underline">{{ $log->user->name }}</p>
                                        <p class="font-mono text-[11px] text-muted">{{ $log->user->email }}</p>
                                    </button>
                                @else
                                    <span class="font-medium">System</span>
                                @endif
                            </td>
                            <td class="px-3 py-3 text-ink-2">
                                <span>{!! $actionHtml !!}</span>
                                <x-anomaly-badge :anomalies="$log->anomalies ?? []" />
                            </td>
                            <td class="whitespace-nowrap px-3 py-3 font-mono text-xs text-muted">{{ $log->short_target }}</td>
                            <td class="whitespace-nowrap px-3 py-3 text-right font-mono text-xs text-muted">{{ $log->ip_address }}</td>
                            <td class="whitespace-nowrap px-3 py-3 text-right md:px-4">
                                <div class="inline-flex items-center gap-1.5">
                                    <button
                                        type="button"
                                        @click='openDiff(@json($logPayload))'
                                        class="rounded border border-line-strong bg-canvas px-2 py-1 text-xs font-medium text-ink hover:bg-sunken"
                                    >
                                        Detail Perubahan
                                    </button>
                                    <form method="POST" action="{{ route('owner.audit-logs.destroy', $log) }}" onsubmit="return confirm('Hapus catatan log ini?');" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="rounded border border-danger-line bg-danger-soft px-2 py-1 text-xs font-medium text-danger hover:bg-danger hover:text-white">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="px-5 py-6 text-center text-xs text-muted">Belum ada catatan aktivitas pada Audit Log.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Modal Detail Identitas Akun saat Nama di Aktivitas / Pengelola diklik -->
            <div
                x-show="targetModalOpen"
                x-cloak
                @keydown.escape.window="targetModalOpen = false"
                class="fixed inset-0 z-50 flex items-center justify-center bg-ink/50 p-4"
            >
                <div @click.outside="targetModalOpen = false" class="w-full max-w-md rounded-2xl border border-line bg-paper p-5 shadow-xl md:p-6">
                    <div class="flex items-start justify-between gap-3 border-b border-line pb-3">
                        <div>
                            <span class="rounded bg-amber-soft px-2 py-0.5 font-mono text-[10px] font-bold text-amber-dark">IDENTITAS AKUN</span>
                            <h3 class="mt-1 text-base font-bold text-ink" x-text="selectedTargetUser?.name"></h3>
                            <p class="font-mono text-xs text-muted" x-text="selectedTargetUser?.email"></p>
                        </div>
                        <button type="button" @click="targetModalOpen = false" class="rounded-lg p-1 text-muted hover:bg-canvas hover:text-ink">
                            <svg class="size-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>

                    <div class="mt-4 space-y-2.5 text-xs">
                        <div class="flex items-center justify-between rounded-lg border border-line bg-sunken px-3 py-2">
                            <span class="text-muted">ID Database</span>
                            <span class="font-mono font-semibold text-ink" x-text="'User #' + (selectedTargetUser?.id ?? '-')"></span>
                        </div>
                        <div class="flex items-center justify-between rounded-lg border border-line bg-sunken px-3 py-2">
                            <span class="text-muted">Role Aktif</span>
                            <span class="rounded bg-ink px-2 py-0.5 font-mono text-[11px] font-semibold text-white" x-text="selectedTargetUser?.role"></span>
                        </div>
                        <div class="flex items-center justify-between rounded-lg border border-line bg-sunken px-3 py-2">
                            <span class="text-muted">Nomor HP / WA</span>
                            <span class="font-mono font-medium text-ink" x-text="selectedTargetUser?.phone"></span>
                        </div>
                        <div class="flex items-center justify-between rounded-lg border border-line bg-sunken px-3 py-2">
                            <span class="text-muted">Total Kendaraan</span>
                            <span class="font-mono font-medium text-ink" x-text="(selectedTargetUser?.vehicles_count ?? 0) + ' unit'"></span>
                        </div>
                        <div class="flex items-center justify-between rounded-lg border border-line bg-sunken px-3 py-2">
                            <span class="text-muted">Tanggal Terdaftar</span>
                            <span class="font-mono text-ink" x-text="selectedTargetUser?.joined_at"></span>
                        </div>
                    </div>

                    <div class="mt-5 flex items-center justify-end gap-2 border-t border-line pt-3">
                        <template x-if="selectedTargetUser?.exists">
                            <button
                                type="button"
                                @click="jumpToUserRow(selectedTargetUser.id)"
                                class="rounded-lg bg-amber px-3.5 py-2 text-xs font-semibold text-white hover:bg-amber-dark"
                            >
                                Sorot di Daftar User
                            </button>
                        </template>
                        <button
                            type="button"
                            @click="targetModalOpen = false"
                            class="rounded-lg border border-line-strong bg-canvas px-3.5 py-2 text-xs font-medium text-ink hover:bg-sunken"
                        >
                            Tutup
                        </button>
                    </div>
                </div>
            </div>

            <x-audit-diff-modal />
        </section>
    </div>
@endif
@endsection

@push('scripts')
<script>
    // Auto-Lock Ruang Owner jika tidak ada aktivitas (idle) selama 3 menit
    let ownerIdleTimer;
    function resetOwnerIdleTimer() {
        clearTimeout(ownerIdleTimer);
        ownerIdleTimer = setTimeout(() => {
            window.location.reload();
        }, 3 * 60 * 1000);
    }

    ['mousemove', 'mousedown', 'keypress', 'scroll', 'touchstart'].forEach(evt => {
        document.addEventListener(evt, resetOwnerIdleTimer, { passive: true });
    });
    resetOwnerIdleTimer();
</script>
@endpush