@extends('layouts.admin')

@section('title', 'Tambah Booking')
@section('page-title', 'Tambah Booking')
@section('page-subtitle', 'Catat jadwal dan pesanan makeup pelanggan baru')

@push('styles')
<style>
    .booking-form-welcome {
        max-width: 860px;
        background: linear-gradient(120deg, #f6e6e5, #fff8f2);
        border: 1px solid #f0dddd;
        border-radius: 20px;
        padding: 22px 28px;
        margin-bottom: 22px;
    }
    .booking-form-welcome h4 {
        font-family: 'Cormorant Garamond', Georgia, serif;
        font-weight: 700;
        font-size: 1.55rem;
        color: var(--mua-espresso, #3b2a2a);
        margin-bottom: 4px;
    }
    .booking-form-welcome p {
        font-size: 13.5px;
        color: #7d6d6d;
        margin-bottom: 0;
    }

    .booking-form-card {
        max-width: 860px;
        border-radius: 20px;
        background: #ffffff;
        border: 1px solid #efe7e3;
        box-shadow: 0 4px 20px rgba(59, 42, 42, 0.04);
        padding: 24px;
    }
    @media (min-width: 576px) {
        .booking-form-card { padding: 32px 36px; }
    }

    .booking-section-title {
        font-family: 'Cormorant Garamond', Georgia, serif;
        font-weight: 700;
        font-size: 1.45rem;
        color: var(--mua-espresso, #3b2a2a);
        margin-bottom: 4px;
    }
    .booking-section-sub {
        font-size: 13px;
        color: #7d6d6d;
        margin-bottom: 18px;
    }
    .booking-section-divider {
        margin-top: 28px;
        padding-top: 24px;
        border-top: 1px solid #eee6e2;
    }

    .booking-form-card .form-label {
        display: block;
        margin-bottom: 8px;
        font-size: 14px;
        font-weight: 600;
        text-transform: none;
        letter-spacing: 0;
        color: var(--mua-espresso, #3b2a2a);
    }
    .booking-form-card .label-opt {
        font-weight: 500;
        color: #7d6d6d;
    }

    .booking-form-card .form-control,
    .booking-form-card .form-select {
        border-radius: 10px;
        border: 1px solid #dfd8d4;
        background-color: #ffffff;
        padding: 11px 14px;
        font-size: 14px;
        color: var(--mua-espresso, #3b2a2a);
        transition: border-color .2s ease, box-shadow .2s ease;
    }
    .booking-form-card .form-control::placeholder {
        color: #a69999;
    }
    .booking-form-card .form-control:focus,
    .booking-form-card .form-select:focus {
        background-color: #ffffff;
        border-color: var(--mua-rose, #c9807c);
        box-shadow: 0 0 0 3px rgba(201, 128, 124, 0.16);
    }
    .booking-form-card .form-text {
        font-size: 12px;
        color: #7d6d6d;
        margin-top: 6px;
    }

    /* Kotak Info Lembut */
    .mua-soft-box {
        background-color: #faf5f0;
        border: 1px solid #ebe2dc;
        border-radius: 14px;
        padding: 12px 16px;
        font-size: 13px;
        color: #6b5a5a;
    }

    /* Footer Tombol Rata Kanan */
    .booking-footer-actions {
        margin-top: 28px;
        padding-top: 22px;
        border-top: 1px solid #eee6e2;
        display: flex;
        flex-wrap: wrap;
        justify-content: flex-end;
        align-items: center;
        gap: 12px;
    }
    .btn-mua-cancel {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 999px;
        padding: 10px 26px;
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
        padding: 10px 28px;
        font-size: 14px;
        font-weight: 600;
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
</style>
@endpush

@section('content')
<div class="booking-form-welcome">
    <h4>Booking baru, semangat baru! 💄</h4>
    <p>Masukkan informasi pelanggan dan jadwal makeup dengan lengkap, ya.</p>
</div>

@if ($errors->any())
    <div class="alert alert-danger rounded-4 border-0 shadow-sm mb-4" style="max-width: 860px;">
        <div class="fw-semibold mb-1">Periksa kembali inputan berikut:</div>
        <ul class="mb-0 small">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('admin.bookings.store') }}" method="POST" class="booking-form-card">
    @csrf

    {{-- Bagian 1: Informasi Pelanggan --}}
    <h3 class="booking-section-title">Informasi Pelanggan</h3>
    <p class="booking-section-sub">Masukkan nama pelanggan beserta paket layanan riasan yang dipesan.</p>

    <div class="row g-3 g-md-4">
        <div class="col-12 col-md-6">
            <label for="name" class="form-label">Nama Pelanggan</label>
            <input type="text"
                   id="name"
                   name="name"
                   class="form-control @error('name') is-invalid @enderror"
                   placeholder="Contoh: Ani Putri"
                   value="{{ old('name') }}"
                   required>
            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="col-12 col-md-6">
            <label for="service_id" class="form-label">Layanan Makeup</label>
            <select id="service_id"
                    name="service_id"
                    class="form-select @error('service_id') is-invalid @enderror"
                    required>
                <option value="">Pilih layanan makeup</option>
                @foreach ($services as $service)
                    <option value="{{ $service->id }}" @selected(old('service_id') == $service->id)>
                        {{ $service->name }} - {{ $service->price_formatted }}
                    </option>
                @endforeach
            </select>
            @error('service_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
    </div>

    {{-- Bagian 2: Jadwal Acara --}}
    <div class="booking-section-divider">
        <h3 class="booking-section-title">Jadwal &amp; Lokasi Acara</h3>
        <p class="booking-section-sub">Tentukan tanggal, jam mulai riasan, serta alamat lengkap acara.</p>

        <div class="row g-3 g-md-4">
            <div class="col-12 col-md-6">
                <label for="event_date" class="form-label">Tanggal Acara</label>
                <input type="date"
                       id="event_date"
                       name="event_date"
                       class="form-control @error('event_date') is-invalid @enderror"
                       value="{{ old('event_date') }}"
                       required>
                @error('event_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="col-12 col-md-6">
                <label for="event_time" class="form-label">Jam Acara</label>
                <input type="time"
                       id="event_time"
                       name="event_time"
                       class="form-control @error('event_time') is-invalid @enderror"
                       value="{{ old('event_time') }}"
                       required>
                <div class="form-text">Gunakan zona Waktu Indonesia Barat (WIB).</div>
                @error('event_time')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="col-12">
                <label for="location" class="form-label">Lokasi Acara</label>
                <input type="text"
                       id="location"
                       name="location"
                       class="form-control @error('location') is-invalid @enderror"
                       placeholder="Contoh: Gedung serbaguna atau alamat lengkap rumah"
                       value="{{ old('location') }}"
                       required>
                @error('location')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
        </div>
    </div>

    {{-- Bagian 3: Status & Catatan Tambahan --}}
    <div class="booking-section-divider">
        <h3 class="booking-section-title">Status &amp; Catatan Tambahan</h3>
        <p class="booking-section-sub">Atur status konfirmasi jadwal dan catatan khusus dari pelanggan.</p>

        <div class="row g-3 g-md-4">
            <div class="col-12 col-md-6">
                <label for="status" class="form-label">Status Booking</label>
                <select id="status" name="status" class="form-select @error('status') is-invalid @enderror">
                    <option value="pending" @selected(old('status', 'pending') === 'pending')>Pending — Menunggu Konfirmasi</option>
                    <option value="confirmed" @selected(old('status') === 'confirmed')>Confirmed — Jadwal Terkonfirmasi</option>
                    <option value="rejected" @selected(old('status') === 'rejected')>Rejected — Ditolak</option>
                </select>
                @error('status')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="col-12">
                <label for="notes" class="form-label">
                    Catatan Tambahan <span class="label-opt">(Opsional)</span>
                </label>
                <textarea id="notes"
                          name="notes"
                          rows="3"
                          class="form-control @error('notes') is-invalid @enderror"
                          placeholder="Tambahkan permintaan khusus warna, hijab/hairdo, atau catatan lainnya...">{{ old('notes') }}</textarea>
                @error('notes')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="col-12">
                <div class="mua-soft-box">
                    Booking yang ditambahkan dari halaman admin ini tercatat sebagai <strong>booking manual</strong> dan tidak terhubung dengan akun pelanggan.
                </div>
            </div>
        </div>
    </div>

    {{-- Footer Tombol --}}
    <div class="booking-footer-actions">
        <a href="{{ route('admin.bookings.index') }}" class="btn btn-mua-cancel">Batal</a>
        <button type="submit" class="btn btn-mua-save">Simpan Booking</button>
    </div>
</form>
@endsection