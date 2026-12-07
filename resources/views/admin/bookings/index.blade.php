@extends('layouts.admin')

@section('title', 'Kelola Booking')
@section('page-title', 'Kelola Booking')
@section('page-subtitle', 'Atur jadwal dan pesanan makeup dengan mudah ✨')

@push('styles')
<style>
    .booking-page {
        color: #493638;
    }

    .booking-welcome {
        background: linear-gradient(120deg, #f6e6e5, #fff8f2);
        border: 1px solid #f0dddd;
        border-radius: 20px;
        padding: 26px;
        margin-bottom: 24px;
    }

    .booking-welcome h3 {
        color: #593d40;
        font-weight: 750;
        margin-bottom: 8px;
    }

    .booking-welcome p {
        color: #856c6d;
        margin-bottom: 0;
    }

    .booking-stat {
        background: #fff;
        border: 1px solid #f1e7e5;
        border-radius: 17px;
        padding: 20px;
        height: 100%;
        transition: .2s ease;
    }

    .booking-stat:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 22px rgba(87, 54, 57, .08);
    }

    .stat-icon {
        width: 43px;
        height: 43px;
        display: flex;
        justify-content: center;
        align-items: center;
        border-radius: 13px;
        font-size: 20px;
        margin-bottom: 15px;
    }

    .stat-number {
        font-size: 27px;
        font-weight: 750;
        margin: 0;
        color: #493638;
    }

    .stat-label {
        color: #947e7e;
        font-size: 13px;
        margin-bottom: 5px;
    }

    .booking-panel {
        background: #fff;
        border: 1px solid #f0e7e5;
        border-radius: 18px;
        overflow: hidden;
    }

    .booking-panel-header {
        padding: 22px;
        border-bottom: 1px solid #f3ecea;
    }

    .booking-panel-header h5 {
        font-weight: 750;
        color: #493638;
    }

    .booking-panel-header p {
        color: #9a8484;
        font-size: 13px;
        margin: 4px 0 0;
    }

    .booking-toolbar {
        padding: 16px 22px;
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        justify-content: space-between;
        align-items: center;
    }

    .booking-input {
        border: 1px solid #eadedd;
        border-radius: 10px;
        padding: 10px 13px;
        color: #594548;
        min-width: 190px;
    }

    .booking-input:focus {
        border-color: #bd8790;
        box-shadow: 0 0 0 3px rgba(189, 135, 144, .12);
        outline: none;
    }

    .btn-booking-primary {
        background: #98666e;
        color: white;
        border: none;
        border-radius: 10px;
        padding: 10px 17px;
        font-weight: 600;
        text-decoration: none;
    }

    .btn-booking-primary:hover {
        background: #7f5159;
        color: white;
    }

    .btn-booking-outline {
        background: #fff;
        color: #845d64;
        border: 1px solid #e7d4d6;
        border-radius: 10px;
        padding: 9px 14px;
        text-decoration: none;
        font-size: 13px;
    }

    .booking-table {
        margin-bottom: 0;
        white-space: nowrap;
    }

    .booking-table thead th {
        background: #fff8f6;
        color: #8c7073;
        font-size: 12px;
        font-weight: 700;
        border: none;
        padding: 15px 17px;
        text-transform: uppercase;
        letter-spacing: .3px;
    }

    .booking-table tbody td {
        padding: 16px 17px;
        border-color: #f4edeb;
        color: #604c4e;
        font-size: 13px;
        vertical-align: middle;
    }

    .booking-table tbody tr:hover {
        background: #fffaf9;
    }

    .customer-name {
        color: #493638;
        font-weight: 700;
    }

    .customer-sub {
        color: #aa9695;
        font-size: 11px;
        margin-top: 3px;
    }

    .booking-status {
        border-radius: 30px;
        padding: 6px 11px;
        font-size: 11px;
        font-weight: 700;
        display: inline-block;
    }

    .status-pending {
        background: #fff3d9;
        color: #a77520;
    }

    .status-confirmed {
        background: #e0f2e7;
        color: #367c54;
    }

    .status-rejected {
        background: #fbe5e5;
        color: #ad5555;
    }

    .action-btn {
        border-radius: 8px;
        padding: 6px 9px;
        font-size: 12px;
        text-decoration: none;
        border: 1px solid transparent;
        background: transparent;
    }

    .action-detail {
        color: #6384a3;
        background: #eef5fc;
    }

    .action-edit {
        color: #a47a38;
        background: #fff6e8;
    }

    .action-delete {
        color: #b45e62;
        background: #fff0f0;
    }

    .booking-empty {
        padding: 55px 20px;
        text-align: center;
        color: #a58f90;
    }

    .booking-empty-icon {
        font-size: 38px;
        margin-bottom: 12px;
    }

    .booking-pagination {
        padding: 18px 22px;
        border-top: 1px solid #f3ecea;
    }

    @media (max-width: 576px) {
        .booking-welcome {
            padding: 20px;
        }

        .booking-toolbar {
            align-items: stretch;
        }

        .booking-input {
            width: 100%;
        }

        .booking-toolbar > div {
            width: 100%;
        }
    }
