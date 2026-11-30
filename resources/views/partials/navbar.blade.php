<header class="sticky top-0 z-40 border-b border-[#F2C9C4]/70 bg-[#FDF4F2]/90 backdrop-blur-md">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex h-20 items-center justify-between gap-4">
            {{-- Brand --}}
            <a href="{{ route('home') }}" class="flex items-center gap-3 group">
                <span class="flex h-10 w-10 items-center justify-center rounded-full border border-[#B8935A]/60 bg-[#3B2A2A] text-[#FDF4F2] font-display text-lg font-semibold tracking-wider transition group-hover:bg-[#C9807C] group-hover:border-[#C9807C]">
                    MH
                </span>
                <div class="leading-tight">
                    <span class="block font-display text-xl sm:text-2xl font-bold tracking-wide text-[#3B2A2A]">
                        MUA HAWZA
                    </span>
                    <span class="block text-[10px] uppercase tracking-[0.22em] text-[#B8935A] font-semibold">
                        Beauty &amp; Bridal Studio
                    </span>
                </div>
            </a>

            {{-- Desktop Navigation --}}
            <nav class="hidden md:flex items-center gap-7 text-sm font-medium">
                <a href="{{ route('home') }}"
                   class="transition {{ request()->routeIs('home') ? 'text-[#C9807C] font-semibold' : 'text-[#3B2A2A]/80 hover:text-[#C9807C]' }}">
                    Beranda
                </a>

                @if (Route::has('services.index'))
                    <a href="{{ route('services.index') }}"
                       class="transition {{ request()->routeIs('services.*') ? 'text-[#C9807C] font-semibold' : 'text-[#3B2A2A]/80 hover:text-[#C9807C]' }}">
                        Layanan &amp; Harga
                    </a>
                @endif

                @if (Route::has('portfolios.index'))
                    <a href="{{ route('portfolios.index') }}"
                       class="transition {{ request()->routeIs('portfolios.*') ? 'text-[#C9807C] font-semibold' : 'text-[#3B2A2A]/80 hover:text-[#C9807C]' }}">
                        Portofolio
                    </a>
                @endif

                @if (Route::has('reviews.index'))
                    <a href="{{ route('reviews.index') }}"
                       class="transition {{ request()->routeIs('reviews.*') ? 'text-[#C9807C] font-semibold' : 'text-[#3B2A2A]/80 hover:text-[#C9807C]' }}">
                        Ulasan
                    </a>
                @endif

                @if (Route::has('bookings.create'))
                    <a href="{{ route('bookings.create') }}"
                       class="transition {{ request()->routeIs('bookings.*') ? 'text-[#C9807C] font-semibold' : 'text-[#3B2A2A]/80 hover:text-[#C9807C]' }}">
                        Booking
                    </a>
                @endif
            </nav>

            {{-- Desktop Auth Actions --}}
            <div class="hidden md:flex items-center gap-3">
                @auth
                    <div class="flex items-center gap-3">
                        <div class="text-right leading-tight">
                            <p class="text-sm font-semibold text-[#3B2A2A]">{{ Auth::user()->name }}</p>
                            <p class="text-[11px] uppercase tracking-wider {{ Auth::user()->isAdmin() ? 'text-[#B8935A] font-bold' : 'text-[#3B2A2A]/60' }}">
                                {{ Auth::user()->isAdmin() ? 'Administrator' : 'Pelanggan' }}
                            </p>
                        </div>

                        @if (Auth::user()->isAdmin())
                            <a href="{{ route('admin.dashboard') }}"
                               class="inline-flex items-center gap-1.5 rounded-full border border-[#B8935A] bg-[#3B2A2A] px-4 py-2 text-xs font-semibold text-[#FDF4F2] transition hover:bg-[#B8935A] hover:text-white">
                                Dashboard Admin
                            </a>
                        @elseif (Route::has('bookings.index'))
                            <a href="{{ route('bookings.index') }}"
                               class="inline-flex items-center rounded-full border border-[#F2C9C4] bg-white px-4 py-2 text-xs font-semibold text-[#3B2A2A] transition hover:border-[#C9807C] hover:text-[#C9807C]">
                                Booking Saya
                            </a>
                        @endif

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit"
                                    class="inline-flex items-center rounded-full border border-[#F2C9C4] bg-white px-4 py-2 text-xs font-semibold text-[#3B2A2A]/80 transition hover:border-[#C9807C] hover:bg-[#F2C9C4]/40 hover:text-[#3B2A2A]">
                                Keluar
                            </button>
                        </form>
                    </div>
                @else
                    <a href="{{ route('login') }}"
                       class="rounded-full px-4 py-2 text-sm font-semibold text-[#3B2A2A] transition hover:bg-[#F2C9C4]/40">
                        Masuk
                    </a>
                    <a href="{{ route('register') }}"
                       class="rounded-full bg-[#C9807C] px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-[#b56d69]">
                        Daftar
                    </a>
                @endauth
            </div>

            {{-- Mobile Menu Toggle --}}
            <button type="button"
                    id="mobile-menu-btn"
                    onclick="document.getElementById('mobile-menu').classList.toggle('hidden')"
                    class="md:hidden inline-flex items-center justify-center rounded-xl border border-[#F2C9C4] bg-white p-2.5 text-[#3B2A2A] hover:bg-[#F2C9C4]/30"
                    aria-label="Buka menu navigasi">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                </svg>
            </button>
        </div>

        {{-- Mobile Navigation Drawer --}}
        <div id="mobile-menu" class="hidden md:hidden border-t border-[#F2C9C4]/70 py-4 space-y-2">
            <a href="{{ route('home') }}" class="block rounded-xl px-3 py-2 text-sm font-medium text-[#3B2A2A] hover:bg-[#F2C9C4]/40">Beranda</a>

            @if (Route::has('services.index'))
                <a href="{{ route('services.index') }}" class="block rounded-xl px-3 py-2 text-sm font-medium text-[#3B2A2A] hover:bg-[#F2C9C4]/40">Layanan &amp; Harga</a>
            @endif
            @if (Route::has('portfolios.index'))
                <a href="{{ route('portfolios.index') }}" class="block rounded-xl px-3 py-2 text-sm font-medium text-[#3B2A2A] hover:bg-[#F2C9C4]/40">Portofolio</a>
            @endif
            @if (Route::has('reviews.index'))
                <a href="{{ route('reviews.index') }}" class="block rounded-xl px-3 py-2 text-sm font-medium text-[#3B2A2A] hover:bg-[#F2C9C4]/40">Ulasan</a>
            @endif
            @if (Route::has('bookings.create'))
                <a href="{{ route('bookings.create') }}" class="block rounded-xl px-3 py-2 text-sm font-medium text-[#3B2A2A] hover:bg-[#F2C9C4]/40">Booking</a>
            @endif

            <div class="pt-3 border-t border-[#F2C9C4]/70 flex flex-col gap-2">
                @auth
                    <div class="px-3 py-1">
                        <p class="text-sm font-semibold text-[#3B2A2A]">{{ Auth::user()->name }}</p>
                        <p class="text-xs text-[#B8935A] font-medium">{{ Auth::user()->isAdmin() ? 'Administrator' : 'Pelanggan' }}</p>
                    </div>
                    @if (Auth::user()->isAdmin())
                        <a href="{{ route('admin.dashboard') }}" class="block rounded-xl bg-[#3B2A2A] px-4 py-2.5 text-center text-sm font-semibold text-[#FDF4F2]">
                            Dashboard Admin
                        </a>
                    @endif
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="w-full rounded-xl border border-[#C9807C] bg-white px-4 py-2.5 text-sm font-semibold text-[#C9807C]">
                            Keluar
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="block rounded-xl border border-[#F2C9C4] bg-white px-4 py-2.5 text-center text-sm font-semibold text-[#3B2A2A]">Masuk</a>
                    <a href="{{ route('register') }}" class="block rounded-xl bg-[#C9807C] px-4 py-2.5 text-center text-sm font-semibold text-white">Daftar</a>
                @endauth
            </div>
        </div>
    </div>
</header>
