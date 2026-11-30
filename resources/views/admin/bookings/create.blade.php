@extends('layouts.admin')

@section('title', 'Tambah Booking')
@section('page-title', 'Tambah Booking')
@section('page-subtitle', 'Catat pesanan pelanggan secara manual')

@section('content')
<div class="container-fluid py-3">

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">

            <form method="POST" action="{{ route('admin.bookings.store') }}">
                @csrf

                <div class="row g-3">

                    <div class="col-md-6">
                        <label class="form-label">Nama Pelanggan *</label>
                        <input type="text"
                               name="name"
                               class="form-control @error('name') is-invalid @enderror"
                               value="{{ old('name') }}"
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
                                    @selected(old('service_id') == $service->id)>
                                    {{ $service->name }} - {{ $service->price_formatted }}
                                </option>
                            @endforeach
                        </select>
                        @error('service_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Tanggal Acara *</label>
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
                        <label class="form-label">Jam Acara *</label>
                        <input type="time"
                               name="event_time"
                               class="form-control @error('event_time') is-invalid @enderror"
                               value="{{ old('event_time') }}"
                               required>
                        @error('event_time')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12">
                        <label class="form-label">Lokasi Acara *</label>
                        <input type="text"
                               name="location"
                               class="form-control @error('location') is-invalid @enderror"
                               value="{{ old('location') }}"
                               required>
                        @error('location')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12">
                        <label class="form-label">Catatan Tambahan</label>
                        <textarea name="notes"
                                  rows="3"
                                  class="form-control">{{ old('notes') }}</textarea>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Status Booking</label>
                        <select name="status" class="form-select">
                            <option value="pending" @selected(old('status', 'pending') === 'pending')>
                                Pending
                            </option>
                            <option value="confirmed" @selected(old('status') === 'confirmed')>
                                Confirmed
                            </option>
                            <option value="rejected" @selected(old('status') === 'rejected')>
                                Rejected
                            </option>
                        </select>
                    </div>

                </div>

                <div class="d-flex gap-2 mt-4">
                    <button type="submit" class="btn btn-primary">
                        Simpan Booking
                    </button>

                    <a href="{{ route('admin.bookings.index') }}"
                       class="btn btn-outline-secondary">
                        Batal
                    </a>
                </div>

            </form>
        </div>
    </div>
</div>
@endsection
