@extends('layouts.admin')

@section('title', 'Detail Booking')
@section('page-title', 'Detail Booking')
@section('page-subtitle', 'Yuk, lihat informasi lengkap pesanan 💌')

@push('styles')
<style>
    .detail-page { color: #493638; }
    .detail-welcome {
        background: linear-gradient(120deg, #f6e6e5, #fff8f2);
        border: 1px solid #f0dddd;
        border-radius: 18px;
        padding: 24px;
        margin-bottom: 22px;
    }
    .detail-welcome h4 { font-weight: 750; color: #593d40; }
    .detail-welcome p { color: #856c6d; margin-bottom: 0; }
    .detail-card {
        background: white;
        border: 1px solid #f0e6e4;
        border-radius: 18px;
        padding: 25px;
        box-shadow: 0 4px 18px rgba(87,54,57,.04);
    }
    .detail-heading {
        color: #684950;
        font-size: 16px;
        font-weight: 750;
    }
    .detail-item {
        background: #fffaf9;
        border: 1px solid #f4eae8;
        border-radius: 12px;
        padding: 15px;
        height: 100%;
    }
    .detail-label {
        color: #a28b8c;
        font-size: 12px;
        margin-bottom: 7px;
    }
    .detail-value {
        color: #563f42;
        font-weight: 650;
        font-size: 14px;
        overflow-wrap: anywhere;
    }
    .status-badge {
        display: inline-block;
        border-radius: 30px;
        padding: 7px 14px;
        font-size: 12px;
        font-weight: 700;
    }
    .status-pending { background: #fff3d9; color: #a77520; }
    .status-confirmed { background: #e0f2e7; color: #367c54; }
    .status-rejected { background: #fbe5e5; color: #ad5555; }
    .btn-main {
        background: #98666e;
        color: white;
        border: none;
        border-radius: 10px;
        padding: 10px 18px;
        font-weight: 600;
        text-decoration: none;
    }
    .btn-main:hover { background: #7f5159; color: white; }
    .btn-soft {
        background: white;
        color: #845d64;
        border: 1px solid #e7d4d6;
        border-radius: 10px;
        padding: 10px 16px;
        text-decoration: none;
    }
    .detail-divider { border-color: #f2e9e7; margin: 24px 0; }
    .status-select {
        border: 1px solid #eadedd;
        border-radius: 10px;
        padding: 10px;
        color: #594548;
    }
    @media(max-width:576px) {
        .detail-card { padding: 18px; }
    }
</style>
@endpush

@section('content')
<div class="container-fluid py-3 detail-page">

    <div class="detail-welcome">
        <h4>Detail Pesanan </h4>
        <p>Semua informasi booking pelanggan ada di sini.</p>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            ✨ {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="detail-card">

        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
            <div>
                <h5 class="detail-heading mb-1">Informasi Booking</h5>
                <small class="text-muted">Booking #{{ $booking->id }}</small>
            </div>

            @if($booking->status === 'confirmed')
                <span class="status-badge status-confirmed">✓ Confirmed</span>
            @elseif($booking->status === 'pending')
                <span class="status-badge status-pending">◷ Pending</span>
            @else
                <span class="status-badge status-rejected">✕ Rejected</span>
            @endif
        </div>

        <div class="row g-3">

            <div class="col-md-6">
                <div class="detail-item">
                    <div class="detail-label">👩 Nama Pelanggan</div>
                    <div class="detail-value">{{ $booking->name }}</div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="detail-item">
                    <div class="detail-label">💄 Layanan Makeup</div>
                    <div class="detail-value">{{ $booking->service?->name ?? '-' }}</div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="detail-item">
                    <div class="detail-label">📅 Tanggal Acara</div>
                    <div class="detail-value">
                        {{ $booking->event_date->translatedFormat('d F Y') }}
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="detail-item">
                    <div class="detail-label">🕐 Jam Acara</div>
                    <div class="detail-value">
                        {{ substr($booking->event_time, 0, 5) }} WIB
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="detail-item">
                    <div class="detail-label">📍 Lokasi Acara</div>
                    <div class="detail-value">{{ $booking->location }}</div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="detail-item">
                    <div class="detail-label">👤 Akun Pelanggan</div>
                    <div class="detail-value">
                        {{ $booking->user?->email ?? 'Booking manual oleh admin' }}
                    </div>
                </div>
            </div>

            <div class="col-12">
                <div class="detail-item">
                    <div class="detail-label">📝 Catatan Tambahan</div>
                    <div class="detail-value">
                        {{ $booking->notes ?: 'Tidak ada catatan tambahan.' }}
                    </div>
                </div>
            </div>

        </div>

        <hr class="detail-divider">

        <h6 class="detail-heading mb-3">Kelola Status Booking</h6>

        <form action="{{ route('admin.bookings.status', $booking) }}"
              method="POST"
              class="d-flex flex-wrap gap-2">
            @csrf
            @method('PATCH')

            <select name="status" class="status-select">
                <option value="pending" @selected($booking->status === 'pending')>
                    Pending
                </option>
                <option value="confirmed" @selected($booking->status === 'confirmed')>
                    Confirmed
                </option>
                <option value="rejected" @selected($booking->status === 'rejected')>
                    Rejected
                </option>
            </select>

            <button type="submit" class="btn-main">
                Perbarui Status
            </button>
        </form>

        <hr class="detail-divider">

        <div class="d-flex flex-wrap gap-2">

            <a href="{{ route('admin.bookings.index') }}" class="btn-soft">
                ← Kembali
            </a>

            <a href="{{ route('admin.bookings.edit', $booking) }}" class="btn-main">
                ✏️ Edit Booking
            </a>

            <form action="{{ route('admin.bookings.destroy', $booking) }}"
                  method="POST"
                  onsubmit="return confirm('Yakin ingin menghapus booking ini?')">
                @csrf
                @method('DELETE')

                <button type="submit"
                        class="btn btn-outline-danger"
                        style="border-radius:10px;padding:10px 16px;">
                    🗑️ Hapus Booking
                </button>
            </form>

        </div>

    </div>

</div>
@endsection
