<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Dashboard MUA HAWZA</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 10px;
            color: #392827;
        }

        h1 {
            text-align: center;
            color: #8f5552;
            margin-bottom: 5px;
        }

        .subtitle {
            text-align: center;
            margin-bottom: 20px;
            color: #777;
        }

        h3 {
            color: #8f5552;
            margin-top: 22px;
            margin-bottom: 8px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
        }

        th, td {
            border: 1px solid #d8c5c1;
            padding: 7px;
            text-align: left;
        }

        th {
            background-color: #f2c9c4;
        }

        .stats td:first-child {
            width: 35%;
            font-weight: bold;
        }

        .footer {
            margin-top: 25px;
            text-align: right;
            color: #777;
            font-size: 9px;
        }
    </style>
</head>
<body>

    <h1>LAPORAN DASHBOARD MUA HAWZA</h1>
    <div class="subtitle">
        Dicetak pada {{ now()->format('d-m-Y H:i') }}
    </div>

    <h3>1. Ringkasan Statistik</h3>
    <table class="stats">
        <tr><td>Total Pengguna</td><td>{{ $stats['total_users'] }}</td></tr>
        <tr><td>Total Layanan</td><td>{{ $stats['total_services'] }}</td></tr>
        <tr><td>Total Biaya Transportasi</td><td>{{ $stats['total_transport_fees'] }}</td></tr>
        <tr><td>Total Brand</td><td>{{ $stats['total_brands'] }}</td></tr>
        <tr><td>Total Portofolio</td><td>{{ $stats['total_portfolios'] }}</td></tr>
        <tr><td>Total Booking</td><td>{{ $stats['total_bookings'] }}</td></tr>
        <tr><td>Booking Pending</td><td>{{ $stats['pending_bookings'] }}</td></tr>
        <tr><td>Booking Confirmed</td><td>{{ $stats['confirmed_bookings'] }}</td></tr>
        <tr><td>Total Review</td><td>{{ $stats['total_reviews'] }}</td></tr>
        <tr><td>Rata-rata Rating</td><td>{{ $stats['average_rating'] }} / 5</td></tr>
    </table>

    <h3>2. Jumlah Booking Per Bulan ({{ now()->year }})</h3>
    <table>
        <thead>
            <tr>
                <th>Bulan</th>
                <th>Jumlah Booking</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($monthNames as $index => $month)
                <tr>
                    <td>{{ $month }}</td>
                    <td>{{ $monthlyBookingData[$index] }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <h3>3. Daftar Layanan Terlaris</h3>
    <table>
        <thead>
            <tr>
                <th>No.</th>
                <th>Nama Layanan</th>
                <th>Jumlah Booking</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($popularServices as $index => $service)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $service->service_name }}</td>
                    <td>{{ $service->total }}</td>
                </tr>
            @empty
                <tr><td colspan="3">Belum ada data layanan.</td></tr>
            @endforelse
        </tbody>
    </table>

    <h3>4. Daftar Booking Terbaru</h3>
    <table>
        <thead>
            <tr>
                <th>ID Booking</th>
                <th>Tanggal Acara</th>
                <th>Waktu Acara</th>
                <th>Status</th>
                <th>Layanan</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($recentBookings as $booking)
                <tr>
                    <td>{{ $booking->id }}</td>
                    <td>{{ $booking->event_date ?? '-' }}</td>
                    <td>{{ $booking->event_time ?? '-' }}</td>
                    <td>{{ $booking->status ?? '-' }}</td>
                    <td>{{ $booking->service_name ?? '-' }}</td>
                </tr>
            @empty
                <tr><td colspan="5">Belum ada data booking.</td></tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        MUA HAWZA — Laporan Dashboard Admin
    </div>

</body>
</html>
