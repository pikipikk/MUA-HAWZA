@extends('layouts.app')

@section('title', $service->name)

@section('content')
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-14">
    {{-- Breadcrumb --}}
    <nav class="mb-8 flex flex-wrap items-center gap-2 text-xs font-medium text-[#3B2A2A]/60" aria-label="Breadcrumb">
        <a href="{{ route('home') }}" class="transition hover:text-[#C9807C]">Beranda</a>
        <span>/</span>
        <a href="{{ route('services.index') }}" class="transition hover:text-[#C9807C]">Layanan &amp; Harga</a>
        <span>/</span>
        <span class="text-[#3B2A2A]">{{ $service->name }}</span>
    </nav>

    <div class="grid grid-cols-1 gap-8 lg:grid-cols-12 lg:gap-12">
        {{-- Gambar --}}
        <div class="lg:col-span-6">
            <div class="relative overflow-hidden rounded-3xl border border-[#F2C9C4] bg-[#F2C9C4]/40 shadow-[0_20px_50px_-24px_rgba(59,42,42,0.25)]">
                @if ($service->image_url)
                    <img src="{{ $service->image_url }}" alt="{{ $service->name }}" class="aspect-[4/3] w-full object-cover">
                @else
                    <div class="flex aspect-[4/3] w-full items-center justify-center font-display text-8xl font-bold text-[#C9807C]/60">{{ strtoupper(substr($service->name, 0, 1)) }}</div>
                @endif
                <span class="absolute left-5 top-5 rounded-full border border-[#B8935A]/50 bg-white/90 px-3.5 py-1 text-[11px] font-semibold uppercase tracking-wider text-[#B8935A] backdrop-blur">
                    {{ $service->category }}
                </span>
            </div>
        </div>

        {{-- Detail --}}
        <div class="lg:col-span-6 flex flex-col">
            <span class="text-xs font-semibold uppercase tracking-[0.2em] text-[#B8935A]">{{ $service->category }}</span>
            <h1 class="mt-2 font-display text-4xl sm:text-5xl font-bold leading-tight text-[#3B2A2A]">{{ $service->name }}</h1>

            <p class="mt-5 font-display text-4xl font-bold text-[#C9807C]">{{ $service->price_formatted }}</p>
            <p class="mt-1 text-xs text-[#3B2A2A]/55">Belum termasuk biaya transport. Lihat tabel di bawah.</p>

            <div class="mt-6 border-t border-[#F2C9C4] pt-6">
                <h2 class="text-xs font-semibold uppercase tracking-wider text-[#3B2A2A]">Deskripsi layanan</h2>
                <p class="mt-3 whitespace-pre-line text-sm sm:text-base leading-relaxed text-[#3B2A2A]/75">{{ $service->description ?: 'Belum ada deskripsi untuk layanan ini. Silakan tanyakan detailnya via WhatsApp.' }}</p>
            </div>

            <div class="mt-8 grid gap-3 sm:grid-cols-2">
                @if (Route::has('bookings.create'))
                    <a href="{{ route('bookings.create', ['service' => $service->id]) }}"
                       class="rounded-full bg-[#C9807C] px-6 py-3.5 text-center text-sm font-semibold text-white shadow-sm transition hover:bg-[#b56d69]">
                        Booking layanan ini
                    </a>
                @endif
                <a href="{{ $service->whatsapp_url }}" target="_blank" rel="noopener noreferrer"
                   class="rounded-full border border-[#B8935A] bg-white px-6 py-3.5 text-center text-sm font-semibold text-[#3B2A2A] transition hover:bg-[#B8935A] hover:text-white {{ Route::has('bookings.create') ? '' : 'sm:col-span-2' }}">
                    Tanya via WhatsApp
                </a>
            </div>

            <a href="{{ route('services.index') }}" class="mt-6 inline-flex items-center gap-2 text-sm font-semibold text-[#3B2A2A]/70 transition hover:text-[#C9807C]">
                &larr; Kembali ke semua layanan
            </a>
        </div>
    </div>

    {{-- Biaya transport --}}
    @if ($transportFees->isNotEmpty())
        <div class="mt-16">
            <h2 class="font-display text-3xl font-bold text-[#3B2A2A]">Biaya Transport</h2>
            <p class="mt-1 text-sm text-[#3B2A2A]/70">Tambahan biaya sesuai jarak dari studio ke lokasi acara.</p>

            <div class="mt-5 max-w-3xl overflow-hidden rounded-3xl border border-[#F2C9C4] bg-white shadow-sm">
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="bg-[#3B2A2A] text-[11px] uppercase tracking-wider text-[#F2C9C4]">
                            <tr>
                                <th class="px-6 py-4 font-semibold">Area</th>
                                <th class="px-6 py-4 font-semibold text-right">Biaya</th>
                                <th class="px-6 py-4 font-semibold">Keterangan</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#F2C9C4]/50">
                            @foreach ($transportFees as $f)
                                <tr class="hover:bg-[#FDF4F2]/60 transition">
                                    <td class="px-6 py-4 font-semibold text-[#3B2A2A]">{{ $f->area }}</td>
                                    <td class="px-6 py-4 text-right whitespace-nowrap font-semibold {{ $f->fee > 0 ? 'text-[#C9807C]' : 'text-[#B8935A]' }}">{{ $f->fee_formatted }}</td>
                                    <td class="px-6 py-4 text-[#3B2A2A]/70">{{ $f->notes ?: '-' }}</td>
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
        <div class="mt-16">
            <h2 class="font-display text-3xl font-bold text-[#3B2A2A]">Layanan {{ $service->category }} Lainnya</h2>
            <div class="mt-6 grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($related as $r)
                    <a href="{{ route('services.show', $r) }}"
                       class="group flex flex-col rounded-3xl border border-[#F2C9C4] bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:border-[#C9807C]">
                        <h3 class="font-display text-2xl font-bold text-[#3B2A2A] transition group-hover:text-[#C9807C]">{{ $r->name }}</h3>
                        <p class="mt-2 flex-1 text-sm leading-relaxed text-[#3B2A2A]/70 line-clamp-2">{{ $r->description }}</p>
                        <p class="mt-4 font-display text-2xl font-bold text-[#C9807C]">{{ $r->price_formatted }}</p>
                    </a>
                @endforeach
            </div>
        </div>
    @endif
</section>
@endsection
