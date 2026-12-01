@extends('layouts.app')

@section('title', 'Beranda')

@push('styles')
<style>
    /* 1. HERO TOP SHOWCASE (DARK LUXURY + WARM ACCENTS) */
    .hawza-top-hero {
        position: relative;
        background-color: #161112;
        background-image:
            radial-gradient(circle at 82% 25%, rgba(201, 128, 124, 0.22) 0%, transparent 45%),
            linear-gradient(115deg, rgba(22, 17, 18, 0.94) 0%, rgba(22, 17, 18, 0.84) 55%, rgba(22, 17, 18, 0.72) 100%),
            url("{{ asset('images/bg-makeup-dark.jpg') }}");
        background-size: cover;
        background-position: center;
        color: var(--mua-cream);
        padding: 3.5rem 0 4rem;
        border-bottom: 1px solid rgba(184, 147, 90, 0.35);
        overflow: hidden;
    }

    .hero-kicker {
        color: var(--mua-blush);
        letter-spacing: 2.5px;
        font-size: 0.75rem;
    }

    .hero-headline {
        font-size: clamp(2.4rem, 4.8vw, 3.85rem);
        line-height: 1.04;
        color: var(--mua-cream);
    }

    .hero-subcopy {
        color: rgba(253, 244, 242, 0.82);
        font-size: 1rem;
        line-height: 1.72;
        max-width: 530px;
    }

    .hero-promo-pill {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.4rem 0.95rem;
        border-radius: 999px;
        background: rgba(242, 201, 196, 0.12);
        border: 1px solid rgba(184, 147, 90, 0.45);
        color: var(--mua-blush);
        font-size: 0.8rem;
        margin-bottom: 1.15rem;
    }

    .hero-cta-group {
        display: flex;
        flex-wrap: wrap;
        gap: 0.85rem 1rem;
        margin-bottom: 1.5rem;
    }

    .hero-cta-group .btn {
        white-space: nowrap;
    }

    .btn-hero-rose {
        background-color: var(--mua-rose);
        color: #fff;
        border: 1px solid var(--mua-rose);
        font-weight: 600;
        transition: all 0.2s ease;
    }
    .btn-hero-rose:hover {
        background-color: var(--mua-blush);
        border-color: var(--mua-blush);
        color: var(--mua-espresso);
    }

    .btn-hero-champagne {
        background-color: rgba(22, 17, 18, 0.55);
        color: var(--mua-cream);
        border: 1px solid rgba(253, 244, 242, 0.35);
        font-weight: 600;
        transition: all 0.2s ease;
    }
    .btn-hero-champagne:hover {
        border-color: var(--mua-gold);
        color: var(--mua-gold);
    }

    .btn-hero-gold {
        background-color: rgba(184, 147, 90, 0.18);
        color: var(--mua-blush);
        border: 1px solid rgba(184, 147, 90, 0.65);
        font-weight: 600;
        transition: all 0.2s ease;
    }
    .btn-hero-gold:hover {
        background-color: var(--mua-gold);
        border-color: var(--mua-gold);
        color: #161112;
    }

    .hero-metric-box {
        border-top: 1px solid rgba(184, 147, 90, 0.28);
        padding-top: 1.1rem;
    }

    .hero-showcase-main {
        border-radius: 8rem 1.5rem 1.5rem 1.5rem;
        overflow: hidden;
        aspect-ratio: 4 / 5;
        max-height: 465px;
        width: 100%;
        border: 1px solid rgba(184, 147, 90, 0.45);
        box-shadow: 0 24px 48px rgba(0, 0, 0, 0.5);
        background-color: #24191b;
    }

    .hero-showcase-floating {
        position: relative;
        margin-top: -4rem;
        margin-left: auto;
        width: 58%;
        max-width: 230px;
        background: #211719;
        padding: 0.45rem;
        border-radius: 1.5rem 0.6rem 1.5rem 0.6rem;
        border: 1px solid rgba(242, 201, 196, 0.4);
        box-shadow: 0 18px 34px rgba(0, 0, 0, 0.55);
    }

    .hero-showcase-floating img {
        width: 100%;
        aspect-ratio: 4 / 3;
        object-fit: cover;
        object-position: center 25%;
        border-radius: 1.15rem 0.4rem 1.15rem 0.4rem;
        display: block;
    }

    /* 2. AREA BAWAH (CREAM AMBIENT + ORGANIK) */
    .mua-ambient-bg {
        background-image:
            radial-gradient(circle at 8% 12%, rgba(242, 201, 196, 0.42) 0%, transparent 38%),
            radial-gradient(circle at 92% 18%, rgba(184, 147, 90, 0.12) 0%, transparent 36%),
            radial-gradient(circle at 75% 78%, rgba(201, 128, 124, 0.14) 0%, transparent 42%);
    }

    .personal-touch-band {
        background: linear-gradient(180deg, rgba(255, 255, 255, 0.48) 0%, rgba(242, 201, 196, 0.22) 100%);
        border-bottom: 1px solid rgba(184, 147, 90, 0.22);
    }

    .owner-frame {
        border-radius: 5rem 1.5rem 5rem 1.5rem;
        overflow: hidden;
        aspect-ratio: 4 / 5;
        max-height: 350px;
        border: 1px solid rgba(184, 147, 90, 0.35);
        box-shadow: 0 14px 28px rgba(59, 42, 42, 0.09);
    }

    .brand-editorial-band {
        background: linear-gradient(180deg, rgba(242, 201, 196, 0.26) 0%, rgba(242, 201, 196, 0.44) 100%);
        border-bottom: 1px solid rgba(184, 147, 90, 0.25);
    }

    .brand-luxury-card {
        background: rgba(255, 255, 255, 0.88);
        border: 1px solid rgba(184, 147, 90, 0.35);
        border-radius: 1.35rem 0.5rem 1.35rem 0.5rem;
        padding: 1.15rem 1rem;
        box-shadow: 0 8px 22px rgba(59, 42, 42, 0.05);
        transition: transform 0.22s ease, border-color 0.22s ease, box-shadow 0.22s ease;
    }
    .brand-luxury-card:hover {
        transform: translateY(-4px);
        border-color: var(--mua-gold);
        box-shadow: 0 14px 26px rgba(59, 42, 42, 0.1);
    }

    .brand-logo-box {
        width: 100%;
        height: 68px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #fffdfb;
        border-radius: 0.9rem 0.35rem 0.9rem 0.35rem;
        border: 1px solid rgba(184, 147, 90, 0.18);
        padding: 0.5rem;
        margin-bottom: 0.75rem;
        overflow: hidden;
    }

    .brand-logo-box img {
        max-height: 100%;
        max-width: 100%;
        object-fit: contain;
        display: block;
    }

    .studio-logo-badge {
        width: 54px;
        height: 54px;
        object-fit: cover;
        border-radius: 1rem 0.4rem 1rem 0.4rem;
        border: 1px solid rgba(184, 147, 90, 0.4);
    }

    /* 3. PORTOFOLIO STAGE GELAP */
    .portfolio-dark-stage {
        position: relative;
        background-color: #161112;
        background-image:
            linear-gradient(180deg, rgba(22, 17, 18, 0.88) 0%, rgba(22, 17, 18, 0.76) 50%, rgba(22, 17, 18, 0.92) 100%),
            url("{{ asset('images/bg-makeup-dark.jpg') }}");
        background-size: cover;
        background-position: center;
        background-attachment: fixed;
        color: var(--mua-cream);
        border-top: 1px solid rgba(184, 147, 90, 0.38);
        border-bottom: 1px solid rgba(184, 147, 90, 0.38);
    }

    .portfolio-dark-stage .stage-subtitle {
        color: rgba(253, 244, 242, 0.75);
    }

    .btn-dark-filter {
        background-color: rgba(255, 255, 255, 0.05);
        color: var(--mua-cream);
        border: 1px solid rgba(242, 201, 196, 0.35);
        transition: all 0.2s ease;
    }
    .btn-dark-filter:hover,
    .btn-dark-filter.active {
        background-color: var(--mua-gold) !important;
        border-color: var(--mua-gold) !important;
        color: #161112 !important;
        font-weight: 600;
    }

    .lookbook-entry {
        transition: transform 0.25s ease;
    }
    .lookbook-entry:hover {
        transform: translateY(-5px);
    }

    .lookbook-media-wrap {
        position: relative;
        overflow: hidden;
        background-color: #24191b;
        border: 1px solid rgba(184, 147, 90, 0.32);
        box-shadow: 0 18px 34px rgba(0, 0, 0, 0.45);
        transition: border-color 0.25s ease, box-shadow 0.25s ease;
    }
    .lookbook-entry:hover .lookbook-media-wrap {
        border-color: var(--mua-blush);
        box-shadow: 0 22px 42px rgba(0, 0, 0, 0.6), 0 0 20px rgba(242, 201, 196, 0.16);
    }

    .shape-arch {
        border-radius: 6.5rem 6.5rem 1.25rem 1.25rem;
    }
    .shape-asym-a {
        border-radius: 1.5rem 4.5rem 1.5rem 3rem;
    }
    .shape-asym-b {
        border-radius: 3.5rem 1.5rem 3rem 1.5rem;
    }

    .lookbook-img-tall {
        aspect-ratio: 3 / 4;
        object-fit: cover;
        object-position: 50% 15%;
        width: 100%;
        display: block;
    }
    .lookbook-img-std {
        aspect-ratio: 4 / 5;
        object-fit: cover;
        object-position: 50% 15%;
        width: 100%;
        display: block;
    }

    .btn-request-look {
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        margin-top: 0.75rem;
        padding: 0.42rem 0.95rem;
        border-radius: 999px;
        background-color: rgba(242, 201, 196, 0.1);
        color: var(--mua-blush);
        border: 1px solid rgba(184, 147, 90, 0.55);
        font-size: 0.78rem;
        font-weight: 600;
        text-decoration: none;
        transition: all 0.2s ease;
        width: fit-content;
        white-space: nowrap;
    }
    .btn-request-look:hover {
        background-color: var(--mua-gold);
        border-color: var(--mua-gold);
        color: #161112;
        transform: translateX(2px);
    }

    /* 5. ULASAN BERJALAN (INFINITE MARQUEE NON-BOX) */
    .ulasan-marquee-section {
        overflow: hidden;
        padding: 3.5rem 0 4rem;
    }

    .ulasan-marquee-viewport {
        position: relative;
        width: 100%;
        overflow: hidden;
        mask-image: linear-gradient(90deg, transparent 0%, #000 5%, #000 95%, transparent 100%);
        -webkit-mask-image: linear-gradient(90deg, transparent 0%, #000 5%, #000 95%, transparent 100%);
    }

    .ulasan-marquee-track {
        display: flex;
        align-items: flex-start;
        gap: 1.5rem;
        width: max-content;
        padding: 0.75rem 0 1.25rem;
        animation: hawzaMarqueeLeft 36s linear infinite;
    }

    .ulasan-marquee-track.reverse-track {
        animation: hawzaMarqueeRight 42s linear infinite;
    }

    .ulasan-marquee-viewport:hover .ulasan-marquee-track {
        animation-play-state: paused;
    }

    @keyframes hawzaMarqueeLeft {
        0% {
            transform: translateX(0);
        }
        100% {
            transform: translateX(-50%);
        }
    }

    @keyframes hawzaMarqueeRight {
        0% {
            transform: translateX(-50%);
        }
        100% {
            transform: translateX(0);
        }
    }

    .ulasan-flow-item {
        flex: 0 0 auto;
        width: 310px;
        transition: transform 0.25s ease;
    }
    .ulasan-flow-item:hover {
        transform: translateY(-4px);
    }

    .ulasan-flow-photo {
        width: 100%;
        aspect-ratio: 4 / 3;
        overflow: hidden;
        border-radius: 3.25rem 1rem 3.25rem 1rem;
        border: 1px solid rgba(184, 147, 90, 0.35);
        box-shadow: 0 14px 28px rgba(59, 42, 42, 0.08);
        background: #fffdfb;
    }

    .ulasan-flow-photo img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        object-position: center;
        display: block;
    }

    .ulasan-flow-quote {
        flex: 0 0 auto;
        width: 330px;
        padding: 0.35rem 1.15rem;
        border-left: 2px solid var(--mua-gold);
    }

    .ulasan-pill-tag {
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
        padding: 0.22rem 0.7rem;
        border-radius: 999px;
        background: rgba(242, 201, 196, 0.35);
        color: var(--mua-espresso);
        font-size: 0.68rem;
        font-weight: 700;
        letter-spacing: 0.8px;
        text-transform: uppercase;
    }

    .btn-mua-primary {
        background-color: var(--mua-rose);
        color: #fff;
        border: 1px solid var(--mua-rose);
    }
    .btn-mua-primary:hover {
        background-color: var(--mua-espresso);
        border-color: var(--mua-espresso);
        color: #fff;
    }

    @media (max-width: 991.98px) {
        .hawza-top-hero {
            padding: 2.5rem 0 3rem;
        }
        .portfolio-dark-stage {
            background-attachment: scroll;
        }
        .hero-showcase-main {
            border-radius: 4.5rem 1.25rem 1.25rem 1.25rem;
            max-height: 390px;
        }
        .hero-showcase-floating {
            margin-top: -2.75rem;
            width: 54%;
        }
        .ulasan-flow-item {
            width: 265px;
        }
        .ulasan-flow-quote {
            width: 285px;
        }
    }
</style>
@endpush

@section('content')
@php
    $findImageAsset = function (array $baseNames, string $fallback): string {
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
        return asset($fallback);
    };

    $heroMainUrl = $findImageAsset(
        ['images/lamaran', 'images/wisuda', $heroPortfolio->image ?? ''],
        'images/seed/portfolio-1.svg'
    );

    $heroClassUrl = $findImageAsset(
        ['images/kelas_makeup', 'images/prosesmakeup'],
        'images/seed/portfolio-2.svg'
    );

    $logoUrl = $findImageAsset(['images/logo'], '');
    $ownerUrl = $findImageAsset(['images/owner', 'images/kelas_makeup'], '');

    // Hanya 5 brand pilihan yang dipakai studio + logo masing-masing di folder public/images/
    $curatedBrands = [
        ['name' => 'Inez', 'bases' => ['images/inez']],
        ['name' => 'Wardah', 'bases' => ['images/wardah']],
        ['name' => 'Skintific', 'bases' => ['images/skintific']],
        ['name' => 'LT Pro', 'bases' => ['images/LTpro', 'images/ltpro']],
        ['name' => 'La Tulipe', 'bases' => ['images/latulipe']],
    ];

    $brandList = collect($curatedBrands)->map(function ($item) use ($findImageAsset) {
        return [
            'name' => $item['name'],
            'logo_url' => $findImageAsset($item['bases'], ''),
        ];
    });

    // Koleksi portofolio dengan penyesuaian posisi fokus foto (termasuk rias tari agar tidak turun)
    $curatedLocalLooks = [
        ['title' => 'Makeup Lamaran', 'category' => 'Lamaran', 'filter' => 'wisuda', 'bases' => ['images/lamaran'], 'pos' => '50% 15%'],
        ['title' => 'Wisuda Soft Glam', 'category' => 'Wisuda', 'filter' => 'wisuda', 'bases' => ['images/wisuda'], 'pos' => '50% 15%'],
        ['title' => 'Rias Adat Tradisional', 'category' => 'Adat / Akad', 'filter' => 'wedding', 'bases' => ['images/adat'], 'pos' => '50% 10%'],
        ['title' => 'Karnaval & Kreasi', 'category' => 'Karnaval', 'filter' => 'party', 'bases' => ['images/karnaval'], 'pos' => '50% 12%'],
        ['title' => 'Wisuda Anggun', 'category' => 'Wisuda', 'filter' => 'wisuda', 'bases' => ['images/wisuda2'], 'pos' => '50% 15%'],
        ['title' => 'Rias Tari Pertunjukan', 'category' => 'Tari / Stage', 'filter' => 'party', 'bases' => ['images/nari'], 'pos' => '50% 8%'],
        ['title' => 'Makeup Karakter & Event', 'category' => 'Event / Party', 'filter' => 'party', 'bases' => ['images/halloween1'], 'pos' => '50% 15%'],
        ['title' => 'Perpisahan & Acara', 'category' => 'Acara Spesial', 'filter' => 'wisuda', 'bases' => ['images/perpisahanSD'], 'pos' => '50% 15%'],
    ];

    $displayLooks = collect();

    foreach ($portfolios as $p) {
        $imgPath = ltrim((string) ($p->image ?? ''), '/');
        if ($imgPath !== '' && !str_contains($imgPath, 'seed/')) {
            $resolved = $findImageAsset([$imgPath], '');
            if ($resolved !== '') {
                $haystack = strtolower(($p->title ?? '') . ' ' . ($p->category ?? ''));
                $fCat = 'party';
                if (str_contains($haystack, 'wedding') || str_contains($haystack, 'akad') || str_contains($haystack, 'adat') || str_contains($haystack, 'bridal')) {
                    $fCat = 'wedding';
                } elseif (str_contains($haystack, 'wisuda') || str_contains($haystack, 'graduation') || str_contains($haystack, 'lamaran') || str_contains($haystack, 'perpisahan')) {
                    $fCat = 'wisuda';
                }
                $pos = (str_contains($haystack, 'tari') || str_contains($haystack, 'nari') || str_contains($haystack, 'adat'))
                    ? '50% 8%'
                    : '50% 15%';
                $displayLooks->push([
                    'title'    => $p->title,
                    'category' => $p->category ?: strtoupper($fCat),
                    'filter'   => $fCat,
                    'url'      => $resolved,
                    'pos'      => $pos,
                ]);
            }
        }
    }

    foreach ($curatedLocalLooks as $local) {
        $resolved = $findImageAsset($local['bases'], '');
        if ($resolved !== '' && !$displayLooks->contains('url', $resolved)) {
            $displayLooks->push([
                'title'    => $local['title'],
                'category' => $local['category'],
                'filter'   => $local['filter'],
                'url'      => $resolved,
                'pos'      => $local['pos'],
            ]);
        }
    }

    if ($displayLooks->isEmpty()) {
        foreach ($portfolios as $p) {
            $displayLooks->push([
                'title'    => $p->title,
                'category' => $p->category ?: 'Look',
                'filter'   => 'party',
                'url'      => $findImageAsset([$p->image ?? ''], 'images/seed/portfolio-1.svg'),
                'pos'      => '50% 15%',
            ]);
        }
    }

    $displayLooks = $displayLooks->take(8);

    // Koleksi ulasan asli dari folder public/images/ulasan1..ulasan5 untuk marquee berjalan
    $curatedUlasan = [
        [
            'tag'     => 'Klien Terverifikasi',
            'title'   => 'Hasil Riasan & Respons Ramah',
            'caption' => 'Klien merasa cocok dengan look riasan yang diminta serta pelayanan yang sigap.',
            'bases'   => ['images/ulasan1'],
        ],
        [
            'tag'     => 'Puas & Sesuai Request',
            'title'   => 'Detail Tampilan Pas di Wajah',
            'caption' => 'Mulai dari riasan hingga penyesuaian detail terasa pas dan bikin percaya diri.',
            'bases'   => ['images/ulasan2'],
        ],
        [
            'tag'     => 'Feedback Positif',
            'title'   => 'Nyaman & Direkomendasikan',
            'caption' => 'Apresiasi hangat dari klien yang merasa puas dengan hasil di hari spesialnya.',
            'bases'   => ['images/ulasan3'],
        ],
        [
            'tag'     => 'Look Tahan Lama',
            'title'   => 'Riasan Tetap On Sepanjang Acara',
            'caption' => 'Makeup tetap rapi dan terlihat menawan sepanjang rangkaian kegiatan.',
            'bases'   => ['images/ulasan4'],
        ],
        [
            'tag'     => 'Momen Spesial',
            'title'   => 'Tampil Serasi & Berkesan',
            'caption' => 'Hasil riasan menyatu manis dengan busana dan momen kebersamaan klien.',
            'bases'   => ['images/ulasan5'],
        ],
    ];

    $ulasanGallery = collect($curatedUlasan)
        ->map(function ($item) use ($findImageAsset) {
            return [
                'tag'     => $item['tag'],
                'title'   => $item['title'],
                'caption' => $item['caption'],
                'url'     => $findImageAsset($item['bases'], ''),
            ];
        })
        ->filter(function ($item) {
            return $item['url'] !== '';
        })
        ->values();
@endphp

{{-- 1. HERO UTAMA BERANDA --}}
<header class="hawza-top-hero">
    <div class="container">
        <div class="row align-items-center g-4 g-lg-5">
            <div class="col-lg-7">
                <div class="hero-promo-pill">
                    <span style="color: var(--mua-gold);">&#10022;</span>
                    <span>Slot Akad, Adat, Lamaran, Wisuda, Event &amp; Kelas Makeup Terbuka</span>
                </div>

                <div class="d-flex align-items-center gap-2 mb-2">
                    @if ($logoUrl !== '')
                        <img src="{{ $logoUrl }}" alt="Logo Hawa Zahra Makeup" class="studio-logo-badge">
                    @endif
                    <span class="text-uppercase fw-bold hero-kicker">
                        MUA HAWZA &bull; Hawa Zahra Makeup Studio
                    </span>
                </div>

                <h1 class="hero-headline font-display fw-bold mb-3">
                    Riasan Halus yang Bikin Kamu Percaya Diri Sepanjang Hari.
                </h1>

                <p class="hero-subcopy mb-4">
                    Mulai dari riasan lamaran, wisuda, busana adat, rias tari &amp; acara, hingga <strong>kelas makeup</strong>—diracik agar tetap nyaman, natural bercahaya, dan tahan lama di lokasi acaramu.
                </p>

                <div class="hero-cta-group">
                    @if (Route::has('bookings.create'))
                        <a href="{{ route('bookings.create') }}" class="btn btn-hero-rose rounded-pill px-4 py-2.5">
                            Amankan Jadwal Booking
                        </a>
                    @endif
                    @if (Route::has('schedule.index'))
                        <a href="{{ route('schedule.index') }}" class="btn btn-hero-gold rounded-pill px-4 py-2.5">
                            Cek Tanggal Kosong
                        </a>
                    @endif
                    <a href="#portofolio" class="btn btn-hero-champagne rounded-pill px-4 py-2.5">
                        Lihat Hasil Riasan
                    </a>
                </div>

                <div class="row g-3 hero-metric-box">
                    <div class="col-4">
                        <div class="font-display fs-3 fw-bold lh-1" style="color: var(--mua-blush);">Long-Wear</div>
                        <div class="small mt-1" style="color: rgba(253,244,242,0.72);">Awet dari Pagi hingga Malam</div>
                    </div>
                    <div class="col-4">
                        <div class="font-display fs-3 fw-bold lh-1" style="color: var(--mua-blush);">Kelas Makeup</div>
                        <div class="small mt-1" style="color: rgba(253,244,242,0.72);">Bimbingan &amp; Sesi Belajar</div>
                    </div>
                    <div class="col-4">
                        <div class="font-display fs-3 fw-bold lh-1" style="color: var(--mua-blush);">Home Service</div>
                        <div class="small mt-1" style="color: rgba(253,244,242,0.72);">Praktis Datang ke Lokasimu</div>
                    </div>
                </div>
            </div>

            <div class="col-lg-5">
                <div class="position-relative">
                    <div class="hero-showcase-main">
                        <img src="{{ $heroMainUrl }}"
                             alt="Hasil Makeup MUA HAWZA"
                             class="w-100 h-100 object-fit-cover"
                             style="object-position: 50% 15%;">
                    </div>

                    <div class="hero-showcase-floating">
                        <div class="overflow-hidden" style="border-radius: 1.15rem 0.4rem 1.15rem 0.4rem;">
                            <img src="{{ $heroClassUrl }}"
                                 alt="Kelas Makeup bersama Owner MUA HAWZA"
                                 loading="lazy">
                        </div>
                        <div class="pt-2 px-1 d-flex justify-content-between align-items-center small">
                            <span style="color: var(--mua-cream);">Kelas Makeup</span>
                            <span style="color: var(--mua-gold);">Open Class</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</header>

<div class="mua-ambient-bg">
    {{-- 2. SENTUHAN PERSONAL & KELAS MAKEUP (DITARUH DI ATAS BRAND) --}}
    @if ($ownerUrl !== '')
    <section class="personal-touch-band py-5">
        <div class="container">
            <div class="row align-items-center g-4">
                <div class="col-md-4 col-lg-3">
                    <div class="owner-frame mx-auto">
                        <img src="{{ $ownerUrl }}"
                             alt="Owner MUA HAWZA"
                             class="w-100 h-100 object-fit-cover"
                             style="object-position: 50% 15%;"
                             loading="lazy">
                    </div>
                </div>
                <div class="col-md-8 col-lg-9">
                    <span class="text-uppercase fw-bold" style="color: var(--mua-gold); letter-spacing: 2px; font-size: 0.78rem;">
                        Behind The Brush &amp; Beauty Class
                    </span>
                    <h2 class="font-display fw-bold mt-1 mb-2" style="color: var(--mua-espresso); font-size: 2.2rem;">
                        Dirias Langsung dengan Sentuhan Personal
                    </h2>
                    <p class="text-muted mb-3" style="line-height: 1.75; max-width: 690px;">
                        Kami mengutamakan kenyamanan klien selama proses merias, kebersihan alat, serta hasil riasan yang tetap menonjolkan ciri khas wajahmu tanpa terasa berat. Selain layanan <em>makeup</em> acara, <em>owner</em> juga membuka <strong>kelas makeup</strong> untuk belajar teknik dasar hingga riasan sehari-hari maupun acara spesial.
                    </p>
                    <div class="d-flex flex-wrap gap-3">
                        @if (Route::has('bookings.create'))
                            <a href="{{ route('bookings.create') }}" class="btn btn-mua-primary rounded-pill px-4 py-2 fw-semibold">
                                Konsultasi &amp; Booking
                            </a>
                        @endif
                        @if (Route::has('schedule.index'))
                            <a href="{{ route('schedule.index') }}" class="btn btn-outline-secondary rounded-pill px-4 py-2 fw-semibold" style="border-color: rgba(59,42,42,0.3); color: var(--mua-espresso);">
                                Cek Jadwal Kelas &amp; Tanggal
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </section>
    @endif

    {{-- 3. BAGIAN BRAND (INEZ, WARDAH, SKINTIFIC, LT PRO, LA TULIPE) --}}
    <section id="brand" class="brand-editorial-band py-5">
        <div class="container">
            <div class="row align-items-end g-4 mb-4">
                <div class="col-lg-5">
                    <span class="text-uppercase fw-bold" style="color: var(--mua-gold); letter-spacing: 2px; font-size: 0.78rem;">
                        Signature Makeup Kit
                    </span>
                    <h2 class="font-display fw-bold mt-1 mb-0" style="color: var(--mua-espresso); font-size: 2.15rem;">
                        Brand Terpercaya di Setiap Pulasan
                    </h2>
                </div>
                <div class="col-lg-7">
                    <p class="text-muted mb-0" style="line-height: 1.7;">
                        Dalam setiap sesi riasan maupun kelas <em>makeup</em>, kami mengandalkan <strong>Inez</strong>, <strong>Wardah</strong>, <strong>Skintific</strong>, <strong>LT Pro</strong>, dan <strong>La Tulipe</strong> agar hasil akhir terasa ringan, halus, dan tahan lama.
                    </p>
                </div>
            </div>

            <div class="row row-cols-2 row-cols-sm-3 row-cols-md-5 g-3 g-lg-4 justify-content-center">
                @foreach ($brandList as $brand)
                    <div class="col">
                        <div class="brand-luxury-card h-100 d-flex flex-column align-items-center justify-content-between text-center">
                            <div class="brand-logo-box">
                                @if ($brand['logo_url'] !== '')
                                    <img src="{{ $brand['logo_url'] }}"
                                         alt="Logo {{ $brand['name'] }}"
                                         loading="lazy">
                                @else
                                    <span class="font-display fs-4" style="color: var(--mua-gold);">&#10022;</span>
                                @endif
                            </div>
                            <span class="fw-semibold" style="color: var(--mua-espresso); font-size: 0.92rem; letter-spacing: 0.4px;">
                                {{ $brand['name'] }}
                            </span>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 4. BAGIAN PORTOFOLIO (DARK WALLPAPER STAGE AGAR FOTO MENYALA) --}}
    <section id="portofolio" class="portfolio-dark-stage py-5">
        <div class="container py-2">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-3 mb-4">
                <div>
                    <span class="text-uppercase fw-bold" style="color: var(--mua-gold); letter-spacing: 2.2px; font-size: 0.78rem;">
                        Selected Works
                    </span>
                    <h2 class="font-display fw-bold mt-1 mb-0" style="color: var(--mua-cream); font-size: 2.4rem;">
                        Portofolio Hasil Riasan
                    </h2>
                </div>

                <div class="d-flex flex-wrap gap-2" id="portfolioFilterGroup">
                    <button type="button" class="btn btn-sm rounded-pill px-3 filter-pill active btn-dark-filter" data-filter="all">
                        Semua Look
                    </button>
                    <button type="button" class="btn btn-sm rounded-pill px-3 filter-pill btn-dark-filter" data-filter="wedding">
                        Adat / Akad
                    </button>
                    <button type="button" class="btn btn-sm rounded-pill px-3 filter-pill btn-dark-filter" data-filter="wisuda">
                        Wisuda / Lamaran
                    </button>
                    <button type="button" class="btn btn-sm rounded-pill px-3 filter-pill btn-dark-filter" data-filter="party">
                        Event / Tari / Karnaval
                    </button>
                </div>
            </div>

            @if ($displayLooks->isEmpty())
                <div class="text-center py-5">
                    <p class="stage-subtitle mb-0">Koleksi portofolio terbaru sedang disiapkan.</p>
                </div>
            @else
                <div class="row g-4 align-items-start" id="portfolioGrid">
                    @foreach ($displayLooks as $index => $look)
                        @php
                            $shapes = ['shape-arch', 'shape-asym-a', 'shape-asym-b'];
                            $shapeClass = $shapes[$index % count($shapes)];
                            $isTall = $index % 2 === 0;
                            $offsetClass = ($index % 4 === 1 || $index % 4 === 3) ? 'mt-lg-4' : '';
                        @endphp
                        <div class="col-6 col-md-4 col-lg-3 portfolio-item {{ $offsetClass }}" data-category="{{ $look['filter'] }}">
                            <figure class="lookbook-entry m-0 d-flex flex-column">
                                <div class="lookbook-media-wrap {{ $shapeClass }}">
                                    <img src="{{ $look['url'] }}"
                                         alt="{{ $look['title'] }}"
                                         loading="lazy"
                                         class="{{ $isTall ? 'lookbook-img-tall' : 'lookbook-img-std' }}"
                                         style="object-position: {{ $look['pos'] }};">
                                </div>

                                <figcaption class="pt-3 px-1 d-flex flex-column justify-content-between flex-grow-1">
                                    <div>
                                        <span class="text-uppercase fw-semibold d-block"
                                              style="color: var(--mua-gold); font-size: 0.7rem; letter-spacing: 1.4px;">
                                            {{ $look['category'] }}
                                        </span>
                                        <div class="font-display fw-bold fs-4 lh-sm mt-0.5" style="color: var(--mua-cream);">
                                            {{ $look['title'] }}
                                        </div>
                                    </div>
                                    @if (Route::has('bookings.create'))
                                        <a href="{{ route('bookings.create', ['look' => $look['title']]) }}"
                                           class="btn-request-look">
                                            <span>Request look ini</span>
                                            <span aria-hidden="true">&rarr;</span>
                                        </a>
                                    @endif
                                </figcaption>
                            </figure>
                        </div>
                    @endforeach
                </div>
            @endif

            @if (Route::has('bookings.create'))
                <div class="mt-5 pt-4 d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3"
                     style="border-top: 1px solid rgba(184, 147, 90, 0.35);">
                    <div>
                        <h3 class="font-display fw-bold mb-1" style="color: var(--mua-cream); font-size: 1.85rem;">
                            Sudah menemukan look yang cocok dengan acaramu?
                        </h3>
                        <p class="stage-subtitle mb-0">Konsultasikan konsep riasan atau kelas makeup dan amankan slot tanggalmu.</p>
                    </div>
                    <div class="d-flex flex-wrap gap-3 flex-shrink-0">
                        @if (Route::has('schedule.index'))
                            <a href="{{ route('schedule.index') }}"
                               class="btn btn-hero-gold rounded-pill px-4 py-2.5">
                                Cek Tanggal Kosong
                            </a>
                        @endif
                        <a href="{{ route('bookings.create') }}"
                           class="btn btn-mua-primary rounded-pill px-4 py-2.5 fw-semibold">
                            Booking Sekarang
                        </a>
                    </div>
                </div>
            @endif
        </div>
    </section>

    {{-- 5. ULASAN BERJALAN (NON-BOX, MENGALIR HALUS & PAUSE SAAT DIARAHKAN) --}}
    <section id="ulasan" class="ulasan-marquee-section">
        <div class="container mb-3">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-2">
                <div>
                    <span class="text-uppercase fw-bold" style="color: var(--mua-gold); letter-spacing: 2px; font-size: 0.78rem;">
                        Client Reflections
                    </span>
                    <h2 class="mt-1 mb-0 font-display fw-bold" style="color: var(--mua-espresso); font-size: 2.2rem;">
                        Jejak Cerita Mereka di Hari Spesial
                    </h2>
                </div>
                @if (Route::has('reviews.index'))
                    <a href="{{ route('reviews.index') }}" class="text-decoration-none fw-semibold" style="color: var(--mua-rose);">
                        Semua ulasan &rarr;
                    </a>
                @endif
            </div>
        </div>

        @if ($ulasanGallery->isNotEmpty())
            <div class="ulasan-marquee-viewport">
                <div class="ulasan-marquee-track">
                    @foreach ([0, 1] as $loopPass)
                        @foreach ($ulasanGallery as $i => $shot)
                            <article class="ulasan-flow-item {{ $i % 2 === 1 ? 'mt-3' : '' }}" aria-hidden="{{ $loopPass === 1 ? 'true' : 'false' }}">
                                <div class="ulasan-flow-photo mb-2.5">
                                    <img src="{{ $shot['url'] }}"
                                         alt="{{ $shot['title'] }}"
                                         loading="lazy">
                                </div>
                                <div class="px-1">
                                    <div class="d-flex align-items-center justify-content-between gap-2 mb-1">
                                        <span class="ulasan-pill-tag">&#10022; {{ $shot['tag'] }}</span>
                                        <span class="small" style="color: var(--mua-gold);">&#9733;&#9733;&#9733;&#9733;&#9733;</span>
                                    </div>
                                    <h3 class="font-display fw-bold fs-4 mb-1" style="color: var(--mua-espresso);">
                                        {{ $shot['title'] }}
                                    </h3>
                                    <p class="text-muted small mb-0" style="line-height: 1.6;">
                                        {{ $shot['caption'] }}
                                    </p>
                                </div>
                            </article>
                        @endforeach
                    @endforeach
                </div>
            </div>
        @endif

        @if ($reviews->isNotEmpty())
            <div class="ulasan-marquee-viewport mt-4">
                <div class="ulasan-marquee-track reverse-track">
                    @foreach ([0, 1] as $loopPass)
                        @foreach ($reviews as $review)
                            <blockquote class="ulasan-flow-quote m-0" aria-hidden="{{ $loopPass === 1 ? 'true' : 'false' }}">
                                <div class="small mb-1" style="color: var(--mua-gold);">
                                    {{ str_repeat('★', (int) $review->rating) }}<span style="color: var(--mua-blush);">{{ str_repeat('★', 5 - (int) $review->rating) }}</span>
                                </div>
                                <p class="text-muted small mb-1.5 fst-italic" style="line-height: 1.6;">
                                    “{{ \Illuminate\Support\Str::limit($review->comment, 130) }}”
                                </p>
                                <footer class="fw-bold small" style="color: var(--mua-espresso);">
                                    &mdash; {{ $review->user_name }}
                                </footer>
                            </blockquote>
                        @endforeach
                    @endforeach
                </div>
            </div>
        @endif
    </section>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const buttons = document.querySelectorAll('#portfolioFilterGroup .filter-pill');
    const items = document.querySelectorAll('#portfolioGrid .portfolio-item');

    buttons.forEach(function (btn) {
        btn.addEventListener('click', function () {
            buttons.forEach(function (b) {
                b.classList.remove('active');
            });
            this.classList.add('active');

            const filter = this.getAttribute('data-filter');
            items.forEach(function (item) {
                const cat = item.getAttribute('data-category');
                if (filter === 'all' || cat === filter) {
                    item.classList.remove('d-none');
                } else {
                    item.classList.add('d-none');
                }
            });
        });
    });
});
</script>
@endpush