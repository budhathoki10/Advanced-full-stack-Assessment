<?php

namespace App\Policies;

use App\Models\Review;
use App\Models\User;

/**
 * Reviews are public to read. Creating one goes through `BookingPolicy::review`;
 * reviews cannot be edited or deleted, so no other abilities are defined (the Gate denies them).
 */
class ReviewPolicy
{
    public function viewAny(?User $user): bool
    {
        return true;
    }

    public function view(?User $user, Review $review): bool
    {
        return true;
    }
}
