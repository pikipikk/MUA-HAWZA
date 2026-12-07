{{-- Footer publik — Bootstrap 5.3.3 (grid row/col). Varian .btn-mua* didefinisikan di partials/navbar. --}}
<style>
    .site-footer {
        margin-top: 4rem;
        border-top: 1px solid rgba(184, 147, 90, .4);
        background: var(--mua-espresso);
        color: var(--mua-cream);
    }
    .site-footer .site-container { width: 100%; max-width: 1280px; margin-inline: auto; padding-inline: 1rem; }
    @media (min-width: 576px) { .site-footer .site-container { padding-inline: 1.5rem; } }
    @media (min-width: 992px) { .site-footer .site-container { padding-inline: 2rem; } }

    .footer-main { padding-block: 3rem; }
    .footer-brand { display: flex; align-items: center; gap: .75rem; margin-bottom: 1rem; }
    .footer-brand-mark {
        display: inline-flex; align-items: center; justify-content: center; flex-shrink: 0; overflow: hidden;
        width: 2.5rem; height: 2.5rem; border: 1px solid var(--mua-gold); border-radius: 50%;
        background: rgba(253, 244, 242, .1); color: var(--mua-blush);
        font: 700 1.1rem 'Cormorant Garamond', Georgia, serif;
    }
    .footer-brand-mark img {
        width: 100%; height: 100%; object-fit: cover; display: block;
    }
    .footer-brand-title { margin: 0; color: var(--mua-cream); font: 700 1.5rem/1.1 'Cormorant Garamond', Georgia, serif; letter-spacing: .04em; }
    .footer-brand-sub { margin: .15rem 0 0; color: var(--mua-gold); font-size: 10px; letter-spacing: .22em; text-transform: uppercase; }
    .footer-text { margin: 0; max-width: 26rem; color: rgba(253, 244, 242, .75); font-size: .875rem; line-height: 1.7; }

    .footer-heading { margin: 0 0 1rem; color: var(--mua-blush); font: 600 1.2rem 'Cormorant Garamond', Georgia, serif; }
    .footer-links { margin: 0; padding: 0; list-style: none; display: grid; gap: .6rem; font-size: .875rem; }
    .footer-links a { color: rgba(253, 244, 242, .8); text-decoration: none; transition: color .15s ease; }
    .footer-links a:hover, .footer-links a:focus-visible { color: var(--mua-blush); }

    .footer-wa {
        display: inline-flex; align-items: center; gap: .75rem; max-width: 100%;
        padding: .6rem 1.25rem; border: 1px solid var(--mua-gold); border-radius: 1rem;
        background: var(--mua-rose); color: #fff; text-align: left; text-decoration: none;
        transition: background-color .15s ease;
    }
    .footer-wa:hover, .footer-wa:focus-visible { background: var(--mua-gold); color: #fff; }
    .footer-wa svg { flex-shrink: 0; }
    .footer-wa-title { display: block; font-size: .875rem; font-weight: 600; line-height: 1.3; }
    .footer-wa-number { display: block; font-size: .75rem; opacity: .9; overflow-wrap: anywhere; }
    .footer-hours { margin: 1rem 0 0; color: rgba(253, 244, 242, .6); font-size: .75rem; line-height: 1.6; }

    .footer-bottom { padding-block: 1.25rem; border-top: 1px solid rgba(253, 244, 242, .15); color: rgba(253, 244, 242, .6); font-size: .75rem; }
    .footer-bottom p { margin: 0; }
    .footer-bottom .accent { color: var(--mua-gold); }
</style>

@php
    $footerLogoUrl = '';
    foreach (['images/logo.jpg', 'images/logo.jpeg', 'images/logo.png', 'images/logo.webp'] as $logoCandidate) {
        if (file_exists(public_path($logoCandidate))) {
            $footerLogoUrl = asset($logoCandidate);
            break;
        }
    }
@endphp

<footer class="site-footer">
    <div class="site-container">
        <div class="footer-main">
            <div class="row g-4 g-lg-5">
                {{-- Brand Info --}}
                <div class="col-12 col-lg-5">
                    <div class="footer-brand">
                        <span class="footer-brand-mark">
                            @if ($footerLogoUrl !== '')
                                <img src="{{ $footerLogoUrl }}" alt="Logo MUA HAWZA">
                            @else
                                MH
                            @endif
                        </span>
                        <div>
                            <p class="footer-brand-title">MUA HAWZA</p>
                            <p class="footer-brand-sub">Makeup Artist &amp; Home Service</p>
                        </div>
                    </div>
                    <p class="footer-text">
                        Layanan tata rias profesional untuk wisuda, lamaran, akad nikah, resepsi, dan sesi pemotretan dengan hasil halus, tahan lama, dan personal.
                    </p>
                </div>

                {{-- Quick Links --}}
                <div class="col-6 col-sm-5 col-lg-3">
                    <h3 class="footer-heading">Navigasi</h3>
                    <ul class="footer-links">
                        <li><a href="{{ route('home') }}">Beranda</a></li>
                        @if (Route::has('services.index'))
                            <li><a href="{{ route('services.index') }}">Layanan &amp; Harga</a></li>
                        @endif
                        @if (Route::has('portfolios.index'))
                            <li><a href="{{ route('portfolios.index') }}">Portofolio</a></li>
                        @endif
                        @if (Route::has('reviews.index'))
                            <li><a href="{{ route('reviews.index') }}">Ulasan Pelanggan</a></li>
                        @endif
                        @if (Route::has('bookings.create'))
                            <li><a href="{{ route('bookings.create') }}">Booking</a></li>
                        @endif
                        @guest
                            <li><a href="{{ route('login') }}">Masuk</a></li>
                            <li><a href="{{ route('register') }}">Daftar</a></li>
                        @endguest
                    </ul>
                </div>

                {{-- Contact & Booking --}}
                <div class="col-12 col-sm-7 col-lg-4">
                    <h3 class="footer-heading">Reservasi &amp; Konsultasi</h3>
                    <p class="footer-text mb-3">
                        Ingin menanyakan ketersediaan jadwal atau konsultasi look makeup? Hubungi admin kami langsung melalui WhatsApp.
                    </p>
                    <a href="https://wa.me/{{ config('booking.wa_number') }}"
                       target="_blank"
                       rel="noopener noreferrer"
                       class="footer-wa">
                        <svg width="22" height="22" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8.625 12a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0H8.25m4.125 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0H12m4.125 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0h-.375M21 12c0 4.556-4.03 8.25-9 8.25a9.764 9.764 0 01-2.555-.337A5.972 5.972 0 015.41 20.97a5.969 5.969 0 01-.474-.065 4.48 4.48 0 00.978-2.025c.09-.457-.133-.901-.467-1.226C3.93 16.178 3 14.189 3 12c0-4.556 4.03-8.25 9-8.25s9 3.694 9 8.25z" />
                        </svg>
                        <span>
                            <span class="footer-wa-title">Chat WhatsApp Admin</span>
                            <span class="footer-wa-number">+{{ config('booking.wa_number') }}</span>
                        </span>
                    </a>
                    <p class="footer-hours">Buka setiap hari &bull; 06.00 – 20.00 WIB (Home Service / Panggilan ke Lokasi)</p>
                </div>
            </div>
        </div>

        <div class="footer-bottom d-flex flex-column flex-sm-row align-items-center justify-content-between gap-2 text-center text-sm-start">
            <p>&copy; {{ date('Y') }} MUA HAWZA. Seluruh hak cipta dilindungi.</p>
            <p class="accent">Crafted with elegance</p>
        </div>
    </div>
</footer>