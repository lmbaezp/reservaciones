<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\UserController;
use App\Http\Controllers\ReservationController;

Route::get('/', function () {
    return view('welcome');
});

// Route::get('/dashboard', function () {
//     return view('dashboard');
// })->middleware(['auth', 'verified'])->name('dashboard');

Route::get('/reservations/dashboard', function () {
    return view('reservations.dashboard');
})->middleware(['auth', 'verified'])->name('reservations.dashboard');

Route::get('/consultant/dashboard', function () {
    return view('consultant.dashboard');
})->middleware(['auth', 'verified'])->name('consultant.dashboard');

Route::get('/client/dashboard', function () {
    return view('client.dashboard');
})->middleware(['auth', 'verified'])->name('client.dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::resource('users', UserController::class);

    Route::get('/reservations/calendar', [ReservationController::class, 'reservationsCalendar'])->name('reservations.calendar');
    Route::get('/reservations/fullcalendar', [ReservationController::class, 'getAllReservations'])->name('reservations.fullcalendar');
    Route::get('/reservations/payments', [ReservationController::class, 'showPayments'])->name('reservations.payments');
    Route::resource('reservations', ReservationController::class);
    Route::post('/reservations/cancel', [ReservationController::class, 'cancel'])->name('reservations.cancel');

    Route::get('/consultant/index', [ReservationController::class, 'indexConsultant'])->name('consultant.index');
    Route::get('/consultant/calendar', [ReservationController::class, 'reservationsCalendar'])->name('consultant.calendar');

    Route::get('/client/index', [ReservationController::class, 'indexClient'])->name('client.index');
    Route::get('/client/calendar', [ReservationController::class, 'clientCalendar'])->name('client.calendar');
    Route::get('/client/fullcalendar', [ReservationController::class, 'getReservationsByClient'])->name('client.fullcalendar');
    Route::get('/client/payments', [ReservationController::class, 'showPaymentsByClient'])->name('client.payments');
    Route::get('/client/create', [ReservationController::class, 'clientReservation'])->name('client.create');

    Route::post('/paypal', [ReservationController::class, 'completePayment']);
});

Route::get('welcome/fullcalendar', [ReservationController::class, 'getAllReservationsLanding'])->name('welcome.fullcalendar');


require __DIR__.'/auth.php';
