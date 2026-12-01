@extends('layouts.app')

@section('title', $service->name)

@push('styles')
<style>
    
    .btn-primary {
        --bs-btn-bg: var(--mua-rose); --bs-btn-border-color: var(--mua-rose);
        --bs-btn-hover-bg: #b56d69; --bs-btn-hover-border-color: #b56d69;
        --bs-btn-active-bg: #b56d69; --bs-btn-active-border-color: #b56d69;
    }
    .btn-outline-warning {
        --bs-btn-color: var(--mua-espresso); --bs-btn-border-color: var(--mua-gold); --bs-btn-bg: #fff;
        --bs-btn-hover-color: #fff; --bs-btn-hover-bg: var(--mua-gold); --bs-btn-hover-border-color: var(--mua-gold);
        --bs-btn-active-color: #fff; --bs-btn-active-bg: var(--mua-gold); --bs-btn-active-border-color: var(--mua-gold);
    }
    .table-dark { --bs-table-bg: var(--mua-espresso); --bs-table-color: var(--mua-blush); --bs-table-border-color: var(--mua-espresso); }
    .text-primary { color: var(--mua-rose) !important; }
    .text-warning { color: var(--mua-gold) !important; }
    .badge.text-bg-light { background-color: #fff !important; color: var(--mua-gold) !important; border-color: rgba(184,147,90,.5) !important; }
    .card { border-color: var(--mua-blush); }
    .table { --bs-table-hover-bg: rgba(253,244,242,.8); }
    .breadcrumb { --bs-breadcrumb-divider-color: rgba(59,42,42,.4); --bs-breadcrumb-item-active-color: var(--mua-espresso); }
    .breadcrumb a:hover, .link-back:hover, a.card:hover .card-title { color: var(--mua-rose) !important; }

    .line-clamp-2 { display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }
</style>
@endpush

@section('content')
<section class="container py-4 py-md-5">
    {{-- Breadcrumb --}}
    <nav aria-label="Breadcrumb">
        <ol class="breadcrumb small mb-4">
            <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-decoration-none text-muted">Beranda</a></li>
            <li class="breadcrumb-item"><a href="{{ route('services.index') }}" class="text-decoration-none text-muted">Layanan &amp; Harga</a></li>
            <li class="breadcrumb-item active text-break" aria-current="page">{{ $service->name }}</li>
        </ol>
    </nav>

    <div class="row g-4 g-lg-5">
        {{-- Gambar --}}
        <div class="col-12 col-lg-6">
            <div class="position-relative overflow-hidden rounded-4 border shadow bg-light" style="border-color: var(--mua-blush) !important;">
                <div class="ratio ratio-4x3">
                    @if ($service->image_url)
                        <img src="{{ $service->image_url }}" alt="{{ $service->name }}" class="object-fit-cover">
                    @else
                        <div class="d-flex align-items-center justify-content-center display-1 fw-bold text-primary font-display" style="opacity:.6;">
                            {{ strtoupper(substr($service->name, 0, 1)) }}
                        </div>
                    @endif
                </div>
                <span class="badge rounded-pill text-bg-light border position-absolute top-0 start-0 m-3 text-uppercase">{{ $service->category }}</span>
            </div>
        </div>

        {{-- Detail --}}
        <div class="col-12 col-lg-6">
            <div class="small text-uppercase text-warning fw-semibold">{{ $service->category }}</div>
            <h1 class="display-5 fw-bold font-display mt-1 text-break">{{ $service->name }}</h1>

            <div class="display-6 fw-bold text-primary font-display mt-3">{{ $service->price_formatted }}</div>
            <div class="small text-muted">Belum termasuk biaya transport. Lihat tabel di bawah.</div>

            <hr class="my-4">

            <h2 class="small text-uppercase fw-semibold">Deskripsi layanan</h2>
            <p class="text-muted mb-0" style="white-space: pre-line;">{{ $service->description ?: 'Belum ada deskripsi untuk layanan ini. Silakan tanyakan detailnya via WhatsApp.' }}</p>

            <div class="row g-2 mt-4">
                @if (Route::has('bookings.create'))
                    <div class="col-12 col-sm-6">
                        <a href="{{ route('bookings.create', ['service' => $service->id]) }}"
                           class="btn btn-primary btn-lg rounded-pill w-100 fs-6">Booking layanan ini</a>
                    </div>
                @endif
                <div class="col-12 {{ Route::has('bookings.create') ? 'col-sm-6' : '' }}">
                    <a href="{{ $service->whatsapp_url }}" target="_blank" rel="noopener noreferrer"
                       class="btn btn-outline-warning btn-lg rounded-pill w-100 fs-6">Tanya via WhatsApp</a>
                </div>
            </div>

            <a href="{{ route('services.index') }}" class="link-back d-inline-block mt-4 small fw-semibold text-muted text-decoration-none">
                &larr; Kembali ke semua layanan
            </a>
        </div>
    </div>

    {{-- Biaya transport --}}
    @if ($transportFees->isNotEmpty())
        <div class="mt-5 pt-3">
            <h2 class="h2 fw-bold font-display mb-1">Biaya Transport</h2>
            <p class="text-muted small">Tambahan biaya sesuai jarak dari studio ke lokasi acara.</p>

            <div class="card shadow-sm overflow-hidden rounded-4" style="max-width: 768px;">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-dark">
                            <tr>
                                <th scope="col">Area</th>
                                <th scope="col" class="text-end">Biaya</th>
                                <th scope="col">Keterangan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($transportFees as $f)
                                <tr>
                                    <td class="fw-semibold">{{ $f->area }}</td>
                                    <td class="text-end text-nowrap fw-semibold {{ $f->fee > 0 ? 'text-primary' : 'text-warning' }}">{{ $f->fee_formatted }}</td>
                                    <td class="text-muted">{{ $f->notes ?: '-' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    @endif

    {{-- Layanan lain di kategori yang sama --}}
    @if ($related->isNotEmpty())
        <div class="mt-5 pt-3">
            <h2 class="h2 fw-bold font-display">Layanan {{ $service->category }} Lainnya</h2>
            <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-3 g-3 g-md-4 mt-1">
                @foreach ($related as $r)
                    <div class="col">
                        <a href="{{ route('services.show', $r) }}" class="card h-100 shadow-sm rounded-4 text-decoration-none text-reset">
                            <div class="card-body d-flex flex-column p-4">
                                <h3 class="card-title h4 fw-bold font-display text-break">{{ $r->name }}</h3>
                                <p class="text-muted small flex-grow-1 line-clamp-2">{{ $r->description }}</p>
                                <div class="fs-4 fw-bold text-primary font-display mt-2">{{ $r->price_formatted }}</div>
                            </div>
                        </a>
                    </div>
                @endforeach
            </div>
        </div>
    @endif
</section>
@endsection