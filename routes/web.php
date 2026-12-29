<?php

use App\Http\Controllers\Agent;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterAgentController;
use App\Http\Controllers\Auth\RegisterCustomerController;
use App\Http\Controllers\Customer;
use App\Http\Controllers\DashboardRedirectController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PackageDetailController;
use Illuminate\Support\Facades\Route;

// Public catalogue home (guests and signed-in users).
Route::get('/', HomeController::class)->name('home');
Route::get('/packages/{package}', PackageDetailController::class)->name('packages.show');

/*
|--------------------------------------------------------------------------
| Guest-only: login and registration
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store']);

    Route::get('/register', [RegisterCustomerController::class, 'create'])->name('register');
    Route::post('/register', [RegisterCustomerController::class, 'store']);

    Route::get('/register/agent', [RegisterAgentController::class, 'create'])->name('register.agent');
    Route::post('/register/agent', [RegisterAgentController::class, 'store']);
});

/*
|--------------------------------------------------------------------------
| Signed-in users
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');

    // Role-aware entry point: /dashboard forwards to the agent or customer area.
    Route::get('/dashboard', DashboardRedirectController::class)->name('dashboard');

    Route::middleware('role:agent')->prefix('agent')->name('agent.')->group(function () {
        Route::get('/dashboard', Agent\DashboardController::class)->name('dashboard');
        Route::resource('destinations', Agent\DestinationController::class)->except(['show', 'destroy']);
        Route::resource('packages', Agent\PackageController::class)->except(['show', 'destroy']);
        Route::get('/packages/{package}/departures', [Agent\DepartureController::class, 'index'])->name('departures.index');
        Route::post('/packages/{package}/departures', [Agent\DepartureController::class, 'store'])->name('departures.store');
        Route::get('/bookings', [Agent\BookingController::class, 'index'])->name('bookings.index');
        Route::post('/bookings/{booking}/confirm', [Agent\BookingController::class, 'confirm'])->name('bookings.confirm');
        Route::post('/bookings/{booking}/reject', [Agent\BookingController::class, 'reject'])->name('bookings.reject');
    });

    Route::middleware('role:customer')->prefix('customer')->name('customer.')->group(function () {
        Route::get('/dashboard', Customer\DashboardController::class)->name('dashboard');
        Route::post('/packages/{package}/bookings', [Customer\BookingController::class, 'store'])->name('bookings.store');
        Route::post('/bookings/{booking}/cancel', [Customer\BookingController::class, 'cancel'])->name('bookings.cancel');
    });
});
