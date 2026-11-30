@extends('layouts.admin')

@section('title', 'Detail Booking')
@section('page-title', 'Detail Booking')
@section('page-subtitle', 'Informasi lengkap pesanan pelanggan')

@section('content')
<div class="container-fluid py-3">

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">

            <div class="d-flex justify-content-between align-items-center mb-4">
                <h5 class="fw-bold mb-0">Informasi Booking</h5>

                @if($booking->status === 'confirmed')
                    <span class="badge bg-success">Confirmed</span>
                @elseif($booking->status === 'pending')
                    <span class="badge bg-warning text-dark">Pending</span>
                @else
                    <span class="badge bg-danger">Rejected</span>
                @endif
            </div>

            <div class="row g-4">

                <div class="col-md-6">
                    <div class="text-muted small">Nama Pelanggan</div>
                    <div class="fw-semibold">{{ $booking->name }}</div>
                </div>

                <div class="col-md-6">
                    <div class="text-muted small">Layanan</div>
                    <div class="fw-semibold">
                        {{ $booking->service?->name ?? '-' }}
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="text-muted small">Tanggal Acara</div>
                    <div class="fw-semibold">
                        {{ $booking->event_date->format('d F Y') }}
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="text-muted small">Jam Acara</div>
                    <div class="fw-semibold">
                        {{ substr($booking->event_time, 0, 5) }} WIB
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="text-muted small">Lokasi</div>
                    <div class="fw-semibold">{{ $booking->location }}</div>
                </div>

                <div class="col-md-6">
                    <div class="text-muted small">Akun Pelanggan</div>
                    <div class="fw-semibold">
                        {{ $booking->user?->email ?? 'Booking manual oleh admin' }}
                    </div>
                </div>

                <div class="col-12">
                    <div class="text-muted small">Catatan</div>
                    <div>{{ $booking->notes ?: 'Tidak ada catatan.' }}</div>
                </div>

            </div>

            <hr>

            <h6 class="fw-bold">Ubah Status Booking</h6>

            <form action="{{ route('admin.bookings.status', $booking) }}"
                  method="POST"
                  class="d-flex flex-wrap gap-2">
                @csrf
                @method('PATCH')

                <select name="status" class="form-select" style="max-width: 220px">
                    <option value="pending" @selected($booking->status === 'pending')>Pending</option>
                    <option value="confirmed" @selected($booking->status === 'confirmed')>Confirmed</option>
                    <option value="rejected" @selected($booking->status === 'rejected')>Rejected</option>
                </select>

                <button type="submit" class="btn btn-success">
                    Perbarui Status
                </button>
            </form>

            <hr>

            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('admin.bookings.index') }}"
                   class="btn btn-outline-secondary">
                    Kembali
                </a>

                <a href="{{ route('admin.bookings.edit', $booking) }}"
                   class="btn btn-warning">
                    Edit Booking
                </a>

                <form action="{{ route('admin.bookings.destroy', $booking) }}"
                      method="POST"
                      onsubmit="return confirm('Yakin ingin menghapus booking ini?')">
                    @csrf
                    @method('DELETE')

                    <button class="btn btn-danger">
                        Hapus Booking
                    </button>
                </form>
            </div>

        </div>
    </div>
</div>
@endsection
