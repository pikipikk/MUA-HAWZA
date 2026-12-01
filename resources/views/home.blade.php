@extends('layouts.app')

@section('title', 'Beranda')

@section('content')
<div class="container py-5">
    {{-- 1. Header / Hero --}}
    <div class="text-center mx-auto mb-5" style="max-width: 600px;">
        <span class="text-uppercase fw-bold" style="color: var(--mua-gold); letter-spacing: 2px; font-size: 0.8rem;">Portofolio</span>
        <h1 class="mt-2 font-display fw-bold" style="color: var(--mua-espresso);">Hasil Makeup MUA HAWZA</h1>
        <p class="mt-3 text-muted">Tata rias halus, tahan lama, dan personal untuk setiap momen spesialmu.</p>
    </div>

    {{-- Grid Portofolio --}}
    @if ($portfolios->isEmpty())
        <p class="text-center text-muted mt-4">Portofolio akan segera hadir.</p>
    @else
        <div class="row g-4">
            @foreach ($portfolios as $portfolio)
                <div class="col-6 col-md-4 col-lg-3">
                    <figure class="position-relative overflow-hidden rounded-3 border bg-white shadow-sm m-0">
                        <img src="{{ asset($portfolio->image) }}" alt="{{ $portfolio->title }}" loading="lazy"
                             class="w-100 object-fit-cover" style="aspect-ratio: 1/1;">
                        <figcaption class="position-absolute bottom-0 start-0 w-100 text-white p-3 fw-semibold" 
                                    style="background: linear-gradient(to top, rgba(59,42,42,0.9), transparent);">
                            {{ $portfolio->title }}
                        </figcaption>
                    </figure>
                </div>
            @endforeach
        </div>
    @endif

    @if (Route::has('bookings.create'))
        <div class="text-center mt-5">
            <a href="{{ route('bookings.create') }}" class="btn rounded-pill px-4 py-2 fw-semibold text-white" style="background-color: var(--mua-rose); border: none;">
                Booking Sekarang
            </a>
        </div>
    @endif
</div>

{{-- 2. Ringkasan Layanan --}}
@if ($services->isNotEmpty())
<div class="container py-5 mt-4">
    <div class="d-flex justify-content-between align-items-end mb-4">
        <div>
            <span class="text-uppercase fw-bold" style="color: var(--mua-gold); letter-spacing: 2px; font-size: 0.8rem;">Layanan</span>
            <h2 class="mt-1 font-display fw-bold" style="color: var(--mua-espresso);">Layanan Kami</h2>
        </div>
        @if (Route::has('services.index'))
            <a href="{{ route('services.index') }}" class="text-decoration-none fw-semibold" style="color: var(--mua-rose);">Lihat semua &rarr;</a>
        @endif
    </div>
    
    <div class="row g-4">
        @foreach ($services as $service)
            <div class="col-md-6 col-lg-4">
                <div class="card h-100 shadow-sm border rounded-4 overflow-hidden">
                    @if ($service->image)
                        <img src="{{ asset($service->image) }}" alt="{{ $service->name }}" loading="lazy" class="card-img-top object-fit-cover" style="height: 200px;">
                    @endif
                    <div class="card-body p-4">
                        <span class="badge rounded-pill mb-2" style="background-color: var(--mua-blush); color: var(--mua-espresso);">{{ $service->category }}</span>
                        <h3 class="h5 fw-bold mt-2" style="color: var(--mua-espresso);">{{ $service->name }}</h3>
                        <p class="fw-semibold mb-0" style="color: var(--mua-gold);">Rp {{ number_format($service->price, 0, ',', '.') }}</p>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endif

{{-- 3. Brand --}}
@if ($brands->isNotEmpty())
<div class="container py-5 mt-4">
    <div class="text-center mb-4">
        <span class="text-uppercase fw-bold" style="color: var(--mua-gold); letter-spacing: 2px; font-size: 0.8rem;">Produk</span>
        <h2 class="mt-1 font-display fw-bold" style="color: var(--mua-espresso);">Brand yang Kami Pakai</h2>
    </div>
    <div class="row g-3 justify-content-center">
        @foreach ($brands as $brand)
            <div class="col-4 col-md-3 col-lg-2">
                <div class="card h-100 text-center p-3 shadow-sm border rounded-4">
                    @if ($brand->logo)
                        <img src="{{ asset($brand->logo) }}" alt="{{ $brand->name }}" loading="lazy" class="mx-auto mb-2 object-fit-contain" style="height: 60px;">
                    @endif
                    <p class="fw-semibold mb-0 small" style="color: var(--mua-espresso);">{{ $brand->name }}</p>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endif

{{-- 4. Testimoni --}}
@if ($reviews->isNotEmpty())
<div class="container py-5 mt-4 mb-5">
    <div class="d-flex justify-content-between align-items-end mb-4">
        <div>
            <span class="text-uppercase fw-bold" style="color: var(--mua-gold); letter-spacing: 2px; font-size: 0.8rem;">Testimoni</span>
            <h2 class="mt-1 font-display fw-bold" style="color: var(--mua-espresso);">Kata Mereka</h2>
        </div>
        @if (Route::has('reviews.index'))
            <a href="{{ route('reviews.index') }}" class="text-decoration-none fw-semibold" style="color: var(--mua-rose);">Semua ulasan &rarr;</a>
        @endif
    </div>
    <div class="row g-4">
        @foreach ($reviews as $review)
            <div class="col-md-4">
                <div class="card h-100 shadow-sm border rounded-4 p-4">
                    <p class="fs-5 mb-2" style="color: var(--mua-gold);">
                        {{ str_repeat('★', (int) $review->rating) }}<span style="color: var(--mua-blush);">{{ str_repeat('★', 5 - (int) $review->rating) }}</span>
                    </p>
                    <p class="text-muted small mb-3">“{{ \Illuminate\Support\Str::limit($review->comment, 140) }}”</p>
                    <p class="fw-bold mb-0" style="color: var(--mua-espresso);">{{ $review->user_name }}</p>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endif
@endsection