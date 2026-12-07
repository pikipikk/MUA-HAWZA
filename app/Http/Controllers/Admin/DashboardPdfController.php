<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class DashboardPdfController extends Controller
{
    public function export()
    {
        // Ringkasan statistik dashboard
        $stats = [
            'total_users' => Schema::hasTable('users')
                ? DB::table('users')->where('role', 'user')->count() : 0,

            'total_services' => Schema::hasTable('services')
                ? DB::table('services')->count() : 0,

            'total_transport_fees' => Schema::hasTable('transport_fees')
                ? DB::table('transport_fees')->count() : 0,

            'total_brands' => Schema::hasTable('brands')
                ? DB::table('brands')->count() : 0,

            'total_portfolios' => Schema::hasTable('portfolios')
                ? DB::table('portfolios')->count() : 0,

            'pending_bookings' => Schema::hasTable('bookings')
                ? DB::table('bookings')->where('status', 'pending')->count() : 0,

            'confirmed_bookings' => Schema::hasTable('bookings')
                ? DB::table('bookings')->where('status', 'confirmed')->count() : 0,

            'total_bookings' => Schema::hasTable('bookings')
                ? DB::table('bookings')->count() : 0,

            'total_reviews' => Schema::hasTable('reviews')
                ? DB::table('reviews')->count() : 0,

            'average_rating' => Schema::hasTable('reviews')
                && DB::table('reviews')->exists()
                    ? round((float) DB::table('reviews')->avg('rating'), 1)
                    : 0,
        ];

        // Booking per bulan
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

        // Lima layanan terlaris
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

        // Enam booking terbaru
        $recentBookings = collect();

        if (Schema::hasTable('bookings')) {
            $recentBookings = DB::table('bookings')
                ->when(
                    Schema::hasTable('services'),
                    function ($query) {
                        $query->leftJoin(
                            'services',
                            'bookings.service_id',
                            '=',
                            'services.id'
                        )->addSelect('services.name as service_name');
                    }
                )
                ->select('bookings.*')
                ->when(
                    Schema::hasTable('services'),
                    function ($query) {
                        $query->addSelect('services.name as service_name');
                    }
                )
                ->orderByDesc('bookings.created_at')
                ->orderByDesc('bookings.id')
                ->limit(6)
                ->get();
        }

        $averageRating = (float) $stats['average_rating'];

        $pdf = Pdf::loadView('admin.exports.dashboard-pdf', [
            'stats' => $stats,
            'monthNames' => $monthNames,
            'monthlyBookingData' => $monthlyBookingData,
            'popularServices' => $popularServices,
            'recentBookings' => $recentBookings,
            'averageRating' => $averageRating,
            'year' => now()->year,
        ])->setPaper('a4', 'landscape');

        return $pdf->download('laporan-dashboard-mua-hawza.pdf');
    }
}
