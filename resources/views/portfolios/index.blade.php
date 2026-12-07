@extends('layouts.app')

@section('title', 'Portofolio — MUA HAWZA')
@section('body_class', 'page-transition-portfolio')

@push('styles')
    @if (file_exists(public_path('css/portfolio-espresso.css')))
        <link rel="stylesheet" href="{{ asset('css/portfolio-espresso.css') }}">
    @endif
@endpush

@section('content')
@php
    $resolvePublicImg = function ($raw, string $fallback = 'images/perpisahanSD.jpg'): string {
        $fallbackUrl = asset($fallback);
        if (!is_string($raw) || trim($raw) === '') {
            return $fallbackUrl;
        }
        $clean = ltrim(trim($raw), '/');
        if (\Illuminate\Support\Str::startsWith($clean, ['http://', 'https://'])) {
            return $clean;
        }
        $storageRel = \Illuminate\Support\Str::startsWith($clean, 'storage/')
            ? substr($clean, strlen('storage/'))
            : $clean;

        if (\Illuminate\Support\Facades\Storage::disk('public')->exists($storageRel)) {
            return asset('storage/' . $storageRel);
        }
        if (file_exists(public_path($clean))) {
            return asset($clean);
        }
        if (file_exists(public_path('images/' . $clean))) {
            return asset('images/' . $clean);
        }
        foreach (['.jpg', '.jpeg', '.png', '.webp'] as $ext) {
            if (file_exists(public_path($clean . $ext))) {
                return asset($clean . $ext);
            }
            if (file_exists(public_path('images/' . $clean . $ext))) {
                return asset('images/' . $clean . $ext);
            }
        }
        return $fallbackUrl;
    };

    $itemsCollection = collect(
        ($portfolios instanceof \Illuminate\Pagination\AbstractPaginator || $portfolios instanceof \Illuminate\Contracts\Pagination\Paginator)
            ? $portfolios->items()
            : ($portfolios ?? [])
    );

    $featuredItems = $itemsCollection->filter(fn ($p) => !empty($p->is_featured))->values();
    if ($featuredItems->isEmpty()) {
        $featuredItems = $itemsCollection->take(6)->values();
    }

    $mapFilterKey = function (string $text): string {
        $lower = strtolower($text);
        if (str_contains($lower, 'adat') || str_contains($lower, 'akad') || str_contains($lower, 'pengantin') || str_contains($lower, 'wedding')) {
            return 'wedding';
        }
        if (str_contains($lower, 'wisuda') || str_contains($lower, 'lamaran') || str_contains($lower, 'graduation')) {
            return 'wisuda';
        }
        return 'party';
    };
@endphp

