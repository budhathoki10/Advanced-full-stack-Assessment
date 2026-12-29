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
        // RegisterAgentRequest checks the account and agency fields first.
        $data = $request->validated();

        // Save both records together. If either save fails, neither is kept.
        $user = DB::transaction(function () use ($data) {
            // Create the login account in the users table.
            $user = new User([
                'name' => $data['name'],
                'email' => $data['email'],
                'phone' => $data['phone'] ?? null,
                'password' => $data['password'],
            ]);
            $user->role = UserRole::Agent;
            $user->save();

            // Create the agency and connect it to this user automatically.
            $user->agency()->create([
                'name' => $data['agency_name'],
                'email' => $data['agency_email'],
                'phone' => $data['agency_phone'] ?? null,
                'city' => $data['agency_city'] ?? null,
                'country' => $data['agency_country'] ?? null,
            ]);

            return $user;
        });

        // Sign in the new agent and give them a fresh session ID.
        Auth::login($user);
        $request->session()->regenerate();

        return redirect($user->dashboardUrl());
    }
}
