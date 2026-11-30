@extends('layouts.app')

@section('title', 'Beranda')

@section('content')
{{-- Pemilik: P3 --}}

{{-- 1. Galeri portofolio (paling atas) --}}
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-10 sm:pt-14">
    <div class="text-center max-w-2xl mx-auto">
        <span class="text-[11px] font-semibold uppercase tracking-[0.25em] text-[#B8935A]">Portofolio</span>
        <h1 class="mt-2 font-display text-4xl sm:text-5xl font-bold text-[#3B2A2A]">Hasil Makeup MUA HAWZA</h1>
        <p class="mt-3 text-sm sm:text-base text-[#3B2A2A]/70">Tata rias halus, tahan lama, dan personal untuk setiap momen spesialmu.</p>
    </div>

    @if ($portfolios->isEmpty())
        <p class="mt-10 text-center text-sm text-[#3B2A2A]/60">Portofolio akan segera hadir.</p>
    @else
        <div class="mt-8 grid grid-cols-2 gap-3 sm:gap-4 md:grid-cols-3 lg:grid-cols-4">
            @foreach ($portfolios as $portfolio)
                <figure class="group relative overflow-hidden rounded-2xl border border-[#F2C9C4] bg-white">
                    <img src="{{ asset($portfolio->image) }}" alt="{{ $portfolio->title }}" loading="lazy"
                         class="aspect-square w-full object-cover transition duration-500 group-hover:scale-105">
                    <figcaption class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-[#3B2A2A]/85 to-transparent px-3 pb-3 pt-10 text-sm font-semibold text-[#FDF4F2]">
                        {{ $portfolio->title }}
                    </figcaption>
                </figure>
            @endforeach
        </div>
    @endif

    @if (Route::has('bookings.create'))
        <div class="mt-8 text-center">
            <a href="{{ route('bookings.create') }}"
               class="inline-flex rounded-full bg-[#C9807C] px-7 py-3 text-sm font-semibold text-white transition hover:bg-[#3B2A2A]">Booking Sekarang</a>
        </div>
    @endif
</section>

{{-- 2. Ringkasan layanan --}}
@if ($services->isNotEmpty())
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-16 sm:mt-20">
    <div class="flex items-end justify-between gap-4">
        <div>
            <span class="text-[11px] font-semibold uppercase tracking-[0.25em] text-[#B8935A]">Layanan</span>
            <h2 class="mt-1 font-display text-3xl sm:text-4xl font-bold">Layanan Kami</h2>
        </div>
        @if (Route::has('services.index'))
            <a href="{{ route('services.index') }}" class="text-sm font-semibold text-[#C9807C] hover:text-[#3B2A2A]">Lihat semua &rarr;</a>
        @endif
    </div>
    <div class="mt-6 grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3">
        @foreach ($services as $service)
            <div class="overflow-hidden rounded-2xl border border-[#F2C9C4] bg-white shadow-sm">
                @if ($service->image)
                    <img src="{{ asset($service->image) }}" alt="{{ $service->name }}" loading="lazy" class="h-44 w-full object-cover">
                @endif
                <div class="p-5">
                    <span class="rounded-full bg-[#F2C9C4]/50 px-3 py-1 text-[11px] font-semibold text-[#3B2A2A]">{{ $service->category }}</span>
                    <h3 class="mt-3 font-display text-xl font-bold">{{ $service->name }}</h3>
                    <p class="mt-1 text-sm font-semibold text-[#B8935A]">Rp {{ number_format($service->price, 0, ',', '.') }}</p>
                </div>
            </div>
        @endforeach
    </div>
</section>
@endif

{{-- 3. Brand yang dipakai --}}
@if ($brands->isNotEmpty())
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-16 sm:mt-20">
    <div class="text-center">
        <span class="text-[11px] font-semibold uppercase tracking-[0.25em] text-[#B8935A]">Produk</span>
        <h2 class="mt-1 font-display text-3xl sm:text-4xl font-bold">Brand yang Kami Pakai</h2>
    </div>
    <div class="mt-6 grid grid-cols-2 gap-4 sm:grid-cols-3 lg:grid-cols-6">
        @foreach ($brands as $brand)
            <div class="flex flex-col items-center rounded-2xl border border-[#F2C9C4] bg-white p-4 text-center">
                @if ($brand->logo)
                    <img src="{{ asset($brand->logo) }}" alt="{{ $brand->name }}" loading="lazy" class="h-16 w-16 object-contain">
                @endif
                <p class="mt-2 text-sm font-semibold">{{ $brand->name }}</p>
                @if ($brand->description)
                    <p class="mt-0.5 text-[11px] text-[#3B2A2A]/60">{{ $brand->description }}</p>
                @endif
            </div>
        @endforeach
    </div>
</section>
@endif

{{-- 4. Potongan testimoni (review-card dari P4) --}}
@if ($reviews->isNotEmpty())
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-16 sm:mt-20">
    <div class="flex items-end justify-between gap-4">
        <div>
            <span class="text-[11px] font-semibold uppercase tracking-[0.25em] text-[#B8935A]">Testimoni</span>
            <h2 class="mt-1 font-display text-3xl sm:text-4xl font-bold">Kata Mereka</h2>
        </div>
        @if (Route::has('reviews.index'))
            <a href="{{ route('reviews.index') }}" class="text-sm font-semibold text-[#C9807C] hover:text-[#3B2A2A]">Semua ulasan &rarr;</a>
        @endif
    </div>
    <div class="mt-6 grid grid-cols-1 gap-5 md:grid-cols-3">
        @foreach ($reviews as $review)
            <div class="rounded-2xl border border-[#F2C9C4] bg-white p-6 shadow-sm">
                <p class="text-[#B8935A]" aria-label="Rating {{ $review->rating }} dari 5">
                    {{ str_repeat('★', (int) $review->rating) }}<span class="text-[#F2C9C4]">{{ str_repeat('★', 5 - (int) $review->rating) }}</span>
                </p>
                <p class="mt-3 text-sm leading-relaxed text-[#3B2A2A]/80">“{{ \Illuminate\Support\Str::limit($review->comment, 140) }}”</p>
                <p class="mt-4 text-sm font-semibold">{{ $review->user_name }}</p>
            </div>
        @endforeach
    </div>
</section>
@endif
@endsection
