<?php

namespace App\Http\Controllers;

use App\Enums\PackageStatus;
use App\Models\Package;
use Illuminate\View\View;

class PackageDetailController extends Controller
{
    public function __invoke(Package $package): View
    {
        abort_unless($package->status === PackageStatus::Published, 404);

        $package->load([
            'agency:id,name,email',
            'destination:id,name,country',
            'departures' => fn ($query) => $query->upcoming()->orderBy('departs_on'),
        ]);

        return view('packages.show', compact('package'));
    }
}
