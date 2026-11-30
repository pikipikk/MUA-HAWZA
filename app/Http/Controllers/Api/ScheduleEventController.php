<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;

class ScheduleEventController extends Controller
{
    public function index(): JsonResponse
    {
        // Gunakan zona waktu Indonesia (WIB)
        $today = now('Asia/Jakarta');

        // Data dummy untuk pengembangan kalender
        $events = [
            [
                'title' => 'Terisi',
                'start' => $today->copy()
                    ->addDays(2)
                    ->setTime(10, 0)
                    ->toIso8601String(),
                'allDay' => false,
            ],
            [
                'title' => 'Terisi',
                'start' => $today->copy()
                    ->addDays(5)
                    ->setTime(13, 30)
                    ->toIso8601String(),
                'allDay' => false,
            ],
        ];

        return response()->json($events);
    }
}
