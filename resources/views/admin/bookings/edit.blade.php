@extends('layouts.admin')

@section('title', 'Edit Booking')
@section('page-title', 'Edit Booking')
@section('page-subtitle', 'Perbarui informasi pesanan pelanggan')

@section('content')
<div class="container-fluid py-3">

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">

            <form action="{{ route('admin.bookings.update', $booking) }}"
                  method="POST">
                @csrf
                @method('PUT')

                <div class="row g-3">

                    <div class="col-md-6">
                        <label class="form-label">Nama Pelanggan *</label>
                        <input type="text"
                               name="name"
                               class="form-control"
                               value="{{ old('name', $booking->name) }}"
                               required>
                        @error('name')
                            <div class="text-danger small">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Layanan Makeup *</label>
                        <select name="service_id" class="form-select" required>
                            @foreach($services as $service)
                                <option value="{{ $service->id }}"
                                    @selected(old('service_id', $booking->service_id) == $service->id)>
                                    {{ $service->name }} - {{ $service->price_formatted }}
                                </option>
                            @endforeach
                        </select>
                        @error('service_id')
                            <div class="text-danger small">{{ $message }}</div>
                        @enderror
                    </div>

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

                    <div class="col-12">
                        <label class="form-label">Catatan</label>
                        <textarea name="notes"
                                  rows="3"
                                  class="form-control">{{ old('notes', $booking->notes) }}</textarea>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Status Booking</label>
                        <select name="status" class="form-select">
                            <option value="pending" @selected(old('status', $booking->status) === 'pending')>Pending</option>
                            <option value="confirmed" @selected(old('status', $booking->status) === 'confirmed')>Confirmed</option>
                            <option value="rejected" @selected(old('status', $booking->status) === 'rejected')>Rejected</option>
                        </select>
                    </div>

                </div>

                <div class="d-flex gap-2 mt-4">
                    <button type="submit" class="btn btn-primary">
                        Simpan Perubahan
                    </button>

                    <a href="{{ route('admin.bookings.show', $booking) }}"
                       class="btn btn-outline-secondary">
                        Batal
                    </a>
                </div>

            </form>
        </div>
    </div>
</div>
@endsection
