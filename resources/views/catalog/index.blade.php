@extends('layouts.app')
@section('title', 'Layanan & Harga')
@push('styles')
<style>
    html { scroll-behavior: smooth; }
    html, body {
        background: linear-gradient(160deg, #fffdf9 0%, #f9dfda 35%, #f5e6d3 70%, #f3d2cd 100%) !important;
        min-height: 100vh;
    }
    .catalog-page-bg {
        background:
            radial-gradient(circle at 10% 10%, rgba(244, 194, 188, 0.55) 0%, transparent 40%),
            radial-gradient(circle at 90% 25%, rgba(212, 175, 118, 0.32) 0%, transparent 45%),
            radial-gradient(circle at 15% 78%, rgba(212, 175, 118, 0.28) 0%, transparent 45%),
            radial-gradient(circle at 85% 88%, rgba(244, 194, 188, 0.50) 0%, transparent 42%);
        min-height: 100vh;
    }

    .btn-cat {
        background: rgba(255, 255, 255, 0.88);
        color: var(--mua-espresso);
        border: 1px solid rgba(184, 147, 90, 0.45);
        font-weight: 600;
        backdrop-filter: blur(6px);
        transition: all 0.22s ease;
    }
    .btn-cat.active, .btn-cat:hover {
        background: var(--mua-espresso);
        color: var(--mua-cream);
        border-color: var(--mua-gold);
        transform: translateY(-1px);
        box-shadow: 0 6px 14px rgba(59, 42, 42, 0.14);
    }

    /* 2. Carousel Katalog Kartu Layanan */
    .carousel-wrapper {
        position: relative;
        padding: 0 1.65rem;
    }
    .carousel-track {
        display: flex;
        gap: 1.25rem;
        overflow-x: auto;
        scroll-snap-type: x mandatory;
        scroll-behavior: smooth;
        padding: 0.85rem 0.45rem 1.4rem;
        scrollbar-width: none;
        transition: opacity 0.2s ease;
    }
    .carousel-track::-webkit-scrollbar,
    .detail-photo-track::-webkit-scrollbar,
    .detail-thumb-strip::-webkit-scrollbar { display: none; }
    .carousel-track.is-switching { opacity: 0; }

    .carousel-arrow, .gallery-nav-btn {
        position: absolute;
        top: 50%;
        transform: translateY(-50%);
        z-index: 6;
        border-radius: 50%;
        background: rgba(27, 20, 21, 0.88);
        color: var(--mua-cream);
        border: 1.5px solid var(--mua-gold);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        transition: all 0.22s ease;
    }
    .carousel-arrow {
        top: 46%;
        width: 44px;
        height: 44px;
        font-size: 1.3rem;
        box-shadow: 0 10px 24px rgba(22, 17, 18, 0.28);
    }
    .carousel-arrow.arrow-prev { left: 0; }
    .carousel-arrow.arrow-next { right: 0; }
    .gallery-nav-btn { width: 36px; height: 36px; z-index: 4; }
    .carousel-arrow:hover, .gallery-nav-btn:hover {
        background: var(--mua-rose);
        color: #fff;
        border-color: var(--mua-rose);
    }
    .carousel-arrow:hover { transform: translateY(-50%) scale(1.07); }

    .service-card-item {
        flex: 0 0 256px;
        scroll-snap-align: start;
        display: flex;
        flex-direction: column;
        background: linear-gradient(180deg, rgba(255, 255, 255, 0.98) 0%, rgba(255, 250, 246, 0.96) 100%);
        border: 1.5px solid rgba(184, 147, 90, 0.42);
        border-radius: 1.75rem 0.9rem 1.75rem 0.9rem;
        padding: 0.75rem;
        text-align: left;
        white-space: normal;
        box-shadow: 0 10px 24px rgba(59, 42, 42, 0.07);
        transition: transform 0.28s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.28s ease, border-color 0.25s ease;
    }
    .service-card-item:hover {
        transform: translateY(-7px);
        background: #fff;
        border-color: var(--mua-gold);
        box-shadow: 0 18px 34px rgba(59, 42, 42, 0.15);
    }
    .service-card-item.active {
        transform: translateY(-7px);
        background: #fff;
        border: 2px solid var(--mua-rose);
        box-shadow: 0 18px 36px rgba(201, 128, 124, 0.26), 0 0 0 4px rgba(242, 201, 196, 0.48);
    }

    /* Frame Foto pada Kartu Atas */
    .card-photo-box {
        height: 265px;
        overflow: hidden;
        background: linear-gradient(145deg, var(--mua-blush) 0%, var(--mua-rose) 100%);
        border: 1px solid rgba(184, 147, 90, 0.28);
        position: relative;
    }
    .shape-arch  { border-radius: 5.5rem 5.5rem 1.1rem 1.1rem; }
    .shape-petal { border-radius: 1.1rem 4rem 1.1rem 1.1rem; }
    .shape-crest { border-radius: 4rem 1.1rem 1.25rem 1.1rem; }

    .card-photo-box img, .detail-photo-slide img, .detail-thumb-btn img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        object-position: 50% 18%;
    }
    .card-photo-box img { transition: transform 0.5s cubic-bezier(0.22, 1, 0.36, 1); }
    .service-card-item:hover .card-photo-box img { transform: scale(1.06); }

    .card-photo-overlay {
        position: absolute;
        inset: 0;
        background: linear-gradient(180deg, transparent 50%, rgba(22, 17, 18, 0.58) 100%);
        pointer-events: none;
    }
    .card-cat-pill {
        position: absolute;
        bottom: 10px;
        left: 10px;
        z-index: 2;
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
        background: rgba(27, 20, 21, 0.82);
        color: var(--mua-cream);
        border: 1px solid rgba(212, 175, 118, 0.55);
        font-size: 0.66rem;
        font-weight: 600;
        letter-spacing: 0.5px;
        padding: 0.26rem 0.68rem;
        border-radius: 999px;
    }
    .card-cat-pill::before {
        content: "";
        width: 5px;
        height: 5px;
        border-radius: 50%;
        background: var(--mua-gold);
    }

    .card-body-editorial {
        padding: 0.65rem 0.35rem 0.15rem;
        display: flex;
        flex-direction: column;
        flex: 1;
    }
    .card-service-title {
        color: var(--mua-espresso);
        font-size: 1.38rem;
        line-height: 1.15;
        margin-bottom: 0.65rem;
    }
    .card-price-footer {
        margin-top: auto;
        padding-top: 0.6rem;
        border-top: 1px dashed rgba(184, 147, 90, 0.38);
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.5rem;
    }
    .card-price-label {
        display: block;
        font-size: 0.66rem;
        text-transform: uppercase;
        letter-spacing: 0.9px;
        color: #8a7575;
        font-weight: 600;
    }
    .card-price-value {
        font-size: 1.05rem;
        font-weight: 800;
        color: var(--mua-rose);
    }
    .card-action-circle {
        width: 34px;
        height: 34px;
        border-radius: 50%;
        flex-shrink: 0;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: rgba(242, 201, 196, 0.42);
        color: var(--mua-espresso);
        border: 1px solid rgba(184, 147, 90, 0.4);
        font-weight: 700;
        transition: all 0.25s ease;
    }
    .service-card-item:hover .card-action-circle,
    .service-card-item.active .card-action-circle {
        background: var(--mua-rose);
        color: #fff;
        border-color: var(--mua-rose);
        transform: translateX(2px);
    }

    /* 3. Detail Layanan Menyatu */
    .detail-unified-card {
        scroll-margin-top: 88px;
        background: rgba(255, 253, 250, 0.96);
        backdrop-filter: blur(8px);
        border: 1.5px solid rgba(184, 147, 90, 0.55);
        border-radius: 2.25rem;
        overflow: hidden;
        box-shadow: 0 22px 48px rgba(59, 42, 42, 0.12);
    }
    .detail-unified-card > .row { transition: opacity 0.22s ease; }
    .detail-unified-card.is-switching > .row { opacity: 0.25; }

    .detail-photo-stage {
        background: radial-gradient(circle at 20% 15%, rgba(201, 128, 124, 0.2) 0%, transparent 50%), #1b1415;
        border-right: 1.5px solid rgba(184, 147, 90, 0.55);
    }
    .detail-gallery-wrap {
        position: relative;
        height: 540px;
        border-radius: 5.5rem 1.25rem 1.25rem 1.25rem;
        overflow: hidden;
        background: linear-gradient(145deg, var(--mua-blush) 0%, var(--mua-rose) 100%);
        border: 1px solid rgba(184, 147, 90, 0.45);
    }
    .detail-photo-track {
        display: flex;
        height: 100%;
        overflow-x: auto;
        scroll-snap-type: x mandatory;
        scroll-behavior: smooth;
        scrollbar-width: none;
    }
    .detail-photo-slide {
        flex: 0 0 100%;
        width: 100%;
        height: 100%;
        scroll-snap-align: start;
    }

    .detail-thumb-strip {
        display: flex;
        gap: 0.55rem;
        overflow-x: auto;
        padding-top: 0.85rem;
        scrollbar-width: none;
    }
    .detail-thumb-btn {
        flex: 0 0 58px;
        height: 58px;
        padding: 0;
        border-radius: 0.85rem;
        overflow: hidden;
        border: 2px solid rgba(184, 147, 90, 0.35);
        opacity: 0.65;
        transition: all 0.2s ease;
        background: #2a1f21;
    }
    .detail-thumb-btn:hover, .detail-thumb-btn.active {
        opacity: 1;
        border-color: var(--mua-blush);
        transform: translateY(-2px);
    }

    /* Judul Layanan On-Point dengan Simbol & Garis Aksen */
    .detail-cat-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        background: var(--mua-blush);
        color: var(--mua-espresso);
        border: 1px solid rgba(184, 147, 90, 0.45);
        font-size: 0.72rem;
        letter-spacing: 1.4px;
        font-weight: 700;
        text-transform: uppercase;
        padding: 0.35rem 0.9rem;
        border-radius: 999px;
    }
    .detail-title-ornament {
        display: flex;
        align-items: center;
        gap: 0.55rem;
        margin-top: 0.55rem;
        margin-bottom: 1.1rem;
    }
    .detail-title-ornament span:first-child {
        width: 56px;
        height: 2.5px;
        border-radius: 999px;
        background: linear-gradient(90deg, var(--mua-rose), var(--mua-gold));
    }
    .detail-title-ornament span:last-child {
        width: 18px;
        height: 2px;
        border-radius: 999px;
        background: rgba(184, 147, 90, 0.45);
    }

    .price-highlight-box {
        display: inline-flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 0.65rem;
        background: rgba(242, 201, 196, 0.26);
        border: 1px solid rgba(184, 147, 90, 0.42);
        padding: 0.65rem 1.15rem;
        border-radius: 1.15rem;
    }
    .link-cek-transport {
        display: inline-flex;
        align-items: center;
        gap: 0.25rem;
        font-size: 0.8rem;
        font-weight: 700;
        color: var(--mua-rose);
        background: rgba(255, 255, 255, 0.85);
        border: 1px solid rgba(201, 128, 124, 0.45);
        padding: 0.22rem 0.68rem;
        border-radius: 999px;
        text-decoration: none;
        transition: all 0.2s ease;
    }
    .link-cek-transport:hover { background: var(--mua-rose); color: #fff !important; }
    .link-cek-transport:active { background: var(--mua-espresso) !important; color: var(--mua-blush) !important; transform: scale(0.97); }

    .detail-spec-box {
        background: linear-gradient(180deg, rgba(255, 255, 255, 0.92) 0%, rgba(249, 241, 232, 0.55) 100%);
        border: 1px solid rgba(184, 147, 90, 0.34);
        border-radius: 1.25rem;
        padding: 1.15rem 1.3rem;
        margin-bottom: 1.35rem;
    }
    .detail-spec-header {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        font-size: 0.75rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 1.3px;
        color: var(--mua-gold);
        padding-bottom: 0.65rem;
        margin-bottom: 0.85rem;
        border-bottom: 1px dashed rgba(184, 147, 90, 0.38);
    }
    .detail-desc-paragraph {
        color: #4f4141;
        line-height: 1.8;
        font-size: 0.95rem;
        margin-bottom: 0;
        white-space: pre-line;
    }
    .benefit-chip {
        display: inline-flex;
        align-items: center;
        gap: 0.42rem;
        background: #fff;
        border: 1px solid rgba(184, 147, 90, 0.42);
        color: var(--mua-espresso);
        font-size: 0.78rem;
        font-weight: 600;
        padding: 0.38rem 0.85rem;
        border-radius: 999px;
    }

    .btn-mua-primary, .btn-mua-outline {
        font-weight: 700;
        transition: all 0.2s ease;
    }
    .btn-mua-primary { background: var(--mua-rose); color: #fff; border: 1px solid var(--mua-rose); }
    .btn-mua-primary:hover { background: var(--mua-espresso); border-color: var(--mua-gold); color: var(--mua-cream); transform: translateY(-2px); }
    .btn-mua-outline { background: #fff; color: var(--mua-espresso); border: 1.5px solid var(--mua-gold); }
    .btn-mua-outline:hover { background: var(--mua-blush); color: var(--mua-espresso); border-color: var(--mua-rose); transform: translateY(-2px); }

    @media (max-width: 991.98px) {
        .carousel-wrapper { padding: 0 0.5rem; }
        .carousel-arrow { width: 38px; height: 38px; }
        .detail-photo-stage { border-right: none; border-bottom: 1.5px solid rgba(184, 147, 90, 0.55); }
        .detail-gallery-wrap { height: 440px; border-radius: 4.5rem 1.25rem 1.25rem 1.25rem; }
    }
</style>
@endpush

@section('content')
@php
    $shapes = ['shape-arch', 'shape-petal', 'shape-crest'];

    $servicesData = $services->values()->map(fn ($s) => [
        'name'        => $s->name,
        'category'    => $s->category,
        'description' => $s->description ?: 'Layanan tata rias profesional dari MUA HAWZA dengan produk pilihan yang ringan dan tahan lama.',
        'price'       => $s->price_formatted,
        'photos'      => $s->gallery_urls,
        'booking_url' => Route::has('bookings.create') ? route('bookings.create', ['service' => $s->id]) : '#',
        'wa_url'      => $s->whatsapp_url,
    ]);

    $first = $servicesData->first();
    $firstPhotos = $first['photos'] ?? [];
@endphp

<div class="catalog-page-bg">
<section class="container py-5">
    {{-- 1. Judul & Filter Kategori --}}
    <div class="text-center mb-4">
        <span class="small text-uppercase fw-bold" style="color: var(--mua-gold); letter-spacing: 2.2px;">
            MUA HAWZA &bull; Layanan &amp; Harga
        </span>
        <h1 class="font-display fw-bold mt-1 mb-2" style="color: var(--mua-espresso); font-size: clamp(2rem, 3.8vw, 2.9rem);">
            Temukan Layanan yang Ingin Kamu Cari
        </h1>
        <p class="text-muted small mb-3 mx-auto" style="max-width: 560px;">
            Pilih kategori acara atau ketuk salah satu kartu paket di bawah untuk melihat koleksi hasil riasan dan rincian layanannya.
        </p>

        <div class="d-flex flex-wrap justify-content-center gap-2" id="categoryFilterBar">
            <a href="{{ route('services.index') }}" data-category=""
               class="btn btn-sm rounded-pill px-3 py-1.5 btn-cat {{ $activeCategory ? '' : 'active' }}">
                Semua Paket
            </a>
            @foreach ($categories as $c)
                <a href="{{ route('services.index', ['kategori' => $c]) }}" data-category="{{ $c }}"
                   class="btn btn-sm rounded-pill px-3 py-1.5 btn-cat {{ $activeCategory === $c ? 'active' : '' }}">
                    {{ $c }}
                </a>
            @endforeach
            <a href="#biaya-transport" class="btn btn-sm rounded-pill px-3 py-1.5"
               style="background: var(--mua-blush); color: var(--mua-espresso); border: 1px solid var(--mua-gold); font-weight: 700;">
                Info Biaya Transport &darr;
            </a>
        </div>
    </div>

    @if ($services->isEmpty())
        <div class="bg-white rounded-4 p-5 text-center border" style="border-color: rgba(184, 147, 90, 0.35) !important;">
            <p class="fw-bold mb-2">Belum ada layanan di kategori ini.</p>
            <a href="{{ route('services.index') }}" class="btn btn-sm btn-mua-primary rounded-pill px-4">Lihat Semua</a>
        </div>
    @else
        {{-- 2. Carousel Kartu Layanan --}}
        <div class="carousel-wrapper mb-4">
            <button type="button" class="carousel-arrow arrow-prev" id="btnPrevSlide" aria-label="Geser kiri">&lsaquo;</button>

            <div class="carousel-track" id="carouselTrack">
                @foreach ($servicesData as $i => $item)
                    <button type="button" class="service-card-item {{ $i === 0 ? 'active' : '' }}" data-index="{{ $i }}">
                        <div class="card-photo-box {{ $shapes[$i % 3] }}">
                            @if (!empty($item['photos'][0]))
                                <img src="{{ $item['photos'][0] }}" alt="{{ $item['name'] }}" loading="lazy">
                            @else
                                <div class="h-100 d-flex align-items-center justify-content-center text-white fw-bold font-display fs-4 px-2 text-center">
                                    {{ $item['name'] }}
                                </div>
                            @endif
                            <div class="card-photo-overlay"></div>
                            <span class="card-cat-pill">{{ $item['category'] }}</span>
                        </div>

                        <div class="card-body-editorial">
                            <div class="font-display fw-bold card-service-title">{{ $item['name'] }}</div>
                            <div class="card-price-footer">
                                <div>
                                    <span class="card-price-label">Mulai dari</span>
                                    <span class="card-price-value">{{ $item['price'] }}</span>
                                </div>
                                <span class="card-action-circle" aria-hidden="true">&rarr;</span>
                            </div>
                        </div>
                    </button>
                @endforeach
            </div>

            <button type="button" class="carousel-arrow arrow-next" id="btnNextSlide" aria-label="Geser kanan">&rsaquo;</button>
        </div>

        {{-- 3. Detail Layanan Menyatu --}}
        <div class="detail-unified-card" id="detailLayananBox">
            <div class="row g-0 align-items-stretch">
                {{-- Kolom Kiri: Galeri Foto --}}
                <div class="col-lg-5">
                    <div class="detail-photo-stage p-3 p-md-4 h-100 d-flex flex-column justify-content-between">
                        <div class="detail-gallery-wrap">
                            <button type="button" class="gallery-nav-btn start-0 ms-2" id="btnPhotoPrev"
                                    style="{{ count($firstPhotos) > 1 ? '' : 'display:none;' }}" aria-label="Foto sebelumnya">&lsaquo;</button>

                            <div class="detail-photo-track" id="detailPhotoTrack">
                                @forelse ($firstPhotos as $pIndex => $photoUrl)
                                    <div class="detail-photo-slide">
                                        <img src="{{ $photoUrl }}" alt="{{ $first['name'] }} - Foto {{ $pIndex + 1 }}">
                                    </div>
                                @empty
                                    <div class="detail-photo-slide d-flex align-items-center justify-content-center text-white font-display fs-2">
                                        {{ $first['name'] }}
                                    </div>
                                @endforelse
                            </div>

                            <button type="button" class="gallery-nav-btn end-0 me-2" id="btnPhotoNext"
                                    style="{{ count($firstPhotos) > 1 ? '' : 'display:none;' }}" aria-label="Foto berikutnya">&rsaquo;</button>
                        </div>

                        <div class="detail-thumb-strip" id="detailThumbStrip">
                            @foreach ($firstPhotos as $pIndex => $photoUrl)
                                <button type="button" class="detail-thumb-btn {{ $pIndex === 0 ? 'active' : '' }}"
                                        data-thumb-index="{{ $pIndex }}" aria-label="Lihat foto {{ $pIndex + 1 }}">
                                    <img src="{{ $photoUrl }}" alt="Thumbnail {{ $pIndex + 1 }}">
                                </button>
                            @endforeach
                        </div>
                    </div>
                </div>

                {{-- Kolom Kanan: Info Paket --}}
                <div class="col-lg-7">
                    <div class="p-4 p-md-5 h-100 d-flex flex-column justify-content-between">
                        {{-- Bagian Atas: Kategori, Judul On-Point & Harga --}}
                        <div>
                            <span class="detail-cat-badge mb-2">
                                <span style="color: var(--mua-gold);">&#10022;</span>
                                <span id="detailCategory">{{ $first['category'] }}</span>
                            </span>

                            <h2 class="font-display fw-bold mb-0 d-flex align-items-center gap-2"
                                style="color: var(--mua-espresso); font-size: clamp(2.15rem, 3.6vw, 2.95rem); line-height: 1.08;">
                                <span id="detailName">{{ $first['name'] }}</span>
                                <span style="color: var(--mua-gold); font-size: 1.25rem;" aria-hidden="true">&#10022;</span>
                            </h2>

                            <div class="detail-title-ornament" aria-hidden="true">
                                <span></span>
                                <span></span>
                            </div>

                            <div class="price-highlight-box mb-3">
                                <span class="font-display fst-italic" style="font-size: 1.18rem; color: var(--mua-espresso);">Harga mulai dari</span>
                                <span class="font-display fw-bold" style="color: var(--mua-rose); font-size: 2.1rem; line-height: 1;" id="detailPrice">
                                    {{ $first['price'] }}
                                </span>
                                <a href="#biaya-transport" class="link-cek-transport">+ Cek Biaya Transport &darr;</a>
                            </div>
                        </div>

                        {{-- Bagian Tengah: Rincian & Keunggulan Layanan --}}
                        <div class="detail-spec-box my-auto">
                            <div class="detail-spec-header">
                                <span>&#10022;</span>
                                <span>Rincian &amp; Keunggulan Layanan</span>
                            </div>

                            <p class="detail-desc-paragraph" id="detailDescription">{{ $first['description'] }}</p>

                            <hr style="margin: 0.95rem 0 0.85rem; border-color: rgba(184, 147, 90, 0.35);">

                            <div class="d-flex flex-wrap gap-2">
                                <span class="benefit-chip"><span style="color: var(--mua-gold);">&#10022;</span> Konsultasi Look Gratis</span>
                                <span class="benefit-chip"><span style="color: var(--mua-gold);">&#10022;</span> Makeup Tahan Lama</span>
                                <span class="benefit-chip"><span style="color: var(--mua-gold);">&#10022;</span> Studio / Home Service</span>
                            </div>
                        </div>

                        {{-- Bagian Bawah: Tombol CTA & Catatan Kecil --}}
                        <div class="pt-3">
                            <div class="d-flex flex-wrap gap-3">
                                @if (Route::has('bookings.create'))
                                    <a href="{{ $first['booking_url'] }}" id="detailBookingBtn" class="btn btn-mua-primary rounded-pill px-4 py-2.5">
                                        Amankan Jadwal Booking
                                    </a>
                                @endif
                                <a href="{{ $first['wa_url'] }}" id="detailWaBtn" target="_blank" rel="noopener noreferrer" class="btn btn-mua-outline rounded-pill px-4 py-2.5">
                                    Tanya via WhatsApp
                                </a>
                            </div>

                            <p class="small text-muted mb-0 mt-3 d-flex align-items-center gap-2" style="font-size: 0.8rem;">
                                <span style="color: var(--mua-gold);">&#10022;</span>
                                <span>Slot terbatas setiap harinya. Disarankan mengamankan jadwal minimal H-7 sebelum acara.</span>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif

    {{-- 4. Tabel Biaya Transport --}}
    <div id="biaya-transport" class="mt-5 pt-3" style="scroll-margin-top: 90px;">
        <div class="mx-auto p-4 p-md-5 rounded-4 shadow-sm"
             style="max-width: 820px; background: linear-gradient(180deg, #ffffff 0%, var(--mua-cream) 100%); border: 1.5px solid rgba(184, 147, 90, 0.55);">
            <div class="text-center mb-4">
                <div class="d-inline-flex align-items-center justify-content-center rounded-circle mb-2"
                     style="width: 46px; height: 46px; background: var(--mua-blush); color: var(--mua-espresso); border: 1px solid var(--mua-gold);">
                    <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/>
                        <circle cx="12" cy="10" r="3"/>
                    </svg>
                </div>
                <h2 class="font-display fw-bold mb-1" style="color: var(--mua-espresso);">Biaya Transport</h2>
                <p class="text-muted small mb-0">Tambahan biaya menyesuaikan jarak dari studio MUA HAWZA ke lokasi acara.</p>
            </div>

            <div class="card border-0 rounded-4 overflow-hidden" style="border: 1px solid rgba(184, 147, 90, 0.35) !important;">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead style="background: var(--mua-espresso); color: var(--mua-cream);">
                            <tr>
                                <th class="py-3 px-4">Area / Jarak</th>
                                <th class="py-3 px-4 text-end">Biaya</th>
                                <th class="py-3 px-4">Keterangan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($transportFees as $f)
                                <tr>
                                    <td class="px-4 fw-semibold" style="color: var(--mua-espresso);">{{ $f->area }}</td>
                                    <td class="px-4 text-end fw-bold" style="color: var(--mua-rose);">{{ $f->fee_formatted }}</td>
                                    <td class="px-4 text-muted small">{{ $f->notes ?: '-' }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="text-center text-muted py-4">Belum ada data biaya transport.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</section>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const services = @json($servicesData);
    if (!services.length) return;

    const shapes = ['shape-arch', 'shape-petal', 'shape-crest'];
    const track = document.getElementById('carouselTrack');
    const photoTrack = document.getElementById('detailPhotoTrack');
    const thumbStrip = document.getElementById('detailThumbStrip');
    const detailBox = document.getElementById('detailLayananBox');
    const btnPhotoPrev = document.getElementById('btnPhotoPrev');
    const btnPhotoNext = document.getElementById('btnPhotoNext');
    const catButtons = document.querySelectorAll('#categoryFilterBar .btn-cat');

    let currentPhotos = services[0].photos || [];
    let currentPhotoIdx = 0;

    const escapeHtml = (str) => String(str ?? '')
        .replace(/&/g, '&amp;').replace(/</g, '&lt;')
        .replace(/>/g, '&gt;').replace(/"/g, '&quot;');

    // Pindah ke indeks foto tertentu (melingkar tanpa henti)
    function goToPhoto(idx) {
        const total = currentPhotos.length;
        if (!total) return;

        currentPhotoIdx = (idx + total) % total;
        photoTrack.scrollTo({ left: currentPhotoIdx * photoTrack.clientWidth, behavior: 'smooth' });

        thumbStrip.querySelectorAll('.detail-thumb-btn').forEach((btn, i) => {
            btn.classList.toggle('active', i === currentPhotoIdx);
        });
    }

    // Perbarui panel detail layanan saat kartu diketuk
    function renderDetail(item, shouldScroll = false) {
        if (!item) return;
        currentPhotos = item.photos || [];
        currentPhotoIdx = 0;

        detailBox.classList.add('is-switching');
        if (shouldScroll) detailBox.scrollIntoView({ behavior: 'smooth', block: 'start' });

        setTimeout(() => {
            document.getElementById('detailCategory').textContent = item.category;
            document.getElementById('detailName').textContent = item.name;
            document.getElementById('detailDescription').textContent = item.description;
            document.getElementById('detailPrice').textContent = item.price;
            document.getElementById('detailWaBtn').href = item.wa_url;

            const bookingBtn = document.getElementById('detailBookingBtn');
            if (bookingBtn) bookingBtn.href = item.booking_url;

            const hasMultiple = currentPhotos.length > 1;
            btnPhotoPrev.style.display = hasMultiple ? '' : 'none';
            btnPhotoNext.style.display = hasMultiple ? '' : 'none';

            photoTrack.innerHTML = currentPhotos.length
                ? currentPhotos.map((url, i) => `
                    <div class="detail-photo-slide">
                        <img src="${escapeHtml(url)}" alt="${escapeHtml(item.name)} - Foto ${i + 1}">
                    </div>`).join('')
                : `<div class="detail-photo-slide d-flex align-items-center justify-content-center text-white font-display fs-2">${escapeHtml(item.name)}</div>`;

            thumbStrip.innerHTML = currentPhotos.map((url, i) => `
                <button type="button" class="detail-thumb-btn ${i === 0 ? 'active' : ''}" data-thumb-index="${i}">
                    <img src="${escapeHtml(url)}" alt="Thumbnail ${i + 1}">
                </button>`).join('');

            photoTrack.scrollTo({ left: 0, behavior: 'auto' });
            detailBox.classList.remove('is-switching');
        }, 120);
    }

    // Ketuk kartu layanan
    track.addEventListener('click', (e) => {
        const card = e.target.closest('.service-card-item');
        if (!card) return;
        track.querySelectorAll('.service-card-item').forEach(c => c.classList.remove('active'));
        card.classList.add('active');
        renderDetail(services[Number(card.dataset.index)], true);
    });

    // Filter kategori tanpa reload halaman
    catButtons.forEach(btn => {
        btn.addEventListener('click', function (e) {
            if (!@json(empty($activeCategory))) return;
            e.preventDefault();

            catButtons.forEach(b => b.classList.remove('active'));
            this.classList.add('active');
            window.history.replaceState({}, '', this.href);

            const cat = this.dataset.category || '';
            const filtered = cat ? services.filter(s => s.category === cat) : services;

            track.classList.add('is-switching');
            setTimeout(() => {
                track.innerHTML = filtered.length
                    ? filtered.map((item, i) => `
                        <button type="button" class="service-card-item ${i === 0 ? 'active' : ''}" data-index="${services.indexOf(item)}">
                            <div class="card-photo-box ${shapes[i % 3]}">
                                ${item.photos[0]
                                    ? `<img src="${escapeHtml(item.photos[0])}" alt="${escapeHtml(item.name)}" loading="lazy">`
                                    : `<div class="h-100 d-flex align-items-center justify-content-center text-white fw-bold font-display fs-4 px-2 text-center">${escapeHtml(item.name)}</div>`}
                                <div class="card-photo-overlay"></div>
                                <span class="card-cat-pill">${escapeHtml(item.category)}</span>
                            </div>
                            <div class="card-body-editorial">
                                <div class="font-display fw-bold card-service-title">${escapeHtml(item.name)}</div>
                                <div class="card-price-footer">
                                    <div>
                                        <span class="card-price-label">Mulai dari</span>
                                        <span class="card-price-value">${escapeHtml(item.price)}</span>
                                    </div>
                                    <span class="card-action-circle" aria-hidden="true">&rarr;</span>
                                </div>
                            </div>
                        </button>`).join('')
                    : `<div class="w-100 bg-white rounded-4 p-4 text-center border"><p class="fw-bold mb-0 text-muted">Belum ada layanan di kategori ini.</p></div>`;

                track.scrollTo({ left: 0, behavior: 'auto' });
                if (filtered.length) renderDetail(filtered[0], false);
                track.classList.remove('is-switching');
            }, 140);
        });
    });

    // Navigasi foto galeri (melingkar tanpa akhir) & sinkronisasi thumbnail
    btnPhotoPrev?.addEventListener('click', () => goToPhoto(currentPhotoIdx - 1));
    btnPhotoNext?.addEventListener('click', () => goToPhoto(currentPhotoIdx + 1));

    thumbStrip.addEventListener('click', (e) => {
        const btn = e.target.closest('.detail-thumb-btn');
        if (btn) goToPhoto(Number(btn.dataset.thumbIndex));
    });

    photoTrack.addEventListener('scroll', () => {
        if (!photoTrack.clientWidth) return;
        currentPhotoIdx = Math.round(photoTrack.scrollLeft / photoTrack.clientWidth);
        thumbStrip.querySelectorAll('.detail-thumb-btn').forEach((btn, i) => {
            btn.classList.toggle('active', i === currentPhotoIdx);
        });
    });

    document.getElementById('btnPrevSlide')?.addEventListener('click', () => track.scrollBy({ left: -276, behavior: 'smooth' }));
    document.getElementById('btnNextSlide')?.addEventListener('click', () => track.scrollBy({ left: 276, behavior: 'smooth' }));
});
</script>
@endpush