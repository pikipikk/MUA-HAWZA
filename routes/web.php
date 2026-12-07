<?php

use App\Http\Controllers\Admin\BookingController;
use App\Http\Controllers\Admin\BrandController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\DashboardPdfController;
use App\Http\Controllers\Admin\HomeSettingController;
use App\Http\Controllers\Admin\PortfolioController;
use App\Http\Controllers\Admin\ReviewController as AdminReviewController;
use App\Http\Controllers\Admin\ServiceController;
use App\Http\Controllers\Admin\TransportFeeController;
use App\Http\Controllers\Api\ScheduleEventController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\ScheduleController;
use App\Exports\DashboardExport;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Maatwebsite\Excel\Facades\Excel;

/*
|--------------------------------------------------------------------------
| P3 - Halaman Beranda
|--------------------------------------------------------------------------
*/
Route::get('/', [HomeController::class, 'index'])
    ->name('home');

/*
|--------------------------------------------------------------------------
| P1 - Autentikasi
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {

    Route::get('/login', [LoginController::class, 'showLoginForm'])
        ->name('login');

    Route::post('/login', [LoginController::class, 'login'])
        ->name('login.submit');

    Route::get('/register', [RegisterController::class, 'showRegistrationForm'])
        ->name('register');

    Route::post('/register', [RegisterController::class, 'register'])
        ->name('register.submit');

});

Route::post('/logout', [LoginController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

/*
|--------------------------------------------------------------------------
| P1 - Dashboard Redirect
|--------------------------------------------------------------------------
*/
Route::get('/dashboard', function () {
    return Auth::user()?->isAdmin()
        ? redirect()->route('admin.dashboard')
        : redirect()->route('home');
})->middleware('auth')->name('dashboard');

/*
|--------------------------------------------------------------------------
| P2 - Katalog Layanan Publik
|--------------------------------------------------------------------------
*/
Route::get('/layanan', [CatalogController::class, 'index'])
    ->name('services.index');

/*
|--------------------------------------------------------------------------
| P6 - Kalender Publik
|--------------------------------------------------------------------------
*/
Route::get('/schedule', [ScheduleController::class, 'index'])
    ->name('schedule.index');

Route::get('/schedule/events', [ScheduleEventController::class, 'index'])
    ->name('schedule.events');

/*
|--------------------------------------------------------------------------
| P1 - Panel Admin
|--------------------------------------------------------------------------
*/
Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'role:admin'])
    ->group(function () {

        Route::get('/', function () {
            return redirect()->route('admin.dashboard');
        });

        Route::get('/dashboard', [DashboardController::class, 'index'])
            ->name('dashboard');

                // Export Dashboard
        Route::get('/dashboard/export-excel', function () {
            return Excel::download(
                new DashboardExport,
                'laporan-dashboard-mua-hawza.xlsx'
            );
        })->name('dashboard.export.excel');

        Route::get('/dashboard/export-pdf', [DashboardPdfController::class, 'export'])
            ->name('dashboard.export.pdf');
        /*
        |--------------------------------------------------------------------------
        | P3 - Kelola Konten Beranda
        |--------------------------------------------------------------------------
        */
        Route::get('/home', [HomeSettingController::class, 'edit'])
            ->name('home.edit');

        Route::put('/home', [HomeSettingController::class, 'update'])
            ->name('home.update');

        /*
        |--------------------------------------------------------------------------
        | P2 - Kelola Layanan dan Biaya Transport
        |--------------------------------------------------------------------------
        */
        Route::resource('services', ServiceController::class)
            ->except('show');

        Route::resource('transport-fees', TransportFeeController::class)
            ->except('show');

        /*
        |--------------------------------------------------------------------------
        | P3 - Kelola Brand dan Portofolio
        |--------------------------------------------------------------------------
        */
        Route::resource('brands', BrandController::class)
            ->except('show');

        Route::resource('portfolios', PortfolioController::class)
            ->except('show');

        /*
        |--------------------------------------------------------------------------
        | P4 - Kelola Reviews Admin
        |--------------------------------------------------------------------------
        */
        Route::get('/reviews', [AdminReviewController::class, 'index'])
            ->name('reviews.index');

        Route::get('/reviews/{review}/edit', [AdminReviewController::class, 'edit'])
            ->name('reviews.edit');

        Route::put('/reviews/{review}', [AdminReviewController::class, 'update'])
            ->name('reviews.update');

        Route::delete('/reviews/{review}', [AdminReviewController::class, 'destroy'])
            ->name('reviews.destroy');

        /*
        |--------------------------------------------------------------------------
        | P6 - Kelola Booking Admin dan Kalender
        |--------------------------------------------------------------------------
        */
        Route::get('/bookings/calendar', [
            BookingController::class,
            'calendar'
        ])->name('bookings.calendar');

        Route::get('/bookings/calendar/events', [
            BookingController::class,
            'calendarEvents'
        ])->name('bookings.calendar.events');

        Route::patch('/bookings/{booking}/status', [
            BookingController::class,
            'updateStatus'
        ])->name('bookings.status');

        Route::resource('bookings', BookingController::class);

    });

