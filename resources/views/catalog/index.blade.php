@extends('layouts.app')

@section('title', 'Layanan & Harga')

@push('styles')
<style>
    /* 0. Latar Belakang Halaman Gradasi */
    html, body {
        background: linear-gradient(160deg, #fffdf9 0%, #f9dfda 35%, #f5e6d3 70%, #f3d2cd 100%) !important;
        min-height: 100vh;
    }
    main {
        background: transparent !important;
    }
    .catalog-page-bg {
        background:
            radial-gradient(circle at 10% 12%, rgba(244, 194, 188, 0.55) 0%, transparent 40%),
            radial-gradient(circle at 90% 30%, rgba(212, 175, 118, 0.32) 0%, transparent 45%),
            radial-gradient(circle at 15% 78%, rgba(212, 175, 118, 0.28) 0%, transparent 45%),
            radial-gradient(circle at 85% 88%, rgba(244, 194, 188, 0.50) 0%, transparent 42%);
        min-height: 100vh;
    }

    /* 1. Filter Kategori */
    .btn-cat {
        background: rgba(255, 255, 255, 0.9);
        color: var(--mua-espresso);
        border: 1px solid rgba(184, 147, 90, 0.45);
        backdrop-filter: blur(4px);
    }
    .btn-cat.active, .btn-cat:hover {
        background: var(--mua-espresso);
        color: var(--mua-cream);
        border-color: var(--mua-gold);
    }

    /* 2. Deretan Card Layanan Bergulir Horizontal */
    .carousel-track {
        display: flex;
        gap: 1rem;
        overflow-x: auto;
        scroll-snap-type: x mandatory;
        scroll-behavior: smooth;
        padding: 0.5rem 0.25rem 1rem;
        scrollbar-width: none;
    }
    .carousel-track::-webkit-scrollbar { display: none; }

    .carousel-arrow {
        position: absolute;
        top: 42%;
        transform: translateY(-50%);
        z-index: 5;
        width: 38px;
        height: 38px;
        border-radius: 50%;
        background: var(--mua-espresso);
        color: var(--mua-cream);
        border: 1px solid var(--mua-gold);
    }
    .carousel-arrow:hover { background: var(--mua-rose); color: #fff; border-color: var(--mua-rose); }

    .service-card-item {
        flex: 0 0 215px;
        scroll-snap-align: start;
        display: flex;
        flex-direction: column;
        background: rgba(255, 255, 255, 0.95);
        border: 1.5px solid rgba(184, 147, 90, 0.35);
        border-radius: 1.35rem 0.65rem 1.35rem 0.65rem;
        padding: 0.75rem;
        text-align: left;
        white-space: normal;
        transition: all 0.2s ease;
    }
    .service-card-item:hover, .service-card-item.active {
        transform: translateY(-4px);
        background: #fff;
        border-color: var(--mua-gold);
        box-shadow: 0 10px 24px rgba(59, 42, 42, 0.12);
    }
    .service-card-item.active { border-width: 2px; }

    /* Variasi Frame Foto Card Atas */
    .card-photo-box {
        height: 185px;
        overflow: hidden;
        background: linear-gradient(145deg, var(--mua-blush) 0%, var(--mua-rose) 100%);
        position: relative;
    }
    .shape-arch  { border-radius: 4.5rem 4.5rem 1rem 1rem; }
    .shape-petal { border-radius: 1rem 3.25rem 1rem 2.25rem; }
    .shape-crest { border-radius: 3.25rem 1rem 2.25rem 1rem; }
    .card-photo-box img { width: 100%; height: 100%; object-fit: cover; object-position: 50% 20%; }

    /* 3. Detail Layanan Dua Warna (Bingkai Espresso + Panel Detail Cream) */
    .detail-split-wrap {
        scroll-margin-top: 85px;
    }

    /* Sisi Kiri: Bingkai Foto dengan Warna Espresso & Gold */
    .detail-photo-stage {
        background: var(--mua-espresso);
        border: 1.5px solid var(--mua-gold);
        border-radius: 2rem;
        box-shadow: 0 20px 44px rgba(59, 42, 42, 0.18);
    }
    .detail-gallery-wrap {
        position: relative;
        height: 500px;
        border-radius: 5.5rem 1.25rem 1.25rem 1.25rem;
        overflow: hidden;
        background: linear-gradient(145deg, var(--mua-blush) 0%, var(--mua-rose) 100%);
        border: 1px solid rgba(184, 147, 90, 0.5);
    }
    .detail-photo-track {
        display: flex;
        height: 100%;
        overflow-x: auto;
        scroll-snap-type: x mandatory;
        scroll-behavior: smooth;
        scrollbar-width: none;
    }
    .detail-photo-track::-webkit-scrollbar { display: none; }

    .detail-photo-slide {
        flex: 0 0 100%;
        width: 100%;
        height: 100%;
        scroll-snap-align: start;
    }
    .detail-photo-slide img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        object-position: 50% 20%;
        cursor: zoom-in;
        transition: transform 0.3s ease;
    }
    .detail-photo-slide img:hover { transform: scale(1.02); }

    /* Sisi Kanan: Panel Informasi Menyatu di Samping Bingkai Foto */
    .detail-info-card {
        background: linear-gradient(135deg, #ffffff 0%, var(--mua-cream) 100%);
        border: 1px solid rgba(184, 147, 90, 0.45);
        border-left: 0;
        border-radius: 0 2rem 2rem 0;
        box-shadow: 0 16px 36px rgba(59, 42, 42, 0.08);
        min-height: 485px;
    }

    .gallery-nav-btn {
        position: absolute;
        top: 50%;
        transform: translateY(-50%);
        z-index: 4;
        width: 34px;
        height: 34px;
        border-radius: 50%;
        background: rgba(59, 42, 42, 0.82);
        color: var(--mua-cream);
        border: 1px solid var(--mua-gold);
    }
    .gallery-nav-btn:hover { background: var(--mua-rose); color: #fff; border-color: var(--mua-rose); }

    .gallery-counter-pill {
        position: absolute;
        bottom: 14px;
        right: 16px;
        z-index: 4;
        background: rgba(59, 42, 42, 0.85);
        color: var(--mua-cream);
        border: 1px solid rgba(184, 147, 90, 0.6);
        font-size: 0.75rem;
        font-weight: 600;
        padding: 0.25rem 0.75rem;
        border-radius: 999px;
    }

    .btn-mua-primary {
        background: var(--mua-rose);
        color: #fff;
        border: 1px solid var(--mua-rose);
        font-weight: 600;
    }
    .btn-mua-primary:hover { background: var(--mua-espresso); border-color: var(--mua-gold); color: var(--mua-cream); }

    .btn-mua-outline {
        background: #fff;
        color: var(--mua-espresso);
        border: 1px solid var(--mua-gold);
        font-weight: 600;
    }
    .btn-mua-outline:hover { background: var(--mua-blush); color: var(--mua-espresso); border-color: var(--mua-rose); }

    @media (max-width: 991.98px) {
        .detail-photo-stage { border-radius: 1.75rem 1.75rem 0 0; }
        .detail-gallery-wrap { height: 400px; border-radius: 4.5rem 1.25rem 1.25rem 1.25rem; }
        .detail-info-card {
            min-height: auto;
            border-left: 1px solid rgba(184, 147, 90, 0.45);
            border-top: 0;
            border-radius: 0 0 1.75rem 1.75rem;
        }
    }
</style>
@endpush

@section('content')
@php
    $shapes = ['shape-arch', 'shape-petal', 'shape-crest'];

    // Ambil langsung dari variabel $services yang dikirim CatalogController (dari database)
    $servicesData = $services->values()->map(function ($s) {
        return [
            'name'        => $s->name,
            'category'    => $s->category,
            'description' => $s->description ?: 'Layanan tata rias profesional dari MUA HAWZA.',
            'price'       => $s->price_formatted,
            'photos'      => $s->gallery_urls,
            'booking_url' => Route::has('bookings.create') ? route('bookings.create', ['service' => $s->id]) : '#',
            'wa_url'      => $s->whatsapp_url,
        ];
    });

    $first = $servicesData->first();
@endphp

<div class="catalog-page-bg">
<section class="container py-5">
    {{-- 1. Judul & Filter Kategori --}}
    <div class="text-center mb-4">
        <span class="small text-uppercase fw-bold" style="color: var(--mua-gold); letter-spacing: 2px;">
            MUA HAWZA &bull; Layanan &amp; Harga
        </span>
        <h1 class="font-display fw-bold mt-1 mb-2" style="color: var(--mua-espresso);">
            Temukan Layanan yang Ingin Kamu Cari
        </h1>
        <p class="text-muted small mb-3">
            Geser dan ketuk salah satu kartu paket untuk melihat kumpulan foto dan detailnya di bawah.
        </p>

        <div class="d-flex flex-wrap justify-content-center gap-2">
            <a href="{{ route('services.index') }}"
               class="btn btn-sm rounded-pill px-3 btn-cat {{ $activeCategory ? '' : 'active' }}">
                Semua Paket
            </a>
            @foreach ($categories as $c)
                <a href="{{ route('services.index', ['kategori' => $c]) }}"
                   class="btn btn-sm rounded-pill px-3 btn-cat {{ $activeCategory === $c ? 'active' : '' }}">
                    {{ $c }}
                </a>
            @endforeach
            <a href="#biaya-transport"
               onclick="event.preventDefault(); document.getElementById('biaya-transport').scrollIntoView({ behavior: 'smooth' });"
               class="btn btn-sm rounded-pill px-3"
               style="background: var(--mua-blush); color: var(--mua-espresso); border: 1px solid var(--mua-gold); font-weight: 600;">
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
        {{-- 2. Deretan Card Layanan Bergulir Horizontal --}}
        <div class="position-relative mb-4">
            <button type="button" class="carousel-arrow start-0" id="btnPrevSlide" aria-label="Geser kiri">&lsaquo;</button>

            <div class="carousel-track px-3" id="carouselTrack">
                @foreach ($servicesData as $i => $item)
                    <button type="button"
                            class="service-card-item {{ $i === 0 ? 'active' : '' }}"
                            data-index="{{ $i }}">
                        <div class="card-photo-box {{ $shapes[$i % 3] }} mb-2">
                            @if (!empty($item['photos'][0]))
                                <img src="{{ $item['photos'][0] }}" alt="{{ $item['name'] }}" loading="lazy">
                            @else
                                <div class="h-100 d-flex align-items-center justify-content-center text-white fw-bold font-display fs-4 px-2 text-center">
                                    {{ $item['name'] }}
                                </div>
                            @endif
                            <span class="badge rounded-pill position-absolute bottom-0 start-0 m-2"
                                  style="background: rgba(59, 42, 42, 0.85); color: var(--mua-cream); font-size: 0.65rem;">
                                {{ $item['category'] }}
                            </span>
                        </div>

                        <div class="font-display fw-bold fs-5 mb-1"
                             style="color: var(--mua-espresso); line-height: 1.2; overflow-wrap: break-word;">
                            {{ $item['name'] }}
                        </div>
                        <div class="fw-bold small mt-auto" style="color: var(--mua-rose);">
                            {{ $item['price'] }}
                        </div>
                    </button>
                @endforeach
            </div>

            <button type="button" class="carousel-arrow end-0" id="btnNextSlide" aria-label="Geser kanan">&rsaquo;</button>
        </div>

        {{-- 3. Detail Layanan: Bingkai Foto Espresso (Kiri) + Panel Detail Cream (Kanan) --}}
        <div class="row g-0 align-items-center detail-split-wrap" id="detailLayananBox">
            {{-- Kolom Kiri: Bingkai Espresso Tinggi untuk Kumpulan Foto --}}
            <div class="col-lg-5">
                <div class="detail-photo-stage p-3 p-md-4">
                    <div class="detail-gallery-wrap">
                        <button type="button" class="gallery-nav-btn start-0 ms-2" id="btnPhotoPrev" aria-label="Foto sebelumnya">&lsaquo;</button>

                        <div class="detail-photo-track" id="detailPhotoTrack">
                            @forelse ($first['photos'] as $pIndex => $photoUrl)
                                <div class="detail-photo-slide">
                                    <img src="{{ $photoUrl }}"
                                         data-photo-index="{{ $pIndex }}"
                                         alt="{{ $first['name'] }} - Foto {{ $pIndex + 1 }}"
                                         title="Ketuk untuk memperbesar foto">
                                </div>
                            @empty
                                <div class="detail-photo-slide d-flex align-items-center justify-content-center text-white font-display fs-2">
                                    {{ $first['name'] }}
                                </div>
                            @endforelse
                        </div>

                        <button type="button" class="gallery-nav-btn end-0 me-2" id="btnPhotoNext" aria-label="Foto berikutnya">&rsaquo;</button>

                        <span class="gallery-counter-pill" id="galleryCounter">
                            1 / {{ max(1, count($first['photos'])) }}
                        </span>
                    </div>
                </div>
            </div>

            {{-- Kolom Kanan: Panel Detail Menyatu di Sampingnya --}}
            <div class="col-lg-7">
                <div class="detail-info-card p-4 p-md-5 d-flex flex-column justify-content-center">
                    <div>
                        {{-- Kategori Layanan --}}
                        <span class="badge rounded-pill px-3 py-1.5 mb-2 text-uppercase"
                              style="background: var(--mua-blush); color: var(--mua-espresso); font-size: 0.75rem; letter-spacing: 1px;"
                              id="detailCategory">
                            {{ $first['category'] }}
                        </span>

                        {{-- Nama Layanan --}}
                        <h2 class="font-display fw-bold mb-2" style="color: var(--mua-espresso); font-size: clamp(2.1rem, 3.5vw, 2.85rem); line-height: 1.1;" id="detailName">
                            {{ $first['name'] }}
                        </h2>

                        {{-- Keterangan Harga Mulai Dari & Nominal Harga --}}
                        <div class="d-flex flex-wrap align-items-baseline gap-2 mb-3">
                            <span class="font-display fst-italic" style="font-size: 1.28rem; color: var(--mua-espresso); letter-spacing: 0.3px;">
                                Harga mulai dari
                            </span>
                            <span class="font-display fw-bold" style="color: var(--mua-rose); font-size: 2.15rem; line-height: 1.15;" id="detailPrice">
                                {{ $first['price'] }}
                            </span>
                            <span class="small text-muted">
                                &bull;
                                <a href="#biaya-transport"
                                   onclick="event.preventDefault(); document.getElementById('biaya-transport').scrollIntoView({ behavior: 'smooth' });"
                                   class="fw-semibold text-decoration-none"
                                   style="color: var(--mua-rose); border-bottom: 1px dashed var(--mua-rose);">
                                    Lihat tarif transport &darr;
                                </a>
                            </span>
                        </div>

                        <hr class="my-3" style="border-color: rgba(184, 147, 90, 0.35);">

                        {{-- Deskripsi Detail Layanan --}}
                        <div class="small text-uppercase fw-bold mb-2" style="color: var(--mua-gold); letter-spacing: 1px;">
                            Deskripsi Detail Layanan
                        </div>
                        <p class="text-muted mb-3" style="line-height: 1.85; font-size: 0.96rem; text-align: justify;" id="detailDescription">
                            {{ $first['description'] }}
                        </p>

                        <ul class="list-unstyled small text-muted mb-4 d-grid gap-2">
                            <li><span style="color: var(--mua-gold);">&#10022;</span> Konsultasi <em>look</em> riasan sebelum hari acara</li>
                            <li><span style="color: var(--mua-gold);">&#10022;</span> Tersedia layanan di studio maupun <em>home service</em></li>
                        </ul>

                        {{-- Tombol Amankan Jadwal Booking & Tanya via WhatsApp --}}
                        <div class="d-flex flex-wrap gap-3 pt-1">
                            @if (Route::has('bookings.create'))
                                <a href="{{ $first['booking_url'] }}" id="detailBookingBtn" class="btn btn-mua-primary rounded-pill px-4 py-2.5">
                                    Amankan Jadwal Booking
                                </a>
                            @endif
                            <a href="{{ $first['wa_url'] }}" id="detailWaBtn" target="_blank" rel="noopener noreferrer" class="btn btn-mua-outline rounded-pill px-4 py-2.5">
                                Tanya via WhatsApp
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif

    {{-- 4. Tabel Biaya Transport (Mengambil langsung dari $transportFees di database) --}}
    <div id="biaya-transport" class="mt-5 pt-3" style="scroll-margin-top: 90px;">
        <div class="mx-auto p-4 p-md-5 rounded-4 shadow-sm"
             style="max-width: 820px; background: linear-gradient(180deg, #ffffff 0%, var(--mua-cream) 100%); border: 1.5px solid rgba(184, 147, 90, 0.55);">
            
            {{-- Header dengan Ikon Lokasi --}}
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

            {{-- Tabel Tarif --}}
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
                                    <td class="px-4 text-end fw-bold" style="color: var(--mua-rose);">
                                        {{ $f->fee_formatted }}
                                    </td>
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

{{-- 5. Modal Preview Foto Layar Penuh (Muncul saat foto diketuk) --}}
<div class="modal fade" id="photoPreviewModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content rounded-4 overflow-hidden" style="background: var(--mua-espresso); border: 1.5px solid var(--mua-gold);">
            <div class="modal-header border-0 py-3 px-4 d-flex align-items-center gap-3" style="background: var(--mua-espresso); color: var(--mua-cream);">
                <span class="font-display fw-bold fs-4 me-auto" id="modalServiceTitle">{{ $first['name'] ?? '' }}</span>

                <span class="badge rounded-pill px-3 py-1.5"
                      style="background: rgba(184, 147, 90, 0.2); color: var(--mua-blush); border: 1px solid var(--mua-gold); font-size: 0.78rem;"
                      id="modalPhotoCounter">
                    1 / 1
                </span>

                <button type="button" class="btn-close btn-close-white m-0" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>

            <div class="modal-body p-0 position-relative d-flex align-items-center justify-content-center" style="min-height: 400px; background: rgba(59, 42, 42, 0.95);">
                <button type="button" class="gallery-nav-btn start-0 ms-3" id="btnModalPrev" aria-label="Foto sebelumnya">&lsaquo;</button>

                <img src="" id="modalPreviewImage" alt="Preview foto" style="max-height: 75vh; max-width: 100%; width: auto; object-fit: contain;">

                <button type="button" class="gallery-nav-btn end-0 me-3" id="btnModalNext" aria-label="Foto berikutnya">&rsaquo;</button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const services = @json($servicesData);
    if (!services.length) return;

    const track = document.getElementById('carouselTrack');
    const cards = document.querySelectorAll('.service-card-item');
    const detailBox = document.getElementById('detailLayananBox');
    const photoTrack = document.getElementById('detailPhotoTrack');
    const galleryCounter = document.getElementById('galleryCounter');

    let currentService = services[0];
    let modalPhotoIndex = 0;

    const photoModal = new bootstrap.Modal(document.getElementById('photoPreviewModal'));
    const modalImage = document.getElementById('modalPreviewImage');
    const modalTitle = document.getElementById('modalServiceTitle');
    const modalCounter = document.getElementById('modalPhotoCounter');

    function showModalPhoto(index) {
        const photos = currentService.photos || [];
        if (!photos.length) return;

        modalPhotoIndex = (index + photos.length) % photos.length;
        modalImage.src = photos[modalPhotoIndex];
        modalTitle.textContent = currentService.name;
        modalCounter.textContent = `${modalPhotoIndex + 1} / ${photos.length}`;
    }

    // Ketuk foto di galeri -> buka modal foto besar
    photoTrack.addEventListener('click', function (e) {
        const clickedImg = e.target.closest('img');
        if (!clickedImg) return;

        const idx = Number(clickedImg.dataset.photoIndex || 0);
        showModalPhoto(idx);
        photoModal.show();
    });

    // Tombol panah di dalam modal
    document.getElementById('btnModalPrev')?.addEventListener('click', () => showModalPhoto(modalPhotoIndex - 1));
    document.getElementById('btnModalNext')?.addEventListener('click', () => showModalPhoto(modalPhotoIndex + 1));

    // Update nomor foto saat digulir
    function updateGalleryCounter() {
        const total = (currentService.photos || []).length || 1;
        if (!photoTrack.clientWidth) return;
        const currentSlide = Math.round(photoTrack.scrollLeft / photoTrack.clientWidth) + 1;
        galleryCounter.textContent = `${Math.min(currentSlide, total)} / ${total}`;
    }

    photoTrack.addEventListener('scroll', updateGalleryCounter);

    // Tombol panah geser kumpulan foto
    document.getElementById('btnPhotoPrev')?.addEventListener('click', () => {
        photoTrack.scrollBy({ left: -photoTrack.clientWidth, behavior: 'smooth' });
    });
    document.getElementById('btnPhotoNext')?.addEventListener('click', () => {
        photoTrack.scrollBy({ left: photoTrack.clientWidth, behavior: 'smooth' });
    });

    // Ketuk card layanan -> ganti isi detail + otomatis gulir ke bawah
    cards.forEach(card => {
        card.addEventListener('click', function () {
            const item = services[Number(this.dataset.index)];
            if (!item) return;

            currentService = item;
            cards.forEach(c => c.classList.remove('active'));
            this.classList.add('active');

            document.getElementById('detailCategory').textContent = item.category;
            document.getElementById('detailName').textContent = item.name;
            document.getElementById('detailDescription').textContent = item.description;
            document.getElementById('detailPrice').textContent = item.price;

            const bookingBtn = document.getElementById('detailBookingBtn');
            if (bookingBtn) bookingBtn.href = item.booking_url;
            document.getElementById('detailWaBtn').href = item.wa_url;

            const total = item.photos.length || 1;
            if (item.photos.length > 0) {
                photoTrack.innerHTML = item.photos.map((url, idx) => `
                    <div class="detail-photo-slide">
                        <img src="${url}" data-photo-index="${idx}" alt="${item.name} - Foto ${idx + 1}" title="Ketuk untuk memperbesar foto">
                    </div>
                `).join('');
            } else {
                photoTrack.innerHTML = `
                    <div class="detail-photo-slide d-flex align-items-center justify-content-center text-white font-display fs-2">
                        ${item.name}
                    </div>`;
            }

            photoTrack.scrollTo({ left: 0 });
            galleryCounter.textContent = `1 / ${total}`;

            detailBox.scrollIntoView({ behavior: 'smooth', block: 'start' });
        });
    });

    // Tombol panah geser deretan card di atas
    document.getElementById('btnPrevSlide')?.addEventListener('click', () => {
        track.scrollBy({ left: -240, behavior: 'smooth' });
    });
    document.getElementById('btnNextSlide')?.addEventListener('click', () => {
        track.scrollBy({ left: 240, behavior: 'smooth' });
    });
});
</script>
@endpush