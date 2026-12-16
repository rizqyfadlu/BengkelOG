@extends('layouts.app')
@section('title', 'Profil Saya | Bengkel OG')

@section('content')
@php
    $lang = session('locale', 'id');
    [$localPart, $domainPart] = explode('@', $user->email);
    $maskedEmail = strlen($localPart) > 2
        ? substr($localPart, 0, 1) . str_repeat('*', max(4, strlen($localPart) - 2)) . substr($localPart, -1) . '@' . $domainPart
        : $user->email;
@endphp

<div class="mx-auto flex max-w-4xl flex-col gap-6 px-4 py-6 md:px-6 md:py-8">
    <div>
        <h1 class="text-xl font-semibold tracking-tight md:text-2xl">{{ $lang === 'id' ? 'Profil & Keamanan Akun' : 'Profile & Account Security' }}</h1>
        <p class="mt-1 text-sm text-muted">{{ $lang === 'id' ? 'Kelola informasi pribadi, bengkel langganan, notifikasi getar, dan keamanan kata sandi Anda.' : 'Manage personal details, favorite workshop, vibration alerts, and password security.' }}</p>
    </div>

    @if($errors->any())
        <div class="rounded-lg border border-danger-line bg-danger-soft px-4 py-3 text-xs font-medium text-danger">
            {{ $errors->first() }}
        </div>
    @endif

    <!-- Form Data Profil & Bengkel Langganan -->
    <form method="POST" action="{{ route('profile.update') }}" class="divide-y divide-line overflow-hidden rounded-xl border border-line bg-paper">
        @csrf
        <div class="grid gap-4 p-5 md:grid-cols-2 md:p-6">
            <div>
                <label class="block text-xs font-medium text-ink-2">{{ $lang === 'id' ? 'Nama Lengkap' : 'Full Name' }}</label>
                <input type="text" name="name" value="{{ old('name', $user->name) }}" required class="mt-1.5 w-full rounded-lg border border-line-strong px-3.5 py-2 text-sm outline-none focus:border-amber">
            </div>
            <div>
                <label class="block text-xs font-medium text-ink-2">Email ({{ $lang === 'id' ? 'Terverifikasi' : 'Verified' }})</label>
                <input type="text" value="{{ $maskedEmail }}" disabled class="mt-1.5 w-full rounded-lg border border-line bg-sunken px-3.5 py-2 font-mono text-sm text-muted">
            </div>
            <div>
                <label class="block text-xs font-medium text-ink-2">No. WhatsApp</label>
                <input type="tel" name="phone" value="{{ old('phone', $user->phone) }}" inputmode="tel" placeholder="0812xxxx / 62812xxxx"
                    onblur="normalizeProfilePhone(this)"
                    class="mt-1.5 w-full rounded-lg border border-line-strong px-3.5 py-2 font-mono text-sm outline-none focus:border-amber">
                <p class="mt-1 text-[11px] text-muted">Masukkan nomor WhatsApp tanpa <span class="font-mono font-semibold text-ink">kode</span> negara (+).</p>
            </div>

            @if($user->role === 'owner')
                <div>
                    <label class="block text-xs font-medium text-ink-2">Role Akses</label>
                    <input type="text" value="{{ strtoupper($user->role) }}" disabled class="mt-1.5 w-full rounded-lg border border-line bg-sunken px-3.5 py-2 font-mono text-xs font-semibold text-ink">
                </div>
            @endif
        </div>

        <div class="grid gap-4 p-5 md:grid-cols-2 md:p-6">
            <div class="md:col-span-2">
                <h2 class="text-sm font-semibold">{{ $lang === 'id' ? 'Bengkel Langganan & Darurat' : 'Favorite & Emergency Workshop' }}</h2>
                <p class="text-xs text-muted">{{ $lang === 'id' ? 'Otomatis terisi saat Anda mencatat riwayat servis baru atau menekan tombol SOS.' : 'Auto-filled when logging service or pressing SOS.' }}</p>
            </div>
            <div>
                <label class="block text-xs font-medium text-ink-2">{{ $lang === 'id' ? 'Nama Bengkel Langganan' : 'Favorite Workshop Name' }}</label>
                <input type="text" name="favorite_workshop" value="{{ old('favorite_workshop', $user->favorite_workshop) }}" placeholder="Contoh: Bengkel Jaya Motor" class="mt-1.5 w-full rounded-lg border border-line-strong px-3.5 py-2 text-sm outline-none focus:border-amber">
            </div>
            <div>
                <label class="block text-xs font-medium text-ink-2">{{ $lang === 'id' ? 'Kontak Telepon / WA Bengkel' : 'Workshop Phone / WA' }}</label>
                <input type="tel" name="workshop_phone" value="{{ old('workshop_phone', $user->workshop_phone) }}" inputmode="tel" placeholder="0811xxxx / 62811xxxx"
                    onblur="normalizeProfilePhone(this)"
                    class="mt-1.5 w-full rounded-lg border border-line-strong px-3.5 py-2 font-mono text-sm outline-none focus:border-amber">
            </div>
        </div>

        <!-- Pengaturan Getaran & Alarm Pengingat Oli -->
        <div class="flex flex-wrap items-center justify-between gap-4 p-5 md:p-6">
            <div>
                <h2 class="text-sm font-semibold">{{ $lang === 'id' ? 'Getaran Panjang & Alarm Pengingat Oli' : 'Strong Vibration & Oil Alert Alarm' }}</h2>
                <p class="mt-0.5 text-xs text-muted">{{ $lang === 'id' ? 'Aktifkan getaran perangkat, suara alarm, dan notifikasi pop-up saat jadwal ganti oli jatuh tempo.' : 'Enable strong device vibration, chime alert, and pop-up notification when oil change is due.' }}</p>
            </div>
            <div class="flex items-center gap-3">
                <button type="button" onclick="fireHeavyVibrationAndNotif('Tes Notifikasi Bengkel OG', 'Contoh getaran kuat & pengingat jadwal ganti oli!')"
                    class="rounded-lg border border-line-strong bg-sunken px-3 py-1.5 text-xs font-medium text-ink hover:bg-canvas">
                    {{ $lang === 'id' ? 'Tes Getar & Suara' : 'Test Alert' }}
                </button>
                <label class="inline-flex cursor-pointer items-center gap-2">
                    <input type="checkbox" name="vibration_enabled" value="1" {{ $user->vibration_enabled ? 'checked' : '' }} class="size-4 rounded border-line-strong accent-amber">
                    <span class="text-xs font-semibold text-ink">{{ $lang === 'id' ? 'Aktif' : 'Enabled' }}</span>
                </label>
            </div>
        </div>

        <div class="flex justify-end bg-sunken px-5 py-3.5 md:px-6">
            <button type="submit" class="rounded-lg bg-amber px-4 py-2 text-sm font-medium text-white hover:bg-amber-dark">
                {{ $lang === 'id' ? 'Simpan Profil' : 'Save Profile' }}
            </button>
        </div>
    </form>

    <!-- Form Ganti Kata Sandi -->
    <form method="POST" action="{{ route('profile.password.update') }}" onsubmit="if (!validateProfilePassword(true)) event.preventDefault();"
        class="divide-y divide-line overflow-hidden rounded-xl border border-line bg-paper">
        @csrf
        <div class="p-5 md:p-6">
            <h2 class="text-sm font-semibold">{{ $lang === 'id' ? 'Ganti Kata Sandi' : 'Change Password' }}</h2>
            <p class="mt-0.5 text-xs text-muted">{{ $lang === 'id' ? 'Perbarui kata sandi akun Anda secara langsung dengan memasukkan kata sandi saat ini terlebih dahulu.' : 'Update your account password directly by confirming your current password first.' }}</p>

            <div class="mt-4 grid gap-4 md:grid-cols-3">
                <div>
                    <label for="currentPass" class="block text-xs font-medium text-ink-2">{{ $lang === 'id' ? 'Kata Sandi Saat Ini' : 'Current Password' }}</label>
                    <div class="relative mt-1.5">
                        <input type="password" id="currentPass" name="current_password" required autocomplete="current-password"
                            oninput="validateProfilePassword()"
                            placeholder="{{ $lang === 'id' ? 'Masukkan kata sandi saat ini' : 'Enter current password' }}"
                            class="w-full rounded-lg border border-line-strong py-2 pl-3.5 pr-10 text-sm outline-none focus:border-amber @error('current_password') border-danger @enderror">
                        <button type="button" onclick="toggleOgEye('currentPass', this)"
                            title="Intip / Sembunyikan Kata Sandi"
                            class="og-eye-btn absolute inset-y-0 right-1 my-auto flex size-8 items-center justify-center rounded-lg text-muted transition-colors hover:bg-canvas hover:text-ink">
                            <svg class="size-4" viewBox="0 0 24 24" fill="none">
                                <path d="M2.5 12C4.8 7.5 8.2 5.5 12 5.5C15.8 5.5 19.2 7.5 21.5 12C19.2 16.5 15.8 18.5 12 18.5C8.2 18.5 4.8 16.5 2.5 12Z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/>
                                <circle class="pupil" cx="12" cy="12" r="2.7" fill="#18181B"/>
                                <path d="M12 12L14.2 9.8" stroke="#D97706" stroke-width="1.6" stroke-linecap="round"/>
                                <path class="lid" d="M4 20L20 4" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
                            </svg>
                        </button>
                    </div>
                </div>

                <div>
                    <label for="profileNewPass" class="block text-xs font-medium text-ink-2">{{ $lang === 'id' ? 'Kata Sandi Baru' : 'New Password' }}</label>
                    <div class="relative mt-1.5">
                        <input type="password" id="profileNewPass" name="password" required autocomplete="new-password"
                            oninput="validateProfilePassword()"
                            placeholder="Contoh: Motor2026"
                            class="w-full rounded-lg border border-line-strong py-2 pl-3.5 pr-10 text-sm outline-none focus:border-amber @error('password') border-danger @enderror">
                        <button type="button" onclick="toggleOgEye('profileNewPass', this)"
                            title="Intip / Sembunyikan Kata Sandi Baru"
                            class="og-eye-btn absolute inset-y-0 right-1 my-auto flex size-8 items-center justify-center rounded-lg text-muted transition-colors hover:bg-canvas hover:text-ink">
                            <svg class="size-4" viewBox="0 0 24 24" fill="none">
                                <path d="M2.5 12C4.8 7.5 8.2 5.5 12 5.5C15.8 5.5 19.2 7.5 21.5 12C19.2 16.5 15.8 18.5 12 18.5C8.2 18.5 4.8 16.5 2.5 12Z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/>
                                <circle class="pupil" cx="12" cy="12" r="2.7" fill="#18181B"/>
                                <path d="M12 12L14.2 9.8" stroke="#D97706" stroke-width="1.6" stroke-linecap="round"/>
                                <path class="lid" d="M4 20L20 4" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
                            </svg>
                        </button>
                    </div>
                </div>

                <div>
                    <label for="profileNewPassConf" class="block text-xs font-medium text-ink-2">{{ $lang === 'id' ? 'Ulangi Kata Sandi Baru' : 'Confirm New Password' }}</label>
                    <div class="relative mt-1.5">
                        <input type="password" id="profileNewPassConf" name="password_confirmation" required autocomplete="new-password"
                            oninput="validateProfilePassword()"
                            placeholder="{{ $lang === 'id' ? 'Ketik ulang kata sandi baru' : 'Retype new password' }}"
                            class="w-full rounded-lg border border-line-strong py-2 pl-3.5 pr-10 text-sm outline-none focus:border-amber">
                        <button type="button" onclick="toggleOgEye('profileNewPassConf', this)"
                            title="Intip / Sembunyikan Konfirmasi Kata Sandi"
                            class="og-eye-btn absolute inset-y-0 right-1 my-auto flex size-8 items-center justify-center rounded-lg text-muted transition-colors hover:bg-canvas hover:text-ink">
                            <svg class="size-4" viewBox="0 0 24 24" fill="none">
                                <path d="M2.5 12C4.8 7.5 8.2 5.5 12 5.5C15.8 5.5 19.2 7.5 21.5 12C19.2 16.5 15.8 18.5 12 18.5C8.2 18.5 4.8 16.5 2.5 12Z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/>
                                <circle class="pupil" cx="12" cy="12" r="2.7" fill="#18181B"/>
                                <path d="M12 12L14.2 9.8" stroke="#D97706" stroke-width="1.6" stroke-linecap="round"/>
                                <path class="lid" d="M4 20L20 4" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
                            </svg>
                        </button>
                    </div>
                </div>
            </div>

            <p class="mt-2.5 text-[11px] text-muted">
                Kata sandi minimal 8 karakter serta mengandung kombinasi huruf besar, huruf kecil, dan angka.
            </p>

            <div id="profilePassHintRow" class="mt-2 hidden items-start gap-1.5 text-[11px] leading-snug text-danger">
                <svg class="mt-0.5 size-3.5 shrink-0" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.8">
                    <circle cx="10" cy="10" r="8"/>
                    <path stroke-linecap="round" d="M10 6.2v4.3m0 3h.01"/>
                </svg>
                <span id="profilePassHintText">Kata sandi minimal 8 karakter serta mengandung kombinasi huruf besar, huruf kecil, dan angka.</span>
            </div>
        </div>

        <div class="flex justify-end bg-sunken px-5 py-3.5 md:px-6">
            <button type="submit" class="rounded-lg bg-amber px-4 py-2 text-sm font-medium text-white hover:bg-amber-dark">
                {{ $lang === 'id' ? 'Perbarui Kata Sandi' : 'Update Password' }}
            </button>
        </div>
    </form>
