<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Display the admin dashboard overview.
     */
    public function index(): View
    {
        $stats = [
            'total_users' => Schema::hasTable('users')
                ? DB::table('users')->where('role', 'user')->count()
                : 0,
            'total_services' => Schema::hasTable('services')
                ? DB::table('services')->count()
                : 0,
            'total_transport_fees' => Schema::hasTable('transport_fees')
                ? DB::table('transport_fees')->count()
                : 0,
            'total_brands' => Schema::hasTable('brands')
                ? DB::table('brands')->count()
                : 0,
            'total_portfolios' => Schema::hasTable('portfolios')
                ? DB::table('portfolios')->count()
                : 0,
            'pending_bookings' => Schema::hasTable('bookings')
                ? DB::table('bookings')->where('status', 'pending')->count()
                : 0,
            'confirmed_bookings' => Schema::hasTable('bookings')
                ? DB::table('bookings')->where('status', 'confirmed')->count()
                : 0,
            'total_bookings' => Schema::hasTable('bookings')
                ? DB::table('bookings')->count()
                : 0,
            'total_reviews' => Schema::hasTable('reviews')
                ? DB::table('reviews')->count()
                : 0,
            'average_rating' => Schema::hasTable('reviews') && DB::table('reviews')->count() > 0
                ? round((float) DB::table('reviews')->avg('rating'), 1)
                : 0.0,
        ];

        $recentBookings = collect();
        $upcomingSchedules = collect();

        if (Schema::hasTable('bookings')) {
            $hasServices = Schema::hasTable('services');

            $baseQuery = DB::table('bookings')
                ->when($hasServices, function ($query) {
                    $query->leftJoin('services', 'bookings.service_id', '=', 'services.id')
                        ->select('bookings.*', 'services.name as service_name', 'services.price as service_price');
                }, function ($query) {
                    $query->select('bookings.*');
                });

            $recentBookings = (clone $baseQuery)
                ->orderByDesc('bookings.created_at')
                ->orderByDesc('bookings.id')
                ->limit(6)
                ->get();

            $upcomingSchedules = (clone $baseQuery)
                ->where('bookings.status', 'confirmed')
                ->where('bookings.event_date', '>=', now()->toDateString())
                ->orderBy('bookings.event_date')
                ->orderBy('bookings.event_time')
                ->limit(5)
                ->get();
        }

        return view('admin.dashboard', [
            'stats' => $stats,
            'recentBookings' => $recentBookings,
            'upcomingSchedules' => $upcomingSchedules,
            'waNumber' => config('booking.wa_number'),
        ]);
    }
}
