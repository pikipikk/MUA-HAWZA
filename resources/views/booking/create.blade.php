@extends('layouts.app')

@section('title', 'Booking Makeup')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">

            <div class="text-center mb-4">
                <span class="text-uppercase small fw-semibold"
                      style="letter-spacing: 4px; color: #B8935A;">
                    MUA HAWZA
                </span>

                <h1 class="display-5 fw-bold mt-2"
                    style="color: #3B2A2A;">
                    Booking Makeup
                </h1>

                <p class="text-secondary">
                    Isi formulir berikut untuk melakukan pemesanan layanan makeup.
                </p>
            </div>

            <div class="card border-0 shadow rounded-4">
                <div class="card-body p-4 p-md-5">

                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <strong>Periksa kembali data booking kamu.</strong>
                            <ul class="mb-0 mt-2">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('bookings.store') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label for="name" class="form-label fw-semibold">
                                Nama Lengkap
                            </label>

                            <input
                                type="text"
                                id="name"
                                name="name"
                                value="{{ old('name', auth()->user()->name) }}"
                                class="form-control @error('name') is-invalid @enderror"
                                placeholder="Masukkan nama lengkap"
                                required
                            >

                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="event_date" class="form-label fw-semibold">
                                    Tanggal Acara
                                </label>

                                <input
                                    type="date"
                                    id="event_date"
                                    name="event_date"
                                    min="{{ now()->toDateString() }}"
                                    value="{{ old('event_date') }}"
                                    class="form-control @error('event_date') is-invalid @enderror"
                                    required
                                >

                                @error('event_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="event_time" class="form-label fw-semibold">
                                    Jam Acara
                                </label>

                                <input
                                    type="time"
                                    id="event_time"
                                    name="event_time"
                                    value="{{ old('event_time') }}"
                                    class="form-control @error('event_time') is-invalid @enderror"
                                    required
                                >

                                @error('event_time')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="location" class="form-label fw-semibold">
                                Tempat / Alamat Acara
                            </label>

                            <textarea
                                id="location"
                                name="location"
                                rows="3"
                                class="form-control @error('location') is-invalid @enderror"
                                placeholder="Masukkan alamat lengkap acara"
                                required
                            >{{ old('location') }}</textarea>

                            @error('location')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="service_id" class="form-label fw-semibold">
                                Jenis Makeup
                            </label>

                            <select
                                name="service_id"
                                id="service_id"
                                class="form-select @error('service_id') is-invalid @enderror"
                                required
                            >
                                <option value="">-- Pilih layanan makeup --</option>

                                @foreach ($services as $service)
                                    <option
                                        value="{{ $service->id }}"
                                        {{ old('service_id') == $service->id ? 'selected' : '' }}
                                    >
                                        {{ $service->name }} - {{ $service->price_formatted }}
                                    </option>
                                @endforeach
                            </select>

                            @error('service_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        @if ($services->isEmpty())
                            <div class="alert alert-warning">
                                Belum ada layanan makeup yang tersedia. Silakan hubungi admin.
                            </div>
                        @endif

                        <div class="mb-4">
                            <label for="notes" class="form-label fw-semibold">
                                Catatan Tambahan (Opsional)
                            </label>

                            <textarea
                                name="notes"
                                id="notes"
                                rows="3"
                                class="form-control @error('notes') is-invalid @enderror"
                                placeholder="Contoh: tema makeup atau permintaan khusus"
                            >{{ old('notes') }}</textarea>

                            @error('notes')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <button
                            type="submit"
                            class="btn btn-lg w-100 text-white rounded-3"
                            style="background-color: #C9807C;"
                            @disabled($services->isEmpty())
                        >
                            Kirim Booking
                        </button>
                    </form>

                    <hr class="my-4">

                    <div class="text-center">
                        <p class="text-secondary mb-3">
                            Masih ragu? Tanya dulu melalui WhatsApp.
                        </p>

                        <a
                            href="https://wa.me/{{ config('booking.wa_number') }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="btn btn-outline-success rounded-3"
                        >
                            Tanya via WhatsApp
                        </a>
                    </div>

                </div>
            </div>

        </div>
    </div>
</div>
@endsection
