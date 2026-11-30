<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;

class ScheduleEventController extends Controller
{
    /**
     * Menampilkan jadwal booking yang sudah dikonfirmasi
     * kepada pengunjung website.
     *
     * Informasi pelanggan tidak ditampilkan di kalender publik.
     */
    public function index(): JsonResponse
    {
        $bookings = Booking::query()
            ->where('status', 'confirmed')
            ->get([
                'id',
                'event_date',
                'event_time',
            ]);

        $events = $bookings->map(function (Booking $booking) {

            $start = Carbon::parse(
                $booking->event_date->format('Y-m-d') . ' ' . $booking->event_time,
                'Asia/Jakarta'
            );

            return [
                'title' => 'Terisi',
                'start' => $start->toIso8601String(),
                'allDay' => false,
            ];
        });

        return response()->json($events);
    }
}
