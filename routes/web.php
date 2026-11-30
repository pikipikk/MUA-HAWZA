
<?php

use App\Http\Controllers\Admin\BookingController;
use App\Http\Controllers\Admin\BrandController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\PortfolioController;
use App\Http\Controllers\Admin\ServiceController;
use App\Http\Controllers\Admin\TransportFeeController;
use App\Http\Controllers\Api\ScheduleEventController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ScheduleController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| P3 - Halaman Beranda
|--------------------------------------------------------------------------
*/
Route::get('/', [HomeController::class, 'index'])
    ->name('home');

/*
|--------------------------------------------------------------------------
| P1 - Halaman Publik dan Autentikasi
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

Route::get('/layanan/{service}', [CatalogController::class, 'show'])
    ->name('services.show');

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
| P1 - Panel Admin (Role: admin)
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
        | P4 - Kelola Reviews
        |--------------------------------------------------------------------------
        */
        // Route P4 ditambahkan oleh anggota P4.

        /*
        |--------------------------------------------------------------------------
        | P6 - Kelola Booking Admin
        |--------------------------------------------------------------------------
        */
        Route::get('/bookings/calendar', [
            BookingController::class,
            'calendar'
        ])->name('bookings.calendar');

    });

/*
|--------------------------------------------------------------------------
| P5 - Form Booking (Sisi User) dan WhatsApp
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
