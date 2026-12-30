<?php

namespace App\Policies;

use App\Models\Destination;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;

/**
 * Base for itineraries, activities and departures belonging to a destination.
 *
 * Ownership comes from the destination's agency. Creating one needs the parent:
 * `Gate::authorize('create', [Itinerary::class, $destination])`.
 */
abstract class DestinationChildPolicy extends AgencyOwnedPolicy
{
    protected function agencyId(Model $model): ?int
    {
        return $model->destination?->travel_agency_id;
    }

    public function create(User $user, ?Destination $destination = null): bool
    {
        return $destination !== null && $user->ownsAgency($destination->travel_agency_id);
    }
}
