@extends('layouts.admin')

@section('title', 'Kelola Booking')
@section('page-title', 'Booking & Jadwal')
@section('page-subtitle', 'Kelola jadwal riasan dan pesanan pelanggan studio')

@push('styles')
<style>
    /* Kartu Statistik Atas */
    .bkg-stat {
        background: #fff;
        border: 1px solid var(--mua-blush, #F2C9C4);
        border-radius: 1.25rem;
        padding: 1.25rem 1.5rem;
        height: 100%;
        box-shadow: 0 1px 3px rgba(0, 0, 0, .04);
        transition: transform .2s ease, box-shadow .2s ease;
    }
    .bkg-stat:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 18px rgba(59, 42, 42, .06);
    }
    .bkg-stat-label {
        font-size: 11px;
        text-transform: uppercase;
        letter-spacing: .08em;
        font-weight: 600;
        color: rgba(59, 42, 42, .65);
        margin-bottom: .35rem;
    }
    .bkg-stat-num {
        font-family: 'Cormorant Garamond', Georgia, serif;
        font-weight: 700;
        font-size: 2rem;
        line-height: 1.1;
        color: var(--mua-espresso, #3B2A2A);
        margin-bottom: .2rem;
    }
    .bkg-stat-sub {
        font-size: .75rem;
        color: rgba(59, 42, 42, .55);
    }

    /* Kartu Tabel Utama */
    .bkg-card      { background:#fff; border:1px solid var(--mua-blush, #F2C9C4); border-radius:1.5rem; overflow:hidden; box-shadow:0 1px 3px rgba(0,0,0,.06); }
    .bkg-head      { border-bottom:1px solid rgba(242,201,196,.7); }
    .bkg-title     { font-family:'Cormorant Garamond', Georgia, serif; font-weight:700; color:var(--mua-espresso, #3B2A2A); }
    .bkg-muted     { color:rgba(59,42,42,.6); }

    /* Toolbar Filter & Pencarian */
    .bkg-toolbar   { background:rgba(253,244,242,.45); border-bottom:1px solid rgba(242,201,196,.6); padding:.9rem 1.5rem; }
    .bkg-input,
    .bkg-select    { border-radius:999px; border:1px solid var(--mua-blush, #F2C9C4); background:#fff; padding:.45rem 1rem; font-size:.8125rem; color:var(--mua-espresso, #3B2A2A); min-width:200px; transition:border-color .2s ease, box-shadow .2s ease; }
    .bkg-input:focus,
    .bkg-select:focus { border-color:var(--mua-rose, #C9807C); box-shadow:0 0 0 3px rgba(201,128,124,.15); outline:none; }

    /* Tabel */
    .bkg-table thead th { background:var(--mua-cream, #FDF4F2); color:rgba(59,42,42,.7); font-size:11px; text-transform:uppercase; letter-spacing:.08em; font-weight:600; border-bottom:0; padding:.9rem 1.25rem; white-space:nowrap; }
    .bkg-table tbody td { padding:1rem 1.25rem; vertical-align:middle; border-color:rgba(242,201,196,.5); color:var(--mua-espresso, #3B2A2A); font-size:.875rem; }
    .bkg-table tbody tr:hover > * { background-color:rgba(253,244,242,.6); }

    /* Avatar Inisial Pelanggan */
    .bkg-avatar    { width:44px; height:44px; flex-shrink:0; border-radius:.75rem; border:1px solid var(--mua-blush, #F2C9C4); background:rgba(242,201,196,.35); color:var(--mua-rose, #C9807C); font-family:'Cormorant Garamond', Georgia, serif; font-size:1.15rem; font-weight:700; display:flex; align-items:center; justify-content:center; }

    /* Badge Layanan & Status */
    .bkg-badge-svc { display:inline-block; border:1px solid rgba(184,147,90,.4); background:rgba(184,147,90,.1); color:var(--mua-gold, #B8935A); border-radius:999px; padding:.22rem .75rem; font-size:.75rem; font-weight:600; }
    .bkg-status    { display:inline-block; border-radius:999px; padding:.25rem .75rem; font-size:.75rem; font-weight:600; white-space:nowrap; }
    .status-pending   { background:#fff5e0; border:1px solid rgba(184,147,90,.45); color:#9e6f1e; }
    .status-confirmed { background:#eaf6ef; border:1px solid rgba(68,132,93,.35); color:#367c54; }
    .status-rejected  { background:rgba(242,201,196,.35); border:1px solid rgba(201,128,124,.55); color:#b35c58; }

    /* Tombol Seragam */
    .btn-mua         { background:var(--mua-rose, #C9807C); border-color:var(--mua-rose, #C9807C); color:#fff; border-radius:999px; font-weight:600; font-size:.75rem; padding:.6rem 1.25rem; }
    .btn-mua:hover   { background:#b56d69; border-color:#b56d69; color:#fff; }
    .btn-mua-top-outline { background:#fff; border:1px solid var(--mua-blush, #F2C9C4); color:var(--mua-espresso, #3B2A2A); border-radius:999px; font-weight:600; font-size:.75rem; padding:.6rem 1.25rem; }
    .btn-mua-top-outline:hover { border-color:var(--mua-rose, #C9807C); color:var(--mua-rose, #C9807C); background:#fff; }
    .btn-mua-outline { background:#fff; border:1px solid var(--mua-blush, #F2C9C4); color:var(--mua-espresso, #3B2A2A); border-radius:999px; font-weight:600; font-size:.75rem; padding:.38rem .9rem; }
    .btn-mua-outline:hover { border-color:var(--mua-rose, #C9807C); color:var(--mua-rose, #C9807C); background:#fff; }
    .btn-mua-danger  { background:rgba(242,201,196,.3); border:1px solid rgba(201,128,124,.6); color:var(--mua-rose, #C9807C); border-radius:999px; font-weight:600; font-size:.75rem; padding:.38rem .9rem; }
    .btn-mua-danger:hover { background:var(--mua-rose, #C9807C); border-color:var(--mua-rose, #C9807C); color:#fff; }

    @media (max-width: 576px) {
        .bkg-input, .bkg-select { width: 100%; }
    }
</style>
@endpush

@section('content')
@if (session('success'))
    <div class="alert alert-success alert-dismissible fade show rounded-4 border-0 shadow-sm mb-4" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
    </div>
@endif

@if (session('error'))
    <div class="alert alert-danger alert-dismissible fade show rounded-4 border-0 shadow-sm mb-4" role="alert">
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
    </div>
@endif

{{-- Ringkasan Statistik Booking --}}
<div class="row g-3 mb-4">
    <div class="col-6 col-xl-3">
        <div class="bkg-stat">
            <div class="bkg-stat-label">Total Booking</div>
            <div class="bkg-stat-num">{{ $counts['total'] }}</div>
            <div class="bkg-stat-sub">Semua pesanan masuk</div>
        </div>
    </div>

    <div class="col-6 col-xl-3">
        <div class="bkg-stat">
            <div class="bkg-stat-label">Menunggu</div>
            <div class="bkg-stat-num" style="color: var(--mua-gold, #B8935A);">{{ $counts['pending'] }}</div>
            <div class="bkg-stat-sub">Perlu konfirmasi admin</div>
        </div>
    </div>

    <div class="col-6 col-xl-3">
        <div class="bkg-stat">
            <div class="bkg-stat-label">Dikonfirmasi</div>
            <div class="bkg-stat-num" style="color: #367c54;">{{ $counts['confirmed'] }}</div>
            <div class="bkg-stat-sub">Jadwal sudah terisi</div>
        </div>
    </div>

    <div class="col-6 col-xl-3">
        <div class="bkg-stat">
            <div class="bkg-stat-label">Ditolak</div>
            <div class="bkg-stat-num" style="color: var(--mua-rose, #C9807C);">{{ $counts['rejected'] }}</div>
            <div class="bkg-stat-sub">Pesanan dibatalkan/ditolak</div>
        </div>
    </div>
</div>

{{-- Kartu Daftar Booking --}}
<div class="bkg-card">
    <div class="bkg-head d-flex flex-wrap align-items-center justify-content-between gap-3 px-4 py-3">
        <div>
            <h2 class="bkg-title fs-3 mb-0">Daftar Booking</h2>
            <p class="bkg-muted small mb-0">{{ $counts['total'] }} jadwal pesanan terdaftar</p>
        </div>

        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('admin.bookings.calendar') }}" class="btn btn-mua-top-outline">
                Lihat Kalender
            </a>
            <a href="{{ route('admin.bookings.create') }}" class="btn btn-mua">
                + Tambah Booking
            </a>
        </div>
    </div>

    {{-- Baris Pencarian & Filter --}}
    <div class="bkg-toolbar d-flex flex-wrap align-items-center justify-content-between gap-2">
        <div class="d-flex flex-wrap gap-2 w-100 w-md-auto">
            <input type="text"
                   id="searchBooking"
                   class="bkg-input"
                   placeholder="Cari nama pelanggan...">

            <select id="filterStatus" class="bkg-select">
                <option value="">Semua Status</option>
                <option value="pending">Pending</option>
                <option value="confirmed">Confirmed</option>
                <option value="rejected">Rejected</option>
            </select>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table bkg-table align-middle mb-0" id="bookingTable">
            <thead>
                <tr>
                    <th>Pelanggan</th>
                    <th>Layanan</th>
                    <th>Jadwal</th>
                    <th>Lokasi</th>
                    <th>Status</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($bookings as $booking)
                    <tr data-status="{{ $booking->status }}">
                        <td>
                            <div class="d-flex align-items-center gap-3">
                                <span class="bkg-avatar">{{ strtoupper(substr($booking->name, 0, 1)) }}</span>
                                <div class="min-w-0">
                                    <p class="fw-semibold mb-0">{{ $booking->name }}</p>
                                    <p class="bkg-muted small mb-0">{{ $booking->user?->email ?? 'Booking manual' }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="text-nowrap">
                            @if ($booking->service?->name)
                                <span class="bkg-badge-svc">{{ $booking->service->name }}</span>
                            @else
                                <span class="bkg-muted small">-</span>
                            @endif
                        </td>
                        <td class="text-nowrap">
                            <div class="fw-semibold">{{ $booking->event_date->format('d M Y') }}</div>
                            <div class="bkg-muted small">{{ substr($booking->event_time, 0, 5) }} WIB</div>
                        </td>
                        <td style="max-width: 14rem;">
                            <div class="text-truncate" title="{{ $booking->location }}">{{ $booking->location }}</div>
                        </td>
                        <td class="text-nowrap">
                            @if ($booking->status === 'confirmed')
                                <span class="bkg-status status-confirmed">Confirmed</span>
                            @elseif ($booking->status === 'pending')
                                <span class="bkg-status status-pending">Pending</span>
                            @else
                                <span class="bkg-status status-rejected">Rejected</span>
                            @endif
                        </td>
                        <td class="text-end text-nowrap">
                            <a href="{{ route('admin.bookings.show', $booking) }}" class="btn btn-mua-outline">Detail</a>
                            <a href="{{ route('admin.bookings.edit', $booking) }}" class="btn btn-mua-outline">Edit</a>
                            <form action="{{ route('admin.bookings.destroy', $booking) }}"
                                  method="POST"
                                  class="d-inline"
                                  onsubmit="return confirm('Hapus booking atas nama {{ e($booking->name) }}?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-mua-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center bkg-muted small py-5">
                            Belum ada data booking. Klik "Tambah Booking" untuk menambahkan jadwal baru.
                        </td>
                    </tr>
                @endforelse

                <tr id="noSearchResult" style="display: none;">
                    <td colspan="6" class="text-center bkg-muted small py-5">
                        Booking dengan nama atau status tersebut tidak ditemukan.
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

@if (method_exists($bookings, 'hasPages') && $bookings->hasPages())
    <div class="mt-4 d-flex justify-content-end">
        {{ $bookings->links() }}
    </div>
@endif

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const searchInput  = document.getElementById('searchBooking');
    const statusFilter = document.getElementById('filterStatus');
    const tableRows    = document.querySelectorAll('#bookingTable tbody tr[data-status]');
    const emptyMessage = document.getElementById('noSearchResult');

    function filterBookings() {
        const keyword        = searchInput.value.toLowerCase().trim();
        const selectedStatus = statusFilter.value;
        let visibleCount     = 0;

        tableRows.forEach(function (row) {
            const customer      = row.cells[0].innerText.toLowerCase();
            const status        = row.dataset.status;
            const matchesName   = customer.includes(keyword);
            const matchesStatus = selectedStatus === '' || status === selectedStatus;
            const visible       = matchesName && matchesStatus;

            row.style.display = visible ? '' : 'none';
            if (visible) visibleCount++;
        });

        emptyMessage.style.display = (visibleCount === 0 && tableRows.length > 0) ? '' : 'none';
    }

    searchInput?.addEventListener('input', filterBookings);
    statusFilter?.addEventListener('change', filterBookings);
});
</script>
@endpush
@endsection