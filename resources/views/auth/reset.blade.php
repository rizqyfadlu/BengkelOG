<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Atur Ulang Kata Sandi | Bengkel OG</title>
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('favicon.png') }}">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        .og-eye-btn .pupil { transition: transform 0.35s cubic-bezier(0.34, 1.56, 0.64, 1), fill 0.25s ease; transform-origin: 12px 12px; }
        .og-eye-btn.peeking .pupil { transform: scale(1.35) rotate(135deg); fill: #D97706; }
        .og-eye-btn .lid { transition: opacity 0.2s ease, transform 0.25s ease; transform-origin: 12px 12px; }
        .og-eye-btn.peeking .lid { opacity: 0; transform: scaleY(0.2); }
    </style>
</head>
<body class="flex min-h-screen items-center justify-center bg-[#F5F5F4] p-4 font-['Inter'] text-[#18181B] antialiased">
    @php
        $email = strtolower(trim((string) ($email ?? request()->query('email', ''))));
        $expires = (string) ($expires ?? request()->query('expires', ''));
        $token = (string) ($token ?? request()->query('token', ''));
        $hasValidExpiry = is_numeric($expires) && ctype_digit($expires) && now()->timestamp <= (int) $expires;
        $isValidLink = ($isValidLink ?? false) && $hasValidExpiry;
    @endphp

    <div class="relative w-full max-w-md rounded-2xl border border-[#E5E7EB] bg-white p-6 md:p-8 shadow-sm">
        <a href="{{ route('home') }}" aria-label="Tutup" class="absolute right-5 top-5 text-[#71717A] hover:text-[#18181B]">
            <svg class="size-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" /></svg>
        </a>

        <a href="{{ route('home') }}" class="inline-flex items-center gap-2.5">
            <img src="{{ asset('favicon.png') }}" alt="Logo Bengkel OG" class="size-8 rounded-lg object-cover">
            <span class="text-lg font-bold tracking-tight">Bengkel <span class="text-[#D97706]">OG</span></span>
        </a>

        @if(!$isValidLink)
            <div class="mt-6 rounded-xl border border-red-200 bg-red-50 p-4 text-center">
                <p class="text-sm font-bold text-red-700">Tautan Reset Tidak Valid atau Kedaluwarsa</p>
                <p class="mt-1 text-xs leading-relaxed text-red-600">
                    Tautan pengaturan ulang kata sandi tidak cocok, sudah melewati batas waktu 30 menit, atau sudah pernah digunakan. Silakan minta tautan baru melalui halaman Lupa Kata Sandi.
                </p>
                <div class="mt-4 flex flex-wrap items-center justify-center gap-2">
                    <a href="{{ route('password.request') }}" class="inline-block rounded-lg bg-[#D97706] px-4 py-2 text-xs font-semibold text-white hover:bg-[#B45309]">
                        Minta Tautan Baru
                    </a>
                    <a href="{{ route('login') }}" class="inline-block rounded-lg bg-[#18181B] px-4 py-2 text-xs font-semibold text-white hover:bg-[#3F3F46]">
                        Kembali ke Halaman Masuk
                    </a>
                </div>
            </div>
        @else
            <h1 class="mt-5 text-2xl font-bold tracking-tight">Buat Kata Sandi Baru</h1>
            <p class="mt-1 text-sm text-[#71717A]">
                Atur ulang kata sandi untuk akun <span class="font-mono font-semibold text-[#18181B]">{{ $email }}</span>
            </p>

            @if($errors->any())
                <div class="mt-4 rounded-lg border border-red-200 bg-red-50 p-3 text-xs font-medium text-red-600">{{ $errors->first() }}</div>
            @endif

            <form method="POST" action="{{ route('password.update') }}" onsubmit="if (!validateResetPass(true)) event.preventDefault();" class="mt-5 space-y-4">
                @csrf
                <input type="hidden" name="email" value="{{ $email }}">
                <input type="hidden" name="expires" value="{{ $expires }}">
                <input type="hidden" name="token" value="{{ $token }}">

                <div>
                    <label class="block text-xs font-semibold text-[#18181B]">Kata sandi baru</label>
                    <div class="relative mt-1.5">
                        <input type="password" id="newPass" name="password" required placeholder="Contoh: Motor2026"
                            oninput="validateResetPass()"
                            class="w-full rounded-xl border border-[#D4D4D8] py-2.5 pl-3.5 pr-10 text-sm placeholder-[#A1A1AA] outline-none focus:border-[#D97706]">
                        <button type="button" onclick="toggleOgEye('newPass', this)"
                            title="Intip / Sembunyikan Kata Sandi"
                            class="og-eye-btn absolute inset-y-0 right-1 my-auto flex size-8 items-center justify-center rounded-lg text-[#71717A] transition-colors hover:bg-[#F5F5F4] hover:text-[#18181B]">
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
                    <label class="block text-xs font-semibold text-[#18181B]">Ulangi kata sandi baru</label>
                    <div class="relative mt-1.5">
                        <input type="password" id="newPassConf" name="password_confirmation" required placeholder="Ketik ulang kata sandi baru"
                            oninput="validateResetPass()"
                            class="w-full rounded-xl border border-[#D4D4D8] py-2.5 pl-3.5 pr-10 text-sm placeholder-[#A1A1AA] outline-none focus:border-[#D97706]">
                        <button type="button" onclick="toggleOgEye('newPassConf', this)"
                            title="Intip / Sembunyikan Konfirmasi Sandi"
                            class="og-eye-btn absolute inset-y-0 right-1 my-auto flex size-8 items-center justify-center rounded-lg text-[#71717A] transition-colors hover:bg-[#F5F5F4] hover:text-[#18181B]">
                            <svg class="size-4" viewBox="0 0 24 24" fill="none">
                                <path d="M2.5 12C4.8 7.5 8.2 5.5 12 5.5C15.8 5.5 19.2 7.5 21.5 12C19.2 16.5 15.8 18.5 12 18.5C8.2 18.5 4.8 16.5 2.5 12Z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/>
                                <circle class="pupil" cx="12" cy="12" r="2.7" fill="#18181B"/>
                                <path d="M12 12L14.2 9.8" stroke="#D97706" stroke-width="1.6" stroke-linecap="round"/>
                                <path class="lid" d="M4 20L20 4" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
                            </svg>
                        </button>
                    </div>
                </div>

                <div id="passHintRow" class="hidden items-start gap-1.5 text-[11px] leading-snug text-[#DC2626]">
                    <svg class="mt-0.5 size-3.5 shrink-0" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.8">
                        <circle cx="10" cy="10" r="8"/>
                        <path stroke-linecap="round" d="M10 6.2v4.3m0 3h.01"/>
                    </svg>
                    <span id="passHintText">Kata sandi minimal 8 karakter serta mengandung kombinasi huruf besar huruf kecil dan angka.</span>
                </div>

                <button type="submit"
                    class="w-full rounded-xl bg-[#D97706] py-3 text-sm font-semibold text-white transition-colors hover:bg-[#B45309]">
                    Simpan Kata Sandi Baru
                </button>
            </form>
        @endif
    </div>

    <script>
        function toggleOgEye(inputId, btn) {
            const input = document.getElementById(inputId);
            const isHidden = input.type === 'password';
            input.type = isHidden ? 'text' : 'password';
            btn.classList.toggle('peeking', isHidden);
        }

        function validateResetPass(forceShow = false) {
            const passInput = document.getElementById('newPass');
            const confInput = document.getElementById('newPassConf');
            const hintRow   = document.getElementById('passHintRow');
            const hintText  = document.getElementById('passHintText');

            if (!passInput) return false;
            const pass = passInput.value;
            const conf = confInput.value;

            if (!pass && !forceShow) {
                hintRow.classList.add('hidden');
                hintRow.classList.remove('flex');
                passInput.classList.remove('border-[#DC2626]');
                return false;
            }

            const validFormat = /[A-Z]/.test(pass) && /[a-z]/.test(pass) && /[0-9]/.test(pass) && pass.length >= 8;
            if (!validFormat) {
                hintText.innerText = 'Kata sandi minimal 8 karakter serta mengandung kombinasi huruf besar huruf kecil dan angka.';
                hintRow.classList.remove('hidden');
                hintRow.classList.add('flex');
                passInput.classList.add('border-[#DC2626]');
                return false;
            }

            passInput.classList.remove('border-[#DC2626]');

            if ((conf || forceShow) && pass !== conf) {
                hintText.innerText = 'Ulangi kata sandi belum cocok dengan kata sandi di atas.';
                hintRow.classList.remove('hidden');
                hintRow.classList.add('flex');
                confInput.classList.add('border-[#DC2626]');
                return false;
            }

            confInput.classList.remove('border-[#DC2626]');
            hintRow.classList.add('hidden');
            hintRow.classList.remove('flex');
            return true;
        }
    </script>
</body>
</html>