<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lupa Kata Sandi Bengkel OG</title>
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('favicon.png') }}">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/@emailjs/browser@4/dist/email.min.js"></script>
</head>
<body class="flex min-h-screen items-center justify-center bg-[#F5F5F4] p-4 font-['Inter'] text-[#18181B] antialiased">
    <div class="relative w-full max-w-md rounded-2xl border border-[#E5E7EB] bg-white p-6 md:p-8 shadow-sm">
        <!-- Step 1: Input Email -->
        <div id="forgotStep1">
            <a href="{{ route('home') }}" class="inline-flex items-center gap-2.5">
                <svg width="30" height="30" viewBox="0 0 32 32" fill="none">
                    <rect width="32" height="32" rx="7" fill="#18181B" />
                    <path d="M7.5 21a8.5 8.5 0 1 1 17 0" stroke="#FFFFFF" stroke-width="2" stroke-linecap="round" />
                    <path d="M16 21l5-6.2" stroke="#D97706" stroke-width="2.4" stroke-linecap="round" />
                    <circle cx="16" cy="21" r="1.8" fill="#D97706" />
                </svg>
                <span class="text-base font-bold tracking-tight">Bengkel <span class="text-[#D97706]">OG</span></span>
            </a>

            <h1 class="mt-5 text-xl font-bold">Lupa Kata Sandi</h1>
            <p class="mt-1 text-sm text-[#71717A]">Masukkan email akun Anda untuk menerima tautan pengaturan ulang kata sandi.</p>

            @if($errors->any())
                <div class="mt-4 rounded-lg border border-red-200 bg-red-50 p-3 text-xs font-medium text-red-600">{{ $errors->first() }}</div>
            @endif
            <div id="forgotErr" class="mt-4 hidden rounded-lg border border-red-200 bg-red-50 p-3 text-xs font-medium text-red-600"></div>

            <form onsubmit="event.preventDefault(); sendForgotLink();" class="mt-5 space-y-4">
                <div>
                    <label class="block text-xs font-semibold">Email Terdaftar</label>
                    <input type="email" id="resetEmail" required placeholder="nama@gmail.com"
                        class="mt-1.5 w-full rounded-xl border border-[#D4D4D8] px-3.5 py-2.5 text-sm placeholder-[#A1A1AA] outline-none focus:border-[#D97706]">
                </div>

                <button type="submit" id="btnSendLink"
                    class="w-full rounded-xl bg-[#D97706] py-3 text-sm font-semibold text-white transition-colors hover:bg-[#B45309]">
                    Verifikasi dengan link email
                </button>
            </form>

            <p class="mt-5 text-center text-xs text-[#71717A]">
                Ingat kata sandi Anda? <a href="{{ route('login') }}" class="font-semibold text-[#18181B] hover:underline">Kembali masuk</a>
            </p>
        </div>

        <!-- Step 2: Layar "Tanggapi di Email" -->
        <div id="forgotStep2" class="hidden text-center">
            <button type="button" onclick="backToStep1()" class="absolute left-5 top-5 text-[#71717A] hover:text-[#18181B]" aria-label="Kembali">
                <svg class="size-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18" /></svg>
            </button>

            <h2 class="mt-1 text-lg font-bold">Tanggapi di Email</h2>
            <p class="mt-2 text-xs leading-relaxed text-[#71717A]">
                Mohon tanggapi notifikasi yang dikirim melalui email ke<br>
                <strong id="maskedEmailDisplay" class="mt-1 inline-block font-mono text-sm text-[#18181B]"></strong>
            </p>

            <div class="mx-auto my-6 grid size-20 place-items-center rounded-full bg-[#FEF3C7] text-[#B45309]">
                <svg class="size-9" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                </svg>
            </div>

            <p id="forgotCountdown" class="text-xs text-[#71717A]">
                Mohon menunggu <span id="forgotSec" class="font-mono font-bold text-[#DC2626]">60</span> detik sebelum mengirim ulang.
            </p>
            <button type="button" id="btnForgotResend" onclick="sendForgotLink()" class="hidden mt-2 text-xs font-semibold text-[#D97706] hover:underline">
                Kirim ulang tautan email
            </button>
        </div>
    </div>

    <script>
        const EMAILJS_PUBLIC_KEY  = 'Jnk5SxTnSODIVKp2k';
        const EMAILJS_SERVICE_ID  = 'service_4ccs6oo';
        const EMAILJS_TEMPLATE_ID = 'template_3kcxdm5';
        const TOKEN_ENDPOINT      = @json(route('password.token'));
        const CSRF_TOKEN          = @json(csrf_token());

        emailjs.init(EMAILJS_PUBLIC_KEY);
        let timer = null;

        function maskEmail(email) {
            const [local, domain] = email.split('@');
            if (!domain) return email;
            return local.length > 2
                ? local[0] + '*'.repeat(Math.max(4, local.length - 2)) + local[local.length - 1] + '@' + domain
                : email;
        }

        function backToStep1() {
            document.getElementById('forgotStep2').classList.add('hidden');
            document.getElementById('forgotStep1').classList.remove('hidden');
            if (timer) clearInterval(timer);
        }

        function startTimer() {
            let s = 60;
            const secEl = document.getElementById('forgotSec');
            const pEl   = document.getElementById('forgotCountdown');
            const bEl   = document.getElementById('btnForgotResend');

            secEl.innerText = s;
            pEl.classList.remove('hidden');
            bEl.classList.add('hidden');

            if (timer) clearInterval(timer);
            timer = setInterval(() => {
                s--;
                secEl.innerText = s;
                if (s <= 0) {
                    clearInterval(timer);
                    pEl.classList.add('hidden');
                    bEl.classList.remove('hidden');
                }
            }, 1000);
        }

        async function sendForgotLink() {
            const email = document.getElementById('resetEmail').value.trim();
            if (!email) return;

            const btn = document.getElementById('btnSendLink');
            const resendBtn = document.getElementById('btnForgotResend');
            const err = document.getElementById('forgotErr');
            err.classList.add('hidden');
            btn.disabled = true;
            if (resendBtn) resendBtn.disabled = true;

            try {
                const response = await fetch(TOKEN_ENDPOINT, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': CSRF_TOKEN,
                    },
                    body: JSON.stringify({ email }),
                });

                const data = await response.json().catch(() => ({}));
                if (!response.ok || !data.token || !data.expires) {
                    const errorMessage = data?.errors?.email?.[0] || data?.message || 'Email tidak terdaftar atau tidak dapat diproses.';
                    err.innerText = errorMessage;
                    err.classList.remove('hidden');
                    backToStep1();
                    return;
                }

                const resetUrl = `${window.location.origin}/reset-password?email=${encodeURIComponent(email)}&expires=${encodeURIComponent(data.expires)}&token=${encodeURIComponent(data.token)}`;

                await emailjs.send(EMAILJS_SERVICE_ID, EMAILJS_TEMPLATE_ID, {
                    to_email: email,
                    to_name: data.name || email,
                    reset_link: resetUrl,
                });

                document.getElementById('maskedEmailDisplay').innerText = maskEmail(email);
                document.getElementById('forgotStep1').classList.add('hidden');
                document.getElementById('forgotStep2').classList.remove('hidden');
                startTimer();
            } catch (e) {
                err.innerText = 'Gagal mengirim tautan reset kata sandi. Pastikan koneksi dan konfigurasi EmailJS Anda benar.';
                err.classList.remove('hidden');
                backToStep1();
            } finally {
                btn.disabled = false;
                if (resendBtn) resendBtn.disabled = false;
            }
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