<?php

namespace Tests\Feature;

use App\Enums\BookingStatus;
use App\Models\Booking;
use App\Models\Departure;
use App\Models\Destination;
use App\Models\TravelAgency;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DemoDataTest extends TestCase
{
    use RefreshDatabase;

    public function test_seeder_builds_consistent_related_data(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->assertSame(2, TravelAgency::count());
        $this->assertSame(5, Destination::count());

        $agent = User::where('email', 'agent@tripdesk.test')->firstOrFail();
        $this->assertTrue($agent->isAgent());
        $this->assertSame('Himalayan Trails', $agent->agency->name);

        $booking = Booking::with('departure.destination.agency', 'activities', 'review')
            ->where('status', BookingStatus::Completed)->firstOrFail();
        $this->assertNotEmpty($booking->reference);
        $this->assertNotNull($booking->review);
        $this->assertSame(
            number_format($booking->unit_price * $booking->travellers + $booking->activities_total, 2, '.', ''),
            (string) $booking->total_price
        );

        // Each destination now stores both location and trip details.
        Destination::with('agency')->get()->each(function ($destination) {
            $this->assertNotNull($destination->agency);
            $this->assertGreaterThan(0, $destination->base_price);
            $this->assertGreaterThan(0, $destination->duration_days);
        });

        // Seats taken never exceed capacity; available seats accessor works.
        Departure::all()->each(function ($d) {
            $this->assertLessThanOrEqual($d->capacity, $d->seats_taken);
            $this->assertSame($d->capacity - $d->seats_taken, $d->seats_available);
        });

        $this->assertGreaterThan(0, Booking::forAgency($agent->agency)->count());
        $this->assertSame('everest-base-camp-trek', Destination::first()->slug);
    }

    public function test_booking_status_transitions(): void
    {
        $this->assertTrue(BookingStatus::Pending->canTransitionTo(BookingStatus::Confirmed));
        $this->assertFalse(BookingStatus::Completed->canTransitionTo(BookingStatus::Pending));
    }
}
