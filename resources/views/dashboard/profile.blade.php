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
                <p class="mt-1 text-[11px] text-muted">Otomatis diformat menjadi awalan <span class="font-mono font-semibold text-ink">628...</span> (tanpa +).</p>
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

    <!-- Bagian Ubah Password -->
    <section class="flex flex-wrap items-center justify-between gap-4 rounded-xl border border-line bg-paper p-5 md:p-6">
        <div>
            <h2 class="text-sm font-semibold">{{ $lang === 'id' ? 'Ubah Kata Sandi Akun' : 'Change Account Password' }}</h2>
            <p class="mt-0.5 text-xs text-muted">{{ $lang === 'id' ? 'Demi keamanan akun, perubahan kata sandi memerlukan verifikasi tautan melalui email Anda.' : 'For account security, changing password requires email link verification.' }}</p>
        </div>
        <button type="button" onclick="openVerifyModal()" class="rounded-lg border border-line-strong bg-sunken px-4 py-2 text-sm font-semibold text-ink hover:bg-canvas">
            {{ $lang === 'id' ? 'Ubah Password' : 'Change Password' }}
        </button>
    </section>
</div>

<!-- Modal Verifikasi Identitas & Tanggapi di Email -->
<div id="verifyEmailModal" class="fixed inset-0 z-50 hidden flex items-center justify-center bg-black/55 p-4">
    <div class="relative w-full max-w-md rounded-2xl border border-line bg-paper p-6 md:p-8 shadow-lg text-center">
        <button type="button" onclick="closeVerifyModal()" class="absolute left-5 top-5 text-muted hover:text-ink" aria-label="Kembali">
            <svg class="size-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18" /></svg>
        </button>

        <div id="verifyStep1">
            <div class="mx-auto mt-2 grid size-14 place-items-center rounded-full bg-amber-soft text-amber-dark">
                <svg class="size-7" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                </svg>
            </div>
            <h3 class="mt-4 text-base font-bold text-ink">Untuk keamanan akun, mohon verifikasi identitas Anda terlebih dahulu.</h3>
            <p class="mt-1 text-xs text-muted">Tautan reset kata sandi akan dikirim ke <span class="font-mono font-semibold text-ink">{{ $maskedEmail }}</span></p>

            <button type="button" id="btnTriggerEmailLink" onclick="sendProfileResetEmail()"
                class="mt-6 flex w-full items-center justify-center gap-2.5 rounded-xl border border-line-strong bg-sunken px-4 py-3 text-sm font-semibold text-ink transition-colors hover:bg-canvas">
                <svg class="size-4 text-amber-dark" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                </svg>
                <span>Verifikasi dengan link email</span>
            </button>
        </div>

        <div id="verifyStep2" class="hidden">
            <h3 class="mt-1 text-lg font-bold text-ink">Tanggapi di Email</h3>
            <p class="mt-2 text-xs leading-relaxed text-muted">
                Mohon tanggapi notifikasi yang dikirim melalui email ke<br>
                <strong class="mt-1 inline-block font-mono text-sm text-ink">{{ $maskedEmail }}</strong>
            </p>

            <div class="mx-auto my-6 grid size-20 place-items-center rounded-full bg-amber-soft/70 text-amber-dark">
                <svg class="size-9" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                </svg>
            </div>

            <p id="countdownText" class="text-xs text-muted">
                Mohon menunggu <span id="secTimer" class="font-mono font-bold text-danger">60</span> detik sebelum mengirim ulang.
            </p>
            <button type="button" id="btnResendEmail" onclick="sendProfileResetEmail()" class="hidden mt-2 text-xs font-semibold text-amber-dark hover:underline">
                Kirim ulang tautan email sekarang
            </button>
        </div>

        <p id="verifyErr" class="mt-3 hidden text-xs font-medium text-danger"></p>
    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/@emailjs/browser@4/dist/email.min.js"></script>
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

    const EMAILJS_PUBLIC_KEY  = 'Jnk5SxTnSODIVKp2k';
    const EMAILJS_SERVICE_ID  = 'service_4ccs6oo';
    const EMAILJS_TEMPLATE_ID = 'template_3kcxdm5';

    emailjs.init(EMAILJS_PUBLIC_KEY);
    let countdownInterval = null;

    function openVerifyModal() {
        document.getElementById('verifyStep1').classList.remove('hidden');
        document.getElementById('verifyStep2').classList.add('hidden');
        document.getElementById('verifyErr').classList.add('hidden');
        document.getElementById('verifyEmailModal').classList.remove('hidden');
    }

    function closeVerifyModal() {
        document.getElementById('verifyEmailModal').classList.add('hidden');
        if (countdownInterval) clearInterval(countdownInterval);
    }

    async function makeResetToken(email) {
        const enc = new TextEncoder();
        const key = await crypto.subtle.importKey(
            'raw',
            enc.encode(@json(config('app.key'))),
            { name: 'HMAC', hash: 'SHA-256' },
            false,
            ['sign']
        );
        const sig = await crypto.subtle.sign('HMAC', key, enc.encode(email.toLowerCase()));
        return Array.from(new Uint8Array(sig)).map(b => b.toString(16).padStart(2, '0')).join('');
    }

    function startResendTimer() {
        let sec = 60;
        const secEl = document.getElementById('secTimer');
        const txtEl = document.getElementById('countdownText');
        const btnEl = document.getElementById('btnResendEmail');

        secEl.innerText = sec;
        txtEl.classList.remove('hidden');
        btnEl.classList.add('hidden');

        if (countdownInterval) clearInterval(countdownInterval);
        countdownInterval = setInterval(() => {
            sec--;
            secEl.innerText = sec;
            if (sec <= 0) {
                clearInterval(countdownInterval);
                txtEl.classList.add('hidden');
                btnEl.classList.remove('hidden');
            }
        }, 1000);
    }

    async function sendProfileResetEmail() {
        const email = @json($user->email);
        const name  = @json($user->name);
        const errEl = document.getElementById('verifyErr');
        errEl.classList.add('hidden');

        const btn = document.getElementById('btnTriggerEmailLink');
        btn.disabled = true;

        const token = await makeResetToken(email);
        const resetUrl = `${window.location.origin}/reset-password?email=${encodeURIComponent(email)}&token=${token}`;

        emailjs.send(EMAILJS_SERVICE_ID, EMAILJS_TEMPLATE_ID, {
            to_email: email,
            to_name: name,
            reset_link: resetUrl,
        }).then(() => {
            btn.disabled = false;
            document.getElementById('verifyStep1').classList.add('hidden');
            document.getElementById('verifyStep2').classList.remove('hidden');
            startResendTimer();
        }).catch(() => {
            btn.disabled = false;
            errEl.innerText = 'Gagal mengirim EmailJS. Periksa konfigurasi key EmailJS Anda.';
            errEl.classList.remove('hidden');
        });
    }
</script>
@endpush
@endsection