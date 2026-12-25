<?php

namespace App\Policies;

use Illuminate\Database\Eloquent\Model;

class DestinationPolicy extends AgencyOwnedPolicy
{
    protected function agencyId(Model $model): ?int
    {
        return $model->travel_agency_id;
    }
}
