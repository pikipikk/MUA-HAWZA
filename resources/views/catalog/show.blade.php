@extends('layouts.app')

@section('title', $service->name)

@push('styles')
<style>
    .sd-container { max-width: 1280px; padding: 40px 16px; }
    @media (min-width: 576px) { .sd-container { padding: 56px 24px; } }
    @media (min-width: 992px) { .sd-container { padding-left: 32px; padding-right: 32px; } }

    .sd-crumb { display: flex; flex-wrap: wrap; align-items: center; gap: 8px; margin: 0 0 32px; padding: 0; list-style: none; font-size: 12px; font-weight: 500; color: rgba(59,42,42,.6); }
    .sd-crumb a { color: inherit; text-decoration: none; transition: color .2s ease; }
    .sd-crumb a:hover { color: var(--mua-rose); }
    .sd-crumb .is-current { color: var(--mua-espresso); overflow-wrap: anywhere; }

    .sd-figure {
        position: relative; overflow: hidden; border-radius: 24px; background: rgba(242,201,196,.4);
        border: 1px solid var(--mua-blush); box-shadow: 0 20px 50px -24px rgba(59,42,42,.25);
    }
    .sd-img { width: 100%; height: 100%; object-fit: cover; }
    .sd-initial { display: flex; align-items: center; justify-content: center; font-size: clamp(4.5rem, 12vw, 6rem); font-weight: 700; color: rgba(201,128,124,.6); }
    .sd-cat-badge {
        position: absolute; top: 20px; left: 20px; border-radius: 999px; padding: 4px 14px;
        background: rgba(255,255,255,.9); border: 1px solid rgba(184,147,90,.5); color: var(--mua-gold);
        font-size: 11px; font-weight: 600; letter-spacing: .08em; text-transform: uppercase;
        -webkit-backdrop-filter: blur(6px); backdrop-filter: blur(6px);
    }

    .sd-eyebrow { font-size: 12px; font-weight: 600; letter-spacing: .2em; text-transform: uppercase; color: var(--mua-gold); }
    .sd-title { margin: 8px 0 0; font-weight: 700; line-height: 1.15; color: var(--mua-espresso); font-size: clamp(2rem, 5vw + .5rem, 3rem); overflow-wrap: anywhere; }
    .sd-price { margin: 20px 0 0; font-weight: 700; color: var(--mua-rose); font-size: clamp(2rem, 4vw + 1rem, 2.5rem); line-height: 1.15; }
    .sd-note { margin: 4px 0 0; font-size: 12px; color: rgba(59,42,42,.55); }
    .sd-desc-box { margin-top: 24px; padding-top: 24px; border-top: 1px solid var(--mua-blush); }
    .sd-desc-label { margin: 0; font-size: 12px; font-weight: 600; letter-spacing: .08em; text-transform: uppercase; color: var(--mua-espresso); font-family: 'Plus Jakarta Sans', sans-serif; }
    .sd-desc { margin: 12px 0 0; white-space: pre-line; line-height: 1.7; color: rgba(59,42,42,.75); font-size: clamp(.875rem, .5vw + .75rem, 1rem); }

    .sd-actions { display: grid; grid-template-columns: 1fr; gap: 12px; margin-top: 32px; }
    @media (min-width: 576px) { .sd-actions { grid-template-columns: repeat(2, 1fr); } }
    .sd-actions .sd-span-2 { grid-column: 1 / -1; }
    .sd-btn {
        display: block; border-radius: 999px; padding: 14px 24px; text-align: center; text-decoration: none;
        font-size: 14px; font-weight: 600; transition: all .2s ease;
    }
    .sd-btn-primary { background: var(--mua-rose); color: #fff; border: 1px solid var(--mua-rose); box-shadow: 0 1px 3px rgba(0,0,0,.12); }
    .sd-btn-primary:hover { background: #b56d69; border-color: #b56d69; color: #fff; }
    .sd-btn-outline { background: #fff; color: var(--mua-espresso); border: 1px solid var(--mua-gold); }
    .sd-btn-outline:hover { background: var(--mua-gold); color: #fff; }
    .sd-back { display: inline-flex; align-items: center; gap: 8px; margin-top: 24px; font-size: 14px; font-weight: 600; color: rgba(59,42,42,.7); text-decoration: none; transition: color .2s ease; }
    .sd-back:hover { color: var(--mua-rose); }

    .sd-h2 { margin: 0; font-weight: 700; color: var(--mua-espresso); font-size: clamp(1.6rem, 3vw + .75rem, 2rem); line-height: 1.2; }
    .sd-sub { margin: 4px 0 0; font-size: 14px; color: rgba(59,42,42,.7); }

    .sd-table-wrap { max-width: 768px; overflow: hidden; border-radius: 24px; background: #fff; border: 1px solid var(--mua-blush); box-shadow: 0 1px 3px rgba(0,0,0,.08); }
    .sd-table { --bs-table-bg: transparent; --bs-table-hover-bg: rgba(253,244,242,.8); --bs-table-color: var(--mua-espresso); min-width: 520px; font-size: 14px; }
    .sd-table thead th {
        background: var(--mua-espresso); color: var(--mua-blush); border-bottom: 0; padding: 16px 20px;
        font-size: 11px; font-weight: 600; letter-spacing: .08em; text-transform: uppercase;
    }
    .sd-table tbody td { padding: 16px 20px; border-color: rgba(242,201,196,.5); }
    @media (min-width: 576px) { .sd-table thead th, .sd-table tbody td { padding-left: 24px; padding-right: 24px; } }

    /* Layanan terkait */
    .sd-rel {
        display: flex; flex-direction: column; height: 100%; padding: 20px; border-radius: 24px; text-decoration: none;
        background: #fff; border: 1px solid var(--mua-blush); box-shadow: 0 1px 3px rgba(0,0,0,.08);
        transition: transform .25s ease, border-color .25s ease;
    }
    @media (min-width: 576px) { .sd-rel { padding: 24px; } }
    @media (hover: hover) { .sd-rel:hover { transform: translateY(-4px); border-color: var(--mua-rose); } }
    .sd-rel:hover .sd-rel-name { color: var(--mua-rose); }
    .sd-rel-name { margin: 0; font-size: 1.5rem; font-weight: 700; color: var(--mua-espresso); transition: color .2s ease; overflow-wrap: anywhere; }
    .sd-rel-desc {
        flex: 1; margin: 8px 0 0; font-size: 14px; line-height: 1.7; color: rgba(59,42,42,.7);
        display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;
    }
    .sd-rel-price { margin: 16px 0 0; font-size: 1.5rem; font-weight: 700; color: var(--mua-rose); }
</style>
@endpush

@section('content')
<section class="container sd-container">
    {{-- Breadcrumb --}}
    <nav aria-label="Breadcrumb">
        <ol class="sd-crumb">
            <li><a href="{{ route('home') }}">Beranda</a></li>
            <li aria-hidden="true">/</li>
            <li><a href="{{ route('services.index') }}">Layanan &amp; Harga</a></li>
            <li aria-hidden="true">/</li>
            <li class="is-current" aria-current="page">{{ $service->name }}</li>
        </ol>
    </nav>

    <div class="row g-4 g-lg-5">
        {{-- Gambar --}}
        <div class="col-12 col-lg-6">
            <div class="sd-figure">
                <div class="ratio ratio-4x3">
                    @if ($service->image_url)
                        <img src="{{ $service->image_url }}" alt="{{ $service->name }}" class="sd-img">
                    @else
                        <div class="sd-initial font-display">{{ strtoupper(substr($service->name, 0, 1)) }}</div>
                    @endif
                </div>
                <span class="sd-cat-badge">{{ $service->category }}</span>
            </div>
        </div>

        {{-- Detail --}}
        <div class="col-12 col-lg-6 d-flex flex-column">
            <span class="sd-eyebrow">{{ $service->category }}</span>
            <h1 class="sd-title font-display">{{ $service->name }}</h1>

            <p class="sd-price font-display">{{ $service->price_formatted }}</p>
            <p class="sd-note">Belum termasuk biaya transport. Lihat tabel di bawah.</p>

            <div class="sd-desc-box">
                <h2 class="sd-desc-label">Deskripsi layanan</h2>
                <p class="sd-desc">{{ $service->description ?: 'Belum ada deskripsi untuk layanan ini. Silakan tanyakan detailnya via WhatsApp.' }}</p>
            </div>

            <div class="sd-actions">
                @if (Route::has('bookings.create'))
                    <a href="{{ route('bookings.create', ['service' => $service->id]) }}" class="sd-btn sd-btn-primary">Booking layanan ini</a>
                @endif
                <a href="{{ $service->whatsapp_url }}" target="_blank" rel="noopener noreferrer"
                   class="sd-btn sd-btn-outline {{ Route::has('bookings.create') ? '' : 'sd-span-2' }}">Tanya via WhatsApp</a>
            </div>

            <div>
                <a href="{{ route('services.index') }}" class="sd-back">&larr; Kembali ke semua layanan</a>
            </div>
        </div>
    </div>

    {{-- Biaya transport --}}
    @if ($transportFees->isNotEmpty())
        <div class="mt-5 pt-3">
            <h2 class="sd-h2 font-display">Biaya Transport</h2>
            <p class="sd-sub">Tambahan biaya sesuai jarak dari studio ke lokasi acara.</p>

            <div class="sd-table-wrap mt-3">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0 sd-table">
                        <thead>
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
                                    <td class="text-end text-nowrap fw-semibold" style="color: {{ $f->fee > 0 ? 'var(--mua-rose)' : 'var(--mua-gold)' }};">{{ $f->fee_formatted }}</td>
                                    <td style="color: rgba(59,42,42,.7);">{{ $f->notes ?: '-' }}</td>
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
            <h2 class="sd-h2 font-display">Layanan {{ $service->category }} Lainnya</h2>
            <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-3 g-3 g-md-4 mt-1">
                @foreach ($related as $r)
                    <div class="col">
                        <a href="{{ route('services.show', $r) }}" class="sd-rel">
                            <h3 class="sd-rel-name font-display">{{ $r->name }}</h3>
                            <p class="sd-rel-desc">{{ $r->description }}</p>
                            <p class="sd-rel-price font-display">{{ $r->price_formatted }}</p>
                        </a>
                    </div>
                @endforeach
            </div>
        </div>
    @endif
</section>
@endsection