</style>
@endpush

@section('content')

<div class="container-fluid py-3 booking-page">

    {{-- Sapaan --}}
    <div class="booking-welcome">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <h3>
                    Hai, {{ auth()->user()->name ?? 'Admin' }}! 👋
                </h3>
                <p>
                    Yuk, cek dan atur semua jadwal makeup hari ini.
                    Semoga harimu menyenangkan!
                </p>
            </div>

            <div style="font-size: 48px;">
                💄
            </div>
        </div>
    </div>

    {{-- Statistik --}}
    <div class="row g-3 mb-4">

        <div class="col-6 col-xl-3">
            <div class="booking-stat">
                <div class="stat-icon" style="background:#f8e8eb;">📋</div>
                <div class="stat-label">Total Booking</div>
                <h3 class="stat-number">{{ $counts['total'] }}</h3>
                <small class="text-muted">Semua pesanan</small>
            </div>
        </div>

        <div class="col-6 col-xl-3">
            <div class="booking-stat">
                <div class="stat-icon" style="background:#fff2db;">⏳</div>
                <div class="stat-label">Menunggu</div>
                <h3 class="stat-number" style="color:#b18434;">
                    {{ $counts['pending'] }}
                </h3>
                <small class="text-muted">Perlu dikonfirmasi</small>
            </div>
        </div>

        <div class="col-6 col-xl-3">
            <div class="booking-stat">
                <div class="stat-icon" style="background:#e5f3e9;">✨</div>
                <div class="stat-label">Dikonfirmasi</div>
                <h3 class="stat-number" style="color:#44845d;">
                    {{ $counts['confirmed'] }}
                </h3>
                <small class="text-muted">Jadwal sudah terisi</small>
            </div>
        </div>

        <div class="col-6 col-xl-3">
            <div class="booking-stat">
                <div class="stat-icon" style="background:#fbe8e8;">✖️</div>
                <div class="stat-label">Ditolak</div>
                <h3 class="stat-number" style="color:#b45e62;">
                    {{ $counts['rejected'] }}
                </h3>
                <small class="text-muted">Booking ditolak</small>
            </div>
        </div>

    </div>

    {{-- Daftar Booking --}}
    <div class="booking-panel">

        <div class="booking-panel-header">
            <h5 class="mb-0">Daftar Booking </h5>
            <p>Semua pesanan makeup ada di sini. Kelola dengan mudah!</p>
        </div>

        <div class="booking-toolbar">

            <div class="d-flex flex-wrap gap-2">

                <input type="text"
                       id="searchBooking"
                       class="booking-input"
                       placeholder="🔍 Cari nama pelanggan...">

                <select id="filterStatus" class="booking-input">
                    <option value="">Semua Status</option>
                    <option value="pending">Pending</option>
                    <option value="confirmed">Confirmed</option>
                    <option value="rejected">Rejected</option>
                </select>

            </div>

            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('admin.bookings.calendar') }}"
                   class="btn-booking-outline">
                    📅 Lihat Kalender
                </a>

                <a href="{{ route('admin.bookings.create') }}"
                   class="btn-booking-primary">
                    + Tambah Booking
                </a>
            </div>

        </div>

        @if(session('success'))
            <div class="alert alert-success mx-3">
                ✨ {{ session('success') }}
            </div>
        @endif

        <div class="table-responsive">

            <table class="table booking-table" id="bookingTable">

                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Pelanggan</th>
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

                        <tr data-status="{{ $booking->status }}">

                            <td>
                                {{ $bookings->firstItem() + $loop->index }}
                            </td>

                            <td>
                                <div class="customer-name">
                                    {{ $booking->name }}
                                </div>

                                <div class="customer-sub">
                                    {{ $booking->user?->email ?? 'Booking manual' }}
                                </div>
                            </td>

                            <td>
                                {{ $booking->service?->name ?? '-' }}
                            </td>

                            <td>
                                {{ $booking->event_date->format('d M Y') }}
                            </td>

                            <td>
                                {{ substr($booking->event_time, 0, 5) }} WIB
                            </td>

                            <td>
                                {{ $booking->location }}
                            </td>

                            <td>
                                @if($booking->status === 'confirmed')
                                    <span class="booking-status status-confirmed">
                                        ✓ Confirmed
                                    </span>
                                @elseif($booking->status === 'pending')
                                    <span class="booking-status status-pending">
                                        ◷ Pending
                                    </span>
                                @else
                                    <span class="booking-status status-rejected">
                                        ✕ Rejected
                                    </span>
                                @endif
                            </td>

                            <td>
                                <div class="d-flex gap-1">

                                    <a href="{{ route('admin.bookings.show', $booking) }}"
                                       class="action-btn action-detail"
                                       title="Lihat detail">
                                        Detail
                                    </a>

                                    <a href="{{ route('admin.bookings.edit', $booking) }}"
                                       class="action-btn action-edit"
                                       title="Edit booking">
                                        Edit
                                    </a>

                                    <form action="{{ route('admin.bookings.destroy', $booking) }}"
                                          method="POST"
                                          onsubmit="return confirm('Yakin ingin menghapus booking ini?')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="action-btn action-delete"
                                                title="Hapus booking">
                                            Hapus
                                        </button>
                                    </form>

                                </div>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="8">
                                <div class="booking-empty">
                                    <div class="booking-empty-icon">💗</div>
                                    <h6 class="fw-bold">Belum ada booking nih!</h6>
                                    <p class="small mb-3">
                                        Booking yang masuk akan muncul di sini.
                                    </p>

                                    <a href="{{ route('admin.bookings.create') }}"
                                       class="btn-booking-primary">
                                        + Tambah Booking
                                    </a>
                                </div>
                            </td>
                        </tr>

                    @endforelse

                    <tr id="noSearchResult" style="display:none;">
                        <td colspan="8" class="text-center text-muted py-4">
                            Booking yang kamu cari belum ditemukan 💭
                        </td>
                    </tr>

                </tbody>

            </table>

        </div>

        <div class="booking-pagination">
            {{ $bookings->links() }}
        </div>

    </div>

    <div class="text-center mt-4">
        <small class="text-muted">
            MUA HAWZA · Kelola booking jadi lebih mudah dan menyenangkan ✨
        </small>
    </div>

</div>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    const searchInput = document.getElementById('searchBooking');
    const statusFilter = document.getElementById('filterStatus');
    const tableRows = document.querySelectorAll(
        '#bookingTable tbody tr[data-status]'
    );
    const emptyMessage = document.getElementById('noSearchResult');

    function filterBookings() {

        const keyword = searchInput.value.toLowerCase().trim();
        const selectedStatus = statusFilter.value;

        let visibleCount = 0;

        tableRows.forEach(function (row) {

            const customer = row.cells[1].innerText.toLowerCase();
            const status = row.dataset.status;

            const matchesName = customer.includes(keyword);
            const matchesStatus =
                selectedStatus === '' || status === selectedStatus;

            const visible = matchesName && matchesStatus;

            row.style.display = visible ? '' : 'none';

            if (visible) {
                visibleCount++;
            }
        });

        emptyMessage.style.display =
            visibleCount === 0 && tableRows.length > 0 ? '' : 'none';
    }

    searchInput.addEventListener('input', filterBookings);
    statusFilter.addEventListener('change', filterBookings);

});
</script>
@endpush
