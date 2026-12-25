<?php

namespace App\Policies;

use App\Models\Package;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;

/**
 * Base for records that hang off a package (itineraries, activities, departures).
 *
 * Ownership comes from the parent package's agency. Creating one needs the parent:
 * `Gate::authorize('create', [Itinerary::class, $package])`.
 */
abstract class PackageChildPolicy extends AgencyOwnedPolicy
{
    protected function agencyId(Model $model): ?int
    {
        return $model->package?->travel_agency_id;
    }

    public function create(User $user, ?Package $package = null): bool
    {
        return $package !== null && $user->ownsAgency($package->travel_agency_id);
    }
}
