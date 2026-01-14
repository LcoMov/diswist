<?php

use Illuminate\Support\Facades\Route;

// GLOBAL
use App\Http\Controllers\AuthController;
use App\Http\Controllers\User\HomeController;
use App\Http\Controllers\UserDashboardController;
use App\Http\Controllers\ReviewController;

// ADMIN
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\WisataController;
use App\Http\Controllers\Admin\ArtikelController;
use App\Http\Controllers\Admin\HotelController;
use App\Http\Controllers\Admin\KulinerController;
use App\Http\Controllers\Admin\PackageController;

// BOOKING
use App\Http\Controllers\User\BookingController;

/*
|--------------------------------------------------------------------------
| PUBLIC / USER
|--------------------------------------------------------------------------
*/
Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/wisata', [HomeController::class, 'wisata'])->name('wisata');
Route::get('/wisata/{id}', [HomeController::class, 'detail'])->name('wisata.detail');

Route::get('/kuliner', [HomeController::class, 'kuliner'])->name('kuliner');
Route::get('/kuliner/{id}', [HomeController::class, 'kulinerDetail'])->name('kuliner.detail');

Route::get('/hotel', [HomeController::class, 'hotel'])->name('hotel');
Route::get('/hotel/{id}', [HomeController::class, 'hotelDetail'])->name('hotel.detail');

Route::get('/paket', [HomeController::class, 'paket'])->name('paket');

Route::get('/artikel', [HomeController::class, 'artikel'])->name('artikel');
Route::get('/artikel/{id}', [HomeController::class, 'artikelDetail'])->name('artikel.detail');

/*
|--------------------------------------------------------------------------
| AUTH
|--------------------------------------------------------------------------
*/
Route::get('/login', [AuthController::class, 'loginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'registerForm'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

/*
|--------------------------------------------------------------------------
| USER (LOGIN REQUIRED)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {

    Route::get('/dashboard', [UserDashboardController::class, 'index'])->name('user.dashboard');
    Route::get('/dashboard/pay/{id}', [UserDashboardController::class, 'pay'])->name('user.pay');

    Route::get('/booking', [BookingController::class, 'create'])->name('booking.create');
    Route::post('/booking', [BookingController::class, 'store'])->name('booking.store');
    Route::get('/booking/success', [BookingController::class, 'success'])->name('booking.success');

    Route::post('/reviews', [ReviewController::class, 'store'])->name('reviews.store');
});

/*
|--------------------------------------------------------------------------
| ADMIN (PROTECTED)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'admin'])->prefix('admin')->group(function () {

    Route::get('/', [AdminController::class, 'dashboard'])->name('admin.dashboard');

    Route::resource('/wisata', WisataController::class);
    Route::resource('/artikel', ArtikelController::class);
    Route::resource('/hotel', HotelController::class);
    Route::resource('/kuliner', KulinerController::class);
    Route::resource('/paket', PackageController::class);

    // USERS MANAGEMENT
    Route::get('/users', [App\Http\Controllers\Admin\UserController::class, 'index'])->name('admin.users.index');
    Route::get('/users/{id}', [App\Http\Controllers\Admin\UserController::class, 'show'])->name('admin.users.show');

    Route::delete('/wisata/galeri/{id}', [WisataController::class, 'destroyGaleri'])->name('admin.wisata.galeri.destroy');
    Route::delete('/hotel/galeri/{id}', [HotelController::class, 'destroyGaleri'])->name('admin.hotel.galeri.destroy');
});

use App\Http\Controllers\Api\WisataApiController;
use App\Http\Controllers\Api\ArtikelApiController;
use App\Http\Controllers\Api\KulinerApiController;
use App\Http\Controllers\Api\HotelApiController;
use App\Http\Controllers\Api\PaketApiController;
use App\Http\Controllers\Api\AuthApiController;

/*
|--------------------------------------------------------------------------
| API ROUTES (TEMPORARY - LARAVEL 11 SAFE)
|--------------------------------------------------------------------------
*/

Route::prefix('api')->group(function () {

    // WISATA
    Route::get('/wisata', [WisataApiController::class, 'index']);
    Route::get('/wisata/{id}', [WisataApiController::class, 'show']);
    Route::get('/wisata-search', [WisataApiController::class, 'search']);

    // ARTIKEL
    Route::get('/artikel', [ArtikelApiController::class, 'index']);
    Route::get('/artikel/{id}', [ArtikelApiController::class, 'show']);
    Route::get('/artikel-search', [ArtikelApiController::class, 'search']);

    // KULINER
    Route::get('/kuliner', [KulinerApiController::class, 'index']);
    Route::get('/kuliner/{id}', [KulinerApiController::class, 'show']);
    Route::get('/kuliner-search', [KulinerApiController::class, 'search']);

    // HOTEL
    Route::get('/hotel', [HotelApiController::class, 'index']);
    Route::get('/hotel/{id}', [HotelApiController::class, 'show']);
    Route::get('/hotel-search', [HotelApiController::class, 'search']);

    // PAKET
    Route::get('/paket', [PaketApiController::class, 'index']);
    Route::get('/paket/{id}', [PaketApiController::class, 'show']);

    // LOGIN
    Route::post('/login', [AuthApiController::class, 'login']);
});
