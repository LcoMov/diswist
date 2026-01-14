<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Api\WisataApiController;
use App\Http\Controllers\Api\ArtikelApiController;
use App\Http\Controllers\Api\KulinerApiController;
use App\Http\Controllers\Api\HotelApiController;
use App\Http\Controllers\Api\PaketApiController;
use App\Http\Controllers\Api\AuthApiController;

// WISATA
Route::get('/wisata',[WisataApiController::class,'index']);
Route::get('/wisata/{id}',[WisataApiController::class,'show']);
Route::get('/wisata-search',[WisataApiController::class,'search']);

// ARTIKEL
Route::get('/artikel',[ArtikelApiController::class,'index']);
Route::get('/artikel/{id}',[ArtikelApiController::class,'show']);
Route::get('/artikel-search',[ArtikelApiController::class,'search']);

// KULINER
Route::get('/kuliner',[KulinerApiController::class,'index']);
Route::get('/kuliner/{id}',[KulinerApiController::class,'show']);
Route::get('/kuliner-search',[KulinerApiController::class,'search']);

// HOTEL
Route::get('/hotel',[HotelApiController::class,'index']);
Route::get('/hotel/{id}',[HotelApiController::class,'show']);
Route::get('/hotel-search',[HotelApiController::class,'search']);

// PAKET
Route::get('/paket',[PaketApiController::class,'index']);
Route::get('/paket/{id}',[PaketApiController::class,'show']);

// LOGIN API
Route::post('/login',[AuthApiController::class,'login']);

// BOOKING API
use App\Http\Controllers\Api\BookingApiController;

Route::post('/booking', [BookingApiController::class, 'store']);
Route::get('/booking', [BookingApiController::class, 'index']);

