<?php

use App\Http\Controllers\Agent;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterAgentController;
use App\Http\Controllers\Auth\RegisterCustomerController;
use App\Http\Controllers\Customer;
use App\Http\Controllers\DashboardRedirectController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

// Public catalogue home (guests and signed-in users).
Route::get('/', HomeController::class)->name('home');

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
        Route::get('/agency/edit', [Agent\AgencyController::class, 'edit'])->name('agency.edit');
        Route::put('/agency', [Agent\AgencyController::class, 'update'])->name('agency.update');
        Route::get('/destinations', [Agent\DestinationController::class, 'index'])->name('destinations.index');
        Route::get('/destinations/create', [Agent\DestinationController::class, 'create'])->name('destinations.create');
        Route::post('/destinations', [Agent\DestinationController::class, 'store'])->name('destinations.store');
        Route::get('/destinations/{destination}/edit', [Agent\DestinationController::class, 'edit'])->name('destinations.edit');
        Route::put('/destinations/{destination}', [Agent\DestinationController::class, 'update'])->name('destinations.update');
        Route::delete('/destinations/{destination}', [Agent\DestinationController::class, 'destroy'])->name('destinations.destroy');
    });

    Route::middleware('role:customer')->prefix('customer')->name('customer.')->group(function () {
        Route::get('/dashboard', Customer\DashboardController::class)->name('dashboard');
    });
});
