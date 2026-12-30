<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Departure;
use App\Models\Itinerary;
use App\Models\Destination;
use App\Models\Review;
use App\Models\TravelAgency;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SchemaConstraintsTest extends TestCase
{
    use RefreshDatabase;

    public function test_departure_with_bookings_cannot_be_deleted(): void
    {
        $booking = Booking::factory()->create();

        $this->expectException(QueryException::class);
        $booking->departure->delete();
    }

    public function test_customer_with_bookings_cannot_be_deleted(): void
    {
        $booking = Booking::factory()->create();

        $this->expectException(QueryException::class);
        $booking->customer->delete();
    }

    public function test_deleting_an_agency_cascades_to_its_catalogue(): void
    {
        $package = Destination::factory()->create();
        Itinerary::factory()->for($package)->create();
        Departure::factory()->for($package)->create();

        $package->agency->delete();

        $this->assertSame(0, Destination::count());
        $this->assertSame(0, Itinerary::count());
        $this->assertSame(0, Departure::count());
    }

    public function test_duplicate_itinerary_day_is_rejected(): void
    {
        $package = Destination::factory()->create();
        Itinerary::factory()->for($package)->create(['day_number' => 1]);

        $this->expectException(QueryException::class);
        Itinerary::factory()->for($package)->create(['day_number' => 1]);
    }

    public function test_one_review_per_booking(): void
    {
        $review = Review::factory()->create();

        $this->expectException(QueryException::class);
        Review::factory()->create(['booking_id' => $review->booking_id]);
    }

    public function test_one_agency_per_agent(): void
    {
        $agency = TravelAgency::factory()->create();

        $this->expectException(QueryException::class);
        TravelAgency::factory()->create(['user_id' => $agency->user_id]);
    }

    public function test_money_is_stored_as_exact_decimals(): void
    {
        $package = Destination::factory()->create(['base_price' => 1234.5]);

        $this->assertSame('1234.50', $package->fresh()->base_price);
    }
}
