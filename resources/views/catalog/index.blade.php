@extends('layouts.app')

@section('title', 'Layanan & Harga')

@push('styles')
<style>
    .svc-container { max-width: 1280px; padding-left: 16px; padding-right: 16px; }
    @media (min-width: 576px) { .svc-container { padding-left: 24px; padding-right: 24px; } }
    @media (min-width: 992px) { .svc-container { padding-left: 32px; padding-right: 32px; } }

    .svc-hero { position: relative; overflow: hidden; border-bottom: 1px solid rgba(242,201,196,.7); }
    .svc-blob { position: absolute; border-radius: 50%; pointer-events: none; }
    .svc-blob-1 { top: -80px; right: -64px; width: 256px; height: 256px; background: rgba(242,201,196,.5); filter: blur(48px); }
    .svc-blob-2 { bottom: -96px; left: -40px; width: 224px; height: 224px; background: rgba(184,147,90,.15); filter: blur(48px); }
    .svc-hero-inner { position: relative; padding-top: 56px; padding-bottom: 56px; text-align: center; }
    @media (min-width: 576px) { .svc-hero-inner { padding-top: 80px; padding-bottom: 80px; } }
    .svc-pill {
        display: inline-flex; align-items: center; border-radius: 999px; background: #fff;
        border: 1px solid rgba(184,147,90,.5); color: var(--mua-gold);
        padding: 4px 16px; font-size: 11px; font-weight: 600; letter-spacing: .2em; text-transform: uppercase;
    }
    .svc-title { margin: 20px 0 0; font-weight: 700; line-height: 1.15; color: var(--mua-espresso); font-size: clamp(2rem, 5vw + .5rem, 3rem); }
    .svc-lead { margin: 16px auto 0; max-width: 672px; line-height: 1.7; color: rgba(59,42,42,.7); font-size: clamp(.875rem, 1vw + .7rem, 1rem); }

    .svc-range {
        position: relative; overflow: hidden; border-radius: 24px; color: var(--mua-cream);
        background: var(--mua-espresso); border: 1px solid rgba(184,147,90,.4); padding: 24px 20px;
    }
    @media (min-width: 576px) { .svc-range { padding: 28px 40px; } }
    .svc-range-glow { position: absolute; top: -40px; right: -40px; width: 160px; height: 160px; border-radius: 50%; background: rgba(201,128,124,.25); filter: blur(32px); pointer-events: none; }
    .svc-range-body { position: relative; z-index: 1; }
    .svc-eyebrow { margin: 0; font-size: 11px; font-weight: 600; letter-spacing: .2em; text-transform: uppercase; color: var(--mua-gold); }
    .svc-range-price { margin: 4px 0 0; font-weight: 700; color: var(--mua-blush); font-size: clamp(1.6rem, 4vw + .5rem, 2.25rem); line-height: 1.15; }
    .svc-range-line { display: none; width: 40px; height: 1px; background: rgba(184,147,90,.6); }
    @media (min-width: 576px) { .svc-range-line { display: block; } }
    .svc-range-note { margin: 0; max-width: 384px; font-size: 14px; line-height: 1.7; color: rgba(253,244,242,.7); }

    
    .svc-chip {
        display: inline-block; border-radius: 999px; padding: 8px 20px; font-size: 12px; font-weight: 600;
        text-decoration: none; transition: all .2s ease; border: 1px solid var(--mua-blush); background: #fff; color: rgba(59,42,42,.8);
    }
    .svc-chip:hover { border-color: var(--mua-rose); color: var(--mua-rose); }
    .svc-chip.is-active { border-color: var(--mua-rose); background: var(--mua-rose); color: #fff; box-shadow: 0 1px 3px rgba(0,0,0,.12); }
    .svc-chip.is-active:hover { color: #fff; }

   
    .svc-card {
        display: flex; flex-direction: column; height: 100%; overflow: hidden; border-radius: 24px;
        background: #fff; border: 1px solid var(--mua-blush); box-shadow: 0 1px 3px rgba(0,0,0,.08);
        transition: transform .25s ease, box-shadow .25s ease;
    }
    @media (hover: hover) {
        .svc-card:hover { transform: translateY(-4px); box-shadow: 0 20px 40px -24px rgba(59,42,42,.3); }
        .svc-card:hover .svc-img { transform: scale(1.05); }
    }
    .svc-media { position: relative; display: block; overflow: hidden; background: rgba(242,201,196,.4); }
    .svc-img { width: 100%; height: 100%; object-fit: cover; transition: transform .5s ease; }
    .svc-initial { display: flex; align-items: center; justify-content: center; font-size: 4rem; font-weight: 700; color: rgba(201,128,124,.6); }
    .svc-cat {
        position: absolute; top: 16px; left: 16px; border-radius: 999px; padding: 4px 12px;
        background: rgba(255,255,255,.9); border: 1px solid rgba(184,147,90,.5); color: var(--mua-gold);
        font-size: 11px; font-weight: 600; letter-spacing: .08em; text-transform: uppercase;
        -webkit-backdrop-filter: blur(6px); backdrop-filter: blur(6px);
    }
    .svc-body { display: flex; flex-direction: column; flex: 1; padding: 20px; }
    @media (min-width: 576px) { .svc-body { padding: 24px; } }
    .svc-name { margin: 0; font-size: 1.5rem; font-weight: 700; line-height: 1.3; color: var(--mua-espresso); }
    .svc-name a { color: inherit; text-decoration: none; transition: color .2s ease; }
    .svc-name a:hover { color: var(--mua-rose); }
    .svc-desc {
        flex: 1; margin: 8px 0 0; font-size: 14px; line-height: 1.7; color: rgba(59,42,42,.7);
        display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden;
    }
    .svc-price { margin: 20px 0 0; font-size: 1.75rem; font-weight: 700; color: var(--mua-rose); line-height: 1.2; }
    .svc-btn {
        display: block; border-radius: 999px; padding: 12px 20px; text-align: center; text-decoration: none;
        font-size: 14px; font-weight: 600; transition: all .2s ease;
    }
    .svc-btn-primary { background: var(--mua-rose); color: #fff; border: 1px solid var(--mua-rose); box-shadow: 0 1px 3px rgba(0,0,0,.12); }
    .svc-btn-primary:hover { background: #b56d69; border-color: #b56d69; color: #fff; }
    .svc-btn-outline { background: #fff; color: var(--mua-espresso); border: 1px solid var(--mua-gold); }
    .svc-btn-outline:hover { background: var(--mua-gold); color: #fff; }

    .svc-empty { border-radius: 24px; border: 1px dashed var(--mua-blush); background: #fff; padding: 48px 16px; text-align: center; font-size: 14px; color: rgba(59,42,42,.6); }

    /* Biaya transport */
    .svc-h2 { margin: 8px 0 0; font-weight: 700; color: var(--mua-espresso); font-size: clamp(1.75rem, 3vw + .75rem, 2.25rem); }
    .svc-sub { margin: 8px 0 0; font-size: 14px; color: rgba(59,42,42,.7); }
    .svc-table-wrap { max-width: 768px; overflow: hidden; border-radius: 24px; background: #fff; border: 1px solid var(--mua-blush); box-shadow: 0 1px 3px rgba(0,0,0,.08); }
    .svc-table {
        --bs-table-bg: transparent; --bs-table-hover-bg: rgba(253,244,242,.8);
        --bs-table-color: var(--mua-espresso); min-width: 520px; font-size: 14px;
    }
    .svc-table thead th {
        background: var(--mua-espresso); color: var(--mua-blush); border-bottom: 0;
        font-size: 11px; font-weight: 600; letter-spacing: .08em; text-transform: uppercase; padding: 16px 20px;
    }
    .svc-table tbody td { padding: 16px 20px; border-color: rgba(242,201,196,.5); }
    @media (min-width: 576px) { .svc-table thead th, .svc-table tbody td { padding-left: 24px; padding-right: 24px; } }
    .svc-free {
        display: inline-flex; border-radius: 999px; padding: 4px 12px; font-size: 12px; font-weight: 600;
        color: var(--mua-gold); background: rgba(184,147,90,.1); border: 1px solid rgba(184,147,90,.4);
    }
</style>
@endpush

@section('content')
{{-- Hero --}}
<section class="svc-hero">
    <div class="svc-blob svc-blob-1"></div>
    <div class="svc-blob svc-blob-2"></div>
    <div class="container svc-container svc-hero-inner">
        <span class="svc-pill">Layanan &amp; Harga</span>
        <h1 class="svc-title font-display">Pilih Paket Makeup untuk Momen Istimewamu</h1>
        <p class="svc-lead">Semua harga dalam rupiah. Biaya transport dihitung terpisah sesuai jarak dari lokasi kami.</p>
    </div>
</section>

<section class="container svc-container py-5">
    {{-- Jangkauan harga --}}
    @if ($minPrice !== null)
        <div class="svc-range">
            <div class="svc-range-glow"></div>
            <div class="svc-range-body d-flex flex-column flex-md-row align-items-md-center justify-content-md-between gap-4">
                <div class="d-flex flex-wrap align-items-center gap-4 gap-sm-5">
                    <div>
                        <p class="svc-eyebrow">Mulai dari</p>
                        <p class="svc-range-price font-display">Rp {{ number_format($minPrice, 0, ',', '.') }}</p>
                    </div>
                    <span class="svc-range-line"></span>
                    <div>
                        <p class="svc-eyebrow">Hingga</p>
                        <p class="svc-range-price font-display">Rp {{ number_format($maxPrice, 0, ',', '.') }}</p>
                    </div>
                </div>
                <p class="svc-range-note">Jangkauan harga seluruh layanan. Harga pasti menyesuaikan paket dan lokasi acara.</p>
            </div>
        </div>
    @endif

    {{-- Filter kategori --}}
    <div class="d-flex flex-wrap align-items-center gap-2 mt-4 mt-md-5">
        <a href="{{ route('services.index') }}" class="svc-chip {{ $activeCategory ? '' : 'is-active' }}">Semua</a>
        @foreach ($categories as $c)
            <a href="{{ route('services.index', ['kategori' => $c]) }}"
               class="svc-chip {{ $activeCategory === $c ? 'is-active' : '' }}">{{ $c }}</a>
        @endforeach
    </div>

    {{-- Daftar layanan --}}
    <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-3 g-3 g-md-4 mt-1">
        @forelse ($services as $s)
            <div class="col">
                <article class="svc-card">
                    <a href="{{ route('services.show', $s) }}" class="svc-media" aria-label="Lihat detail {{ $s->name }}">
                        <div class="ratio ratio-4x3">
                            @if ($s->image_url)
                                <img src="{{ $s->image_url }}" alt="{{ $s->name }}" loading="lazy" class="svc-img">
                            @else
                                <div class="svc-initial font-display">{{ strtoupper(substr($s->name, 0, 1)) }}</div>
                            @endif
                        </div>
                        <span class="svc-cat">{{ $s->category }}</span>
                    </a>

                    <div class="svc-body">
                        <h2 class="svc-name font-display">
                            <a href="{{ route('services.show', $s) }}">{{ $s->name }}</a>
                        </h2>
                        <p class="svc-desc">{{ $s->description }}</p>

                        <p class="svc-price font-display">{{ $s->price_formatted }}</p>

                        <div class="d-grid gap-2 mt-4">
                            <a href="{{ route('services.show', $s) }}" class="svc-btn svc-btn-primary">Lihat Detail</a>
                            <a href="{{ $s->whatsapp_url }}" target="_blank" rel="noopener noreferrer" class="svc-btn svc-btn-outline">Tanya via WhatsApp</a>
                        </div>
                    </div>
                </article>
            </div>
        @empty
            <div class="col-12">
                <div class="svc-empty">Belum ada layanan pada kategori ini.</div>
            </div>
        @endforelse
    </div>

    {{-- Biaya transport --}}
    <div class="mt-5 pt-3 pt-md-5">
        <div class="text-center">
            <span class="svc-eyebrow">Home service</span>
            <h2 class="svc-h2 font-display">Biaya Transport</h2>
            <p class="svc-sub">Kami datang ke lokasimu. Biaya menyesuaikan jarak dari studio.</p>
        </div>

        <div class="svc-table-wrap mx-auto mt-4">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 svc-table">
                    <thead>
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
                                        <span class="fw-semibold" style="color: var(--mua-rose);">{{ $f->fee_formatted }}</span>
                                    @else
                                        <span class="svc-free">Gratis</span>
                                    @endif
                                </td>
                                <td style="color: rgba(59,42,42,.7);">{{ $f->notes ?: '-' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="text-center py-5" style="color: rgba(59,42,42,.6);">Belum ada data biaya transport.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>
@endsection