<?php

namespace App\Policies;

use App\Enums\BookingStatus;
use App\Models\Booking;
use App\Models\User;

/**
 * A booking is owned by its customer and handled by the agent whose agency sells the package.
 * Whether a particular status change is allowed is checked here only as far as ownership and
 * `BookingStatus::canTransitionTo`; the booking workflow itself arrives later.
 */
class BookingPolicy
{
    public function viewAny(User $user): bool
    {
        return true; // Each role's list is scoped in the query (own bookings / own agency's bookings).
    }

    public function view(User $user, Booking $booking): bool
    {
        return $this->isBookedBy($user, $booking) || $this->isHandledBy($user, $booking);
    }

    public function create(User $user): bool
    {
        return $user->isCustomer();
    }

    /** The customer who made the booking may cancel it while its status allows. */
    public function cancel(User $user, Booking $booking): bool
    {
        return $this->isBookedBy($user, $booking)
            && $booking->status->canTransitionTo(BookingStatus::Cancelled);
    }

    /** The agent of the owning agency confirms, rejects, completes and records payments. */
    public function manage(User $user, Booking $booking): bool
    {
        return $this->isHandledBy($user, $booking);
    }

    /** One review per booking, by its customer, once the trip is completed. */
    public function review(User $user, Booking $booking): bool
    {
        return $this->isBookedBy($user, $booking)
            && $booking->status === BookingStatus::Completed
            && ! $booking->review()->exists();
    }

    private function isBookedBy(User $user, Booking $booking): bool
    {
        return $user->isCustomer() && $booking->customer_id === $user->id;
    }

    private function isHandledBy(User $user, Booking $booking): bool
    {
        return $user->ownsAgency($booking->departure?->destination?->travel_agency_id);
    }
}
