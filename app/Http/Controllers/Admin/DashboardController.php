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

        // Data grafik booking per bulan
        $monthNames = [
            'Januari', 'Februari', 'Maret', 'April',
            'Mei', 'Juni', 'Juli', 'Agustus',
            'September', 'Oktober', 'November', 'Desember'
        ];

        $monthlyBookingData = array_fill(0, 12, 0);

        if (
            Schema::hasTable('bookings') &&
            Schema::hasColumn('bookings', 'event_date')
        ) {
            $monthlyBookings = DB::table('bookings')
                ->selectRaw('MONTH(event_date) as month, COUNT(*) as total')
                ->whereYear('event_date', now()->year)
                ->groupByRaw('MONTH(event_date)')
                ->get();

            foreach ($monthlyBookings as $item) {
                $monthlyBookingData[$item->month - 1] = (int) $item->total;
            }
        }

        // Data grafik layanan terlaris
        $popularServices = collect();

        if (
            Schema::hasTable('bookings') &&
            Schema::hasTable('services') &&
            Schema::hasColumn('bookings', 'service_id')
        ) {
            $popularServices = DB::table('bookings')
                ->join('services', 'bookings.service_id', '=', 'services.id')
                ->select(
                    'services.name as service_name',
                    DB::raw('COUNT(bookings.id) as total')
                )
                ->groupBy('services.id', 'services.name')
                ->orderByDesc('total')
                ->limit(5)
                ->get();
        }

        // Data grafik rata-rata rating
        $averageRating = (float) $stats['average_rating'];
        $remainingRating = max(0, 5 - $averageRating);

        return view('admin.dashboard', [
            'stats' => $stats,
            'recentBookings' => $recentBookings,
            'upcomingSchedules' => $upcomingSchedules,
            'waNumber' => config('booking.wa_number'),

            'monthNames' => $monthNames,
            'monthlyBookingData' => $monthlyBookingData,
            'popularServices' => $popularServices,
            'averageRating' => $averageRating,
            'remainingRating' => $remainingRating,
        ]);


    }
}
