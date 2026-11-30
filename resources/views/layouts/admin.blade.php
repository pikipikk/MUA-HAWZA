<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Dashboard Admin') — MUA HAWZA Admin</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <script src="https://cdn.tailwindcss.com"></script>
        <script>
            tailwind.config = {
                theme: {
                    extend: {
                        fontFamily: {
                            sans: ['"Plus Jakarta Sans"', 'ui-sans-serif', 'system-ui', 'sans-serif'],
                            serif: ['"Cormorant Garamond"', 'Georgia', 'serif'],
                        },
                        colors: {
                            'mua-cream': '#FDF4F2',
                            'mua-blush': '#F2C9C4',
                            'mua-rose': '#C9807C',
                            'mua-gold': '#B8935A',
                            'mua-espresso': '#3B2A2A',
                        }
                    }
                }
            }
        </script>
    @endif

    <style>
        body {
            background-color: #FDF4F2;
            color: #3B2A2A;
            font-family: 'Plus Jakarta Sans', ui-sans-serif, system-ui, sans-serif;
        }
        .font-display {
            font-family: 'Cormorant Garamond', Georgia, serif;
        }
    </style>
    @stack('styles')
</head>
<body class="min-h-screen bg-[#FDF4F2] text-[#3B2A2A] antialiased">
    <div class="min-h-screen flex">
        {{-- Mobile Sidebar Overlay --}}
        <div id="admin-sidebar-backdrop"
             onclick="toggleAdminSidebar()"
             class="fixed inset-0 z-40 hidden bg-[#3B2A2A]/50 lg:hidden"></div>

        {{-- Sidebar --}}
        <aside id="admin-sidebar"
               class="fixed inset-y-0 left-0 z-50 w-72 -translate-x-full transform bg-[#3B2A2A] text-[#FDF4F2] transition-transform duration-200 ease-in-out lg:static lg:translate-x-0 flex flex-col justify-between border-r border-[#B8935A]/30">
            <div>
                {{-- Brand --}}
                <div class="flex items-center justify-between px-6 h-20 border-b border-[#FDF4F2]/10">
                    <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3">
                        <span class="flex h-10 w-10 items-center justify-center rounded-full border border-[#B8935A] bg-[#C9807C]/20 font-display text-lg font-bold text-[#F2C9C4]">
                            MH
                        </span>
                        <div>
                            <span class="block font-display text-xl font-bold tracking-wide text-[#FDF4F2]">MUA HAWZA</span>
                            <span class="block text-[10px] uppercase tracking-[0.22em] text-[#B8935A] font-semibold">Admin Studio</span>
                        </div>
                    </a>
                    <button type="button" onclick="toggleAdminSidebar()" class="lg:hidden text-[#F2C9C4] hover:text-white text-2xl leading-none" aria-label="Tutup sidebar">&times;</button>
                </div>

                {{-- Navigation --}}
                <nav class="px-4 py-6 space-y-1.5 text-sm">
                    <p class="px-3 pb-2 text-[11px] font-semibold uppercase tracking-[0.18em] text-[#B8935A]">
                        Menu Utama
                    </p>

                    <a href="{{ route('admin.dashboard') }}"
                       class="flex items-center gap-3 rounded-xl px-3.5 py-2.5 font-medium transition {{ request()->routeIs('admin.dashboard') ? 'bg-[#C9807C] text-white shadow-sm' : 'text-[#FDF4F2]/80 hover:bg-[#FDF4F2]/10 hover:text-white' }}">
                        <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                        </svg>
                        <span>Dashboard</span>
                    </a>

                    @if (Route::has('admin.services.index'))
                        <a href="{{ route('admin.services.index') }}"
                           class="flex items-center gap-3 rounded-xl px-3.5 py-2.5 font-medium transition {{ request()->routeIs('admin.services.*') ? 'bg-[#C9807C] text-white shadow-sm' : 'text-[#FDF4F2]/80 hover:bg-[#FDF4F2]/10 hover:text-white' }}">
                            <span>Layanan Makeup</span>
                        </a>
                    @else
                        <div class="flex items-center justify-between rounded-xl px-3.5 py-2.5 text-[#FDF4F2]/45 cursor-not-allowed">
                            <span>Layanan Makeup</span>
                            <span class="rounded-full border border-[#B8935A]/40 px-2 py-0.5 text-[10px] text-[#B8935A]">P2</span>
                        </div>
                    @endif

                    @if (Route::has('admin.transport-fees.index'))
                        <a href="{{ route('admin.transport-fees.index') }}"
                           class="flex items-center gap-3 rounded-xl px-3.5 py-2.5 font-medium transition {{ request()->routeIs('admin.transport-fees.*') ? 'bg-[#C9807C] text-white shadow-sm' : 'text-[#FDF4F2]/80 hover:bg-[#FDF4F2]/10 hover:text-white' }}">
                            <span>Ongkos Transport</span>
                        </a>
                    @else
                        <div class="flex items-center justify-between rounded-xl px-3.5 py-2.5 text-[#FDF4F2]/45 cursor-not-allowed">
                            <span>Ongkos Transport</span>
                            <span class="rounded-full border border-[#B8935A]/40 px-2 py-0.5 text-[10px] text-[#B8935A]">P2</span>
                        </div>
                    @endif

                    @if (Route::has('admin.portfolios.index'))
                        <a href="{{ route('admin.portfolios.index') }}"
                           class="flex items-center gap-3 rounded-xl px-3.5 py-2.5 font-medium transition {{ request()->routeIs('admin.portfolios.*') ? 'bg-[#C9807C] text-white shadow-sm' : 'text-[#FDF4F2]/80 hover:bg-[#FDF4F2]/10 hover:text-white' }}">
                            <span>Portofolio</span>
                        </a>
                    @else
                        <div class="flex items-center justify-between rounded-xl px-3.5 py-2.5 text-[#FDF4F2]/45 cursor-not-allowed">
                            <span>Portofolio</span>
                            <span class="rounded-full border border-[#B8935A]/40 px-2 py-0.5 text-[10px] text-[#B8935A]">P3</span>
                        </div>
                    @endif

                    @if (Route::has('admin.brands.index'))
                        <a href="{{ route('admin.brands.index') }}"
                           class="flex items-center gap-3 rounded-xl px-3.5 py-2.5 font-medium transition {{ request()->routeIs('admin.brands.*') ? 'bg-[#C9807C] text-white shadow-sm' : 'text-[#FDF4F2]/80 hover:bg-[#FDF4F2]/10 hover:text-white' }}">
                            <span>Brand Kosmetik</span>
                        </a>
                    @else
                        <div class="flex items-center justify-between rounded-xl px-3.5 py-2.5 text-[#FDF4F2]/45 cursor-not-allowed">
                            <span>Brand Kosmetik</span>
                            <span class="rounded-full border border-[#B8935A]/40 px-2 py-0.5 text-[10px] text-[#B8935A]">P3</span>
                        </div>
                    @endif

                    @if (Route::has('admin.bookings.index'))
                        <a href="{{ route('admin.bookings.index') }}"
                           class="flex items-center gap-3 rounded-xl px-3.5 py-2.5 font-medium transition {{ request()->routeIs('admin.bookings.*') ? 'bg-[#C9807C] text-white shadow-sm' : 'text-[#FDF4F2]/80 hover:bg-[#FDF4F2]/10 hover:text-white' }}">
                            <span>Kelola Booking &amp; Jadwal</span>
                        </a>
                    @else
                        <div class="flex items-center justify-between rounded-xl px-3.5 py-2.5 text-[#FDF4F2]/45 cursor-not-allowed">
                            <span>Booking &amp; Kalender</span>
                            <span class="rounded-full border border-[#B8935A]/40 px-2 py-0.5 text-[10px] text-[#B8935A]">P6</span>
                        </div>
                    @endif

                    @if (Route::has('admin.reviews.index'))
                        <a href="{{ route('admin.reviews.index') }}"
                           class="flex items-center gap-3 rounded-xl px-3.5 py-2.5 font-medium transition {{ request()->routeIs('admin.reviews.*') ? 'bg-[#C9807C] text-white shadow-sm' : 'text-[#FDF4F2]/80 hover:bg-[#FDF4F2]/10 hover:text-white' }}">
                            <span>Ulasan Pelanggan</span>
                        </a>
                    @else
                        <div class="flex items-center justify-between rounded-xl px-3.5 py-2.5 text-[#FDF4F2]/45 cursor-not-allowed">
                            <span>Ulasan Pelanggan</span>
                            <span class="rounded-full border border-[#B8935A]/40 px-2 py-0.5 text-[10px] text-[#B8935A]">P4</span>
                        </div>
                    @endif
                </nav>
            </div>

            {{-- Sidebar Footer --}}
            <div class="p-4 border-t border-[#FDF4F2]/10 space-y-3">
                <a href="{{ route('home') }}"
                   class="flex items-center justify-center gap-2 rounded-xl border border-[#F2C9C4]/30 px-4 py-2 text-xs font-semibold text-[#F2C9C4] transition hover:bg-[#FDF4F2]/10">
                    <span>Lihat Halaman Publik</span>
                </a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                            class="w-full rounded-xl bg-[#C9807C]/20 border border-[#C9807C]/40 px-4 py-2 text-xs font-semibold text-[#FDF4F2] transition hover:bg-[#C9807C]">
                        Keluar dari Admin
                    </button>
                </form>
            </div>
        </aside>

        {{-- Main Area --}}
        <div class="flex-1 flex flex-col min-w-0">
            {{-- Topbar --}}
            <header class="h-20 bg-white/80 backdrop-blur-md border-b border-[#F2C9C4] px-4 sm:px-8 flex items-center justify-between gap-4 sticky top-0 z-30">
                <div class="flex items-center gap-3">
                    <button type="button"
                            onclick="toggleAdminSidebar()"
                            class="lg:hidden rounded-xl border border-[#F2C9C4] bg-[#FDF4F2] p-2 text-[#3B2A2A]"
                            aria-label="Buka sidebar">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </button>
                    <div>
                        <h1 class="font-display text-2xl font-bold text-[#3B2A2A]">@yield('page-title', 'Dashboard')</h1>
                        <p class="text-xs text-[#3B2A2A]/60">@yield('page-subtitle', 'Panel kontrol studio MUA HAWZA')</p>
                    </div>
                </div>

                <div class="flex items-center gap-3">
                    <div class="hidden sm:block text-right">
                        <p class="text-sm font-semibold text-[#3B2A2A]">{{ Auth::user()->name }}</p>
                        <p class="text-[11px] font-semibold uppercase tracking-wider text-[#B8935A]">Admin MUA</p>
                    </div>
                    <span class="flex h-10 w-10 items-center justify-center rounded-full bg-[#F2C9C4] text-sm font-bold text-[#3B2A2A] border border-[#B8935A]/50">
                        {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                    </span>
                </div>
            </header>

            {{-- Flash Messages --}}
            @if (session('success') || session('error'))
                <div class="px-4 sm:px-8 pt-6">
                    @if (session('success'))
                        <div role="alert" class="flex items-center justify-between rounded-2xl border border-[#B8935A]/50 bg-white px-5 py-3.5 text-sm text-[#3B2A2A] shadow-sm">
                            <span class="font-medium">{{ session('success') }}</span>
                            <button type="button" onclick="this.parentElement.remove()" class="text-[#3B2A2A]/50 hover:text-[#3B2A2A] text-lg leading-none">&times;</button>
                        </div>
                    @endif
                    @if (session('error'))
                        <div role="alert" class="mt-2 flex items-center justify-between rounded-2xl border border-[#C9807C] bg-[#F2C9C4]/40 px-5 py-3.5 text-sm text-[#3B2A2A] shadow-sm">
                            <span class="font-medium">{{ session('error') }}</span>
                            <button type="button" onclick="this.parentElement.remove()" class="text-[#3B2A2A]/50 hover:text-[#3B2A2A] text-lg leading-none">&times;</button>
                        </div>
                    @endif
                </div>
            @endif

            {{-- Content --}}
            <main class="flex-1 p-4 sm:p-8">
                @yield('content')
            </main>
        </div>
    </div>

    <script>
        function toggleAdminSidebar() {
            const sidebar = document.getElementById('admin-sidebar');
            const backdrop = document.getElementById('admin-sidebar-backdrop');
            sidebar.classList.toggle('-translate-x-full');
            backdrop.classList.toggle('hidden');
        }
    </script>
    @stack('scripts')
</body>
</html>
