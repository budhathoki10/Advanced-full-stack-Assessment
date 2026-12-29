<?php

namespace App\Http\Controllers\Auth;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\RegisterCustomerRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class RegisterCustomerController extends Controller
{
    public function create(): View
    {
        return view('auth.register-customer');
    }

    public function store(RegisterCustomerRequest $request): RedirectResponse
    {
        $user = new User($request->safe()->only(['name', 'email', 'phone', 'password']));
        // `role` is not mass assignable, so a request can never choose its own role.
        $user->role = UserRole::Customer;
        $user->save();

        Auth::login($user);
        $request->session()->regenerate();

        return redirect($user->dashboardUrl());
    }
}
