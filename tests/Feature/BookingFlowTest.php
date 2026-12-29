<?php

namespace Tests\Feature;

use App\Enums\BookingStatus;
use App\Models\Booking;
use App\Models\Departure;
use App\Models\Destination;
use App\Models\Package;
use App\Models\TravelAgency;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BookingFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_agent_schedules_a_departure_and_customer_requests_it(): void
    {
        $agency = TravelAgency::factory()->create();
        $destination = Destination::factory()->create(['travel_agency_id' => $agency->id]);
        $package = Package::factory()->create([
            'travel_agency_id' => $agency->id,
            'destination_id' => $destination->id,
            'base_price' => '120.00',
            'status' => 'published',
        ]);

        $this->actingAs($agency->owner)->post(route('agent.departures.store', $package), [
            'departs_on' => today()->addDays(10)->toDateString(),
            'returns_on' => today()->addDays(12)->toDateString(),
            'capacity' => 3,
        ])->assertSessionHasNoErrors();

        $departure = $package->departures()->firstOrFail();
        $this->get(route('packages.show', $package))->assertOk();

        $customer = User::factory()->customer()->create();
        $this->actingAs($customer)->get(route('packages.show', $package))->assertOk()->assertSee('Send booking request');
        $this->actingAs($customer)->post(route('customer.bookings.store', $package), [
            'departure_id' => $departure->id, 'travellers' => 2,
        ])->assertRedirect(route('customer.dashboard'));

        $booking = Booking::firstOrFail();
        $this->assertSame('240.00', $booking->total_price);
        $this->assertSame(BookingStatus::Pending, $booking->status);
        $this->assertSame(0, $departure->fresh()->seats_taken);

        $this->actingAs($agency->owner)->post(route('agent.bookings.confirm', $booking))->assertSessionHasNoErrors();
        $this->assertSame(BookingStatus::Confirmed, $booking->fresh()->status);
        $this->assertSame(2, $departure->fresh()->seats_taken);

        $this->actingAs($customer)->post(route('customer.bookings.cancel', $booking))->assertSessionHasNoErrors();
        $this->assertSame(BookingStatus::Cancelled, $booking->fresh()->status);
        $this->assertSame(0, $departure->fresh()->seats_taken);
    }

    public function test_confirmation_cannot_overbook_a_departure(): void
    {
        $agency = TravelAgency::factory()->create();
        $destination = Destination::factory()->create(['travel_agency_id' => $agency->id]);
        $package = Package::factory()->create(['travel_agency_id' => $agency->id, 'destination_id' => $destination->id]);
        $departure = Departure::factory()->create(['package_id' => $package->id, 'capacity' => 2, 'seats_taken' => 1]);
        $booking = Booking::factory()->create(['departure_id' => $departure->id, 'travellers' => 2, 'status' => 'pending']);

        $this->actingAs($agency->owner)->post(route('agent.bookings.confirm', $booking))->assertSessionHasErrors('booking');
        $this->assertSame(1, $departure->fresh()->seats_taken);
        $this->assertSame(BookingStatus::Pending, $booking->fresh()->status);
    }
}
