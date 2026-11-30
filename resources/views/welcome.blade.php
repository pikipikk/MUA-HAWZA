@extends('layouts.app')

@section('title', 'Beranda')

@section('content')
<section class="relative overflow-hidden py-16 sm:py-24 px-4 sm:px-6 lg:px-8">
    <div class="max-w-7xl mx-auto">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
            <div class="lg:col-span-7 space-y-6">
                <span class="inline-flex items-center gap-2 rounded-full border border-[#B8935A]/60 bg-white px-4 py-1.5 text-xs font-semibold uppercase tracking-[0.2em] text-[#B8935A] shadow-sm">
                    MUA HAWZA &bull; Beauty &amp; Bridal Studio
                </span>

                <h1 class="font-display text-5xl sm:text-6xl font-bold leading-[1.08] text-[#3B2A2A]">
                    Keanggunan Alami yang <span class="italic text-[#C9807C]">Memukau</span> di Setiap Acara
                </h1>

                <p class="text-base sm:text-lg leading-relaxed text-[#3B2A2A]/75 max-w-2xl">
                    Dari riasan wisuda yang segar hingga kemewahan akad dan resepsi pengantin, MUA HAWZA menghadirkan sentuhan tata rias personal dengan produk terkurasi dan ketahanan sepanjang hari.
                </p>

                <div class="flex flex-wrap items-center gap-4 pt-2">
                    @if (Route::has('bookings.create'))
                        <a href="{{ route('bookings.create') }}"
                           class="rounded-full bg-[#C9807C] px-7 py-3.5 text-sm font-semibold text-white shadow-sm transition hover:bg-[#b56d69]">
                            Booking Jadwal Sekarang
                        </a>
                    @else
                        <a href="https://wa.me/{{ config('booking.wa_number') }}"
                           target="_blank"
                           rel="noopener noreferrer"
                           class="rounded-full bg-[#C9807C] px-7 py-3.5 text-sm font-semibold text-white shadow-sm transition hover:bg-[#b56d69]">
                            Konsultasi via WhatsApp
                        </a>
                    @endif

                    @if (Route::has('services.index'))
                        <a href="{{ route('services.index') }}"
                           class="rounded-full border border-[#B8935A] bg-white px-7 py-3.5 text-sm font-semibold text-[#3B2A2A] transition hover:bg-[#F2C9C4]/40">
                            Lihat Layanan &amp; Harga
                        </a>
                    @elseif (auth()->check() && auth()->user()->isAdmin())
                        <a href="{{ route('admin.dashboard') }}"
                           class="rounded-full border border-[#B8935A] bg-[#3B2A2A] px-7 py-3.5 text-sm font-semibold text-[#FDF4F2] transition hover:bg-[#B8935A]">
                            Buka Dashboard Admin
                        </a>
                    @else
                        <a href="{{ route('login') }}"
                           class="rounded-full border border-[#B8935A] bg-white px-7 py-3.5 text-sm font-semibold text-[#3B2A2A] transition hover:bg-[#F2C9C4]/40">
                            Masuk ke Akun
                        </a>
                    @endif
                </div>
            </div>

            <div class="lg:col-span-5">
                <div class="relative rounded-3xl border border-[#F2C9C4] bg-white p-6 sm:p-8 shadow-[0_24px_60px_-28px_rgba(59,42,42,0.28)]">
                    <div class="aspect-[4/3] overflow-hidden rounded-2xl bg-[#F2C9C4]/40 border border-[#F2C9C4]">
                        <img src="{{ asset('images/seed/portfolio-1.svg') }}"
                             alt="Portofolio Makeup MUA HAWZA"
                             class="h-full w-full object-cover">
                    </div>

                    <div class="mt-6 grid grid-cols-3 gap-3 text-center">
                        <div class="rounded-2xl bg-[#FDF4F2] p-3 border border-[#F2C9C4]/60">
                            <p class="font-display text-2xl font-bold text-[#3B2A2A]">7+</p>
                            <p class="text-[11px] font-medium text-[#3B2A2A]/70">Paket Makeup</p>
                        </div>
                        <div class="rounded-2xl bg-[#FDF4F2] p-3 border border-[#F2C9C4]/60">
                            <p class="font-display text-2xl font-bold text-[#C9807C]">100%</p>
                            <p class="text-[11px] font-medium text-[#3B2A2A]/70">Produk Original</p>
                        </div>
                        <div class="rounded-2xl bg-[#FDF4F2] p-3 border border-[#F2C9C4]/60">
                            <p class="font-display text-2xl font-bold text-[#B8935A]">Home</p>
                            <p class="text-[11px] font-medium text-[#3B2A2A]/70">Service Ready</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
