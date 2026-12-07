        @extends('layouts.admin')

        @section('title', 'Dashboard Admin')
        @section('page-title', 'Dashboard')
        @section('page-subtitle', 'Pusat informasi dan aktivitas Studio MUA HAWZA')

        @push('styles')
        <style>
            .dashboard-page {
                --dash-ink: #392827;
                --dash-muted: #8a7774;
                --dash-rose: #c77e7a;
                --dash-blush: #f5dfdc;
                --dash-cream: #fffaf8;
                --dash-gold: #b89561;
                color: var(--dash-ink);
            }
            .dashboard-page .welcome-panel {
                position: relative;
                overflow: hidden;
                border: 1px solid rgba(184,149,97,.3);
                border-radius: 26px;
                padding: clamp(24px, 4vw, 38px);
                color: #fffaf8;
                background: linear-gradient(118deg, #392827 0%, #533b39 62%, #805654 100%);
                box-shadow: 0 16px 40px rgba(57,40,39,.12);
            }
            .dashboard-page .welcome-panel::before,
            .dashboard-page .welcome-panel::after {
                content: "";
                position: absolute;
                border: 1px solid rgba(255,250,248,.12);
                border-radius: 50%;
                pointer-events: none;
            }
            .dashboard-page .welcome-panel::before { width: 280px; height: 280px; right: -75px; top: -155px; }
            .dashboard-page .welcome-panel::after { width: 210px; height: 210px; right: 60px; bottom: -165px; }
            .dashboard-page .welcome-content { position: relative; z-index: 1; }
            .dashboard-page .eyebrow {
                display: inline-flex; align-items: center; gap: 8px;
                border: 1px solid rgba(232,202,160,.45);
                border-radius: 999px; padding: 7px 12px;
                color: #f3d9d5; background: rgba(255,255,255,.07);
                font-size: 10px; font-weight: 800; letter-spacing: .15em; text-transform: uppercase;
            }
            .dashboard-page .welcome-title {
                margin: 16px 0 8px; color: #fffaf8;
                font: 700 clamp(2rem, 4vw, 2.8rem)/1.05 'Cormorant Garamond', Georgia, serif;
            }
            .dashboard-page .welcome-copy { max-width: 610px; color: rgba(255,250,248,.72); font-size: .88rem; line-height: 1.8; }
            .dashboard-page .btn-dash-primary,
            .dashboard-page .btn-dash-ghost {
                min-height: 44px;
                display: inline-flex;
                align-items: center;
                justify-content: center;
                gap: 8px;
                padding: 11px 16px;
                border-radius: 12px;
                text-decoration: none;
                font-size: .76rem;
                font-weight: 700;
                white-space: nowrap;
                transition: all .2s ease;
            }

            .dashboard-page .btn-dash-primary {
                border: 1px solid #d9b985;
                color: #392827;
                background: #e7c99c;
            }

            .dashboard-page .btn-dash-primary:hover {
                color: #392827;
                background: #f1dcb9;
                transform: translateY(-2px);
            }

            .dashboard-page .btn-dash-ghost {
                border: 1px solid rgba(255,250,248,.35);
                color: #fffaf8;
                background: rgba(255,255,255,.06);
            }

            .dashboard-page .btn-dash-ghost:hover {
                color: #fff;
                background: rgba(255,255,255,.14);
                transform: translateY(-2px);
            }

            .dashboard-page .section-kicker {
                color: var(--dash-rose);
                font-size: 10px;
                font-weight: 800;
                letter-spacing: .16em;
                text-transform: uppercase;
            }

            .dashboard-page .welcome-actions {
                display: grid;
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 10px;
                width: 340px;
                flex-shrink: 0;
            }

            .dashboard-page .welcome-actions a {
                width: 100%;
            }

            @media (max-width: 575.98px) {
                .dashboard-page .welcome-actions {
                    width: 100%;
                }
            }

            .dashboard-page .section-title {
                margin: 3px 0 0; color: var(--dash-ink);
                font: 700 1.65rem 'Cormorant Garamond', Georgia, serif;
            }
            .dashboard-page .section-description { color: var(--dash-muted); font-size: .76rem; }
            .dashboard-page .stat-card {
                height: 100%; position: relative; overflow: hidden;
                border: 1px solid #f0dfdc; border-radius: 20px;
                padding: 20px; background: #fff;
                box-shadow: 0 7px 22px rgba(57,40,39,.035);
                transition: transform .2s ease, box-shadow .2s ease;
            }
            .dashboard-page .stat-card:hover { transform: translateY(-3px); box-shadow: 0 13px 28px rgba(57,40,39,.08); }
            .dashboard-page .stat-top { display:flex; align-items:center; justify-content:space-between; gap:12px; }
            .dashboard-page .stat-label { color: var(--dash-muted); font-size: .7rem; font-weight: 800; letter-spacing: .07em; text-transform: uppercase; }
            .dashboard-page .stat-icon {
                width: 42px; height: 42px; flex: 0 0 42px; display:grid; place-items:center;
                border-radius: 14px; color: var(--dash-rose); background: #fbefed;
            }
            .dashboard-page .stat-icon.gold { color: #a27c45; background: #f8f1e6; }
            .dashboard-page .stat-icon.dark { color: #fff; background: #493332; }
            .dashboard-page .stat-value { margin: 15px 0 2px; color: var(--dash-ink); font: 700 2.35rem/1 'Cormorant Garamond', Georgia, serif; }
            .dashboard-page .stat-note { color: #a18e89; font-size: .7rem; }
            .dashboard-page .panel {
                height: 100%; border: 1px solid #efdfdc; border-radius: 22px;
                background: #fff; box-shadow: 0 7px 22px rgba(57,40,39,.035); overflow: hidden;
            }
            .dashboard-page .panel-header {
                display:flex; align-items:center; justify-content:space-between; gap:14px;
                padding: 21px 23px; border-bottom: 1px solid #f3e8e5;
            }
            .dashboard-page .panel-heading { margin:0; color:var(--dash-ink); font:700 1.45rem 'Cormorant Garamond', Georgia, serif; }
            .dashboard-page .panel-subheading { margin:3px 0 0; color:var(--dash-muted); font-size:.7rem; }
            .dashboard-page .count-pill {
                white-space:nowrap; border:1px solid #f0d9d5; border-radius:999px;
                padding:6px 10px; color:#b66f6b; background:#fff6f4; font-size:.68rem; font-weight:800;
            }
            .dashboard-page .booking-table { min-width: 650px; margin:0; }
            .dashboard-page .booking-table thead th {
                padding: 12px 20px; border:0; color:#9b8580; background:#fffaf8;
                font-size:.62rem; font-weight:800; letter-spacing:.1em; text-transform:uppercase;
            }
            .dashboard-page .booking-table tbody td {
                padding: 15px 20px; border-color:#f5ece9; color:#5f4a47;
                font-size:.75rem; vertical-align:middle;
            }
            .dashboard-page .booking-table tbody tr:last-child td { border-bottom:0; }
            .dashboard-page .customer-name { color:var(--dash-ink); font-weight:800; font-size:.78rem; }
            .dashboard-page .table-muted { margin-top:3px; color:#a18e89; font-size:.66rem; }
            .dashboard-page .status-pill {
                display:inline-flex; align-items:center; gap:6px; border-radius:999px;
                padding:6px 9px; font-size:.63rem; font-weight:800; white-space:nowrap;
            }
            .dashboard-page .status-pill::before { content:""; width:6px; height:6px; border-radius:50%; background:currentColor; }
            .dashboard-page .status-pending { color:#a56c32; background:#fbf2e6; }
            .dashboard-page .status-confirmed { color:#55816a; background:#edf6ef; }
            .dashboard-page .status-rejected { color:#a65e5a; background:#fbefed; }
            .dashboard-page .empty-state { padding:42px 20px; text-align:center; color:#a18e89; font-size:.78rem; }
            .dashboard-page .empty-icon {
                width:48px; height:48px; display:grid; place-items:center; margin:0 auto 12px;
                border-radius:16px; color:#bd817d; background:#fbefed;
            }
            .dashboard-page .text-link {
                color:#b66f6b; text-decoration:none; font-size:.7rem; font-weight:800;
            }
            .dashboard-page .text-link:hover { color:#8f514e; text-decoration:underline; }
            .dashboard-page .schedule-item {
                position:relative; padding:14px 14px 14px 17px; border:1px solid #f1e3df;
                border-radius:15px; background:linear-gradient(110deg,#fffaf8,#fff);
            }
            .dashboard-page .schedule-item::before {
                content:""; position:absolute; top:15px; bottom:15px; left:0;
                width:3px; border-radius:4px; background:#c77e7a;
            }
            .dashboard-page .schedule-date { color:#b66f6b; font-size:.67rem; font-weight:800; }
            .dashboard-page .schedule-time { color:#9b8580; font-size:.65rem; }
            .dashboard-page .schedule-name { margin:6px 0 2px; color:var(--dash-ink); font-size:.78rem; font-weight:800; }
            .dashboard-page .schedule-detail { color:#9b8580; font-size:.66rem; line-height:1.6; }
            .dashboard-page .module-row {
                display:flex; align-items:center; justify-content:space-between; gap:12px;
                padding:11px 0; border-bottom:1px solid #f4eae7; font-size:.73rem;
            }
            .dashboard-page .module-row:last-child { border-bottom:0; padding-bottom:0; }
            .dashboard-page .module-label { display:flex; align-items:center; gap:9px; color:#786461; }
            .dashboard-page .module-dot { width:8px; height:8px; border-radius:50%; background:#d69a95; }
            .dashboard-page .module-value { color:var(--dash-ink); font-weight:800; }
            @media (max-width: 767.98px) {
                .dashboard-page .welcome-panel { border-radius:20px; }
                .dashboard-page .panel-header { padding:18px; }
                .dashboard-page .panel-heading { font-size:1.3rem; }
            }

                /* Chart Dashboard */
            .dashboard-page .chart-panel {
                height: 100%;
                border: 1px solid #efdfdc;
                border-radius: 22px;
                background: #fff;
                box-shadow: 0 7px 22px rgba(57,40,39,.035);
                overflow: hidden;
            }

            .dashboard-page .chart-body {
                position: relative;
                min-height: 280px;
                padding: 20px;
            }

            .dashboard-page .chart-body canvas {
                max-width: 100%;
            }

            .dashboard-page .rating-chart {
                max-width: 260px;
                margin: 0 auto;
            }

        </style>
        @endpush

        @section('content')
        <div class="dashboard-page">
            {{-- Welcome --}}
            <section class="welcome-panel mb-4 mb-xl-4">
                <div class="welcome-content">
                    <div class="d-flex flex-column flex-lg-row align-items-lg-center justify-content-between gap-4">
                        <div>
                            <span class="eyebrow">
                                <span aria-hidden="true">✦</span>
                                Ringkasan Studio · {{ now()->translatedFormat('d M Y') }}
                            </span>
                            <h2 class="welcome-title">Selamat datang, {{ Auth::user()->name }}.</h2>
                            <p class="welcome-copy mb-0">
                                Pantau reservasi, atur jadwal makeup, dan kelola seluruh kebutuhan Studio MUA HAWZA dari satu tempat.
                            </p>
                        </div>
                    <div class="welcome-actions">
                        @if (Route::has('admin.bookings.index'))
                            <a href="{{ route('admin.bookings.index') }}" class="btn-dash-primary">
                                <span aria-hidden="true">＋</span> Kelola Booking
                            </a>
                        @endif

                        <a href="{{ route('home') }}" class="btn-dash-ghost">
                            Lihat Website <span aria-hidden="true">↗</span>
                        </a>

                        <a href="{{ route('admin.dashboard.export.pdf') }}" class="btn-dash-ghost">
                            <span aria-hidden="true">↓</span> Export PDF
                        </a>

                        <a href="{{ route('admin.dashboard.export.excel') }}" class="btn-dash-ghost">
                            <span aria-hidden="true">↓</span> Export Excel
                        </a>
                    </div>
                </div>
                    @if (!empty($waNumber))
                        <div class="mt-4 pt-3 border-top" style="border-color:rgba(255,250,248,.16)!important">
                            <span class="small" style="color:rgba(255,250,248,.65);font-size:.7rem">Kontak WhatsApp Admin</span>
                            <a href="https://wa.me/{{ preg_replace('/\D+/', '', $waNumber) }}" target="_blank" rel="noopener noreferrer"
                            class="ms-2 text-decoration-none fw-bold" style="color:#f0d4b0;font-size:.75rem">
                                +{{ $waNumber }} <span aria-hidden="true">↗</span>
                            </a>
                        </div>
                    @endif
                </div>
            </section>

            {{-- Overview heading --}}
            <div class="d-flex align-items-end justify-content-between gap-3 mb-3">
                <div>
                    <div class="section-kicker">Overview</div>
                    <h3 class="section-title">Ringkasan Aktivitas</h3>
                    <p class="section-description mb-0">Informasi utama operasional studio saat ini</p>
                </div>
                <span class="d-none d-sm-inline-block small" style="color:#a18e89;font-size:.68rem">Data diperbarui saat halaman dibuka</span>
            </div>

            {{-- Statistics --}}
            <div class="row g-3 mb-4">
                <div class="col-12 col-sm-6 col-xl-3">
                    <article class="stat-card">
                        <div class="stat-top">
                            <span class="stat-label">Menunggu Konfirmasi</span>
                            <span class="stat-icon" aria-hidden="true">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>
                            </span>
                        </div>
                        <div class="stat-value">{{ $stats['pending_bookings'] }}</div>
                        <div class="stat-note">Dari {{ $stats['total_bookings'] }} total booking</div>
                    </article>
                </div>
                <div class="col-12 col-sm-6 col-xl-3">
                    <article class="stat-card">
                        <div class="stat-top">
                            <span class="stat-label">Terkonfirmasi</span>
                            <span class="stat-icon gold" aria-hidden="true">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="m5 12 4 4L19 6"/><circle cx="12" cy="12" r="9"/></svg>
                            </span>
                        </div>
                        <div class="stat-value">{{ $stats['confirmed_bookings'] }}</div>
                        <div class="stat-note">Booking masuk kalender studio</div>
                    </article>
                </div>
                <div class="col-12 col-sm-6 col-xl-3">
                    <article class="stat-card">
                        <div class="stat-top">
                            <span class="stat-label">Paket Layanan</span>
                            <span class="stat-icon dark" aria-hidden="true">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M4 7.5 12 3l8 4.5v9L12 21l-8-4.5z"/><path d="m4 7.5 8 4.5 8-4.5M12 12v9M8 5.2l8 4.6"/></svg>
                            </span>
                        </div>
                        <div class="stat-value">{{ $stats['total_services'] }}</div>
                        <div class="stat-note">{{ $stats['total_transport_fees'] }} zona ongkos transport</div>
                    </article>
                </div>
                <div class="col-12 col-sm-6 col-xl-3">
                    <article class="stat-card">
                        <div class="stat-top">
                            <span class="stat-label">Pelanggan Terdaftar</span>
                            <span class="stat-icon" aria-hidden="true">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="9" cy="8" r="3.5"/><path d="M3 20c.4-3.3 2.5-5 6-5s5.6 1.7 6 5M17 5.5a3.5 3.5 0 0 1 0 6.8M17 15c2.3.3 3.7 1.9 4 4"/></svg>
                            </span>
                        </div>
                        <div class="stat-value">{{ $stats['total_users'] }}</div>
                        <div class="stat-note">{{ $stats['total_reviews'] }} ulasan pelanggan</div>
                    </article>
                </div>
            </div>

            {{-- Chart Dashboard --}}
            <div class="d-flex align-items-end justify-content-between gap-3 mb-3 mt-4">
                <div>
                    <div class="section-kicker">Analitik Studio</div>
                    <h3 class="section-title">Statistik dan Performa</h3>
                    <p class="section-description mb-0">
                        Visualisasi aktivitas dan performa Studio MUA HAWZA
                    </p>
                </div>
            </div>

            <div class="row g-3 mb-4">
                {{-- Grafik Booking per Bulan --}}
                <div class="col-12 col-xl-8">
                    <section class="chart-panel">
                        <div class="panel-header">
                            <div>
                                <div class="section-kicker">Reservasi</div>
                                <h3 class="panel-heading">Booking per Bulan</h3>
                                <p class="panel-subheading">Jumlah booking selama tahun {{ now()->year }}</p>
                            </div>
                        </div>
                        <div class="chart-body">
                            <canvas id="monthlyBookingChart"></canvas>
                        </div>
                    </section>
                </div>

                {{-- Grafik Layanan Terlaris --}}
                <div class="col-12 col-xl-4">
                    <section class="chart-panel">
                        <div class="panel-header">
                            <div>
                                <div class="section-kicker">Layanan</div>
                                <h3 class="panel-heading">Layanan Terlaris</h3>
                                <p class="panel-subheading">Lima layanan dengan booking terbanyak</p>
                            </div>
                        </div>
                        <div class="chart-body">
                            <canvas id="popularServicesChart"></canvas>
                        </div>
                    </section>
                </div>

                {{-- Grafik Rating --}}
                <div class="col-12">
                    <section class="chart-panel">
                        <div class="panel-header">
                            <div>
                                <div class="section-kicker">Kepuasan Pelanggan</div>
                                <h3 class="panel-heading">Rata-rata Rating</h3>
                                <p class="panel-subheading">Penilaian pelanggan terhadap layanan studio</p>
                            </div>
                        </div>
                        <div class="chart-body">
                            <div class="rating-chart">
                                <canvas id="averageRatingChart"></canvas>
                            </div>
                            <div class="text-center mt-3">
                                <div class="fw-bold" style="font-size:1.5rem;color:#392827">
                                    {{ number_format($averageRating, 1) }} / 5
                                </div>
                                <div class="small" style="color:#8a7774">
                                    Rata-rata dari {{ $stats['total_reviews'] }} ulasan
                                </div>
                            </div>
                        </div>
                    </section>
                </div>
            </div>

            {{-- Bookings and schedule --}}
            <div class="row g-3">
                <div class="col-12 col-xl-8">
                    <section class="panel">
                        <div class="panel-header">
                            <div>
                                <div class="section-kicker">Aktivitas terbaru</div>
                                <h3 class="panel-heading">Booking Terbaru</h3>
                                <p class="panel-subheading">Permintaan reservasi yang baru masuk</p>
                            </div>
                            <div class="text-end">
                                <span class="count-pill">{{ $recentBookings->count() }} data</span>
                                @if (Route::has('admin.bookings.index'))
                                    <div class="mt-2"><a class="text-link" href="{{ route('admin.bookings.index') }}">Lihat semua ↗</a></div>
                                @endif
                            </div>
                        </div>

                        @if ($recentBookings->isEmpty())
                            <div class="empty-state">
                                <div class="empty-icon" aria-hidden="true">
                                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M7 3v4m10-4v4M3 10h18"/></svg>
                                </div>
                                Belum ada data booking yang tercatat.
                            </div>
                        @else
                            <div class="table-responsive">
                                <table class="table booking-table align-middle">
                                    <thead>
                                        <tr>
                                            <th>Pelanggan</th>
                                            <th>Layanan</th>
                                            <th>Tanggal &amp; Waktu</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($recentBookings as $booking)
                                            <tr>
                                                <td>
                                                    <div class="customer-name">{{ $booking->name }}</div>
                                                    <div class="table-muted">{{ $booking->location ?: 'Lokasi belum diisi' }}</div>
                                                </td>
                                                <td>{{ $booking->service_name ?? 'Layanan #' . $booking->service_id }}</td>
                                                <td>
                                                    <div class="fw-bold">{{ \Carbon\Carbon::parse($booking->event_date)->format('d M Y') }}</div>
                                                    <div class="table-muted">{{ substr($booking->event_time, 0, 5) }} WIB</div>
                                                </td>
                                                <td>
                                                    @if ($booking->status === 'confirmed')
                                                        <span class="status-pill status-confirmed">Terkonfirmasi</span>
                                                    @elseif ($booking->status === 'pending')
                                                        <span class="status-pill status-pending">Menunggu</span>
                                                    @else
                                                        <span class="status-pill status-rejected">Ditolak</span>
                                                    @endif
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @endif
                    </section>
                </div>

                <div class="col-12 col-xl-4">
                    <div class="d-flex flex-column gap-3 h-100">
                        <section class="panel">
                            <div class="panel-header">
                                <div>
                                    <div class="section-kicker">Agenda</div>
                                    <h3 class="panel-heading">Jadwal Mendatang</h3>
                                    <p class="panel-subheading">Booking yang telah dikonfirmasi</p>
                                </div>
                                <span class="stat-icon gold" aria-hidden="true">
                                    <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M7 3v4m10-4v4M3 10h18"/></svg>
                                </span>
                            </div>
                            <div class="p-3">
                                @if ($upcomingSchedules->isEmpty())
                                    <div class="empty-state py-4">Belum ada jadwal terkonfirmasi mendatang.</div>
                                @else
                                    <div class="d-flex flex-column gap-2">
                                        @foreach ($upcomingSchedules as $schedule)
                                            <article class="schedule-item">
                                                <div class="d-flex align-items-center justify-content-between gap-2">
                                                    <span class="schedule-date">{{ \Carbon\Carbon::parse($schedule->event_date)->format('d M Y') }}</span>
                                                    <span class="schedule-time">{{ substr($schedule->event_time, 0, 5) }} WIB</span>
                                                </div>
                                                <div class="schedule-name">{{ $schedule->name }}</div>
                                                <div class="schedule-detail">
                                                    {{ $schedule->service_name ?? 'Layanan #' . $schedule->service_id }}
                                                    @if (!empty($schedule->location)) · {{ $schedule->location }} @endif
                                                </div>
                                            </article>
                                        @endforeach
                                    </div>
                                @endif
                            </div>
                        </section>

                        <section class="panel">
                            <div class="panel-header">
                                <div>
                                    <div class="section-kicker">Konten studio</div>
                                    <h3 class="panel-heading">Inventaris</h3>
                                    <p class="panel-subheading">Ringkasan data yang dikelola</p>
                                </div>
                            </div>
                            <div class="px-4 py-2">
                                <div class="module-row">
                                    <span class="module-label"><span class="module-dot"></span>Portofolio</span>
                                    <span class="module-value">{{ $stats['total_portfolios'] }}</span>
                                </div>
                                <div class="module-row">
                                    <span class="module-label"><span class="module-dot" style="background:#b89561"></span>Brand kosmetik</span>
                                    <span class="module-value">{{ $stats['total_brands'] }}</span>
                                </div>
                                <div class="module-row">
                                    <span class="module-label"><span class="module-dot" style="background:#8b7773"></span>Zona transport</span>
                                    <span class="module-value">{{ $stats['total_transport_fees'] }}</span>
                                </div>
                                <div class="module-row">
                                    <span class="module-label"><span class="module-dot" style="background:#d8aaa3"></span>Rating rata-rata</span>
                                    <span class="module-value">{{ number_format($stats['average_rating'], 1) }} / 5</span>
                                </div>
                            </div>
                        </section>
                    </div>
                </div>
            </div>
        </div>
        @endsection

        @push('scripts')
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

        <script>
        document.addEventListener('DOMContentLoaded', function () {
            // 1. Grafik Booking per Bulan
            const monthlyBookingCanvas = document.getElementById('monthlyBookingChart');

            if (monthlyBookingCanvas) {
                new Chart(monthlyBookingCanvas, {
                    type: 'line',
                    data: {
                        labels: @json($monthNames),
                        datasets: [{
                            label: 'Jumlah Booking',
                            data: @json($monthlyBookingData),
                            borderColor: '#c77e7a',
                            backgroundColor: 'rgba(199, 126, 122, 0.15)',
                            borderWidth: 3,
                            fill: true,
                            tension: 0.4,
                            pointBackgroundColor: '#b89561',
                            pointBorderColor: '#fff',
                            pointBorderWidth: 2,
                            pointRadius: 5
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                display: true,
                                position: 'top'
                            }
                        },
                        scales: {
                            y: {
                                beginAtZero: true,
                                ticks: {
                                    precision: 0
                                }
                            }
                        }
                    }
                });
            }

            // 2. Grafik Layanan Terlaris
            const popularServicesCanvas = document.getElementById('popularServicesChart');

            if (popularServicesCanvas) {
                new Chart(popularServicesCanvas, {
                    type: 'bar',
                    data: {
                        labels: @json($popularServices->pluck('service_name')),
                        datasets: [{
                            label: 'Jumlah Booking',
                            data: @json($popularServices->pluck('total')),
                            backgroundColor: [
                                '#c77e7a',
                                '#b89561',
                                '#8b7773',
                                '#d8aaa3',
                                '#e7c99c'
                            ],
                            borderRadius: 8,
                            borderSkipped: false
                        }]
                    },
                    options: {
                        indexAxis: 'y',
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                display: false
                            }
                        },
                        scales: {
                            x: {
                                beginAtZero: true,
                                ticks: {
                                    precision: 0
                                }
                            }
                        }
                    }
                });
            }

            // 3. Grafik Rata-rata Rating
            const averageRatingCanvas = document.getElementById('averageRatingChart');

            if (averageRatingCanvas) {
                new Chart(averageRatingCanvas, {
                    type: 'doughnut',
                    data: {
                        labels: ['Rating', 'Sisa Rating'],
                        datasets: [{
                            data: [
                                {{ $averageRating }},
                                {{ $remainingRating }}
                            ],
                            backgroundColor: ['#c77e7a', '#f3e8e5'],
                            borderWidth: 0,
                            hoverOffset: 5
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        cutout: '75%',
                        plugins: {
                            legend: {
                                position: 'bottom'
                            }
                        }
                    }
                });
            }
        });
        </script>
        @endpush
