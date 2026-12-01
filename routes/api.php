<?php

use App\Http\Controllers\HealthController;
use App\Http\Controllers\Api\AdminController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\BarberController;
use App\Http\Controllers\Api\BookingController;
use App\Http\Controllers\Api\ServiceController;
use Illuminate\Support\Facades\Route;

Route::get('/health', HealthController::class);

// Public Auth
Route::post('/auth/register', [AuthController::class, 'register']);
Route::post('/auth/login', [AuthController::class, 'login']);

// Public Catalog
Route::get('/settings', [BookingController::class, 'settings']);
Route::get('/services', [ServiceController::class, 'index']);
Route::get('/barbers', [BarberController::class, 'index']);
Route::get('/barbers/{barber}', [BarberController::class, 'show']);
Route::get('/barbers/{barber}/availability', [BarberController::class, 'availability']);
Route::get('/barbers/{barber}/reviews', [BarberController::class, 'reviews']);
Route::get('/bookings/express-match', [BookingController::class, 'expressMatch']);

// Authenticated Routes (Customer, Barber, Admin)
Route::middleware('auth.token')->group(function () {
    Route::get('/auth/me', [AuthController::class, 'me']);
    Route::post('/auth/logout', [AuthController::class, 'logout']);

    Route::get('/my-bookings', [BookingController::class, 'myBookings']);
    Route::post('/bookings', [BookingController::class, 'store']);
    Route::get('/bookings/{bookingCode}', [BookingController::class, 'show']);
    Route::post('/bookings/{bookingCode}/review', [BookingController::class, 'submitReview']);
    Route::get('/bookings/{bookingCode}/messages', [BookingController::class, 'messages']);
    Route::post('/bookings/{bookingCode}/messages', [BookingController::class, 'sendMessage']);

    // Barber & Admin Only
    Route::middleware('role:admin,barber')->group(function () {
        Route::patch('/bookings/{bookingCode}/status', [BookingController::class, 'updateStatus']);
        Route::get('/admin/dashboard', [AdminController::class, 'dashboard']);
        Route::patch('/admin/barbers/{barber}/status', [AdminController::class, 'updateBarberStatus']);
        Route::patch('/admin/settings', [AdminController::class, 'updateSettings']);
        Route::post('/admin/barbers/{barber}/portfolios', [AdminController::class, 'addPortfolio']);
    });
});
