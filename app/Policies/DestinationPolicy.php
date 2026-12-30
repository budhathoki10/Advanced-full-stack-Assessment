<?php

namespace App\Policies;

use App\Enums\DestinationStatus;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;

class DestinationPolicy extends AgencyOwnedPolicy
{
    protected function agencyId(Model $model): ?int
    {
        return $model->travel_agency_id;
    }

    /** Published trips are public; drafts are visible only to their owning agent. */
    public function view(?User $user, Model $model): bool
    {
        return $model->status === DestinationStatus::Published || parent::view($user, $model);
    }
}