<div class="espresso-body">
    {{-- Top Soft Hero & Doc Chips --}}
    <section class="top-backdrop-hero py-5 border-bottom border-warm">
        <div class="container">
            <div class="row align-items-end g-4">
                <div class="col-lg-8">
                    <div class="lookbook-eyebrow mb-2">LOOKBOOK &amp; DOKUMENTASI &bull; MUA HAWZA</div>
                    <h1 class="lookbook-title fw-bold mb-3">Galeri Hasil Riasan</h1>
                    <p class="lookbook-subtitle mb-4">
                        Kumpulan dokumentasi riasan pengantin, akad, lamaran, wisuda, busana adat, hingga rias tari &amp; acara yang diracik sesuai karakter wajah dan kebutuhan acaramu.
                    </p>

                    <div class="d-flex flex-wrap gap-4 pt-2">
                        <div>
                            <div class="stat-metric-value">{{ $itemsCollection->count() }}</div>
                            <div class="stat-metric-label">Look Ditampilkan</div>
                        </div>
                        <div>
                            <div class="stat-metric-value">Home Service</div>
                            <div class="stat-metric-label">Datang ke Lokasi Acara</div>
                        </div>
                        <div>
                            <div class="stat-metric-value">Long-Wear</div>
                            <div class="stat-metric-label">Nyaman &amp; Tahan Lama</div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="d-flex flex-column gap-2">
                        @foreach ($featuredItems->take(2) as $doc)
                            @php
                                $docTitle = $doc->title ?? $doc->judul ?? 'Dokumentasi Look';
                                $docCat = $doc->category ?? $doc->kategori ?? 'Makeup';
                                $docImg = $resolvePublicImg($doc->image ?? $doc->photo ?? $doc->thumbnail ?? null);
                                $docPos = $doc->focus_position ?? '50% 25%';
                            @endphp
                            <div class="top-doc-chip rounded-3 p-2 d-flex align-items-center gap-3">
                                <img src="{{ $docImg }}"
                                     alt="{{ $docTitle }}"
                                     class="top-doc-thumb rounded-2 object-top"
                                     style="object-position: {{ $docPos }} !important;"
                                     onerror="this.onerror=null;this.src='{{ asset('images/perpisahanSD.jpg') }}';">
                                <div class="top-doc-text-wrap">
                                    <div class="tiny-tag text-rose fw-bold">{{ $docCat }}</div>
                                    <div class="fw-semibold small text-truncate text-cream">{{ $docTitle }}</div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Swipe Strip --}}
    @if ($featuredItems->isNotEmpty())
        <section class="py-4 border-bottom border-warm">
            <div class="container">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <div>
                        <span class="espresso-pill">Pilihan Unggulan</span>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <button type="button" id="swipePrev" class="swipe-nav-btn" aria-label="Geser ke kiri">&lsaquo;</button>
                        <button type="button" id="swipeNext" class="swipe-nav-btn" aria-label="Geser ke kanan">&rsaquo;</button>
                    </div>
                </div>

                <div id="swipeTrack" class="swipe-track">
                    @foreach ($featuredItems as $item)
                        @php
                            $sTitle = $item->title ?? $item->judul ?? 'Look Riasan';
                            $sCat = $item->category ?? $item->kategori ?? 'Makeup';
                            $sImg = $resolvePublicImg($item->image ?? $item->photo ?? $item->thumbnail ?? null);
                            $sPos = $item->focus_position ?? '50% 25%';
                        @endphp
                        <div class="swipe-card">
                            <div class="swipe-img-wrap">
                                <img src="{{ $sImg }}"
                                     alt="{{ $sTitle }}"
                                     class="object-top"
                                     style="object-position: {{ $sPos }} !important;"
                                     onerror="this.onerror=null;this.src='{{ asset('images/perpisahanSD.jpg') }}';">
                            </div>
                            <div class="p-3">
                                <div class="tiny-tag text-rose fw-bold mb-1">{{ $sCat }}</div>
                                <div class="fw-bold small text-cream text-truncate">{{ $sTitle }}</div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- Filter, Search & Gallery Grid --}}
    <section class="py-5">
        <div class="container">
            <div class="row g-3 align-items-center justify-content-between mb-4">
                <div class="col-lg-8">
                    <ul class="nav nav-pills gap-2 flex-wrap" id="portfolioFilter">
                        <li class="nav-item">
                            <button type="button" class="nav-link rounded-pill px-3 py-2 active" data-filter="all">Semua Look</button>
                        </li>
                        <li class="nav-item">
                            <button type="button" class="nav-link rounded-pill px-3 py-2" data-filter="wedding">Adat &amp; Akad</button>
                        </li>
                        <li class="nav-item">
                            <button type="button" class="nav-link rounded-pill px-3 py-2" data-filter="wisuda">Wisuda &amp; Lamaran</button>
                        </li>
                        <li class="nav-item">
                            <button type="button" class="nav-link rounded-pill px-3 py-2" data-filter="party">Event, Tari &amp; Acara</button>
                        </li>
                    </ul>
                </div>

                <div class="col-lg-4">
                    <input type="search"
                           id="portfolioSearch"
                           class="form-control search-pill-input"
                           placeholder="Cari judul atau kategori look...">
                </div>
            </div>

            @if ($itemsCollection->isEmpty())
                <div class="text-center py-5 rounded-4 border border-warm bg-white">
                    <p class="fw-semibold text-cream mb-1">Belum ada data portofolio.</p>
                    <p class="small text-cream-muted mb-0">Silakan tambahkan look melalui panel admin atau cek kembali nanti.</p>
                </div>
            @else
                <div class="row g-4" id="portfolioGrid">
                    @foreach ($itemsCollection as $portfolio)
                        @php
                            $title = $portfolio->title ?? $portfolio->judul ?? $portfolio->name ?? 'Look Riasan';
                            $category = $portfolio->category ?? $portfolio->kategori ?? 'Makeup Look';
                            $desc = $portfolio->description ?? $portfolio->deskripsi ?? '';
                            $imgUrl = $resolvePublicImg($portfolio->image ?? $portfolio->photo ?? $portfolio->thumbnail ?? $portfolio->image_path ?? null);
                            $focusPos = $portfolio->focus_position ?? '50% 25%';
                            $filterKey = $mapFilterKey($category . ' ' . $title);
                        @endphp
                        <div class="col-12 col-sm-6 col-lg-3 portfolio-item"
                             data-category="{{ $filterKey }}"
                             data-search="{{ strtolower($title . ' ' . $category . ' ' . $desc) }}">
                            <article class="look-card h-100 d-flex flex-column portfolio-trigger"
                                     role="button"
                                     tabindex="0"
                                     data-bs-toggle="modal"
                                     data-bs-target="#portfolioModal"
                                     data-title="{{ $title }}"
                                     data-category="{{ $category }}"
                                     data-description="{{ $desc }}"
                                     data-image="{{ $imgUrl }}">
                                <div class="look-img-wrap position-relative">
                                    <img src="{{ $imgUrl }}"
                                         alt="{{ $title }}"
                                         class="object-top"
                                         style="object-position: {{ $focusPos }} !important;"
                                         onerror="this.onerror=null;this.src='{{ asset('images/perpisahanSD.jpg') }}';">
                                    <span class="look-badge">{{ $category }}</span>
                                </div>
                                <div class="look-card-body d-flex flex-column flex-grow-1 justify-content-between">
                                    <div>
                                        <h2 class="look-card-title">{{ $title }}</h2>
                                        @if (!empty($desc))
                                            <p class="look-card-sub">{{ $desc }}</p>
                                        @endif
                                    </div>
                                </div>
                            </article>
                        </div>
                    @endforeach
                </div>

                <div id="emptyFilterNotice" class="text-center py-5 d-none">
                    <p class="fw-semibold text-cream mb-2">Tidak ada look yang cocok dengan filter atau pencarian.</p>
                    <button type="button" id="resetFilterBtn" class="btn btn-sm btn-outline-cream rounded-pill px-4 py-2">
                        Reset Filter
                    </button>
                </div>

                @if (is_object($portfolios) && method_exists($portfolios, 'links'))
                    <div class="mt-5 d-flex justify-content-center">
                        {{ $portfolios->links() }}
                    </div>
                @endif
            @endif
        </div>
    </section>

    {{-- Keunggulan Section --}}
    <section class="why-choose-section py-5">
        <div class="container">
            <div class="mb-4">
                <div class="why-kicker">Standar Layanan</div>
                <h2 class="why-heading fw-bold mt-1 mb-0">Kenapa Memilih MUA HAWZA</h2>
                <div class="why-divider"></div>
            </div>

            <div class="row g-4">
                <div class="col-md-4">
                    <div class="why-reason-card">
                        <div class="why-icon-circle">&#10022;</div>
                        <h3 class="why-reason-title">Rapi &amp; Tahan Lama</h3>
                        <p class="why-reason-desc">
                            Persiapan kulit dan teknik penguncian riasan disesuaikan agar tetap halus serta nyaman sepanjang acara.
                        </p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="why-reason-card">
                        <div class="why-icon-circle">&#10022;</div>
                        <h3 class="why-reason-title">Home Service Praktis</h3>
                        <p class="why-reason-desc">
                            Layanan datang langsung ke rumah, hotel, atau lokasi acaramu dengan peralatan yang terjaga kebersihannya.
                        </p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="why-reason-card">
                        <div class="why-icon-circle">&#10022;</div>
                        <h3 class="why-reason-title">Konsultasi Look</h3>
                        <p class="why-reason-desc">
                            Diskusi gaya riasan, nuansa busana, dan jadwal terlebih dahulu agar hasil akhir sesuai ekspektasi.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

