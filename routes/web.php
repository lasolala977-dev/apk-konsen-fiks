<?php

use App\Http\Controllers\LoginController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\EmailVerificationController;
use App\Http\Controllers\CarController;
use App\Http\Controllers\ReservationController;
use Illuminate\Support\Facades\Route;



Route::get('/', [LoginController::class, 'showLoginPage']);
Route::post('/', [LoginController::class, 'processLogin']);
Route::post('/logout', [LoginController::class, 'processLogout']);

Route::get('/register', [RegisterController::class, 'showRegisterPage']);
Route::post('/register', [RegisterController::class, 'processRegister']);

Route::get('/email/verify', [EmailVerificationController::class, 'showNotice']);
Route::post('/email/verification-notification', [EmailVerificationController::class, 'resend']);
Route::get('/email/verify/{id}/{hash}', [EmailVerificationController::class, 'verify'])
    ->middleware('signed')
    ->name('verification.verify');



Route::get('/home', [MenuController::class, 'showHomePage']);

// ========== CAR ROUTES ==========
Route::get('/cars', [CarController::class, 'index'])->name('cars.index');
Route::get('/cars/search', [CarController::class, 'search'])->name('cars.search');
Route::get('/cars/{car}', [CarController::class, 'show'])->name('cars.show');

// Reservation routes for users
Route::get('/reservations/create/{car}', [ReservationController::class, 'create'])->name('reservations.create');
Route::post('/reservations', [ReservationController::class, 'store'])->name('reservations.store');
Route::get('/reservations', [ReservationController::class, 'myReservations'])->name('reservations.my');
Route::get('/my-reservations', [ReservationController::class, 'myReservations'])->name('my-reservations');
Route::post('/reservations/{id}/cancel', [ReservationController::class, 'cancel'])->name('reservations.cancel');
Route::get('/reservations/{car}/available-dates', [ReservationController::class, 'availableDates'])->name('reservations.available-dates');











Route::get('/admin/dashboard', [MenuController::class, 'showAdminDashboard']);
