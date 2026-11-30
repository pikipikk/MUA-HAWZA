@extends('layouts.app')

@push('styles')
    <link href="https://cdn.jsdelivr.net/npm/fullcalendar@7.1.5/skeleton.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/fullcalendar@7.1.5/themes/classic/theme.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/fullcalendar@7.1.5/themes/classic/palette.css" rel="stylesheet">

    <style>
        .schedule-calendar-card {
            border: 0;
            border-radius: 14px;
        }

        #calendar {
            min-height: 450px;
        }
    </style>
@endpush

@section('content')

<div class="container py-5">

    <div class="text-center mb-4">

        <h2 class="fw-bold">
            Kalender Jadwal MUA Hawza
        </h2>

        <p class="text-muted">
            Lihat ketersediaan jadwal makeup kami.
        </p>

    </div>

    <div class="card shadow-sm schedule-calendar-card">

        <div class="card-body p-3 p-md-4">

            <div id="calendar"></div>

        </div>

    </div>

    <div class="mt-3">

        <span class="badge bg-success">
            Terisi
        </span>

        <small class="text-muted ms-1">
            Jadwal telah dikonfirmasi
        </small>

    </div>

</div>

@endsection

@push('scripts')

<script src="https://cdn.jsdelivr.net/npm/fullcalendar@7.1.5/all/global.js"></script>

<script src="https://cdn.jsdelivr.net/npm/fullcalendar@7.1.5/themes/classic/global.js"></script>

<script src="https://cdn.jsdelivr.net/npm/fullcalendar@7.1.5/locales/id/global.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const calendarElement = document.getElementById('calendar');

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

        // Mengambil jadwal confirmed dari database.
        events: "{{ route('schedule.events') }}",

        displayEventTime: true,

        eventTimeFormat: {
            hour: '2-digit',
            minute: '2-digit',
            hour12: false
        },

        eventDisplay: 'block',

        eventClick: function (info) {
            info.jsEvent.preventDefault();
        }

    });

    calendar.render();

});
</script>

@endpush
