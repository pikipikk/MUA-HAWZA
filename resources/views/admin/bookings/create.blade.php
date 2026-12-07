@extends('layouts.admin')

@section('title', 'Tambah Booking')
@section('page-title', 'Tambah Booking')
@section('page-subtitle', 'Yuk, catat pesanan makeup baru! 💗')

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
    .form-hint {
        font-size: 12px;
        color: #a38e8f;
        margin-top: 6px;
    }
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
    .required-mark { color: #c46c78; }
    .form-divider { border-color: #f2e9e7; margin: 23px 0; }
    @media(max-width:576px) {
        .form-card { padding: 18px; }
    }
</style>
@endpush

@section('content')
<div class="container-fluid py-3 booking-form-page">

    <div class="form-welcome">
        <h4>Booking baru, semangat baru! 💄</h4>
        <p>Masukkan informasi pelanggan dan jadwal makeup dengan lengkap, ya.</p>
    </div>

    @if($errors->any())
        <div class="alert alert-danger rounded-3">
            <strong>Oops, ada yang perlu diperiksa!</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="form-card">

        <form action="{{ route('admin.bookings.store') }}" method="POST">
            @csrf

            <h6 class="form-section-title">👩 Informasi Pelanggan</h6>

            <div class="row g-3">

                <div class="col-md-6">
                    <label class="form-label">
                        Nama Pelanggan <span class="required-mark">*</span>
                    </label>
                    <input type="text"
                           name="name"
                           class="form-control @error('name') is-invalid @enderror"
                           placeholder="Contoh: Ani Putri"
                           value="{{ old('name') }}"
                           required>
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label">
                        Layanan Makeup <span class="required-mark">*</span>
                    </label>
                    <select name="service_id"
                            class="form-select @error('service_id') is-invalid @enderror"
                            required>
                        <option value="">Pilih layanan makeup</option>
                        @foreach($services as $service)
                            <option value="{{ $service->id }}"
                                @selected(old('service_id') == $service->id)>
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
                    <label class="form-label">
                        Tanggal Acara <span class="required-mark">*</span>
                    </label>
                    <input type="date"
                           name="event_date"
                           class="form-control @error('event_date') is-invalid @enderror"
                           value="{{ old('event_date') }}"
                           required>
                    @error('event_date')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label">
                        Jam Acara <span class="required-mark">*</span>
                    </label>
                    <input type="time"
                           name="event_time"
                           class="form-control @error('event_time') is-invalid @enderror"
                           value="{{ old('event_time') }}"
                           required>
                    @error('event_time')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    <div class="form-hint">Gunakan waktu Indonesia Barat (WIB).</div>
                </div>

                <div class="col-12">
                    <label class="form-label">
                        Lokasi Acara <span class="required-mark">*</span>
                    </label>
                    <input type="text"
                           name="location"
                           class="form-control @error('location') is-invalid @enderror"
                           placeholder="Contoh: Gedung atau alamat acara"
                           value="{{ old('location') }}"
                           required>
                    @error('location')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

            </div>

            <hr class="form-divider">

            <h6 class="form-section-title">📝 Catatan Tambahan</h6>

            <div class="mb-3">
                <textarea name="notes"
                          rows="3"
                          class="form-control"
                          placeholder="Tambahkan permintaan khusus dari pelanggan...">{{ old('notes') }}</textarea>
            </div>

            <div class="mb-3" style="max-width:350px;">
                <label class="form-label">Status Booking</label>
                <select name="status" class="form-select">
                    <option value="pending" @selected(old('status', 'pending') === 'pending')>Pending</option>
                    <option value="confirmed" @selected(old('status') === 'confirmed')>Confirmed</option>
                    <option value="rejected" @selected(old('status') === 'rejected')>Rejected</option>
                </select>
            </div>

            <div class="alert alert-light border rounded-3 small">
                Booking manual ini tidak terhubung dengan akun pelanggan.
            </div>

            <div class="d-flex flex-wrap gap-2 mt-4">
                <button type="submit" class="btn-save">
                    ✨ Simpan Booking
                </button>

                <a href="{{ route('admin.bookings.index') }}" class="btn-cancel">
                    Batal
                </a>
            </div>

        </form>
    </div>
</div>
@endsection
