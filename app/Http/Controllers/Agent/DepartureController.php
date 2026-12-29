<?php

namespace App\Http\Controllers\Agent;

use App\Http\Controllers\Controller;
use App\Models\Package;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class DepartureController extends Controller
{
    public function index(Package $package): View
    {
        Gate::authorize('update', $package);
        $departures = $package->departures()->orderBy('departs_on')->get();

        return view('agent.departures.index', compact('package', 'departures'));
    }

    public function store(Request $request, Package $package): RedirectResponse
    {
        Gate::authorize('update', $package);

        $data = $request->validate([
            'departs_on' => ['required', 'date', 'after_or_equal:today', Rule::unique('departures')->where('package_id', $package->id)],
            'returns_on' => ['required', 'date', 'after:departs_on'],
            'capacity' => ['required', 'integer', 'between:1,65535'],
        ]);

        $package->departures()->create($data);

        return back()->with('success', 'Departure added.');
    }
}
