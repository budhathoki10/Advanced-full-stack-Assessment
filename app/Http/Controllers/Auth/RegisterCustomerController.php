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
        // Take only the form fields that passed validation.
        $userDetails = $request->safe()->only(['name', 'email', 'phone', 'password']);
        $user = new User($userDetails);

        // The form cannot choose a role. This page always creates a customer.
        $user->role = UserRole::Customer;
        $user->save();

        // Sign in the new customer and give them a fresh session ID.
        Auth::login($user);
        $request->session()->regenerate();

        return redirect($user->dashboardUrl());
    }
}
