<?php

use App\Http\Controllers\MenuController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ReservationController;
use App\Http\Controllers\TableController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

// Public API routes
Route::get('/tables', [TableController::class, 'index']);
Route::get('/tables/{table}/availability', [TableController::class, 'availability']);
Route::get('/menu', [MenuController::class, 'index']);

// Reservation (public — guests can book without account)
Route::post('/reservations', [ReservationController::class, 'store']);
Route::get('/reservations/{bookingCode}', [ReservationController::class, 'show']);

// Payment
Route::post('/payments/create', [PaymentController::class, 'create']);
Route::post('/payments/webhook', [PaymentController::class, 'webhook']);

// Authenticated API routes
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/user', fn (Request $request) => $request->user());
    Route::get('/my-reservations', [ReservationController::class, 'myReservations']);
    Route::post('/reservations/{reservation}/cancel', [ReservationController::class, 'cancel']);

    // Admin-only menu management
    Route::middleware('can:admin')->group(function () {
        Route::post('/menu', [MenuController::class, 'store']);
        Route::put('/menu/{menuItem}', [MenuController::class, 'update']);
        Route::delete('/menu/{menuItem}', [MenuController::class, 'destroy']);
    });
});
