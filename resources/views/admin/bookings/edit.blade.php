@extends('layouts.admin')

@section('title', 'Edit Booking')
@section('page-title', 'Edit Booking')
@section('page-subtitle', 'Perbarui detail pesanan pelanggan ✨')

@push('styles')
<style>
    .booking-form-page { color: #493638; }
    .form-welcome {
        background: linear-gradient(120deg, #f6e6e5, #fff8f2);
        border: 1px solid #f0dddd;
        border-radius: 18px;
        padding: 24px;
        margin-bottom: 22px;
    }
    .form-welcome h4 { font-weight: 750; color: #593d40; }
    .form-welcome p { color: #856c6d; margin-bottom: 0; }
    .form-card {
        background: white;
        border: 1px solid #f0e6e4;
        border-radius: 18px;
        padding: 25px;
        box-shadow: 0 4px 18px rgba(87,54,57,.04);
    }
    .form-section-title {
        color: #684950;
        font-weight: 750;
        font-size: 16px;
        margin-bottom: 18px;
    }
    .form-label {
        color: #60484b;
        font-weight: 600;
        font-size: 13px;
        margin-bottom: 8px;
    }
    .form-control, .form-select {
        border: 1px solid #eadedd;
        border-radius: 10px;
        padding: 11px 13px;
        color: #594548;
    }
    .form-control:focus, .form-select:focus {
        border-color: #bd8790;
        box-shadow: 0 0 0 3px rgba(189,135,144,.12);
    }
    .form-divider { border-color: #f2e9e7; margin: 23px 0; }
    .btn-save {
        background: #98666e;
        color: white;
        border: 0;
        border-radius: 10px;
        padding: 11px 20px;
        font-weight: 600;
    }
    .btn-save:hover { background: #7f5159; color: white; }
    .btn-cancel {
        background: white;
        border: 1px solid #e7d4d6;
        color: #845d64;
        border-radius: 10px;
        padding: 11px 20px;
        text-decoration: none;
    }
    @media(max-width:576px) {
        .form-card { padding: 18px; }
    }
</style>
@endpush

@section('content')
<div class="container-fluid py-3 booking-form-page">

    <div class="form-welcome">
        <h4>Yuk, rapikan detail booking!</h4>
        <p>Silakan ubah informasi pesanan sesuai kebutuhan pelanggan.</p>
    </div>

    @if($errors->any())
        <div class="alert alert-danger rounded-3">
            <strong>Ada informasi yang perlu diperbaiki:</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="form-card">

        <form action="{{ route('admin.bookings.update', $booking) }}" method="POST">
            @csrf
            @method('PUT')

            <h6 class="form-section-title">👩 Informasi Pelanggan</h6>

            <div class="row g-3">

                <div class="col-md-6">
                    <label class="form-label">Nama Pelanggan *</label>
                    <input type="text"
                           name="name"
                           class="form-control @error('name') is-invalid @enderror"
                           value="{{ old('name', $booking->name) }}"
                           required>
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label">Layanan Makeup *</label>
                    <select name="service_id"
                            class="form-select @error('service_id') is-invalid @enderror"
                            required>
                        <option value="">Pilih layanan</option>
                        @foreach($services as $service)
                            <option value="{{ $service->id }}"
                                @selected(old('service_id', $booking->service_id) == $service->id)>
                                {{ $service->name }} - {{ $service->price_formatted }}
                            </option>
                        @endforeach
                    </select>
                    @error('service_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

            </div>

            <hr class="form-divider">

            <h6 class="form-section-title">📅 Jadwal Acara</h6>

            <div class="row g-3">

                <div class="col-md-6">
                    <label class="form-label">Tanggal Acara *</label>
                    <input type="date"
                           name="event_date"
                           class="form-control"
                           value="{{ old('event_date', $booking->event_date->format('Y-m-d')) }}"
                           required>
                    @error('event_date')
                        <div class="text-danger small">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label">Jam Acara *</label>
                    <input type="time"
                           name="event_time"
                           class="form-control"
                           value="{{ old('event_time', substr($booking->event_time, 0, 5)) }}"
                           required>
                    @error('event_time')
                        <div class="text-danger small">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-12">
                    <label class="form-label">Lokasi Acara *</label>
                    <input type="text"
                           name="location"
                           class="form-control"
                           value="{{ old('location', $booking->location) }}"
                           required>
                    @error('location')
                        <div class="text-danger small">{{ $message }}</div>
                    @enderror
                </div>

            </div>

            <hr class="form-divider">

            <h6 class="form-section-title">📝 Catatan dan Status</h6>

            <div class="mb-3">
                <label class="form-label">Catatan Tambahan</label>
                <textarea name="notes" rows="3" class="form-control">{{ old('notes', $booking->notes) }}</textarea>
            </div>

            <div class="mb-3" style="max-width:350px;">
                <label class="form-label">Status Booking</label>
                <select name="status" class="form-select">
                    <option value="pending" @selected(old('status', $booking->status) === 'pending')>Pending</option>
                    <option value="confirmed" @selected(old('status', $booking->status) === 'confirmed')>Confirmed</option>
                    <option value="rejected" @selected(old('status', $booking->status) === 'rejected')>Rejected</option>
                </select>
            </div>

            <div class="d-flex flex-wrap gap-2 mt-4">
                <button type="submit" class="btn-save">
                    💾 Simpan Perubahan
                </button>

                <a href="{{ route('admin.bookings.show', $booking) }}" class="btn-cancel">
                    Batal
                </a>
            </div>

        </form>

    </div>
</div>
@endsection
