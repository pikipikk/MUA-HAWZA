@extends('layouts.app')

@section('title', 'Layanan & Harga')

@push('styles')
<style>
    .btn-primary {
        --bs-btn-bg: var(--mua-rose); --bs-btn-border-color: var(--mua-rose);
        --bs-btn-hover-bg: #b56d69; --bs-btn-hover-border-color: #b56d69;
        --bs-btn-active-bg: #b56d69; --bs-btn-active-border-color: #b56d69;
    }
    .btn-outline-secondary {  
        --bs-btn-color: rgba(59,42,42,.8); --bs-btn-border-color: var(--mua-blush); --bs-btn-bg: #fff;
        --bs-btn-hover-color: var(--mua-rose); --bs-btn-hover-bg: #fff; --bs-btn-hover-border-color: var(--mua-rose);
        --bs-btn-active-color: var(--mua-rose); --bs-btn-active-bg: #fff; --bs-btn-active-border-color: var(--mua-rose);
    }
    .btn-outline-warning {  
        --bs-btn-color: var(--mua-espresso); --bs-btn-border-color: var(--mua-gold); --bs-btn-bg: #fff;
        --bs-btn-hover-color: #fff; --bs-btn-hover-bg: var(--mua-gold); --bs-btn-hover-border-color: var(--mua-gold);
        --bs-btn-active-color: #fff; --bs-btn-active-bg: var(--mua-gold); --bs-btn-active-border-color: var(--mua-gold);
    }
    .table-dark { --bs-table-bg: var(--mua-espresso); --bs-table-color: var(--mua-blush); --bs-table-border-color: var(--mua-espresso); }
    .text-bg-dark { background-color: var(--mua-espresso) !important; }
    .text-primary { color: var(--mua-rose) !important; }
    .text-warning { color: var(--mua-gold) !important; }
    .badge.text-bg-light { background-color: #fff !important; color: var(--mua-gold) !important; border-color: rgba(184,147,90,.5) !important; }
    .badge.text-bg-success { background-color: rgba(184,147,90,.12) !important; color: var(--mua-gold) !important; border: 1px solid rgba(184,147,90,.4); }
    .card { border-color: var(--mua-blush); }
    .table { --bs-table-hover-bg: rgba(253,244,242,.8); }


    .line-clamp-3 { display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden; }
</style>
@endpush

@section('content')
{{-- Hero --}}
<section class="border-bottom">
    <div class="container py-5 text-center">
        <span class="badge rounded-pill text-bg-light border text-uppercase px-3 py-2">Layanan &amp; Harga</span>
        <h1 class="display-5 fw-bold font-display mt-3">Pilih Paket Makeup untuk Momen Istimewamu</h1>
        <p class="lead text-muted mx-auto mb-0" style="max-width: 672px;">
            Semua harga dalam rupiah. Biaya transport dihitung terpisah sesuai jarak dari lokasi kami.
        </p>
    </div>
</section>

<section class="container py-5">
    {{-- Jangkauan harga --}}
    @if ($minPrice !== null)
        <div class="rounded-4 text-bg-dark p-4 p-sm-5">
            <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-md-between gap-4">
                <div class="d-flex flex-wrap align-items-center gap-4 gap-sm-5">
                    <div>
                        <div class="small text-uppercase text-warning fw-semibold">Mulai dari</div>
                        <div class="fs-2 fw-bold font-display">Rp {{ number_format($minPrice, 0, ',', '.') }}</div>
                    </div>
                    <div>
                        <div class="small text-uppercase text-warning fw-semibold">Hingga</div>
                        <div class="fs-2 fw-bold font-display">Rp {{ number_format($maxPrice, 0, ',', '.') }}</div>
                    </div>
                </div>
                <p class="small text-white-50 mb-0" style="max-width: 384px;">
                    Jangkauan harga seluruh layanan. Harga pasti menyesuaikan paket dan lokasi acara.
                </p>
            </div>
        </div>
    @endif

    {{-- Filter kategori --}}
    <div class="d-flex flex-wrap gap-2 mt-4">
        <a href="{{ route('services.index') }}"
           class="btn btn-sm rounded-pill px-3 {{ $activeCategory ? 'btn-outline-secondary' : 'btn-primary' }}">Semua</a>
        @foreach ($categories as $c)
            <a href="{{ route('services.index', ['kategori' => $c]) }}"
               class="btn btn-sm rounded-pill px-3 {{ $activeCategory === $c ? 'btn-primary' : 'btn-outline-secondary' }}">{{ $c }}</a>
        @endforeach
    </div>

    {{-- Daftar layanan --}}
    <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-3 g-3 g-md-4 mt-1">
        @forelse ($services as $s)
            <div class="col">
                <div class="card h-100 shadow-sm overflow-hidden rounded-4">
                    <a href="{{ route('services.show', $s) }}" class="position-relative d-block" aria-label="Lihat detail {{ $s->name }}">
                        <div class="ratio ratio-4x3 bg-light">
                            @if ($s->image_url)
                                <img src="{{ $s->image_url }}" alt="{{ $s->name }}" loading="lazy" class="object-fit-cover">
                            @else
                                <div class="d-flex align-items-center justify-content-center display-1 fw-bold text-primary font-display" style="opacity:.6;">
                                    {{ strtoupper(substr($s->name, 0, 1)) }}
                                </div>
                            @endif
                        </div>
                        <span class="badge rounded-pill text-bg-light border position-absolute top-0 start-0 m-3 text-uppercase">{{ $s->category }}</span>
                    </a>

                    <div class="card-body d-flex flex-column p-4">
                        <h2 class="h4 fw-bold font-display">
                            <a href="{{ route('services.show', $s) }}" class="text-reset text-decoration-none">{{ $s->name }}</a>
                        </h2>
                        <p class="text-muted small flex-grow-1 line-clamp-3">{{ $s->description }}</p>

                        <div class="fs-3 fw-bold text-primary font-display mt-2">{{ $s->price_formatted }}</div>

                        <div class="d-grid gap-2 mt-3">
                            <a href="{{ route('services.show', $s) }}" class="btn btn-primary rounded-pill">Lihat Detail</a>
                            <a href="{{ $s->whatsapp_url }}" target="_blank" rel="noopener noreferrer"
                               class="btn btn-outline-warning rounded-pill">Tanya via WhatsApp</a>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="border border-2 border-dashed rounded-4 p-5 text-center text-muted" style="border-color: var(--mua-blush) !important;">
                    Belum ada layanan pada kategori ini.
                </div>
            </div>
        @endforelse
    </div>

    {{-- Biaya transport --}}
    <div class="mt-5 pt-3">
        <div class="text-center mb-4">
            <div class="small text-uppercase text-warning fw-semibold">Home service</div>
            <h2 class="display-6 fw-bold font-display">Biaya Transport</h2>
            <p class="text-muted mb-0">Kami datang ke lokasimu. Biaya menyesuaikan jarak dari studio.</p>
        </div>

        <div class="row justify-content-center">
            <div class="col-lg-9">
                <div class="card shadow-sm overflow-hidden rounded-4">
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
                                @forelse ($transportFees as $f)
                                    <tr>
                                        <td class="fw-semibold">{{ $f->area }}</td>
                                        <td class="text-end text-nowrap">
                                            @if ($f->fee > 0)
                                                <span class="fw-semibold text-primary">{{ $f->fee_formatted }}</span>
                                            @else
                                                <span class="badge rounded-pill text-bg-success">Gratis</span>
                                            @endif
                                        </td>
                                        <td class="text-muted">{{ $f->notes ?: '-' }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="text-center text-muted py-5">Belum ada data biaya transport.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection