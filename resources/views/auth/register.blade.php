<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buat Akun Baru - Bengkel OG</title>
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('favicon.png') }}">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/@emailjs/browser@4/dist/email.min.js"></script>
    <style>
        .og-eye-btn .pupil { transition: transform 0.35s cubic-bezier(0.34, 1.56, 0.64, 1), fill 0.25s ease; transform-origin: 12px 12px; }
        .og-eye-btn.peeking .pupil { transform: scale(1.35) rotate(135deg); fill: #D97706; }
        .og-eye-btn .lid { transition: opacity 0.2s ease, transform 0.25s ease; transform-origin: 12px 12px; }
        .og-eye-btn.peeking .lid { opacity: 0; transform: scaleY(0.2); }
    </style>
</head>
<body class="flex min-h-screen items-center justify-center bg-[#F5F5F4] p-4 font-['Inter'] text-[#18181B] antialiased">
    <div class="relative w-full max-w-md rounded-2xl border border-[#E5E7EB] bg-white p-6 md:p-8 shadow-sm">
        <a href="{{ route('home') }}" aria-label="Tutup" class="absolute right-5 top-5 text-[#71717A] hover:text-[#18181B]">
            <svg class="size-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" /></svg>
        </a>

        <a href="{{ route('home') }}" class="inline-flex items-center gap-2.5">
            <img src="{{ asset('favicon.png') }}" alt="Logo Bengkel OG" class="size-8 rounded-lg object-cover">
            <span class="text-lg font-bold tracking-tight">Bengkel <span class="text-[#D97706]">OG</span></span>
        </a>

        <h1 class="mt-5 text-2xl font-bold tracking-tight">Buat Akun Baru</h1>
        <p class="mt-1 text-sm text-[#71717A]">Satu akun untuk mencatat jadwal servis, odometer, dan konsumsi BBM kendaraan Anda.</p>

        <div class="mt-5 grid grid-cols-2 rounded-xl bg-[#F5F5F4] p-1 text-sm font-medium">
            <a href="{{ route('login') }}" class="rounded-lg py-2 text-center text-[#71717A] hover:text-[#18181B]">Masuk</a>
            <span class="rounded-lg bg-white py-2 text-center font-semibold text-[#18181B] shadow-sm">Daftar</span>
        </div>

        @if($errors->any())
            <div class="mt-4 rounded-lg border border-red-200 bg-red-50 p-3 text-xs font-medium text-red-600">{{ $errors->first() }}</div>
        @endif
        <div id="otpStatusBox" class="mt-4 hidden rounded-lg border p-3 text-xs font-medium"></div>

        <form id="registerForm" method="POST" action="{{ route('register') }}" class="mt-5 space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-semibold text-[#18181B]">Nama lengkap</label>
                <input type="text" id="regName" name="name" value="{{ old('name') }}" required placeholder="Rizqy Fadlu Ramadhanu"
                    class="mt-1.5 w-full rounded-xl border border-[#D4D4D8] px-3.5 py-2.5 text-sm placeholder-[#A1A1AA] outline-none focus:border-[#D97706]">
            </div>

            <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                <div>
                    <label class="block text-xs font-semibold text-[#18181B]">Email Aktif</label>
                    <input type="email" id="regEmail" name="email" value="{{ old('email') }}" required placeholder="nama@gmail.com"
                        class="mt-1.5 w-full rounded-xl border border-[#D4D4D8] px-3.5 py-2.5 text-sm placeholder-[#A1A1AA] outline-none focus:border-[#D97706]">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-[#18181B]">Nomor HP / WhatsApp</label>
                    <input type="text" id="regPhone" name="phone" value="{{ old('phone') }}" placeholder="0812 xxxx xxxx"
                        class="mt-1.5 w-full rounded-xl border border-[#D4D4D8] px-3.5 py-2.5 text-sm placeholder-[#A1A1AA] outline-none focus:border-[#D97706]">
                </div>
            </div>

            <div>
                <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                    <div>
                        <label class="block text-xs font-semibold text-[#18181B]">Kata sandi</label>
                        <div class="relative mt-1.5">
                            <input type="password" id="regPass" name="password" required placeholder="Contoh: Motor2026"
                                oninput="validatePasswordInline()"
                                class="w-full rounded-xl border border-[#D4D4D8] py-2.5 pl-3.5 pr-10 text-sm placeholder-[#A1A1AA] outline-none focus:border-[#D97706]">
                            <button type="button" onclick="toggleOgEye('regPass', this)"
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
                        <label class="block text-xs font-semibold text-[#18181B]">Ulangi kata sandi</label>
                        <div class="relative mt-1.5">
                            <input type="password" id="regPassConf" name="password_confirmation" required placeholder="Ketik ulang"
                                oninput="validatePasswordInline()"
                                class="w-full rounded-xl border border-[#D4D4D8] py-2.5 pl-3.5 pr-10 text-sm placeholder-[#A1A1AA] outline-none focus:border-[#D97706]">
                            <button type="button" onclick="toggleOgEye('regPassConf', this)"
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
                </div>

                <!-- Peringatan Inline Ringkas -->
                <div id="passHintRow" class="mt-2 hidden items-start gap-1.5 text-[11px] leading-snug text-[#DC2626]">
                    <svg class="mt-0.5 size-3.5 shrink-0" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.8">
                        <circle cx="10" cy="10" r="8"/>
                        <path stroke-linecap="round" d="M10 6.2v4.3m0 3h.01"/>
                    </svg>
                    <span id="passHintText">Masukkan kombinasi minimal delapan huruf besar kecil dan angka dengan huruf kapital di awal (misalnya Motor2026).</span>
                </div>
            </div>

            <!-- Kolom Kode OTP EmailJS + Kirim Ulang 60 Detik -->
            <div id="otpSection" class="hidden rounded-xl border border-[#D97706]/40 bg-[#FFFBEB] p-3.5">
                <label class="block text-xs font-semibold text-[#B45309]">Masukkan Kode OTP 6 Digit dari Email Anda</label>
                <input type="text" id="otpInput" maxlength="6" inputmode="numeric" placeholder="123456"
                    class="mt-1.5 w-full rounded-lg border border-[#D4D4D8] bg-white px-3.5 py-2 text-center font-mono text-base font-bold tracking-widest outline-none focus:border-[#D97706]">
                <div class="mt-2 text-center text-[11px] text-[#71717A]">
                    <span id="otpCountdownText">Mohon tunggu <strong id="otpSec" class="font-mono text-[#DC2626]">60</strong> detik untuk kirim ulang kode.</span>
                    <button type="button" id="btnResendOtp" onclick="sendRegisterOtp(true)" class="hidden font-semibold text-[#D97706] hover:underline">
                        Kirim ulang kode OTP
                    </button>
                </div>
            </div>

            <button type="button" id="btnSendOtp" onclick="sendRegisterOtp(false)"
                class="w-full rounded-xl bg-[#D97706] py-3 text-sm font-semibold text-white transition-colors hover:bg-[#B45309]">
                Buat Akun
            </button>

            <button type="button" id="btnVerifySubmit" onclick="verifyAndRegister()"
                class="hidden w-full rounded-xl bg-[#18181B] py-3 text-sm font-semibold text-white transition-colors hover:bg-[#3F3F46]">
                Verifikasi OTP & Buat Akun
            </button>
        </form>

        <p class="mt-5 text-center text-xs text-[#71717A]">
            Sudah punya akun? <a href="{{ route('login') }}" class="font-semibold text-[#D97706] hover:underline">Masuk di sini</a>
        </p>
    </div>

    <script>
        const EMAILJS_PUBLIC_KEY  = 'Jnk5SxTnSODIVKp2k';
        const EMAILJS_SERVICE_ID  = 'service_4ccs6oo';
        const EMAILJS_TEMPLATE_ID = 'template_g7tccio';

        emailjs.init(EMAILJS_PUBLIC_KEY);
        let generatedOtp = null;
        let cooldownTimer = null;

        function toggleOgEye(inputId, btn) {
            const input = document.getElementById(inputId);
            const isHidden = input.type === 'password';
            input.type = isHidden ? 'text' : 'password';
            btn.classList.toggle('peeking', isHidden);
        }

        function validatePasswordInline(forceShow = false) {
            const passInput = document.getElementById('regPass');
            const confInput = document.getElementById('regPassConf');
            const hintRow   = document.getElementById('passHintRow');
            const hintText  = document.getElementById('passHintText');

            const pass = passInput.value;
            const conf = confInput.value;

            if (!pass && !forceShow) {
                hintRow.classList.add('hidden');
                hintRow.classList.remove('flex');
                passInput.classList.remove('border-[#DC2626]');
                return false;
            }

            // Wajib: Huruf kapital di awal, ada huruf kecil, ada angka, minimal 8 karakter (tidak boleh CAPSLOCK semua)
            const validFormat = /^[A-Z]/.test(pass) && /[a-z]/.test(pass) && /\d/.test(pass) && pass.length >= 8;

            if (!validFormat) {
                hintText.innerText = 'Masukkan kombinasi minimal delapan huruf besar kecil dan angka dengan huruf kapital di awal (misalnya Motor2026).';
                hintRow.classList.remove('hidden');
                hintRow.classList.add('flex');
                passInput.classList.add('border-[#DC2626]');
                return false;
            }

            passInput.classList.remove('border-[#DC2626]');

            if (conf && pass !== conf) {
                hintText.innerText = 'Ulangi kata sandi belum cocok dengan kata sandi di atas.';
                hintRow.classList.remove('hidden');
                hintRow.classList.add('flex');
                confInput.classList.add('border-[#DC2626]');
                return false;
            }

            confInput.classList.remove('border-[#DC2626]');
            hintRow.classList.add('hidden');
            hintRow.classList.remove('flex');
            return pass === conf;
        }

        // Validasi Anti-Spam & Email Anomali sebelum pakai kuota EmailJS
        function validateLegitEmail(email) {
            const parts = email.toLowerCase().trim().split('@');
            if (parts.length !== 2) return 'Format email tidak valid.';

            const [local, domain] = parts;

            if (local.length < 4) return 'Username email terlalu pendek (minimal 4 karakter sebelum @).';
            if (local.length > 30) return 'Username email terlalu panjang (maksimal 30 karakter).';

            const allowedDomains = ['gmail.com', 'yahoo.com', 'yahoo.co.id', 'outlook.com', 'hotmail.com', 'icloud.com', 'live.com'];
            const isOfficialTld = /\.(ac\.id|sch\.id|go\.id|or\.id|co\.id)$/.test(domain);
            if (!allowedDomains.includes(domain) && !isOfficialTld) {
                return 'Gunakan email pribadi yang valid (@gmail.com, @yahoo.com, @outlook.com, @icloud.com, atau email kampus/instansi).';
            }

            const lettersOnly = local.replace(/[^a-z]/g, '');
            if (lettersOnly.length < 3) {
                return 'Email terdeteksi tidak wajar (terlalu banyak angka/simbol). Gunakan email asli Anda.';
            }
            if (/(.)\1{3,}/.test(local)) {
                return 'Email terdeteksi anomali (huruf/angka berulang tidak wajar).';
            }
            if (/(asdf|qwer|zxcv|hjkl|yuio|123456|abcdef|testing|spam|fake|dummy|asal)/i.test(local)) {
                return 'Email terdeteksi tidak valid / asal-asalan. Masukkan alamat email asli Anda.';
            }
            // Tolak ketikan acak keyboard seperti jahsbgdjabshjd (5+ huruf mati berturut-turut)
            if (/[bcdfghjklmnpqrstvwxyz]{5,}/i.test(lettersOnly)) {
                return 'Nama email terlihat acak dan tidak wajar. Gunakan email pribadi Anda.';
            }

            return null;
        }

        function showStatus(msg, isError = false) {
            const box = document.getElementById('otpStatusBox');
            box.innerText = msg;
            box.className = `mt-4 rounded-lg border p-3 text-xs font-medium ${isError ? 'border-red-200 bg-red-50 text-red-600' : 'border-green-200 bg-green-50 text-green-700'}`;
            box.classList.remove('hidden');
        }

        function startOtpCooldown() {
            let sisa = 60;
            const secEl   = document.getElementById('otpSec');
            const textEl  = document.getElementById('otpCountdownText');
            const resendB = document.getElementById('btnResendOtp');

            secEl.innerText = sisa;
            textEl.classList.remove('hidden');
            resendB.classList.add('hidden');

            if (cooldownTimer) clearInterval(cooldownTimer);
            cooldownTimer = setInterval(() => {
                sisa--;
                secEl.innerText = sisa;
                if (sisa <= 0) {
                    clearInterval(cooldownTimer);
                    textEl.classList.add('hidden');
                    resendB.classList.remove('hidden');
                }
            }, 1000);
        }

        function sendRegisterOtp(isResend = false) {
            const name = document.getElementById('regName').value.trim();
            const email = document.getElementById('regEmail').value.trim();
            const pass = document.getElementById('regPass').value;
            const conf = document.getElementById('regPassConf').value;

            if (name.length < 3) {
                return showStatus('Masukkan nama lengkap Anda (minimal 3 karakter).', true);
            }

            const emailError = validateLegitEmail(email);
            if (emailError) {
                return showStatus(emailError, true);
            }

            if (!validatePasswordInline(true)) {
                if (pass && !conf) {
                    document.getElementById('passHintText').innerText = 'Silakan ketik ulang kata sandi pada kolom konfirmasi.';
                    document.getElementById('passHintRow').classList.remove('hidden');
                    document.getElementById('passHintRow').classList.add('flex');
                }
                return;
            }

            generatedOtp = Math.floor(100000 + Math.random() * 900000).toString();
            const btn = document.getElementById('btnSendOtp');
            const resendBtn = document.getElementById('btnResendOtp');

            if (!isResend) {
                btn.disabled = true;
                btn.innerText = 'Mengirim OTP ke Email...';
            } else {
                resendBtn.disabled = true;
                resendBtn.innerText = 'Mengirim ulang...';
            }

            emailjs.send(EMAILJS_SERVICE_ID, EMAILJS_TEMPLATE_ID, {
                to_name: name,
                to_email: email,
                otp_code: generatedOtp,
                purpose: 'Pendaftaran Akun Baru Bengkel OG'
            }).then(() => {
                showStatus((isResend ? 'Kode OTP baru telah dikirim ulang ke ' : 'Kode OTP 6 digit telah dikirim ke ') + email + '. Cek Inbox / Spam.');
                document.getElementById('otpSection').classList.remove('hidden');
                btn.classList.add('hidden');
                document.getElementById('btnVerifySubmit').classList.remove('hidden');
                resendBtn.disabled = false;
                resendBtn.innerText = 'Kirim ulang kode OTP';
                startOtpCooldown();
            }).catch(() => {
                btn.disabled = false;
                btn.innerText = 'Buat Akun';
                resendBtn.disabled = false;
                resendBtn.innerText = 'Kirim ulang kode OTP';
                showStatus('Gagal mengirim kode OTP. Pastikan alamat email aktif, lalu coba lagi.', true);
            });
        }

        function verifyAndRegister() {
            const inputOtp = document.getElementById('otpInput').value.trim();
            if (inputOtp !== generatedOtp) {
                return showStatus('Kode OTP salah! Periksa kembali email Anda.', true);
            }
            document.getElementById('registerForm').submit();
        }
    </script>

    <!-- Global Top Progress Bar & Button Loading Animation -->
<div id="ogTopLoader" class="pointer-events-none fixed left-0 top-0 z-[9999] h-[3px] w-0 bg-[#D97706] shadow-[0_0_8px_#D97706] transition-all duration-300 ease-out"></div>

<script>
    (function () {
        const loader = document.getElementById('ogTopLoader');
        let loadInterval = null;

        function startTopLoader() {
            if (!loader) return;
            clearInterval(loadInterval);
            loader.style.opacity = '1';
            loader.style.width = '25%';
            let progress = 25;
            loadInterval = setInterval(() => {
                if (progress < 88) {
                    progress += Math.random() * 8;
                    loader.style.width = progress + '%';
                }
            }, 250);
        }

        // Jalankan top bar saat berpindah halaman lewat link <a>
        document.addEventListener('click', function (e) {
            const link = e.target.closest('a[href]');
            if (!link) return;
            const href = link.getAttribute('href');
            if (!href || href.startsWith('#') || href.startsWith('javascript:') || link.target === '_blank' || e.ctrlKey || e.metaKey) return;
            startTopLoader();
        });

        // Jalankan top bar + animasi spinner pada tombol saat form disubmit
        document.addEventListener('submit', function (e) {
            const form = e.target;
            if (e.defaultPrevented) return;
            startTopLoader();

            const btn = form.querySelector('button[type="submit"], button:not([type])');
            if (btn && !btn.dataset.loadingAttached) {
                btn.dataset.loadingAttached = '1';
                btn.disabled = true;
                btn.classList.add('opacity-80', 'cursor-not-allowed');
                const originalHtml = btn.innerHTML;
                btn.innerHTML = `
                    <span class="inline-flex items-center justify-center gap-2">
                        <svg class="size-3.5 animate-spin" viewBox="0 0 24 24" fill="none">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3"></circle>
                            <path class="opacity-90" fill="currentColor" d="M4 12a8 8 0 018-8v3a5 5 0 00-5 5H4z"></path>
                        </svg>
                        <span>Memproses...</span>
                    </span>
                `;
                // Fallback kembalikan tombol jika batal navigasi
                setTimeout(() => {
                    btn.disabled = false;
                    btn.classList.remove('opacity-80', 'cursor-not-allowed');
                    btn.innerHTML = originalHtml;
                    delete btn.dataset.loadingAttached;
                }, 12000);
            }
        });

        window.addEventListener('pageshow', function () {
            clearInterval(loadInterval);
            if (loader) {
                loader.style.width = '100%';
                setTimeout(() => {
                    loader.style.opacity = '0';
                    loader.style.width = '0%';
                }, 200);
            }
        });
    })();
</script>

</body>
</html>