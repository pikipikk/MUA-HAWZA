@extends('layouts.app')

@section('title', 'Layanan & Harga')

@section('content')
{{-- Hero --}}
<section class="relative overflow-hidden border-b border-[#F2C9C4]/70">
    <div class="absolute -top-20 -right-16 h-64 w-64 rounded-full bg-[#F2C9C4]/50 blur-3xl"></div>
    <div class="absolute -bottom-24 -left-10 h-56 w-56 rounded-full bg-[#B8935A]/15 blur-3xl"></div>
    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14 sm:py-20 text-center">
        <span class="inline-flex items-center rounded-full border border-[#B8935A]/50 bg-white px-4 py-1 text-[11px] font-semibold uppercase tracking-[0.2em] text-[#B8935A]">
            Layanan &amp; Harga
        </span>
        <h1 class="mt-5 font-display text-4xl sm:text-5xl font-bold leading-tight text-[#3B2A2A]">
            Pilih Paket Makeup untuk Momen Istimewamu
        </h1>
        <p class="mt-4 mx-auto max-w-2xl text-sm sm:text-base leading-relaxed text-[#3B2A2A]/70">
            Semua harga dalam rupiah. Biaya transport dihitung terpisah sesuai jarak dari lokasi kami.
        </p>
    </div>
</section>

