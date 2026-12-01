@extends('layouts.admin')

@section('title', 'Kelola Booking')
@section('page-title', 'Kelola Booking')
@section('page-subtitle', 'Daftar dan pengelolaan pesanan pelanggan')

@section('content')
<div class="container-fluid py-3">

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="row g-3 mb-4">
        @foreach([
            ['Total Booking', $counts['total'], 'primary'],
            ['Pending', $counts['pending'], 'warning'],
            ['Confirmed', $counts['confirmed'], 'success'],
            ['Rejected', $counts['rejected'], 'danger']
        ] as $item)
            <div class="col-6 col-xl-3">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="text-muted small">{{ $item[0] }}</div>
                        <h3 class="fw-bold text-{{ $item[2] }}">
                            {{ $item[1] }}
                        </h3>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body">

            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
                <div>
                    <h5 class="fw-bold mb-1">Daftar Booking</h5>
                    <small class="text-muted">Semua pesanan pelanggan</small>
                </div>

                <div class="d-flex gap-2">
                    <a href="{{ route('admin.bookings.calendar') }}"
                       class="btn btn-outline-primary">
                        Kalender
                    </a>

                    <a href="{{ route('admin.bookings.create') }}"
                       class="btn btn-primary">
                        + Tambah Booking
                    </a>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>No.</th>
                            <th>Nama Pelanggan</th>
                            <th>Layanan</th>
                            <th>Tanggal</th>
                            <th>Jam</th>
                            <th>Lokasi</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($bookings as $booking)
                            <tr>
                                <td>{{ $bookings->firstItem() + $loop->index }}</td>

                                <td class="fw-semibold">
                                    {{ $booking->name }}
                                </td>

                                <td>
                                    {{ $booking->service?->name ?? '-' }}
                                </td>

                                <td>
                                    {{ $booking->event_date->format('d-m-Y') }}
                                </td>

                                <td>
                                    {{ substr($booking->event_time, 0, 5) }} WIB
                                </td>

                                <td>{{ $booking->location }}</td>

                                <td>
                                    @if($booking->status === 'confirmed')
                                        <span class="badge bg-success">Confirmed</span>
                                    @elseif($booking->status === 'pending')
                                        <span class="badge bg-warning text-dark">Pending</span>
                                    @else
                                        <span class="badge bg-danger">Rejected</span>
                                    @endif
                                </td>

                                <td>
                                    <div class="d-flex flex-wrap gap-1">
                                        <a href="{{ route('admin.bookings.show', $booking) }}"
                                           class="btn btn-sm btn-outline-info">
                                            Detail
                                        </a>

                                        <a href="{{ route('admin.bookings.edit', $booking) }}"
                                           class="btn btn-sm btn-outline-warning">
                                            Edit
                                        </a>

                                        <form action="{{ route('admin.bookings.destroy', $booking) }}"
                                              method="POST"
                                              onsubmit="return confirm('Yakin ingin menghapus booking ini?')">
                                            @csrf
                                            @method('DELETE')

                                            <button class="btn btn-sm btn-outline-danger">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center text-muted py-4">
                                    Belum ada booking.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{ $bookings->links() }}

        </div>
    </div>
</div>
@endsection
