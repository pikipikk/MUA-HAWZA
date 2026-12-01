
@extends('layouts.app')

@section('title', 'Riwayat Booking')

@section('content')
<div class="container py-5">

    <div class="text-center mb-5">
        <h1 class="fw-bold">Riwayat Booking</h1>
        <p class="text-muted">Lihat seluruh pemesanan makeup kamu di MUA HAWZA.</p>
    </div>

    @forelse ($bookings as $booking)
        <div class="card border-0 shadow-sm rounded-4 mb-3">
            <div class="card-body p-4">

                <div class="d-flex justify-content-between align-items-start flex-wrap gap-2">
                    <div>
                        <h5 class="fw-bold mb-1">
                            {{ $booking->service?->name ?? 'Layanan Makeup' }}
                        </h5>

                        <small class="text-muted">
                            Booking #{{ $booking->id }}
                        </small>
                    </div>

                    @php
                        $statusStyle = match ($booking->status) {
                            'confirmed' => 'success',
                            'rejected' => 'danger',
                            default => 'warning',
                        };
                    @endphp

                    <span class="badge bg-{{ $statusStyle }}">
                        {{ ucfirst($booking->status) }}
                    </span>
                </div>

                <hr>

                <div class="row g-3">
                    <div class="col-md-6">
                        <small class="text-muted">Nama Pemesan</small>
                        <p class="fw-semibold mb-0">{{ $booking->name }}</p>
                    </div>

                    <div class="col-md-6">
                        <small class="text-muted">Tanggal Acara</small>
                        <p class="fw-semibold mb-0">
                            {{ $booking->event_date->format('d F Y') }}
                        </p>
                    </div>

                    <div class="col-md-6">
                        <small class="text-muted">Jam Acara</small>
                        <p class="fw-semibold mb-0">
                            {{ substr((string) $booking->event_time, 0, 5) }}
                        </p>
                    </div>

                    <div class="col-md-6">
                        <small class="text-muted">Lokasi</small>
                        <p class="fw-semibold mb-0">{{ $booking->location }}</p>
                    </div>
                </div>

                @if ($booking->notes)
                    <div class="mt-3">
                        <small class="text-muted">Catatan</small>
                        <p class="mb-0">{{ $booking->notes }}</p>
                    </div>
                @endif

            </div>
        </div>
    @empty
        <div class="text-center bg-white shadow-sm rounded-4 p-5">
            <h5 class="fw-bold">Belum Ada Booking</h5>
            <p class="text-muted">Kamu belum memiliki riwayat pemesanan makeup.</p>

            <a href="{{ route('bookings.create') }}"
               class="btn text-white"
               style="background-color: #C9807C;">
                Booking Sekarang
            </a>
        </div>
    @endforelse

    <div class="mt-4">
        {{ $bookings->links('pagination::bootstrap-5') }}
    </div>

</div>
@endsection
