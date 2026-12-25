<?php

namespace App\Policies;

use App\Models\TravelAgency;
use App\Models\User;

class TravelAgencyPolicy
{
    /** Agency profiles are public. */
    public function viewAny(?User $user): bool
    {
        return true;
    }

    public function view(?User $user, TravelAgency $agency): bool
    {
        return true;
    }

    /** An agent may register one agency, and only when they do not have one yet. */
    public function create(User $user): bool
    {
        return $user->isAgent() && $user->agency === null;
    }

    public function update(User $user, TravelAgency $agency): bool
    {
        return $user->ownsAgency($agency->id);
    }

    /** Agencies are never deleted through the application. */
    public function delete(User $user, TravelAgency $agency): bool
    {
        return false;
    }
}
