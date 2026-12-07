@extends('layouts.admin')

@section('title', 'Detail Booking')
@section('page-title', 'Detail Booking')
@section('page-subtitle', 'Informasi lengkap jadwal dan pesanan pelanggan')

@push('styles')
<style>
    .detail-welcome {
        max-width: 860px;
        background: linear-gradient(120deg, #f6e6e5, #fff8f2);
        border: 1px solid #f0dddd;
        border-radius: 20px;
        padding: 22px 28px;
        margin-bottom: 22px;
    }
    .detail-welcome h4 {
        font-family: 'Cormorant Garamond', Georgia, serif;
        font-weight: 700;
        font-size: 1.55rem;
        color: var(--mua-espresso, #3b2a2a);
        margin-bottom: 4px;
    }
    .detail-welcome p {
        font-size: 13.5px;
        color: #7d6d6d;
        margin-bottom: 0;
    }

    .detail-card {
        max-width: 860px;
        border-radius: 20px;
        background: #ffffff;
        border: 1px solid #efe7e3;
        box-shadow: 0 4px 20px rgba(59, 42, 42, 0.04);
        padding: 24px;
    }
    @media (min-width: 576px) {
        .detail-card { padding: 32px 36px; }
    }

    .detail-section-title {
        font-family: 'Cormorant Garamond', Georgia, serif;
        font-weight: 700;
        font-size: 1.45rem;
        color: var(--mua-espresso, #3b2a2a);
        margin-bottom: 2px;
    }
    .detail-section-sub {
        font-size: 13px;
        color: #7d6d6d;
        margin-bottom: 0;
    }
    .detail-divider {
        margin: 28px 0 24px;
        border-top: 1px solid #eee6e2;
    }

    /* Kotak Informasi Item */
    .detail-item {
        background-color: #faf5f0;
        border: 1px solid #ebe2dc;
        border-radius: 14px;
        padding: 14px 18px;
        height: 100%;
    }
    .detail-label {
        font-size: 11px;
        text-transform: uppercase;
        letter-spacing: .07em;
        font-weight: 600;
        color: #7d6d6d;
        margin-bottom: 5px;
    }
    .detail-value {
        font-size: 14.5px;
        font-weight: 600;
        color: var(--mua-espresso, #3b2a2a);
        overflow-wrap: anywhere;
    }

    /* Badge Status */
    .bkg-status    { display:inline-block; border-radius:999px; padding:.3rem .9rem; font-size:.75rem; font-weight:600; white-space:nowrap; }
    .status-pending   { background:#fff5e0; border:1px solid rgba(184,147,90,.45); color:#9e6f1e; }
    .status-confirmed { background:#eaf6ef; border:1px solid rgba(68,132,93,.35); color:#367c54; }
    .status-rejected  { background:rgba(242,201,196,.35); border:1px solid rgba(201,128,124,.55); color:#b35c58; }

    /* Select Status Cepat */
    .status-select {
        border-radius: 10px;
        border: 1px solid #dfd8d4;
        background-color: #ffffff;
        padding: 10px 14px;
        font-size: 14px;
        color: var(--mua-espresso, #3b2a2a);
        min-width: 240px;
        transition: border-color .2s ease, box-shadow .2s ease;
    }
    .status-select:focus {
        border-color: var(--mua-rose, #c9807c);
        box-shadow: 0 0 0 3px rgba(201, 128, 124, 0.16);
        outline: none;
    }

    /* Tombol Aksi Seragam */
    .detail-footer-actions {
        margin-top: 28px;
        padding-top: 22px;
        border-top: 1px solid #eee6e2;
        display: flex;
        flex-wrap: wrap;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
    }
    .btn-mua-cancel {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 999px;
        padding: 10px 24px;
        font-size: 14px;
        font-weight: 600;
        text-decoration: none;
        color: var(--mua-espresso, #3b2a2a);
        background-color: #ffffff;
        border: 1px solid #cfc7c3;
        transition: all .2s ease;
    }
    .btn-mua-cancel:hover {
        background-color: #faf6f4;
        border-color: var(--mua-espresso, #3b2a2a);
        color: var(--mua-espresso, #3b2a2a);
    }
    .btn-mua-save {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 999px;
        padding: 10px 26px;
        font-size: 14px;
        font-weight: 600;
        text-decoration: none;
        color: #ffffff;
        background-color: var(--mua-rose, #c9807c);
        border: 1px solid var(--mua-rose, #c9807c);
        transition: all .2s ease;
    }
    .btn-mua-save:hover,
    .btn-mua-save:active {
        background-color: #b56d69;
        border-color: #b56d69;
        color: #ffffff;
    }
    .btn-mua-danger {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 999px;
        padding: 10px 24px;
        font-size: 14px;
        font-weight: 600;
        background-color: rgba(242, 201, 196, 0.3);
        border: 1px solid rgba(201, 128, 124, 0.6);
        color: var(--mua-rose, #c9807c);
        transition: all .2s ease;
    }
    .btn-mua-danger:hover {
        background-color: var(--mua-rose, #c9807c);
        border-color: var(--mua-rose, #c9807c);
        color: #ffffff;
    }
</style>
@endpush

@section('content')
<div class="detail-welcome">
    <h4>Detail Pesanan 💌</h4>
    <p>Semua informasi jadwal, layanan, dan catatan pelanggan ada di sini.</p>
</div>

@if (session('success'))
    <div class="alert alert-success alert-dismissible fade show rounded-4 border-0 shadow-sm mb-4" style="max-width: 860px;" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
    </div>
@endif

<div class="detail-card">
    {{-- Header Informasi Booking --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 pb-3 mb-4" style="border-bottom: 1px solid #eee6e2;">
        <div>
            <h3 class="detail-section-title">Informasi Booking</h3>
            <p class="detail-section-sub">Kode Pesanan #{{ $booking->id }}</p>
        </div>

        @if ($booking->status === 'confirmed')
            <span class="bkg-status status-confirmed">Confirmed</span>
        @elseif ($booking->status === 'pending')
            <span class="bkg-status status-pending">Pending</span>
        @else
            <span class="bkg-status status-rejected">Rejected</span>
        @endif
    </div>

    {{-- Grid Data Booking --}}
    <div class="row g-3">
        <div class="col-12 col-md-6">
            <div class="detail-item">
                <div class="detail-label">Nama Pelanggan</div>
                <div class="detail-value">{{ $booking->name }}</div>
            </div>
        </div>

        <div class="col-12 col-md-6">
            <div class="detail-item">
                <div class="detail-label">Layanan Makeup</div>
                <div class="detail-value">{{ $booking->service?->name ?? '-' }}</div>
            </div>
        </div>

        <div class="col-12 col-md-6">
            <div class="detail-item">
                <div class="detail-label">Tanggal Acara</div>
                <div class="detail-value">{{ $booking->event_date->translatedFormat('d F Y') }}</div>
            </div>
        </div>

        <div class="col-12 col-md-6">
            <div class="detail-item">
                <div class="detail-label">Jam Acara</div>
                <div class="detail-value">{{ substr($booking->event_time, 0, 5) }} WIB</div>
            </div>
        </div>

        <div class="col-12 col-md-6">
            <div class="detail-item">
                <div class="detail-label">Lokasi Acara</div>
                <div class="detail-value">{{ $booking->location }}</div>
            </div>
        </div>

        <div class="col-12 col-md-6">
            <div class="detail-item">
                <div class="detail-label">Akun Pelanggan</div>
                <div class="detail-value">{{ $booking->user?->email ?? 'Booking manual oleh admin' }}</div>
            </div>
        </div>

        <div class="col-12">
            <div class="detail-item">
                <div class="detail-label">Catatan Tambahan</div>
                <div class="detail-value fw-normal" style="line-height: 1.55;">
                    {{ $booking->notes ?: 'Tidak ada catatan tambahan.' }}
                </div>
            </div>
        </div>
    </div>

    <div class="detail-divider"></div>

    {{-- Pembaruan Status Cepat --}}
    <div class="mb-2">
        <h3 class="detail-section-title">Kelola Status Booking</h3>
        <p class="detail-section-sub mb-3">Ubah status konfirmasi jadwal secara langsung.</p>

        <form action="{{ route('admin.bookings.status', $booking) }}"
              method="POST"
              class="d-flex flex-wrap align-items-center gap-2">
            @csrf
            @method('PATCH')

            <select name="status" class="form-select status-select" style="width: auto;">
                <option value="pending" @selected($booking->status === 'pending')>Pending — Menunggu Konfirmasi</option>
                <option value="confirmed" @selected($booking->status === 'confirmed')>Confirmed — Jadwal Terkonfirmasi</option>
                <option value="rejected" @selected($booking->status === 'rejected')>Rejected — Ditolak</option>
            </select>

            <button type="submit" class="btn btn-mua-save">
                Perbarui Status
            </button>
        </form>
    </div>

    {{-- Footer Navigasi & Aksi --}}
    <div class="detail-footer-actions">
        <a href="{{ route('admin.bookings.index') }}" class="btn btn-mua-cancel">
            &larr; Kembali
        </a>

        <div class="d-flex flex-wrap gap-2">
            <form action="{{ route('admin.bookings.destroy', $booking) }}"
                  method="POST"
                  onsubmit="return confirm('Yakin ingin menghapus booking atas nama {{ e($booking->name) }}?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-mua-danger">Hapus Booking</button>
            </form>

            <a href="{{ route('admin.bookings.edit', $booking) }}" class="btn btn-mua-save">
                Edit Booking
            </a>
        </div>
    </div>
</div>
@endsection