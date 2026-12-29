<?php

namespace App\Http\Controllers\Agent;

use App\Http\Controllers\Controller;
use App\Models\Destination;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class DestinationController extends Controller
{
    public function create(): View
    {
        Gate::authorize('create', Destination::class);

        return view('agent.destinations.create');
    }

    public function store(Request $request): RedirectResponse
    {
        // authorize if he is real agent or not. if he is not agent then he cannot create destination.
        Gate::authorize('create', Destination::class);
        // getting the agency from signed in user 
        $agency = $request->user()->agency;
        $country = $request->input('country');

        $data = $request->validate([
            'name' => [
                'required', 'string', 'max:255',
                Rule::unique('destinations')->where('travel_agency_id', $agency->id)
                    ->where('country', is_string($country) ? $country : ''),
            ],
            'country' => ['required', 'string', 'max:100'],
            'description' => ['nullable', 'string', 'max:5000'],
            'latitude' => ['required', 'numeric', 'between:-90,90'],
            'longitude' => ['required', 'numeric', 'between:-180,180'],
        ], [
            'name.unique' => 'This destination already exists for your agency and country.',
        ]);

        // Creating through the relationship sets travel_agency_id from the signed-in agent.
        $agency->destinations()->create($data);

        return redirect()->route('agent.destinations.create')
            ->with('success', 'Destination created.');
    }
}
