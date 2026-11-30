@extends('layouts.admin')

@section('title', 'Kalender Booking')
@section('page-title', 'Kalender Booking')
@section('page-subtitle', 'Kelola dan pantau jadwal makeup pelanggan')

@push('styles')
    <link href="https://cdn.jsdelivr.net/npm/fullcalendar@7.1.5/skeleton.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/fullcalendar@7.1.5/themes/classic/theme.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/fullcalendar@7.1.5/themes/classic/palette.css" rel="stylesheet">

    <style>
        .booking-calendar-card {
            border: 0;
            border-radius: 14px;
        }

        #adminCalendar {
            min-height: 500px;
        }

        .calendar-legend {
            font-size: 13px;
        }

        .calendar-info {
            color: #777;
            font-size: 13px;
        }
    </style>
@endpush

@section('content')

<div class="container-fluid py-3">

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card shadow-sm booking-calendar-card">

        <div class="card-body p-3 p-md-4">

            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">

                <div>
                    <h5 class="fw-bold mb-1">
                        Kalender Jadwal Makeup
                    </h5>

                    <p class="calendar-info mb-0">
                        Menampilkan booking yang sudah dikonfirmasi.
                    </p>
                </div>

                <div class="d-flex gap-2">

                    <a href="{{ route('admin.bookings.index') }}"
                       class="btn btn-outline-secondary btn-sm">
                        Daftar Booking
                    </a>

                    <a href="{{ route('admin.bookings.create') }}"
                       class="btn btn-primary btn-sm">
                        + Tambah Booking
                    </a>

                </div>

            </div>

            <div id="adminCalendar"></div>

            <hr>

            <div class="calendar-legend d-flex flex-wrap gap-3">

                <span>
                    <span class="badge bg-success">Confirmed</span>
                    Jadwal dikonfirmasi
                </span>

            </div>

            <div class="calendar-info mt-3">
                Klik salah satu jadwal untuk melihat detail pelanggan.
                Semua waktu menggunakan WIB.
            </div>

        </div>
    </div>

</div>

@endsection

@push('scripts')

<script src="https://cdn.jsdelivr.net/npm/fullcalendar@7.1.5/all/global.js"></script>

<script src="https://cdn.jsdelivr.net/npm/fullcalendar@7.1.5/themes/classic/global.js"></script>

<script src="https://cdn.jsdelivr.net/npm/fullcalendar@7.1.5/locales/id/global.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const calendarElement = document.getElementById('adminCalendar');

    const calendar = new FullCalendar.Calendar(calendarElement, {

        initialView: 'dayGridMonth',

        height: 'auto',

        locale: 'id',

        timeZone: 'Asia/Jakarta',

        firstDay: 1,

        headerToolbar: {
            left: 'prev,next today',
            center: 'title',
            right: 'dayGridMonth,timeGridWeek,listMonth'
        },

        buttonText: {
            today: 'Hari ini',
            month: 'Bulan',
            week: 'Minggu',
            list: 'Daftar'
        },

        // Mengambil data booking langsung dari database.
        events: {
            url: "{{ route('admin.bookings.calendar.events') }}",
            method: 'GET',
            failure: function () {
                alert('Gagal mengambil data jadwal booking.');
            }
        },

        displayEventTime: true,

        eventTimeFormat: {
            hour: '2-digit',
            minute: '2-digit',
            hour12: false
        },

        eventDisplay: 'block',

        eventColor: '#198754',

        eventClick: function (info) {

            info.jsEvent.preventDefault();

            const event = info.event;

            const customer = event.extendedProps.customer || '-';
            const service = event.extendedProps.service || '-';
            const location = event.extendedProps.location || '-';
            const status = event.extendedProps.status || '-';
            const notes = event.extendedProps.notes || '-';

            const date = event.start.toLocaleDateString('id-ID', {
                day: '2-digit',
                month: 'long',
                year: 'numeric',
                timeZone: 'Asia/Jakarta'
            });

            const time = event.start.toLocaleTimeString('id-ID', {
                hour: '2-digit',
                minute: '2-digit',
                hour12: false,
                timeZone: 'Asia/Jakarta'
            });

            alert(
                'DETAIL BOOKING\n\n' +
                'Nama Pelanggan: ' + customer + '\n' +
                'Layanan Makeup: ' + service + '\n' +
                'Tanggal: ' + date + '\n' +
                'Jam: ' + time + ' WIB\n' +
                'Lokasi: ' + location + '\n' +
                'Status: ' + status + '\n' +
                'Catatan: ' + notes
            );

        }

    });

    calendar.render();

});
</script>

@endpush
