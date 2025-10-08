<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\TicketController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\PaymentController;

Route::get('/health', function () {
	return ['status' => 'ok'];
});

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
	Route::post('/logout', [AuthController::class, 'logout']);
	Route::get('/me', [AuthController::class, 'me']);

	// Events
	Route::get('/events', [EventController::class, 'index']);
	Route::get('/events/{event}', [EventController::class, 'show']);
	Route::post('/events', [EventController::class, 'store'])->middleware('role:organizer');
	Route::put('/events/{event}', [EventController::class, 'update'])->middleware('role:organizer');
	Route::delete('/events/{event}', [EventController::class, 'destroy'])->middleware('role:organizer');

	// Tickets
	Route::post('/events/{event}/tickets', [TicketController::class, 'store'])->middleware('role:organizer');
	Route::put('/tickets/{ticket}', [TicketController::class, 'update'])->middleware('role:organizer');
	Route::delete('/tickets/{ticket}', [TicketController::class, 'destroy'])->middleware('role:organizer');

	// Bookings
	Route::post('/tickets/{ticket}/bookings', [BookingController::class, 'store'])->middleware('role:customer', 'prevent.double.booking');
	Route::get('/bookings', [BookingController::class, 'index'])->middleware('role:customer');
	Route::put('/bookings/{booking}/cancel', [BookingController::class, 'cancel'])->middleware('role:customer');

	// Payments
	Route::post('/bookings/{booking}/payment', [PaymentController::class, 'pay'])->middleware('role:customer');
	Route::get('/payments/{payment}', [PaymentController::class, 'show']);
});
