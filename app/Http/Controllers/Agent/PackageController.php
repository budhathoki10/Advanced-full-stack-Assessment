<?php

namespace App\Http\Controllers\Agent;

use App\Enums\PackageStatus;
use App\Http\Controllers\Controller;
use App\Models\Package;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Enum;
use Illuminate\View\View;

class PackageController extends Controller
{
    public function index(Request $request): View
    {
        Gate::authorize('viewAny', Package::class);
        $packages = $request->user()->agency->packages()
            ->with('destination:id,name,country')
            ->latest()->paginate(12);

        return view('agent.packages.index', compact('packages'));
    }

    public function create(Request $request): View
    {
        Gate::authorize('create', Package::class);
        $package = new Package;
        $destinations = $request->user()->agency->destinations()->orderBy('name')->pluck('name', 'id');

        return view('agent.packages.form', compact('package', 'destinations'));
    }

    public function store(Request $request): RedirectResponse
    {
        Gate::authorize('create', Package::class);
        $data = $this->validatedData($request);
        $request->user()->agency->packages()->create($data);

        return redirect()->route('agent.packages.index')->with('success', 'Package created.');
    }

    public function edit(Request $request, Package $package): View
    {
        Gate::authorize('update', $package);
        $destinations = $request->user()->agency->destinations()->orderBy('name')->pluck('name', 'id');

        return view('agent.packages.form', compact('package', 'destinations'));
    }

    public function update(Request $request, Package $package): RedirectResponse
    {
        Gate::authorize('update', $package);
        $package->update($this->validatedData($request));

        return redirect()->route('agent.packages.index')->with('success', 'Package updated.');
    }

    private function validatedData(Request $request): array
    {
        $agencyId = $request->user()->agency->id;

        return $request->validate([
            'destination_id' => ['required', 'integer', Rule::exists('destinations', 'id')->where('travel_agency_id', $agencyId)],
            'title' => ['required', 'string', 'max:255'],
            'summary' => ['nullable', 'string', 'max:500'],
            'description' => ['nullable', 'string'],
            'base_price' => ['required', 'numeric', 'min:0', 'max:99999999.99'],
            'duration_days' => ['required', 'integer', 'between:1,365'],
            'status' => ['required', new Enum(PackageStatus::class)],
        ]);
    }
}
