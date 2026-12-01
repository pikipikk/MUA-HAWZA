@extends('layouts.admin')

@section('title', 'Dashboard Admin')
@section('page-title', 'Dashboard Studio')
@section('page-subtitle', 'Ringkasan booking, layanan, dan aktivitas pelanggan MUA HAWZA')

@section('content')
<div class="space-y-8">
    {{-- Welcome Banner --}}
    <div class="rounded-3xl bg-[#3B2A2A] text-[#FDF4F2] p-6 sm:p-8 border border-[#B8935A]/40 shadow-sm relative overflow-hidden">
        <div class="absolute -right-12 -top-12 h-44 w-44 rounded-full bg-[#C9807C]/25 blur-2xl"></div>
        <div class="relative z-10 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6">
            <div>
                <span class="inline-flex items-center gap-2 rounded-full border border-[#B8935A]/50 bg-[#FDF4F2]/10 px-3 py-1 text-[11px] font-semibold uppercase tracking-[0.2em] text-[#F2C9C4]">
                    Ringkasan Hari Ini &bull; {{ now()->translatedFormat('d M Y') }}
                </span>
                <h2 class="mt-3 font-display text-3xl sm:text-4xl font-bold text-[#FDF4F2]">
                    Halo, {{ Auth::user()->name }}
                </h2>
                <p class="mt-1.5 text-sm text-[#FDF4F2]/75 max-w-2xl">
                    Kelola antrean reservasi makeup, pantau jadwal yang sudah terkonfirmasi, dan koordinasikan konfirmasi pelanggan melalui WhatsApp admin.
                </p>
            </div>
            <div class="flex flex-wrap items-center gap-3">
                <a href="https://wa.me/{{ $waNumber }}"
                   target="_blank"
                   rel="noopener noreferrer"
                   class="inline-flex items-center gap-2 rounded-full border border-[#B8935A] bg-[#C9807C] px-5 py-2.5 text-xs font-semibold text-white transition hover:bg-[#B8935A]">
                    <span>WA Admin: +{{ $waNumber }}</span>
                </a>
                @if (Route::has('admin.bookings.index'))
                    <a href="{{ route('admin.bookings.index') }}"
                       class="inline-flex items-center rounded-full border border-[#F2C9C4]/50 bg-[#FDF4F2]/10 px-5 py-2.5 text-xs font-semibold text-[#FDF4F2] transition hover:bg-[#FDF4F2]/20">
                        Kelola Semua Booking
                    </a>
                @endif
            </div>
        </div>
    </div>

    {{-- KPI Cards --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5">
        <div class="rounded-2xl border border-[#F2C9C4] bg-white p-6 shadow-sm">
            <div class="flex items-center justify-between">
                <p class="text-xs font-semibold uppercase tracking-wider text-[#3B2A2A]/60">Menunggu Konfirmasi</p>
                <span class="flex h-9 w-9 items-center justify-center rounded-full bg-[#F2C9C4]/50 text-[#C9807C] font-bold text-sm">!</span>
            </div>
            <p class="mt-3 font-display text-4xl font-bold text-[#3B2A2A]">{{ $stats['pending_bookings'] }}</p>
            <p class="mt-1 text-xs text-[#C9807C] font-medium">Dari total {{ $stats['total_bookings'] }} booking masuk</p>
        </div>

        <div class="rounded-2xl border border-[#F2C9C4] bg-white p-6 shadow-sm">
            <div class="flex items-center justify-between">
                <p class="text-xs font-semibold uppercase tracking-wider text-[#3B2A2A]/60">Booking Terkonfirmasi</p>
                <span class="flex h-9 w-9 items-center justify-center rounded-full bg-[#B8935A]/15 text-[#B8935A] font-bold text-sm">&#10003;</span>
            </div>
            <p class="mt-3 font-display text-4xl font-bold text-[#3B2A2A]">{{ $stats['confirmed_bookings'] }}</p>
            <p class="mt-1 text-xs text-[#B8935A] font-medium">Tampil pada kalender jadwal MUA</p>
        </div>

        <div class="rounded-2xl border border-[#F2C9C4] bg-white p-6 shadow-sm">
            <div class="flex items-center justify-between">
                <p class="text-xs font-semibold uppercase tracking-wider text-[#3B2A2A]/60">Paket Layanan</p>
                <span class="flex h-9 w-9 items-center justify-center rounded-full bg-[#FDF4F2] border border-[#F2C9C4] text-[#3B2A2A] font-bold text-sm">&#9830;</span>
            </div>
            <p class="mt-3 font-display text-4xl font-bold text-[#3B2A2A]">{{ $stats['total_services'] }}</p>
            <p class="mt-1 text-xs text-[#3B2A2A]/65">{{ $stats['total_transport_fees'] }} zona ongkos transport</p>
        </div>

        <div class="rounded-2xl border border-[#F2C9C4] bg-white p-6 shadow-sm">
            <div class="flex items-center justify-between">
                <p class="text-xs font-semibold uppercase tracking-wider text-[#3B2A2A]/60">Pelanggan &amp; Rating</p>
                <span class="flex h-9 w-9 items-center justify-center rounded-full bg-[#B8935A]/15 text-[#B8935A] font-bold text-sm">&#9733;</span>
            </div>
            <p class="mt-3 font-display text-4xl font-bold text-[#3B2A2A]">
                {{ $stats['total_users'] }}
                <span class="text-lg font-sans font-semibold text-[#B8935A]">/ {{ number_format($stats['average_rating'], 1) }}&#9733;</span>
            </p>
            <p class="mt-1 text-xs text-[#3B2A2A]/65">{{ $stats['total_reviews'] }} ulasan &bull; {{ $stats['total_portfolios'] }} portofolio</p>
        </div>
    </div>

    {{-- Main Grid: Recent Bookings + Studio Overview --}}
    <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
        {{-- Recent Bookings Table --}}
        <div class="xl:col-span-2 rounded-3xl border border-[#F2C9C4] bg-white shadow-sm overflow-hidden">
            <div class="px-6 py-5 border-b border-[#F2C9C4]/70 flex items-center justify-between">
                <div>
                    <h3 class="font-display text-2xl font-bold text-[#3B2A2A]">Booking Terbaru</h3>
                    <p class="text-xs text-[#3B2A2A]/60">Daftar permintaan jadwal masuk dari pelanggan maupun input manual</p>
                </div>
                <span class="rounded-full bg-[#FDF4F2] border border-[#F2C9C4] px-3 py-1 text-xs font-semibold text-[#C9807C]">
                    {{ $recentBookings->count() }} Data
                </span>
            </div>

            @if ($recentBookings->isEmpty())
                <div class="p-10 text-center text-sm text-[#3B2A2A]/60">
                    Belum ada data booking tercatat di database.
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="bg-[#FDF4F2] text-[11px] uppercase tracking-wider text-[#3B2A2A]/70">
                            <tr>
                                <th class="px-6 py-3.5 font-semibold">Pemesan</th>
                                <th class="px-6 py-3.5 font-semibold">Layanan</th>
                                <th class="px-6 py-3.5 font-semibold">Tanggal &amp; Jam</th>
                                <th class="px-6 py-3.5 font-semibold">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#F2C9C4]/50">
                            @foreach ($recentBookings as $booking)
                                <tr class="hover:bg-[#FDF4F2]/50 transition">
                                    <td class="px-6 py-4">
                                        <p class="font-semibold text-[#3B2A2A]">{{ $booking->name }}</p>
                                        <p class="text-xs text-[#3B2A2A]/60">{{ $booking->location }}</p>
                                    </td>
                                    <td class="px-6 py-4 text-[#3B2A2A]/85">
                                        {{ $booking->service_name ?? 'Layanan #' . $booking->service_id }}
                                    </td>
                                    <td class="px-6 py-4 text-xs text-[#3B2A2A]/80 whitespace-nowrap">
                                        <span class="font-semibold text-[#3B2A2A]">{{ \Carbon\Carbon::parse($booking->event_date)->format('d M Y') }}</span>
                                        <span class="block text-[#3B2A2A]/60">{{ substr($booking->event_time, 0, 5) }} WIB</span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        @if ($booking->status === 'confirmed')
                                            <span class="inline-flex rounded-full bg-[#B8935A]/15 border border-[#B8935A]/40 px-3 py-1 text-xs font-semibold text-[#B8935A]">
                                                Terkonfirmasi
                                            </span>
                                        @elseif ($booking->status === 'pending')
                                            <span class="inline-flex rounded-full bg-[#F2C9C4]/60 border border-[#C9807C]/40 px-3 py-1 text-xs font-semibold text-[#3B2A2A]">
                                                Menunggu
                                            </span>
                                        @else
                                            <span class="inline-flex rounded-full bg-[#3B2A2A]/10 px-3 py-1 text-xs font-semibold text-[#3B2A2A]/70">
                                                Ditolak
                                            </span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>

        {{-- Right Column: Upcoming Confirmed & Studio Modules --}}
        <div class="space-y-6">
            {{-- Upcoming Confirmed Schedule --}}
            <div class="rounded-3xl border border-[#F2C9C4] bg-white p-6 shadow-sm">
                <h3 class="font-display text-2xl font-bold text-[#3B2A2A]">Jadwal Terkonfirmasi</h3>
                <p class="text-xs text-[#3B2A2A]/60 mb-4">Agenda makeup terdekat yang siap dilaksanakan</p>

                @if ($upcomingSchedules->isEmpty())
                    <p class="text-sm text-[#3B2A2A]/60 py-4">Belum ada agenda terkonfirmasi mendatang.</p>
                @else
                    <div class="space-y-3">
                        @foreach ($upcomingSchedules as $schedule)
                            <div class="rounded-2xl border border-[#F2C9C4]/80 bg-[#FDF4F2]/70 p-3.5">
                                <div class="flex items-center justify-between gap-2">
                                    <span class="text-xs font-bold text-[#C9807C]">
                                        {{ \Carbon\Carbon::parse($schedule->event_date)->format('d M Y') }} &bull; {{ substr($schedule->event_time, 0, 5) }}
                                    </span>
                                    <span class="text-[11px] font-semibold text-[#B8935A]">Confirmed</span>
                                </div>
                                <p class="mt-1 text-sm font-semibold text-[#3B2A2A]">{{ $schedule->name }}</p>
                                <p class="text-xs text-[#3B2A2A]/70">
                                    {{ $schedule->service_name ?? 'Layanan #' . $schedule->service_id }} &bull; {{ $schedule->location }}
                                </p>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            {{-- Studio Data Summary --}}
            <div class="rounded-3xl border border-[#F2C9C4] bg-white p-6 shadow-sm">
                <h3 class="font-display text-xl font-bold text-[#3B2A2A]">Inventaris Konten Studio</h3>
                <div class="mt-4 space-y-2.5 text-sm">
                    <div class="flex items-center justify-between rounded-xl bg-[#FDF4F2] px-4 py-2.5">
                        <span class="text-[#3B2A2A]/80">Foto Portofolio</span>
                        <span class="font-bold text-[#3B2A2A]">{{ $stats['total_portfolios'] }}</span>
                    </div>
                    <div class="flex items-center justify-between rounded-xl bg-[#FDF4F2] px-4 py-2.5">
                        <span class="text-[#3B2A2A]/80">Brand Kosmetik</span>
                        <span class="font-bold text-[#3B2A2A]">{{ $stats['total_brands'] }}</span>
                    </div>
                    <div class="flex items-center justify-between rounded-xl bg-[#FDF4F2] px-4 py-2.5">
                        <span class="text-[#3B2A2A]/80">Zona Ongkos Transport</span>
                        <span class="font-bold text-[#3B2A2A]">{{ $stats['total_transport_fees'] }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
