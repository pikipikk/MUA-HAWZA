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
            min-height: 550px;
        }

        .calendar-information {
            font-size: 13px;
        }
    </style>
@endpush

@section('content')

<div class="container-fluid py-3">

    {{-- Informasi sementara --}}
    <div class="alert alert-info">
        <strong>Informasi:</strong>
        Kalender ini menggunakan data dummy sementara.
        Data akan dihubungkan dengan database Booking setelah integrasi P5.
    </div>

    {{-- Statistik sementara --}}
    <div class="row g-3 mb-4">

        <div class="col-md-6">
            <div class="card shadow-sm border-0 rounded-3">
                <div class="card-body">
                    <p class="text-muted mb-1">Booking Confirmed</p>
                    <h3 class="fw-bold text-success mb-0">2</h3>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card shadow-sm border-0 rounded-3">
                <div class="card-body">
                    <p class="text-muted mb-1">Jadwal Contoh</p>
                    <h3 class="fw-bold mb-0">2</h3>
                </div>
            </div>
        </div>

    </div>

    {{-- Kalender --}}
    <div class="card shadow-sm booking-calendar-card">

        <div class="card-body p-3 p-md-4">

            <h5 class="fw-bold mb-1">
                Kalender Jadwal Makeup
            </h5>

            <p class="text-muted calendar-information mb-4">
                Menampilkan booking yang sudah dikonfirmasi admin.
            </p>

            <div id="adminCalendar"></div>

            <hr>

            <div class="d-flex flex-wrap gap-3 calendar-information">
                <span>
                    <span class="badge bg-success">Confirmed</span>
                    Jadwal dikonfirmasi
                </span>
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

    const events = [
        {
            id: 1,
            title: 'Sari - Wisuda',
            start: '2026-12-02T10:00:00+07:00',
            allDay: false,
            backgroundColor: '#198754',
            borderColor: '#198754',
            extendedProps: {
                customer: 'Sari',
                service: 'Wisuda',
                status: 'confirmed'
            }
        },
        {
            id: 2,
            title: 'Dina - Fresh Look',
            start: '2026-12-05T13:30:00+07:00',
            allDay: false,
            backgroundColor: '#198754',
            borderColor: '#198754',
            extendedProps: {
                customer: 'Dina',
                service: 'Fresh Look',
                status: 'confirmed'
            }
        }
    ];

    const calendar = new FullCalendar.Calendar(calendarElement, {

        initialView: 'dayGridMonth',
        height: 'auto',
        locale: 'id',
        firstDay: 1,

        headerToolbar: {
            left: 'prev,next today',
            center: 'title',
            right: 'dayGridMonth,timeGridWeek,listMonth'
        },

        events: events,

        displayEventTime: true,

        eventTimeFormat: {
            hour: '2-digit',
            minute: '2-digit',
            hour12: false
        },

        eventClick: function(info) {

            const event = info.event;

            const customer = event.extendedProps.customer;
            const service = event.extendedProps.service;

            alert(
                'DETAIL BOOKING\n\n' +
                'Nama Pelanggan: ' + customer + '\n' +
                'Layanan Makeup: ' + service + '\n' +
                'Tanggal: ' + event.start.toLocaleDateString('id-ID') + '\n' +
                'Jam: ' + event.start.toLocaleTimeString('id-ID', {
                    hour: '2-digit',
                    minute: '2-digit',
                    hour12: false,
                    timeZone: 'Asia/Jakarta'
                }) + ' WIB\n' +
                'Status: Confirmed'
            );
        }

    });

    calendar.render();

});
</script>

@endpush
