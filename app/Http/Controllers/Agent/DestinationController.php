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
    public function index(Request $request): View
    {
        Gate::authorize('viewAny', Destination::class);
        $destinations = $request->user()->agency->destinations()->orderBy('name')->paginate(12);

        return view('agent.destinations.index', compact('destinations'));
    }

    public function create(): View
    {
        Gate::authorize('create', Destination::class);

        return view('agent.destinations.form', ['destination' => new Destination]);
    }

    public function store(Request $request): RedirectResponse
    {
        Gate::authorize('create', Destination::class);
        $data = $this->validatedData($request);
        $request->user()->agency->destinations()->create($data);

        return redirect()->route('agent.destinations.index')->with('success', 'Destination created.');
    }

    public function edit(Destination $destination): View
    {
        Gate::authorize('update', $destination);

        return view('agent.destinations.form', compact('destination'));
    }

    public function update(Request $request, Destination $destination): RedirectResponse
    {
        Gate::authorize('update', $destination);
        $destination->update($this->validatedData($request, $destination));

        return redirect()->route('agent.destinations.index')->with('success', 'Destination updated.');
    }

    private function validatedData(Request $request, ?Destination $destination = null): array
    {
        $agencyId = $request->user()->agency->id;

        return $request->validate([
            'name' => [
                'required', 'string', 'max:255',
                Rule::unique('destinations')->where('travel_agency_id', $agencyId)
                    ->where('country', $request->input('country'))->ignore($destination?->id),
            ],
            'country' => ['required', 'string', 'max:100'],
            'description' => ['nullable', 'string'],
            'latitude' => ['required', 'numeric', 'between:-90,90'],
            'longitude' => ['required', 'numeric', 'between:-180,180'],
        ]);
    }
}
