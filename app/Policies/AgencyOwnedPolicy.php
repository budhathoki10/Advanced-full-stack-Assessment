<?php

namespace App\Policies;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;

/**
 * Base for records that belong to one agency (destinations, packages, itineraries, activities, departures).
 *
 * Only the agent who owns that agency may manage the record. Subclasses say how to find the owning agency.
 * Any ability a subclass or this class does not define is denied by the Gate.
 */
abstract class AgencyOwnedPolicy
{
    /** Id of the agency that owns the record, or null when it cannot be determined. */
    abstract protected function agencyId(Model $model): ?int;

    public function viewAny(User $user): bool
    {
        return $user->isAgent();
    }

    public function view(?User $user, Model $model): bool
    {
        return $user?->ownsAgency($this->agencyId($model)) ?? false;
    }

    public function create(User $user): bool
    {
        return $user->isAgent() && $user->agency !== null;
    }

    public function update(User $user, Model $model): bool
    {
        return $user->ownsAgency($this->agencyId($model));
    }

    public function delete(User $user, Model $model): bool
    {
        return $user->ownsAgency($this->agencyId($model));
    }
}
