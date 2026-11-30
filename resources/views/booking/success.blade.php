
@extends('layouts.app')

@section('title', 'Booking Berhasil')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-7">

            <div class="card border-0 shadow rounded-4 text-center p-4 p-md-5">

                <div class="mb-3">
                    <div class="rounded-circle d-inline-flex align-items-center justify-content-center"
                         style="width: 80px; height: 80px; background: #e8f5e9;">
                        <span class="text-success fs-1">✓</span>
                    </div>
                </div>

                <h2 class="fw-bold">Booking Berhasil!</h2>

                <p class="text-muted">
                    Terima kasih telah memilih layanan MUA HAWZA.
                    Pesanan kamu sudah tersimpan.
                </p>

                <div class="bg-light rounded-4 p-4 text-start my-4">
                    <h5 class="fw-bold mb-3">Detail Pemesanan</h5>

                    <p>Nama: <strong>{{ $booking->name }}</strong></p>
                    <p>Layanan: <strong>{{ $booking->service->name }}</strong></p>
                    <p>Tanggal: <strong>{{ $booking->event_date->format('d F Y') }}</strong></p>
                    <p>Jam: <strong>{{ substr((string) $booking->event_time, 0, 5) }}</strong></p>
                    <p>Lokasi: <strong>{{ $booking->location }}</strong></p>
                    <p class="mb-0">
                        Status:
                        <span class="badge bg-warning text-dark">Pending</span>
                    </p>
                </div>

                <p class="text-muted">
                    Kamu akan diarahkan ke WhatsApp admin untuk konfirmasi booking.
                </p>

                <a href="{{ $whatsappUrl }}"
                   class="btn btn-success btn-lg rounded-3"
                   target="_blank"
                   rel="noopener noreferrer">
                    Lanjutkan ke WhatsApp
                </a>

                <a href="{{ route('bookings.index') }}"
                   class="btn btn-outline-secondary mt-3">
                    Lihat Riwayat Booking
                </a>

                <small class="text-muted mt-3">
                    WhatsApp akan terbuka otomatis dalam beberapa detik.
                </small>

            </div>

        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const whatsappUrl = @json($whatsappUrl);

    setTimeout(function () {
        window.location.href = whatsappUrl;
    }, 1800);
</script>
@endpush