</div>

@push('scripts')
<script>
    function normalizeProfilePhone(inputEl) {
        let digits = inputEl.value.replace(/\D+/g, '');
        if (!digits) return;
        if (digits.startsWith('08')) {
            digits = '62' + digits.slice(1);
        } else if (digits.startsWith('8')) {
            digits = '62' + digits;
        }
        inputEl.value = digits;
    }

    function toggleOgEye(inputId, btn) {
        const input = document.getElementById(inputId);
        if (!input) return;
        const isHidden = input.type === 'password';
        input.type = isHidden ? 'text' : 'password';
        btn.classList.toggle('peeking', isHidden);
    }

    function validateProfilePassword(forceShow = false) {
        const currInput = document.getElementById('currentPass');
        const passInput = document.getElementById('profileNewPass');
        const confInput = document.getElementById('profileNewPassConf');
        const hintRow   = document.getElementById('profilePassHintRow');
        const hintText  = document.getElementById('profilePassHintText');

        if (!currInput || !passInput || !confInput) return false;

        const curr = currInput.value;
        const pass = passInput.value;
        const conf = confInput.value;

        const showError = (msg, targetEl) => {
            hintText.innerText = msg;
            hintRow.classList.remove('hidden');
            hintRow.classList.add('flex');
            if (targetEl) targetEl.classList.add('border-danger');
            return false;
        };

        currInput.classList.remove('border-danger');
        passInput.classList.remove('border-danger');
        confInput.classList.remove('border-danger');

        if (!pass && !conf && !forceShow) {
            hintRow.classList.add('hidden');
            hintRow.classList.remove('flex');
            return false;
        }

        if (forceShow && !curr) {
            return showError('Kata sandi saat ini wajib diisi.', currInput);
        }

        const validFormat = /[A-Z]/.test(pass) && /[a-z]/.test(pass) && /[0-9]/.test(pass) && pass.length >= 8;
        if (!validFormat) {
            return showError('Kata sandi minimal 8 karakter serta mengandung kombinasi huruf besar, huruf kecil, dan angka.', passInput);
        }

        if (curr && pass === curr) {
            return showError('Kata sandi baru harus berbeda dari kata sandi saat ini.', passInput);
        }

        if ((conf || forceShow) && pass !== conf) {
            return showError('Ulangi kata sandi belum cocok dengan kata sandi baru.', confInput);
        }

        hintRow.classList.add('hidden');
        hintRow.classList.remove('flex');
        return true;
    }
</script>
@endpush
@endsection