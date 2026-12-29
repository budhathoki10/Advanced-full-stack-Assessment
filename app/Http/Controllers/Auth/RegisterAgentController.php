<?php

namespace App\Http\Controllers\Auth;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\RegisterAgentRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class RegisterAgentController extends Controller
{
    public function create(): View
    {
        return view('auth.register-agent');
    }

    public function store(RegisterAgentRequest $request): RedirectResponse
    {
        $data = $request->validated();

        // The account and its agency are created together or not at all.
        $user = DB::transaction(function () use ($data) {
            $user = new User([
                'name' => $data['name'],
                'email' => $data['email'],
                'phone' => $data['phone'] ?? null,
                'password' => $data['password'],
            ]);
            $user->role = UserRole::Agent;
            $user->save();

            $user->agency()->create([
                'name' => $data['agency_name'],
                'email' => $data['agency_email'],
                'phone' => $data['agency_phone'] ?? null,
                'city' => $data['agency_city'] ?? null,
                'country' => $data['agency_country'] ?? null,
            ]);

            return $user;
        });

        Auth::login($user);
        $request->session()->regenerate();

        return redirect($user->dashboardUrl());
    }
}
