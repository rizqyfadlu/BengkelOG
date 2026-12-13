@extends('layouts.app')
@section('title', 'Panel Admin | Bengkel OG')

@section('content')
@php $lang = session('locale', 'id'); @endphp
<div class="mx-auto flex max-w-6xl flex-col gap-6 px-4 py-6 md:px-8 md:py-8">
    <div class="flex flex-wrap items-end justify-between gap-3">
        <div>
            <h1 class="text-xl font-semibold tracking-tight md:text-2xl">{{ $lang === 'id' ? 'Panel Admin Operasional' : 'Operational Admin Panel' }}</h1>
            <p class="mt-1 text-sm text-muted">{{ $lang === 'id' ? 'Kelola Master Interval Acuan Servis dan pantau pengguna terdaftar.' : 'Manage Master Service Reference Intervals and monitor registered users.' }}</p>
        </div>
        <button onclick="document.getElementById('modalAddStandard').classList.remove('hidden')" class="rounded-lg bg-amber px-3.5 py-2 text-sm font-medium text-white hover:bg-amber-dark">
            + {{ $lang === 'id' ? 'Standar Servis' : 'Service Standard' }}
        </button>
    </div>

    <!-- KPI Ringkas -->
    <div class="grid grid-cols-3 overflow-hidden rounded-xl border border-line bg-paper">
        <div class="border-r border-line p-4 md:p-5">
            <p class="text-xs text-muted">Total Pengguna</p>
            <p class="tnum mt-1 font-mono text-2xl font-semibold">{{ $stats['users'] }}</p>
        </div>
        <div class="border-r border-line p-4 md:p-5">
            <p class="text-xs text-muted">Total Kendaraan</p>
            <p class="tnum mt-1 font-mono text-2xl font-semibold">{{ $stats['vehicles'] }}</p>
        </div>
        <div class="p-4 md:p-5">
            <p class="text-xs text-muted">Komponen Jatuh Tempo</p>
            <p class="tnum mt-1 font-mono text-2xl font-semibold text-danger">{{ $stats['overdue'] }}</p>
        </div>
    </div>

    <!-- Tabel Master Interval Acuan Servis -->
    <section class="overflow-hidden rounded-xl border border-line bg-paper">
        <div class="border-b border-line px-4 py-3.5 md:px-5">
            <h2 class="font-semibold">Master Interval Acuan Servis ({{ $standards->count() }})</h2>
            <p class="text-xs text-muted">Setiap pembaruan interval otomatis diterapkan pada perhitungan jadwal servis seluruh kendaraan pengguna.</p>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full min-w-[700px] text-sm">
                <thead>
                    <tr class="border-b border-line bg-sunken text-left text-xs font-medium text-muted">
                        <th class="px-4 py-2.5 md:px-5">Servis (ID / EN)</th>
                        <th class="px-3 py-2.5">Tipe</th>
                        <th class="px-3 py-2.5">Interval Acuan</th>
                        <th class="px-3 py-2.5">Catatan</th>
                        <th class="px-4 py-2.5 text-right md:px-5">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-line">
                    @foreach($standards as $std)
                    <tr>
                        <td class="px-4 py-3 md:px-5">
                            <p class="font-medium">{{ $std->service_name_id }}</p>
                            <p class="text-xs text-muted">{{ $std->service_name_en }}</p>
                        </td>
                        <td class="px-3 py-3">
                            <span class="rounded bg-canvas px-2 py-0.5 font-mono text-xs uppercase">{{ $std->vehicle_type }}</span>
                        </td>
                        <td class="px-3 py-3 text-ink-2">{{ $std->interval_label_id }}</td>
                        <td class="max-w-xs truncate px-3 py-3 text-xs text-muted">{{ $std->notes_id }}</td>
                        <td class="whitespace-nowrap px-4 py-3 text-right md:px-5">
                            <button onclick="openEditStandard({{ $std->toJson() }})" class="rounded border border-line-strong px-2.5 py-1 text-xs font-medium hover:bg-canvas">Edit</button>
                            <form method="POST" action="{{ route('admin.standards.destroy', $std) }}" class="inline" onsubmit="return confirm('Hapus standar ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="ml-1 rounded border border-danger-line bg-danger-soft px-2.5 py-1 text-xs font-medium text-danger hover:bg-danger hover:text-white">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>

    <!-- Daftar Pengguna -->
    <section class="overflow-hidden rounded-xl border border-line bg-paper">
        <div class="border-b border-line px-4 py-3.5 md:px-5">
            <h2 class="font-semibold">Pengguna Terdaftar</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full min-w-[540px] text-sm">
                <thead>
                    <tr class="border-b border-line bg-sunken text-left text-xs font-medium text-muted">
                        <th class="px-4 py-2.5 md:px-5">Nama</th>
                        <th class="px-3 py-2.5">Email</th>
                        <th class="px-3 py-2.5">Role</th>
                        <th class="px-4 py-2.5 text-right md:px-5">Kendaraan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-line">
                    @foreach($users as $usr)
                    <tr>
                        <td class="px-4 py-3 font-medium md:px-5">{{ $usr->name }}</td>
                        <td class="px-3 py-3 font-mono text-xs text-muted">{{ $usr->email }}</td>
                        <td class="px-3 py-3"><span class="rounded bg-canvas px-2 py-0.5 font-mono text-xs uppercase">{{ $usr->role === 'owner' ? 'admin' : $usr->role }}</span></td>
                        <td class="px-4 py-3 text-right font-mono md:px-5">{{ $usr->vehicles_count }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>
</div>

<!-- Modal Tambah Standar Servis -->
<div id="modalAddStandard" class="fixed inset-0 z-50 hidden flex items-center justify-center bg-black/50 p-4">
    <div class="w-full max-w-md rounded-xl border border-line bg-paper p-6">
        <h3 class="text-base font-semibold">Tambah Standar Servis Baru</h3>
        <form method="POST" action="{{ route('admin.standards.store') }}" class="mt-4 space-y-3">
            @csrf
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-medium">Nama Servis (ID)</label>
                    <input type="text" name="service_name_id" required class="mt-1 w-full rounded-lg border border-line-strong px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-medium">Service Name (EN)</label>
                    <input type="text" name="service_name_en" required class="mt-1 w-full rounded-lg border border-line-strong px-3 py-2 text-sm">
                </div>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-medium">Untuk Kendaraan</label>
                    <select name="vehicle_type" class="mt-1 w-full rounded-lg border border-line-strong px-3 py-2 text-sm">
                        <option value="semua">Semua (Motor & Mobil)</option>
                        <option value="motor">Khusus Motor</option>
                        <option value="mobil">Khusus Mobil</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-medium">Acuan Angka KM</label>
                    <input type="number" name="interval_km" placeholder="5000" class="mt-1 w-full rounded-lg border border-line-strong px-3 py-2 text-sm">
                </div>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-medium">Label Interval (ID)</label>
                    <input type="text" name="interval_label_id" placeholder="5.000 km / 6 bulan" required class="mt-1 w-full rounded-lg border border-line-strong px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-medium">Interval Label (EN)</label>
                    <input type="text" name="interval_label_en" placeholder="5,000 km / 6 mos" required class="mt-1 w-full rounded-lg border border-line-strong px-3 py-2 text-sm">
                </div>
            </div>
            <div>
                <label class="block text-xs font-medium">Catatan Teknis</label>
                <input type="text" name="notes_id" class="mt-1 w-full rounded-lg border border-line-strong px-3 py-2 text-sm">
            </div>
            <div class="flex justify-end gap-2 pt-3">
                <button type="button" onclick="document.getElementById('modalAddStandard').classList.add('hidden')" class="rounded-lg border border-line-strong px-4 py-2 text-sm">Batal</button>
                <button type="submit" class="rounded-lg bg-amber px-4 py-2 text-sm font-medium text-white">Simpan</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Edit Standar -->
<div id="modalEditStandard" class="fixed inset-0 z-50 hidden flex items-center justify-center bg-black/50 p-4">
    <div class="w-full max-w-md rounded-xl border border-line bg-paper p-6">
        <h3 class="text-base font-semibold">Edit Interval Standar</h3>
        <form id="formEditStandard" method="POST" class="mt-4 space-y-3">
            @csrf @method('PUT')
            <div>
                <label class="block text-xs font-medium">Nama Servis</label>
                <input type="text" id="editNameId" name="service_name_id" required class="mt-1 w-full rounded-lg border border-line-strong px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-medium">Label Interval</label>
                <input type="text" id="editLabelId" name="interval_label_id" required class="mt-1 w-full rounded-lg border border-line-strong px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-medium">Acuan Angka KM</label>
                <input type="number" id="editKm" name="interval_km" class="mt-1 w-full rounded-lg border border-line-strong px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-medium">Catatan Teknis</label>
                <input type="text" id="editNotesId" name="notes_id" class="mt-1 w-full rounded-lg border border-line-strong px-3 py-2 text-sm">
            </div>
            <div class="flex justify-end gap-2 pt-3">
                <button type="button" onclick="document.getElementById('modalEditStandard').classList.add('hidden')" class="rounded-lg border border-line-strong px-4 py-2 text-sm">Batal</button>
                <button type="submit" class="rounded-lg bg-ink px-4 py-2 text-sm font-medium text-white">Perbarui</button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    function openEditStandard(std) {
        document.getElementById('formEditStandard').action = '/admin/standards/' + std.id;
        document.getElementById('editNameId').value = std.service_name_id;
        document.getElementById('editLabelId').value = std.interval_label_id;
        document.getElementById('editKm').value = std.interval_km || '';
        document.getElementById('editNotesId').value = std.notes_id || '';
        document.getElementById('modalEditStandard').classList.remove('hidden');
    }
</script>
@endpush
@endsection