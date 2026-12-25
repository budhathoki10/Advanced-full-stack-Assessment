<?php

namespace App\Policies;

use App\Enums\PackageStatus;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;

class PackagePolicy extends AgencyOwnedPolicy
{
    protected function agencyId(Model $model): ?int
    {
        return $model->travel_agency_id;
    }

    /** Published packages are public; drafts are visible only to the owning agent. */
    public function view(?User $user, Model $model): bool
    {
        return $model->status === PackageStatus::Published || parent::view($user, $model);
    }
}
