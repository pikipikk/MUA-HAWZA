{{-- Navbar publik — Bootstrap 5.3.3 (navbar + collapse). JS collapse dimuat dari layouts/app.blade.php. --}}
<style>
    /* Wadah konten selaras dengan lebar 1280px halaman publik lain */
    .site-container { width: 100%; max-width: 1280px; margin-inline: auto; padding-inline: 1rem; }
    @media (min-width: 576px) { .site-container { padding-inline: 1.5rem; } }
    @media (min-width: 992px) { .site-container { padding-inline: 2rem; } }

    /* Varian tombol bertema MUA HAWZA (dipakai juga di halaman auth & footer) */
    .btn-mua, .btn-mua-dark, .btn-mua-light, .btn-mua-ghost {
        --bs-btn-font-weight: 600;
        --bs-btn-border-radius: 50rem;
        --bs-btn-focus-shadow-rgb: 184, 147, 90;
    }
    .btn-mua {
        --bs-btn-color: #fff; --bs-btn-bg: #C9807C; --bs-btn-border-color: #C9807C;
        --bs-btn-hover-color: #fff; --bs-btn-hover-bg: #b56d69; --bs-btn-hover-border-color: #b56d69;
        --bs-btn-active-color: #fff; --bs-btn-active-bg: #a85f5b; --bs-btn-active-border-color: #a85f5b;
    }
    .btn-mua-dark {
        --bs-btn-color: #FDF4F2; --bs-btn-bg: #3B2A2A; --bs-btn-border-color: #B8935A;
        --bs-btn-hover-color: #fff; --bs-btn-hover-bg: #B8935A; --bs-btn-hover-border-color: #B8935A;
        --bs-btn-active-color: #fff; --bs-btn-active-bg: #a07f4c; --bs-btn-active-border-color: #a07f4c;
    }
    .btn-mua-light {
        --bs-btn-color: #3B2A2A; --bs-btn-bg: #fff; --bs-btn-border-color: #F2C9C4;
        --bs-btn-hover-color: #C9807C; --bs-btn-hover-bg: #fff; --bs-btn-hover-border-color: #C9807C;
        --bs-btn-active-color: #C9807C; --bs-btn-active-bg: #FDF4F2; --bs-btn-active-border-color: #C9807C;
    }
    .btn-mua-ghost {
        --bs-btn-color: #3B2A2A; --bs-btn-bg: transparent; --bs-btn-border-color: transparent;
        --bs-btn-hover-color: #3B2A2A; --bs-btn-hover-bg: rgba(242, 201, 196, .4); --bs-btn-hover-border-color: transparent;
        --bs-btn-active-color: #3B2A2A; --bs-btn-active-bg: rgba(242, 201, 196, .6); --bs-btn-active-border-color: transparent;
    }

    /* Header */
    .site-header {
        border-bottom: 1px solid rgba(242, 201, 196, .7);
        background: rgba(253, 244, 242, .92);
        -webkit-backdrop-filter: blur(10px);
        backdrop-filter: blur(10px);
    }
    .site-header .navbar { --bs-navbar-padding-y: 0; padding-block: 0; }
    .site-bar { padding-block: .85rem; }

    .site-brand { display: flex; align-items: center; gap: .75rem; margin: 0; padding: 0; text-decoration: none; }
    .site-brand-mark {
        display: inline-flex; align-items: center; justify-content: center; flex-shrink: 0; overflow: hidden;
        width: 2.5rem; height: 2.5rem; border: 1px solid rgba(184, 147, 90, .6); border-radius: 50%;
        background: var(--mua-espresso); color: var(--mua-cream);
        font: 600 1.1rem 'Cormorant Garamond', Georgia, serif; letter-spacing: .05em; transition: .2s ease;
    }
    .site-brand-mark img {
        width: 100%; height: 100%; object-fit: cover; display: block;
    }
    .site-brand:hover .site-brand-mark { background: var(--mua-rose); border-color: var(--mua-rose); }
    .site-brand-text { line-height: 1.15; }
    .site-brand-title { display: block; color: var(--mua-espresso); font: 700 1.4rem 'Cormorant Garamond', Georgia, serif; letter-spacing: .04em; }
    .site-brand-sub { display: block; color: var(--mua-gold); font-size: 10px; font-weight: 600; letter-spacing: .22em; text-transform: uppercase; }

    /* Tombol hamburger */
    .site-toggler { padding: .55rem; border: 1px solid var(--mua-blush); border-radius: .75rem; background: #fff; color: var(--mua-espresso); line-height: 0; }
    .site-toggler:hover { background: rgba(242, 201, 196, .3); }
    .site-toggler:focus { box-shadow: 0 0 0 .2rem rgba(184, 147, 90, .35); }
    .site-toggler .icon-close { display: none; }
    .site-toggler[aria-expanded="true"] .icon-open { display: none; }
    .site-toggler[aria-expanded="true"] .icon-close { display: inline; }

    /* Tautan navigasi */
    .site-nav .nav-link {
        position: relative; padding: .6rem .85rem; border-radius: .75rem;
        color: rgba(59, 42, 42, .8); font-size: .875rem; font-weight: 500; transition: .15s ease;
    }
    .site-nav .nav-link:hover { color: var(--mua-rose); background: rgba(242, 201, 196, .35); }
    .site-nav .nav-link.active { color: var(--mua-rose); font-weight: 600; }

    .site-user { line-height: 1.25; }
    .site-user-name { margin: 0; color: var(--mua-espresso); font-size: .875rem; font-weight: 600; }
    .site-user-role { margin: 0; color: rgba(59, 42, 42, .6); font-size: 11px; letter-spacing: .08em; text-transform: uppercase; }
    .site-user-role.is-admin { color: var(--mua-gold); font-weight: 700; }

    /* Mobile / tablet: menu terbuka sebagai panel di bawah header */
    @media (max-width: 991.98px) {
        .site-header .navbar-collapse { max-height: calc(100vh - 72px); overflow-y: auto; padding-bottom: 1rem; }
        .site-nav { padding-top: .25rem; }
        .site-nav .nav-link { padding: .7rem .85rem; }
        .site-nav .nav-link.active { background: rgba(242, 201, 196, .4); }
        .site-actions { margin-top: .75rem; padding-top: 1rem; border-top: 1px solid rgba(242, 201, 196, .7); }
        .site-user { padding: 0 .25rem .25rem; }
        .site-actions .btn { padding-block: .6rem; }
    }
    @media (min-width: 992px) {
        .site-nav .nav-link.active::after {
            content: ""; position: absolute; left: .85rem; right: .85rem; bottom: .2rem; height: 2px;
            border-radius: 2px; background: var(--mua-gold);
        }
        .site-user { text-align: right; }
    }
    @media (max-width: 359.98px) { .site-brand-sub { display: none; } }
</style>

@php
    $navLogoUrl = '';
    foreach (['images/logo.jpg', 'images/logo.jpeg', 'images/logo.png', 'images/logo.webp'] as $logoCandidate) {
        if (file_exists(public_path($logoCandidate))) {
            $navLogoUrl = asset($logoCandidate);
            break;
        }
    }
@endphp

<header class="site-header sticky-top">
    <nav class="navbar navbar-expand-lg" aria-label="Navigasi utama">
        <div class="site-container">
            <div class="site-bar d-flex flex-wrap align-items-center justify-content-between w-100">
                {{-- Brand --}}
                <a href="{{ route('home') }}" class="site-brand navbar-brand">
                    <span class="site-brand-mark">
                        @if ($navLogoUrl !== '')
                            <img src="{{ $navLogoUrl }}" alt="Logo MUA HAWZA">
                        @else
                            MH
                        @endif
                    </span>
                    <span class="site-brand-text">
                        <span class="site-brand-title">MUA HAWZA</span>
                        <span class="site-brand-sub">Makeup Artist &amp; Home Service</span>
                    </span>
                </a>

                {{-- Tombol hamburger (mobile & tablet) --}}
                <button type="button"
                        class="navbar-toggler site-toggler d-lg-none"
                        data-bs-toggle="collapse"
                        data-bs-target="#site-navbar-menu"
                        aria-controls="site-navbar-menu"
                        aria-expanded="false"
                        aria-label="Buka menu navigasi">
                    <svg class="icon-open" width="22" height="22" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                    <svg class="icon-close" width="22" height="22" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 6l12 12M18 6L6 18" />
                    </svg>
                </button>

                {{-- Menu: tautan + aksi akun (satu markup untuk desktop & mobile) --}}
                <div class="collapse navbar-collapse" id="site-navbar-menu">
                    <ul class="navbar-nav site-nav mx-lg-auto gap-lg-1">
                        <li class="nav-item">
                            <a href="{{ route('home') }}"
                               class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}"
                               @if (request()->routeIs('home')) aria-current="page" @endif>Beranda</a>
                        </li>

                        @if (Route::has('services.index'))
                            <li class="nav-item">
                                <a href="{{ route('services.index') }}"
                                   class="nav-link {{ request()->routeIs('services.*') ? 'active' : '' }}"
                                   @if (request()->routeIs('services.*')) aria-current="page" @endif>Layanan &amp; Harga</a>
                            </li>
                        @endif

                        @if (Route::has('portfolios.index'))
                            <li class="nav-item">
                                <a href="{{ route('portfolios.index') }}"
                                   class="nav-link {{ request()->routeIs('portfolios.*') ? 'active' : '' }}"
                                   @if (request()->routeIs('portfolios.*')) aria-current="page" @endif>Portofolio</a>
                            </li>
                        @endif

                        @if (Route::has('reviews.index'))
                            <li class="nav-item">
                                <a href="{{ route('reviews.index') }}"
                                   class="nav-link {{ request()->routeIs('reviews.*') ? 'active' : '' }}"
                                   @if (request()->routeIs('reviews.*')) aria-current="page" @endif>Ulasan</a>
                            </li>
                        @endif

                        @if (Route::has('bookings.create'))
                            <li class="nav-item">
                                <a href="{{ route('bookings.create') }}"
                                   class="nav-link {{ request()->routeIs('bookings.*') ? 'active' : '' }}"
                                   @if (request()->routeIs('bookings.*')) aria-current="page" @endif>Booking</a>
                            </li>
                        @endif
                    </ul>

                    <div class="site-actions d-flex flex-column flex-lg-row align-items-stretch align-items-lg-center gap-2 gap-lg-3">
                        @auth
                            <div class="site-user">
                                <p class="site-user-name">{{ Auth::user()->name }}</p>
                                <p class="site-user-role {{ Auth::user()->isAdmin() ? 'is-admin' : '' }}">
                                    {{ Auth::user()->isAdmin() ? 'Administrator' : 'Pelanggan' }}
                                </p>
                            </div>

                            @if (Auth::user()->isAdmin())
                                <a href="{{ route('admin.dashboard') }}" class="btn btn-mua-dark btn-sm px-3">Dashboard Admin</a>
                            @elseif (Route::has('bookings.index'))
                                <a href="{{ route('bookings.index') }}" class="btn btn-mua-light btn-sm px-3">Booking Saya</a>
                            @endif

                            <form method="POST" action="{{ route('logout') }}" class="d-flex">
                                @csrf
                                <button type="submit" class="btn btn-mua-light btn-sm px-3 flex-fill">Keluar</button>
                            </form>
                        @else
                            <a href="{{ route('login') }}" class="btn btn-mua-ghost px-3">Masuk</a>
                            <a href="{{ route('register') }}" class="btn btn-mua px-4">Daftar</a>
                        @endauth
                    </div>
                </div>
            </div>
        </div>
    </nav>
</header>