<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    {{-- Jangkauan harga --}}
    @if ($minPrice !== null)
        <div class="relative overflow-hidden rounded-3xl border border-[#B8935A]/40 bg-[#3B2A2A] px-6 py-7 sm:px-10 text-[#FDF4F2]">
            <div class="absolute -right-10 -top-10 h-40 w-40 rounded-full bg-[#C9807C]/25 blur-2xl"></div>
            <div class="relative z-10 flex flex-col gap-6 md:flex-row md:items-center md:justify-between">
                <div class="flex flex-wrap items-center gap-6 sm:gap-10">
                    <div>
                        <p class="text-[11px] font-semibold uppercase tracking-[0.2em] text-[#B8935A]">Mulai dari</p>
                        <p class="mt-1 font-display text-3xl sm:text-4xl font-bold text-[#F2C9C4]">Rp {{ number_format($minPrice, 0, ',', '.') }}</p>
                    </div>
                    <span class="hidden sm:block h-px w-10 bg-[#B8935A]/60"></span>
                    <div>
                        <p class="text-[11px] font-semibold uppercase tracking-[0.2em] text-[#B8935A]">Hingga</p>
                        <p class="mt-1 font-display text-3xl sm:text-4xl font-bold text-[#F2C9C4]">Rp {{ number_format($maxPrice, 0, ',', '.') }}</p>
                    </div>
                </div>
                <p class="max-w-sm text-sm leading-relaxed text-[#FDF4F2]/70">
                    Jangkauan harga seluruh layanan. Harga pasti menyesuaikan paket dan lokasi acara.
                </p>
            </div>
        </div>
    @endif

    {{-- Filter kategori --}}
    <div class="mt-10 flex flex-wrap items-center gap-2.5">
        <a href="{{ route('services.index') }}"
           class="rounded-full border px-5 py-2 text-xs font-semibold transition {{ $activeCategory ? 'border-[#F2C9C4] bg-white text-[#3B2A2A]/80 hover:border-[#C9807C] hover:text-[#C9807C]' : 'border-[#C9807C] bg-[#C9807C] text-white shadow-sm' }}">
            Semua
        </a>
        @foreach ($categories as $c)
            <a href="{{ route('services.index', ['kategori' => $c]) }}"
               class="rounded-full border px-5 py-2 text-xs font-semibold transition {{ $activeCategory === $c ? 'border-[#C9807C] bg-[#C9807C] text-white shadow-sm' : 'border-[#F2C9C4] bg-white text-[#3B2A2A]/80 hover:border-[#C9807C] hover:text-[#C9807C]' }}">
                {{ $c }}
            </a>
        @endforeach
    </div>

    {{-- Daftar layanan --}}
    <div class="mt-8 grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
        @forelse ($services as $s)
            <article class="group flex flex-col overflow-hidden rounded-3xl border border-[#F2C9C4] bg-white shadow-sm transition hover:-translate-y-1 hover:shadow-[0_20px_40px_-24px_rgba(59,42,42,0.3)]">
                <a href="{{ route('services.show', $s) }}" class="relative block aspect-[4/3] overflow-hidden bg-[#F2C9C4]/40" aria-label="Lihat detail {{ $s->name }}">
                    @if ($s->image_url)
                        <img src="{{ $s->image_url }}" alt="{{ $s->name }}" loading="lazy"
                             class="h-full w-full object-cover transition duration-500 group-hover:scale-105">
                    @else
                        <div class="flex h-full w-full items-center justify-center font-display text-6xl font-bold text-[#C9807C]/60">{{ strtoupper(substr($s->name, 0, 1)) }}</div>
                    @endif
                    <span class="absolute left-4 top-4 rounded-full border border-[#B8935A]/50 bg-white/90 px-3 py-1 text-[11px] font-semibold uppercase tracking-wider text-[#B8935A] backdrop-blur">
                        {{ $s->category }}
                    </span>
                </a>

                <div class="flex flex-1 flex-col p-6">
                    <h2 class="font-display text-2xl font-bold leading-snug text-[#3B2A2A]">
                        <a href="{{ route('services.show', $s) }}" class="transition hover:text-[#C9807C]">{{ $s->name }}</a>
                    </h2>
                    <p class="mt-2 flex-1 text-sm leading-relaxed text-[#3B2A2A]/70 line-clamp-3">{{ $s->description }}</p>

                    <p class="mt-5 font-display text-3xl font-bold text-[#C9807C]">{{ $s->price_formatted }}</p>

                    <div class="mt-5 grid gap-2.5">
                        <a href="{{ route('services.show', $s) }}"
                           class="rounded-full bg-[#C9807C] px-5 py-3 text-center text-sm font-semibold text-white shadow-sm transition hover:bg-[#b56d69]">
                            Lihat Detail
                        </a>
                        <a href="{{ $s->whatsapp_url }}" target="_blank" rel="noopener noreferrer"
                           class="rounded-full border border-[#B8935A] bg-white px-5 py-3 text-center text-sm font-semibold text-[#3B2A2A] transition hover:bg-[#B8935A] hover:text-white">
                            Tanya via WhatsApp
                        </a>
                    </div>
                </div>
            </article>
        @empty
            <div class="col-span-full rounded-3xl border border-dashed border-[#F2C9C4] bg-white p-12 text-center text-sm text-[#3B2A2A]/60">
                Belum ada layanan pada kategori ini.
            </div>
        @endforelse
    </div>

    {{-- Biaya transport --}}
    <div class="mt-20">
        <div class="text-center">
            <span class="text-xs font-semibold uppercase tracking-[0.2em] text-[#B8935A]">Home service</span>
            <h2 class="mt-2 font-display text-3xl sm:text-4xl font-bold text-[#3B2A2A]">Biaya Transport</h2>
            <p class="mt-2 text-sm text-[#3B2A2A]/70">Kami datang ke lokasimu. Biaya menyesuaikan jarak dari studio.</p>
        </div>

        <div class="mx-auto mt-8 max-w-3xl overflow-hidden rounded-3xl border border-[#F2C9C4] bg-white shadow-sm">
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
                        @forelse ($transportFees as $f)
                            <tr class="hover:bg-[#FDF4F2]/60 transition">
                                <td class="px-6 py-4 font-semibold text-[#3B2A2A]">{{ $f->area }}</td>
                                <td class="px-6 py-4 text-right whitespace-nowrap">
                                    @if ($f->fee > 0)
                                        <span class="font-semibold text-[#C9807C]">{{ $f->fee_formatted }}</span>
                                    @else
                                        <span class="inline-flex rounded-full border border-[#B8935A]/40 bg-[#B8935A]/10 px-3 py-1 text-xs font-semibold text-[#B8935A]">Gratis</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-[#3B2A2A]/70">{{ $f->notes ?: '-' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="px-6 py-10 text-center text-[#3B2A2A]/60">Belum ada data biaya transport.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>
@endsection
