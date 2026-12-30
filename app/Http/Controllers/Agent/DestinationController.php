<?php

namespace App\Http\Controllers\Agent;

use App\Enums\DestinationStatus;
use App\Http\Controllers\Controller;
use App\Models\Destination;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class DestinationController extends Controller
{
    public function index(Request $request): View
    {
        Gate::authorize('viewAny', Destination::class);

        // signed in user agent's agency is fetched from the request to ensure that only destinations associated with that agency are displayed.
        $agency = $request->user()->agency;
        abort_if($agency === null, 403, 'No agency is linked to this account.');

        // Only this agency's destinations are ever queried.
        $destinations = $agency->destinations()
            ->orderBy('name') // sort by alphabetical order of destination names
            ->orderBy('id') // secondary sort by id to ensure consistent ordering when names are identical
            ->paginate(10); // paginate results to show 10 destinations per page

            // return the destintion array
        return view('agent.destinations.index', [
            'destinations' => $destinations,
        ]);
    }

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
        // The rules live in validated() so create and edit check the same things.
        $data = $this->validated($request, $agency->id);

        // Creating through the relationship sets travel_agency_id from the signed-in agent.
        $agency->destinations()->create($data + ['status' => DestinationStatus::Draft]);

        return redirect()->route('agent.destinations.index')
            ->with('success', 'Destination created.');
    }

    public function edit(Destination $destination): View
    {
        Gate::authorize('update', $destination);
        return view('agent.destinations.edit', compact('destination'));
    }

    public function update(Request $request, Destination $destination): RedirectResponse
    {
        Gate::authorize('update', $destination);

        $data = $this->validated($request, $destination->travel_agency_id, $destination);

        $destination->update($data);

        return redirect()->route('agent.destinations.index')
            ->with('success', 'Destination updated.');
    }

    public function destroy(Destination $destination): RedirectResponse
    {
        Gate::authorize('delete', $destination);

        $deleted = DB::transaction(function () use ($destination) {
            $destination = Destination::whereKey($destination->id)->lockForUpdate()->firstOrFail();
            if ($destination->departures()->whereHas('bookings')->exists()) {
                return false;
            }
            $destination->delete();
            return true;
        });
        if (! $deleted) {
            return redirect()->route('agent.destinations.edit', $destination)
                ->with('error', 'This destination has bookings and cannot be deleted.');
        }

        return redirect()->route('agent.destinations.index')
            ->with('success', 'Destination deleted.');
    }

    /**
     * Validate the destination form. A name only has to be unique within the same agency and country,
     * and when editing, the destination's own row is ignored so saving it unchanged is not a duplicate.
     */
    private function validated(Request $request, int $agencyId, ?Destination $destination = null): array
    {
        $country = $request->input('country');

        return $request->validate([
            'name' => [
                'required', 'string', 'max:255',
                Rule::unique('destinations')->where('travel_agency_id', $agencyId)
                    ->where('country', is_string($country) ? $country : '')
                    ->ignore($destination?->id),
            ],
            'title' => ['required', 'string', 'max:255', Rule::unique('destinations', 'title')->where('travel_agency_id', $agencyId)->ignore($destination?->id)],
            'base_price' => ['required', 'numeric', 'decimal:0,2', 'min:0.01', 'max:99999999.99'],
            'duration_days' => ['required', 'integer', 'min:1', 'max:365'],
            'country' => ['required', 'string', 'max:100'],
            'description' => ['nullable', 'string', 'max:5000'],
            'latitude' => ['required', 'numeric', 'between:-90,90'],
            'longitude' => ['required', 'numeric', 'between:-180,180'],
        ], [
            'name.unique' => 'This destination already exists for your agency and country.',
        ]);
    }
}
