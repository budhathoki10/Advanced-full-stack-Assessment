<?php

namespace App\Http\Controllers\Agent;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AgencyController extends Controller
{
    // this helps to return the edit form for the agency profile associated with the currently authenticated agent.
    // from this file it return the authenticated agent's agency profile to the edit view, allowing the agent to update their agency information.
    public function edit(Request $request): View
    {
        // get the agency associated with the currently authenticated agent
        $agency = $request->user()->agency;
        abort_if($agency === null, 403, 'No agency is linked to this account.');
        Gate::authorize('update', $agency);
// `compact('agency')` creates an array **containing the `$agency` object**:
        return view('agent.agency.edit', compact('agency'));
    }

    public function update(Request $request): RedirectResponse
    {
        $agency = $request->user()->agency;
        abort_if($agency === null, 403, 'No agency is linked to this account.');

        //It checks whether the **logged-in agent owns that specific agency**.
        //For example, if Sita owns Himalayan Travels, she can edit Himalayan Travels. She cannot edit another agent’s agency.
        Gate::authorize('update', $agency);

        // Store contact details in the same format used during registration.
        $request->merge([
            'email' => is_string($request->input('email')) ? mb_strtolower(trim($request->input('email'))) : $request->input('email'),
            'phone' => $request->filled('phone') ? trim((string) $request->input('phone')) : null,
        ]);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255', Rule::unique('travel_agencies', 'name')->ignore($agency->id)],
            'description' => ['nullable', 'string', 'max:5000'],
            'email' => ['required', 'string', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:30', 'regex:/^[0-9+()\-\s.]{6,}$/'],
            'address' => ['nullable', 'string', 'max:255'],
            'city' => ['nullable', 'string', 'max:100'],
            'country' => ['nullable', 'string', 'max:100'],
        ], [
            'name.unique' => 'An agency with this name is already registered.',
            'phone.regex' => 'Enter a valid phone number, for example +977 01-4412345.',
        ]);

        $agency->update($data);

        return redirect()->route('agent.agency.edit')->with('success', 'Agency profile updated.');
    }
}