/*
|--------------------------------------------------------------------------
| P5 - Form Booking Pelanggan dan WhatsApp
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {

    Route::get('/booking', [
        \App\Http\Controllers\BookingController::class,
        'create'
    ])->name('bookings.create');

    Route::post('/booking', [
        \App\Http\Controllers\BookingController::class,
        'store'
    ])->name('bookings.store');

    Route::get('/booking/riwayat', [
        \App\Http\Controllers\BookingController::class,
        'index'
    ])->name('bookings.index');

    Route::get('/booking/{booking}/sukses', [
        \App\Http\Controllers\BookingController::class,
        'success'
    ])->name('bookings.success');

});

/*
|--------------------------------------------------------------------------
| P4 - Ulasan dan Testimoni Pelanggan
|--------------------------------------------------------------------------
*/
Route::get('/ulasan', [ReviewController::class, 'index'])
    ->name('reviews.index');

Route::middleware('auth')->group(function () {

    Route::get('/ulasan/tulis', [ReviewController::class, 'create'])
        ->name('reviews.create');

    Route::post('/ulasan', [ReviewController::class, 'store'])
        ->name('reviews.store');

    Route::get('/ulasan/{review}/edit', [ReviewController::class, 'edit'])
        ->name('reviews.edit');

    Route::put('/ulasan/{review}', [ReviewController::class, 'update'])
        ->name('reviews.update');

    Route::delete('/ulasan/{review}', [ReviewController::class, 'destroy'])
        ->name('reviews.destroy');

});

/*
|--------------------------------------------------------------------------
| P3 - Portofolio Publik
|--------------------------------------------------------------------------
*/
Route::get('/portofolio', function () {
    $portfolios = \App\Models\Portfolio::orderByDesc('id')->paginate(12);

    $heroPortfolio = $portfolios->first()
        ?? (method_exists(\App\Models\Portfolio::class, 'getAllOrInit')
            ? \App\Models\Portfolio::getAllOrInit()->first()
            : null);

    $secondaryPortfolio = $portfolios->skip(1)->first()
        ?? (method_exists(\App\Models\Portfolio::class, 'getAllOrInit')
            ? \App\Models\Portfolio::getAllOrInit()->skip(1)->first()
            : null);

    $brands = \App\Models\Brand::orderBy('name')->get();
    if ($brands->isEmpty() && method_exists(\App\Models\Brand::class, 'getAllOrInit')) {
        $brands = \App\Models\Brand::getAllOrInit();
    }

    return view('portfolios.index', [
        'portfolios'         => $portfolios,
        'heroPortfolio'      => $heroPortfolio,
        'secondaryPortfolio' => $secondaryPortfolio,
        'brands'             => $brands,
        'services'           => collect(),
        'reviews'            => collect(),
    ]);
})->name('portfolios.index');

/*
|--------------------------------------------------------------------------
| P3 - Brand Publik
|--------------------------------------------------------------------------
*/
Route::get('/brand', function () {
    return view('home', [
        'portfolios'         => \App\Models\Portfolio::orderByDesc('id')->limit(4)->get(),
        'heroPortfolio'      => \App\Models\Portfolio::orderByDesc('id')->first(),
        'secondaryPortfolio' => \App\Models\Portfolio::orderByDesc('id')->skip(1)->first(),
        'brands'             => \App\Models\Brand::orderBy('name')->get(),
        'services'           => collect(),
        'reviews'            => collect(),
    ]);
})->name('brands.index');