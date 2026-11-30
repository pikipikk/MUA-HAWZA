<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class BookingController extends Controller
{
    /**
     * Menampilkan kalender booking untuk admin.
     */
    public function calendar(): View
    {
        return view('admin.bookings.calendar');
    }
}
