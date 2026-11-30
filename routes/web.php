<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ServiceController;
use App\Http\Controllers\Admin\TransportFeeController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| P3 - Beranda
|--------------------------------------------------------------------------
*/
Route::get('/', [HomeController::class, 'index'])->name('home');

/*
|--------------------------------------------------------------------------
| P1 - Halaman Publik & Autentikasi
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->name('login.submit');

    Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
    Route::post('/register', [RegisterController::class, 'register'])->name('register.submit');
});

Route::post('/logout', [LoginController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

Route::get('/dashboard', function () {
    return Auth::user()?->isAdmin()
        ? redirect()->route('admin.dashboard')
        : redirect()->route('home');
})->middleware('auth')->name('dashboard');

/*
|--------------------------------------------------------------------------
| P2 - Katalog (Publik)
|--------------------------------------------------------------------------
*/
Route::get('/layanan', [CatalogController::class, 'index'])->name('services.index');

/*
|--------------------------------------------------------------------------
| P1 - Panel Admin (Role: admin)
|--------------------------------------------------------------------------
*/
Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'role:admin'])
    ->group(function () {
        Route::get('/', fn () => redirect()->route('admin.dashboard'));
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        // P2: admin.services.* & admin.transport-fees.*
        Route::resource('services', ServiceController::class)->except('show');
        Route::resource('transport-fees', TransportFeeController::class)->except('show');

        // P3: admin.portfolios.* & admin.brands.*
        Route::resource('brands', Admin\BrandController::class)->except('show');
        Route::resource('portfolios', Admin\PortfolioController::class)->except('show');

        // P4: admin.reviews.*
        // P6: admin.bookings.*
    });

/*
|--------------------------------------------------------------------------
|feat/katalog
| P2 - Katalog (publik)
|--------------------------------------------------------------------------
*/
Route::get('/layanan/{service}', [CatalogController::class, 'show'])->name('services.show');


/*
|--------------------------------------------------------------------------
| Referensi Route Publik Tim Lain (P2 - P5)
| Referensi Route Publik Tim Lain (P3 - P5)
|--------------------------------------------------------------------------
| Navbar & footer otomatis mengaktifkan tautan jika route di bawah ini
| sudah didaftarkan oleh masing-masing branch:
| - P3: portfolios.index
| - P4: reviews.index
| - P5: bookings.create, bookings.index
| Updated upstream
*/


/*
|--------------------------------------------------------------------------
| Referensi Route Publik Tim Lain (P2 - P5)
|--------------------------------------------------------------------------
| Navbar & footer otomatis mengaktifkan tautan jika route di bawah ini
| sudah didaftarkan oleh masing-masing branch:
| - P3: portfolios.index
| - P4: reviews.index
| - P5: bookings.create, bookings.index
*/

/*
|--------------------------------------------------------------------------
| P5 - Form Booking (Sisi User) & WhatsApp
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    // Form booking pelanggan
    Route::get('/booking', [
        \App\Http\Controllers\BookingController::class,
        'create'
    ])->name('bookings.create');

    // Menyimpan booking
    Route::post('/booking', [
        \App\Http\Controllers\BookingController::class,
        'store'
    ])->name('bookings.store');

    // Riwayat booking pelanggan
    Route::get('/booking/riwayat', [
        \App\Http\Controllers\BookingController::class,
        'index'
    ])->name('bookings.index');

    // Halaman sukses booking
    Route::get('/booking/{booking}/sukses', [
        \App\Http\Controllers\BookingController::class,
        'success'
    ])->name('bookings.success');

});

