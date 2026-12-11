@php $lang = session('locale', 'id'); @endphp

<header class="sticky top-0 z-30 border-b border-[#E5E7EB] bg-white">
    <div class="mx-auto flex h-16 max-w-6xl items-center justify-between px-4 md:px-6">
        <!-- Logo -->
        <a href="{{ route('home') }}" class="flex items-center gap-2.5">
            <svg width="30" height="30" viewBox="0 0 32 32" fill="none">
                <rect width="32" height="32" rx="7" fill="#18181B" />
                <path d="M7.5 21a8.5 8.5 0 1 1 17 0" stroke="#FFFFFF" stroke-width="2" stroke-linecap="round" />
                <path d="M16 21l5-6.2" stroke="#D97706" stroke-width="2.4" stroke-linecap="round" />
                <circle cx="16" cy="21" r="1.8" fill="#D97706" />
            </svg>
            <span class="text-base font-bold tracking-tight text-[#18181B]">Bengkel <span class="text-[#D97706]">OG</span></span>
        </a>

        <!-- Kanan: Bahasa + Menu Akun / Login -->
        <div class="flex items-center gap-3">
            <!-- Saklar Bahasa ID / EN -->
            <div class="flex items-center rounded-full border border-[#E5E7EB] bg-[#F5F5F4] p-0.5 text-xs font-semibold">
                <a href="{{ route('lang.switch', 'id') }}"
                   class="rounded-full px-2.5 py-1 transition-colors {{ $lang === 'id' ? 'bg-white text-[#18181B] shadow-sm' : 'text-[#71717A] hover:text-[#18181B]' }}">ID</a>
                <a href="{{ route('lang.switch', 'en') }}"
                   class="rounded-full px-2.5 py-1 transition-colors {{ $lang === 'en' ? 'bg-white text-[#18181B] shadow-sm' : 'text-[#71717A] hover:text-[#18181B]' }}">EN</a>
            </div>

            @auth
                <div class="relative" id="globalAccountMenu">
                    <!-- Tombol Profil (Selaras rounded-xl & font-medium) -->
                    <button type="button" onclick="document.getElementById('globalDropdown').classList.toggle('hidden')"
                        class="flex items-center gap-2.5 rounded-xl border border-[#E5E7EB] bg-white py-1.5 pl-2 pr-3 text-sm font-medium text-[#18181B] transition-colors hover:bg-[#FAFAF9]">
                        <span class="flex size-7 items-center justify-center rounded-full bg-[#18181B] text-xs font-bold uppercase text-white">
                            {{ substr(Auth::user()->name, 0, 1) }}
                        </span>
                        <span class="max-w-[110px] truncate">{{ Auth::user()->name }}</span>
                        @if(Auth::user()->role !== 'user')
                            <span class="rounded bg-[#FEF3C7] px-1.5 py-0.5 font-['JetBrains_Mono'] text-[10px] font-bold uppercase text-[#B45309]">
                                {{ Auth::user()->role }}
                            </span>
                        @endif
                        <svg class="size-4 text-[#71717A]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </button>

                    <!-- Kotak Dropdown (Selaras rounded-xl & p-1.5) -->
                    <div id="globalDropdown" class="absolute right-0 z-50 mt-2 hidden w-64 rounded-xl border border-[#E5E7EB] bg-white p-1.5 shadow-lg">
                        <!-- Header Profil -->
                        <div class="flex items-center gap-3 border-b border-[#F4F4F5] px-3 py-2.5">
                            <span class="flex size-9 shrink-0 items-center justify-center rounded-full bg-[#18181B] text-xs font-bold uppercase text-white">
                                {{ substr(Auth::user()->name, 0, 1) }}
                            </span>
                            <div class="min-w-0">
                                <div class="flex items-center gap-1.5">
                                    <p class="truncate text-sm font-semibold text-[#18181B]">{{ Auth::user()->name }}</p>
                                    @if(Auth::user()->role !== 'user')
                                        <span class="rounded bg-[#FEF3C7] px-1.5 py-0.5 font-['JetBrains_Mono'] text-[10px] font-bold uppercase text-[#B45309]">
                                            {{ Auth::user()->role }}
                                        </span>
                                    @endif
                                </div>
                                <p class="truncate text-xs text-[#71717A]">{{ Auth::user()->email }}</p>
                            </div>
                        </div>

                        <!-- Daftar Menu -->
                        <div class="space-y-0.5 py-1.5 text-sm">
                            <a href="{{ route('dashboard') }}"
                               class="block rounded-lg px-3 py-2 transition-colors {{ request()->routeIs('dashboard') ? 'bg-[#F5F5F4] font-semibold text-[#18181B]' : 'font-normal text-[#3F3F46] hover:bg-[#F5F5F4] hover:text-[#18181B]' }}">
                                {{ $lang === 'id' ? 'Garasi & Jadwal Servis' : 'Garage & Service Schedule' }}
                            </a>
                            <a href="{{ route('logbook.print') }}"
                               class="block rounded-lg px-3 py-2 transition-colors {{ request()->routeIs('logbook.print') ? 'bg-[#F5F5F4] font-semibold text-[#18181B]' : 'font-normal text-[#3F3F46] hover:bg-[#F5F5F4] hover:text-[#18181B]' }}">
                                {{ $lang === 'id' ? 'Cetak Buku Servis' : 'Print Service Logbook' }}
                            </a>
                            <a href="{{ route('profile') }}"
                               class="block rounded-lg px-3 py-2 transition-colors {{ request()->routeIs('profile') ? 'bg-[#F5F5F4] font-semibold text-[#18181B]' : 'font-normal text-[#3F3F46] hover:bg-[#F5F5F4] hover:text-[#18181B]' }}">
                                {{ $lang === 'id' ? 'Profil & Pengaturan' : 'Profile & Settings' }}
                            </a>

                            @if(Auth::user()->role === 'owner')
                                <a href="{{ route('owner.index') }}"
                                   class="block rounded-lg px-3 py-2 transition-colors {{ request()->routeIs('owner.*') ? 'bg-[#FFFBEB] font-semibold text-[#B45309]' : 'font-normal text-[#B45309] hover:bg-[#FFFBEB]' }}">
                                    {{ $lang === 'id' ? 'Ruang Owner / CEO' : 'Owner / CEO Room' }}
                                </a>
                            @endif

                            @if(in_array(Auth::user()->role, ['admin', 'owner']))
                                <a href="{{ route('admin.index') }}"
                                   class="block rounded-lg px-3 py-2 transition-colors {{ request()->routeIs('admin.*') ? 'bg-[#F5F5F4] font-semibold text-[#18181B]' : 'font-normal text-[#3F3F46] hover:bg-[#F5F5F4] hover:text-[#18181B]' }}">
                                    {{ $lang === 'id' ? 'Panel Admin Bengkel' : 'Workshop Admin Panel' }}
                                </a>
                            @endif
                        </div>

                        <!-- Keluar -->
                        <form method="POST" action="{{ route('logout') }}" class="border-t border-[#F4F4F5] pt-1.5">
                            @csrf
                            <button type="submit" class="block w-full rounded-lg px-3 py-2 text-left text-sm font-medium text-red-600 transition-colors hover:bg-red-50">
                                {{ $lang === 'id' ? 'Keluar' : 'Logout' }}
                            </button>
                        </form>
                    </div>
                </div>
            @else
                <a href="{{ route('login') }}" class="px-3 py-2 text-sm font-medium text-[#18181B] hover:text-[#D97706]">
                    {{ $lang === 'id' ? 'Masuk' : 'Sign In' }}
                </a>
                <a href="{{ route('register') }}" class="rounded-xl bg-[#18181B] px-4 py-2 text-sm font-semibold text-white hover:bg-[#3F3F46]">
                    {{ $lang === 'id' ? 'Daftar' : 'Register' }}
                </a>
            @endauth
        </div>
    </div>
</header>

<script>
    document.addEventListener('click', function (e) {
        const menu = document.getElementById('globalAccountMenu');
        const drop = document.getElementById('globalDropdown');
        if (menu && drop && !menu.contains(e.target)) {
            drop.classList.add('hidden');
        }
    });
</script>