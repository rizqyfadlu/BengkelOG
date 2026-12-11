<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk — Bengkel OG</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="flex min-h-screen items-center justify-center bg-[#F5F5F4] p-4 font-['Inter'] text-[#18181B] antialiased">
    <div class="relative w-full max-w-md rounded-2xl border border-[#E5E7EB] bg-white p-6 md:p-8 shadow-sm">
        <a href="{{ route('home') }}" aria-label="Tutup" class="absolute right-5 top-5 text-[#71717A] hover:text-[#18181B]">
            <svg class="size-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </a>

        <a href="{{ route('home') }}" class="inline-flex items-center gap-2.5">
            <svg width="32" height="32" viewBox="0 0 32 32" fill="none">
                <rect width="32" height="32" rx="7" fill="#18181B" />
                <path d="M7.5 21a8.5 8.5 0 1 1 17 0" stroke="#FFFFFF" stroke-width="2" stroke-linecap="round" />
                <path d="M16 21l5-6.2" stroke="#D97706" stroke-width="2.4" stroke-linecap="round" />
                <circle cx="16" cy="21" r="1.8" fill="#D97706" />
            </svg>
            <span class="text-lg font-bold tracking-tight">Bengkel <span class="text-[#D97706]">OG</span></span>
        </a>

        <h1 class="mt-5 text-2xl font-bold tracking-tight">Masuk ke Garasi Anda</h1>
        <p class="mt-1 text-sm text-[#71717A]">Pantau jadwal servis motor & mobil secara berkala.</p>

        <!-- Tab Switcher Masuk | Daftar -->
        <div class="mt-5 grid grid-cols-2 rounded-xl bg-[#F5F5F4] p-1 text-sm font-medium">
            <span class="rounded-lg bg-white py-2 text-center font-semibold text-[#18181B] shadow-sm">Masuk</span>
            <a href="{{ route('register') }}" class="rounded-lg py-2 text-center text-[#71717A] hover:text-[#18181B]">Daftar</a>
        </div>

        @if(session('success'))
            <div class="mt-4 rounded-lg border border-green-200 bg-green-50 p-3 text-xs font-medium text-green-700">{{ session('success') }}</div>
        @endif
        @if($errors->any())
            <div class="mt-4 rounded-lg border border-red-200 bg-red-50 p-3 text-xs font-medium text-red-600">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('login') }}" class="mt-5 space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-semibold text-[#18181B]">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" required
                    placeholder="nama@gmail.com"
                    class="mt-1.5 w-full rounded-xl border border-[#D4D4D8] px-3.5 py-2.5 text-sm placeholder-[#A1A1AA] outline-none focus:border-[#D97706]">
            </div>
            <div>
                <label class="block text-xs font-semibold text-[#18181B]">Kata sandi</label>
                <input type="password" name="password" required
                    placeholder="Masukkan kata sandi"
                    class="mt-1.5 w-full rounded-xl border border-[#D4D4D8] px-3.5 py-2.5 text-sm placeholder-[#A1A1AA] outline-none focus:border-[#D97706]">
                <div class="mt-1.5 text-right">
                    <a href="{{ route('password.request') }}" class="text-xs font-medium text-[#D97706] hover:underline">Lupa kata sandi?</a>
                </div>
            </div>
            <button type="submit" class="w-full rounded-xl bg-[#D97706] py-3 text-sm font-semibold text-white transition-colors hover:bg-[#B45309]">
                Masuk
            </button>
        </form>

        <p class="mt-5 text-center text-xs text-[#71717A]">
            Belum punya akun? <a href="{{ route('register') }}" class="font-semibold text-[#D97706] hover:underline">Daftar di sini</a>
        </p>
    </div>
</body>
</html>