{{-- Modal Preview Look --}}
<div class="modal fade" id="portfolioModal" tabindex="-1" aria-labelledby="modalPortfolioTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content espresso-modal border-0 rounded-4 overflow-hidden">
            <div class="modal-header border-bottom border-warm">
                <div>
                    <div id="modalPortfolioCat" class="tiny-tag text-rose fw-bold"></div>
                    <h5 class="modal-title fw-bold text-cream mb-0" id="modalPortfolioTitle"></h5>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body p-0">
                <div class="position-relative bg-dark">
                    <img id="modalPortfolioImg" src="" alt="" class="w-100" style="max-height: 70vh; object-fit: contain;">
                    <div class="modal-step-controls">
                        <button type="button" id="modalPrevBtn" class="modal-step-btn" aria-label="Look sebelumnya">&lsaquo;</button>
                        <button type="button" id="modalNextBtn" class="modal-step-btn" aria-label="Look berikutnya">&rsaquo;</button>
                    </div>
                </div>
                <div class="p-4">
                    <p id="modalPortfolioDesc" class="text-cream-muted small mb-3"></p>
                    @if (\Illuminate\Support\Facades\Route::has('bookings.create'))
                        <a href="{{ route('bookings.create') }}" class="btn btn-rose rounded-pill px-4 py-2 small fw-semibold">
                            Booking Jadwal Riasan
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
    @if (file_exists(public_path('js/portfolio-espresso.js')))
        <script src="{{ asset('js/portfolio-espresso.js') }}"></script>
    @endif
@endpush