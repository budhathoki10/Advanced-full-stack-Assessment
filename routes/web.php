<?php

use App\Http\Controllers\Agent;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterAgentController;
use App\Http\Controllers\Auth\RegisterCustomerController;
use App\Http\Controllers\Customer;
use App\Http\Controllers\DashboardRedirectController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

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
    });

    Route::middleware('role:customer')->prefix('customer')->name('customer.')->group(function () {
        Route::get('/dashboard', Customer\DashboardController::class)->name('dashboard');
    });
});
