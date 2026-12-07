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
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        :root {
            --mua-cream: #FDF4F2;
            --mua-blush: #F2C9C4;
            --mua-rose: #C9807C;
            --mua-gold: #B8935A;
            --mua-espresso: #3B2A2A;
        }
        body {
            min-height: 100vh;
            background: var(--mua-cream);
            color: var(--mua-espresso);
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
        .font-display { font-family: 'Cormorant Garamond', Georgia, serif; }
        .admin-shell { min-height: 100vh; display: flex; }
        .admin-sidebar {
            width: 288px; min-width: 288px; background: var(--mua-espresso);
            color: var(--mua-cream); display: flex; flex-direction: column;
            justify-content: space-between; border-right: 1px solid rgba(184,147,90,.3);
            z-index: 1050; transition: transform .2s ease-in-out;
        }
        .admin-brand { min-height: 80px; border-bottom: 1px solid rgba(253,244,242,.1); }
        .brand-mark {
            width: 40px; height: 40px; display: inline-flex; align-items: center;
            justify-content: center; flex-shrink: 0; overflow: hidden; border-radius: 50%; border: 1px solid var(--mua-gold);
            background: rgba(201,128,124,.2); color: var(--mua-blush);
            font: 700 1.125rem 'Cormorant Garamond', Georgia, serif;
        }
        .brand-mark img {
            width: 100%; height: 100%; object-fit: cover; display: block;
        }
        .brand-title { color: var(--mua-cream); font: 700 1.25rem 'Cormorant Garamond', Georgia, serif; letter-spacing: .04em; }
        .brand-subtitle { color: var(--mua-gold); font-size: 10px; font-weight: 700; letter-spacing: .22em; text-transform: uppercase; }
        .sidebar-heading { color: var(--mua-gold); font-size: 11px; font-weight: 700; letter-spacing: .18em; text-transform: uppercase; }
        .sidebar-link {
            display: flex; align-items: center; gap: 12px; padding: 10px 14px;
            border-radius: 12px; color: rgba(253,244,242,.8); text-decoration: none;
            font-size: .875rem; font-weight: 600; transition: .15s ease;
        }
        .sidebar-link:hover { background: rgba(253,244,242,.1); color: #fff; }
        .sidebar-link.active { background: var(--mua-rose); color: #fff; box-shadow: 0 1px 3px rgba(0,0,0,.12); }
        .sidebar-disabled { display:flex; align-items:center; justify-content:space-between; padding:10px 14px; color:rgba(253,244,242,.45); font-size:.875rem; border-radius:12px; }
        .sidebar-tag { border:1px solid rgba(184,147,90,.4); border-radius:20px; padding:2px 8px; color:var(--mua-gold); font-size:10px; }
        .sidebar-footer { border-top: 1px solid rgba(253,244,242,.1); }
        .sidebar-public {
            display:block; text-align:center; border:1px solid rgba(242,201,196,.3);
            border-radius:12px; padding:9px 14px; color:var(--mua-blush);
            text-decoration:none; font-size:12px; font-weight:700;
        }
        .sidebar-public:hover { background:rgba(253,244,242,.1); color:#fff; }
        .sidebar-logout {
            width:100%; border:1px solid rgba(201,128,124,.4); border-radius:12px;
            background:rgba(201,128,124,.2); padding:9px 14px; color:var(--mua-cream);
            font-size:12px; font-weight:700;
        }
        .sidebar-logout:hover { background:var(--mua-rose); }
        .admin-main { min-width:0; flex:1; display:flex; flex-direction:column; }
        .admin-topbar {
            min-height:80px; background:rgba(255,255,255,.9); border-bottom:1px solid var(--mua-blush);
            padding:12px 32px; display:flex; align-items:center; justify-content:space-between;
            gap:16px; position:sticky; top:0; z-index:1030; backdrop-filter:blur(10px);
        }
        .page-heading { color:var(--mua-espresso); font-size:1.75rem; font-weight:700; }
        .page-subtitle { color:rgba(59,42,42,.6); font-size:12px; }
        .user-avatar {
            width:40px; height:40px; display:inline-flex; align-items:center; justify-content:center;
            overflow:hidden; flex-shrink:0; border-radius:50%; background:var(--mua-blush); color:var(--mua-espresso);
            border:1px solid rgba(184,147,90,.5); font-size:14px; font-weight:700;
        }
        .user-avatar img {
            width:100%; height:100%; object-fit:cover; object-position:50% 25%; display:block;
        }
        .admin-content { flex:1; padding:32px; }
        .flash-alert {
            display:flex; align-items:center; justify-content:space-between; gap:12px;
            border-radius:14px; background:#fff; padding:14px 20px; color:var(--mua-espresso);
            font-size:14px; box-shadow:0 1px 3px rgba(0,0,0,.08);
        }
        .flash-success { border:1px solid rgba(184,147,90,.5); }
        .flash-error { border:1px solid var(--mua-rose); background:rgba(242,201,196,.4); }
        .flash-close { border:0; background:transparent; color:rgba(59,42,42,.55); font-size:20px; line-height:1; }
        .sidebar-backdrop { display:none; }
        .sidebar-toggle { display:none; border:1px solid var(--mua-blush); border-radius:10px; background:var(--mua-cream); padding:7px 10px; color:var(--mua-espresso); }
        @media (max-width: 991.98px) {
            .admin-sidebar { position:fixed; inset:0 auto 0 0; transform:translateX(-100%); }
            .admin-sidebar.show { transform:translateX(0); }
            .sidebar-backdrop.show { display:block; position:fixed; inset:0; z-index:1040; background:rgba(59,42,42,.5); }
            .sidebar-toggle { display:inline-flex; align-items:center; justify-content:center; }
            .admin-topbar { padding:12px 20px; }
            .admin-content { padding:24px 20px; }
        }
        @media (max-width: 575.98px) {
            .admin-topbar { padding:12px 16px; }
            .admin-content { padding:20px 16px; }
            .page-heading { font-size:1.4rem; }
        }
    </style>
    @stack('styles')
</head>
<body>
    @php
        $resolveAdminAsset = function (array $baseNames): string {
            $extensions = ['', '.jpg', '.jpeg', '.png', '.webp'];
            foreach ($baseNames as $name) {
                if (!is_string($name) || trim($name) === '') {
                    continue;
                }
                $clean = ltrim(trim($name), '/');
                foreach ($extensions as $ext) {
                    $candidate = $clean . $ext;
                    if (file_exists(public_path($candidate))) {
                        return asset($candidate);
                    }
                }
            }
            return '';
        };

        $adminLogoUrl = $resolveAdminAsset(['images/logo']);
        $adminAvatarUrl = $resolveAdminAsset(['images/admin-pp', 'images/owner', 'images/logo']);
    @endphp

    <div class="admin-shell">
        {{-- Mobile Sidebar Overlay --}}
        <div id="admin-sidebar-backdrop" class="sidebar-backdrop" onclick="toggleAdminSidebar()"></div>

        {{-- Sidebar --}}
        <aside id="admin-sidebar" class="admin-sidebar">
            <div>
                {{-- Brand --}}
                <div class="admin-brand d-flex align-items-center justify-content-between px-4">
                    <a href="{{ route('admin.dashboard') }}" class="d-flex align-items-center gap-3 text-decoration-none">
                        <span class="brand-mark">
                            @if ($adminLogoUrl !== '')
                                <img src="{{ $adminLogoUrl }}" alt="Logo MUA HAWZA">
                            @else
                                MH
                            @endif
                        </span>
                        <span>
                            <span class="brand-title d-block">MUA HAWZA</span>
                            <span class="brand-subtitle d-block">Admin Panel</span>
                        </span>
                    </a>
                    <button type="button" onclick="toggleAdminSidebar()" class="btn btn-link d-lg-none text-decoration-none text-light fs-3 p-0" aria-label="Tutup sidebar">&times;</button>
                </div>

                {{-- Navigation --}}
                <nav class="px-3 py-4">
                    <p class="sidebar-heading px-2 pb-2 mb-1">Menu Utama</p>

                    <a href="{{ route('admin.dashboard') }}"
                       class="sidebar-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                        <svg width="20" height="20" class="flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                        </svg>
                        <span>Dashboard</span>
                    </a>

                    @if (Route::has('admin.services.index'))
                        <a href="{{ route('admin.services.index') }}" class="sidebar-link {{ request()->routeIs('admin.services.*') ? 'active' : '' }}">
                            <span>Layanan Makeup</span>
                        </a>
                    @else
                        <div class="sidebar-disabled"><span>Layanan Makeup</span><span class="sidebar-tag">P2</span></div>
                    @endif

                    @if (Route::has('admin.transport-fees.index'))
                        <a href="{{ route('admin.transport-fees.index') }}" class="sidebar-link {{ request()->routeIs('admin.transport-fees.*') ? 'active' : '' }}">
                            <span>Ongkos Transport</span>
                        </a>
                    @else
                        <div class="sidebar-disabled"><span>Ongkos Transport</span><span class="sidebar-tag">P2</span></div>
                    @endif

                    @if (Route::has('admin.portfolios.index'))
                        <a href="{{ route('admin.portfolios.index') }}" class="sidebar-link {{ request()->routeIs('admin.portfolios.*') ? 'active' : '' }}">
                            <span>Portofolio</span>
                        </a>
                    @else
                        <div class="sidebar-disabled"><span>Portofolio</span><span class="sidebar-tag">P3</span></div>
                    @endif

                    @if (Route::has('admin.brands.index'))
                        <a href="{{ route('admin.brands.index') }}" class="sidebar-link {{ request()->routeIs('admin.brands.*') ? 'active' : '' }}">
                            <span>Brand Kosmetik</span>
                        </a>
                    @else
                        <div class="sidebar-disabled"><span>Brand Kosmetik</span><span class="sidebar-tag">P3</span></div>
                    @endif

                    @if (Route::has('admin.bookings.index'))
                        <a href="{{ route('admin.bookings.index') }}" class="sidebar-link {{ request()->routeIs('admin.bookings.*') ? 'active' : '' }}">
                            <span>Kelola Booking &amp; Jadwal</span>
                        </a>
                    @else
                        <div class="sidebar-disabled"><span>Booking &amp; Kalender</span><span class="sidebar-tag">P6</span></div>
                    @endif

                    @if (Route::has('admin.reviews.index'))
                        <a href="{{ route('admin.reviews.index') }}" class="sidebar-link {{ request()->routeIs('admin.reviews.*') ? 'active' : '' }}">
                            <span>Ulasan Pelanggan</span>
                        </a>
                    @else
                        <div class="sidebar-disabled"><span>Ulasan Pelanggan</span><span class="sidebar-tag">P4</span></div>
                    @endif
                </nav>
            </div>

            {{-- Sidebar Footer --}}
            <div class="sidebar-footer p-3">
                <a href="{{ route('home') }}" class="sidebar-public mb-3">Lihat Halaman Publik</a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="sidebar-logout">Keluar dari Admin</button>
                </form>
            </div>
        </aside>

        {{-- Main Area --}}
        <div class="admin-main">
            {{-- Topbar --}}
            <header class="admin-topbar">
                <div class="d-flex align-items-center gap-3">
                    <button type="button" onclick="toggleAdminSidebar()" class="sidebar-toggle" aria-label="Buka sidebar">
                        <svg width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </button>
                    <div>
                        <h1 class="font-display page-heading mb-0">@yield('page-title', 'Dashboard')</h1>
                        <p class="page-subtitle mb-0">@yield('page-subtitle', 'Panel kontrol MUA HAWZA')</p>
                    </div>
                </div>

                <div class="d-flex align-items-center gap-3">
                    <div class="d-none d-sm-block text-end">
                        <p class="mb-0 fw-semibold small">{{ Auth::user()->name }}</p>
                        <p class="mb-0 small fw-bold text-uppercase" style="color:var(--mua-gold);font-size:11px;letter-spacing:.08em;">Admin MUA</p>
                    </div>
                    <span class="user-avatar">
                        @if ($adminAvatarUrl !== '')
                            <img src="{{ $adminAvatarUrl }}" alt="Foto Profil {{ Auth::user()->name }}">
                        @else
                            {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                        @endif
                    </span>
                </div>
            </header>

            {{-- Flash Messages --}}
            @if (session('success') || session('error'))
                <div class="px-3 px-sm-4 px-lg-5 pt-4">
                    @if (session('success'))
                        <div role="alert" class="flash-alert flash-success">
                            <span class="fw-semibold">{{ session('success') }}</span>
                            <button type="button" onclick="this.parentElement.remove()" class="flash-close" aria-label="Tutup">&times;</button>
                        </div>
                    @endif
                    @if (session('error'))
                        <div role="alert" class="flash-alert flash-error mt-2">
                            <span class="fw-semibold">{{ session('error') }}</span>
                            <button type="button" onclick="this.parentElement.remove()" class="flash-close" aria-label="Tutup">&times;</button>
                        </div>
                    @endif
                </div>
            @endif

            {{-- Content --}}
            <main class="admin-content">
                @yield('content')
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function toggleAdminSidebar() {
            const sidebar = document.getElementById('admin-sidebar');
            const backdrop = document.getElementById('admin-sidebar-backdrop');
            sidebar.classList.toggle('show');
            backdrop.classList.toggle('show');
        }
    </script>
    @stack('scripts')
</body>
</html>