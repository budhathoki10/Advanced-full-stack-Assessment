<?php

namespace Tests\Feature\Auth;

use App\Models\Activity;
use App\Models\Booking;
use App\Models\Departure;
use App\Models\Destination;
use App\Models\Itinerary;
use App\Models\Package;
use App\Models\Review;
use App\Models\TravelAgency;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Gate;
use Tests\TestCase;

/**
 * Cross-agency and cross-role denial: each agent can manage only their own agency's records,
 * and each customer sees only their own bookings.
 */
class PolicyTest extends TestCase
{
    use RefreshDatabase;

    private TravelAgency $mine;

    private TravelAgency $theirs;

    private Package $myPackage;

    private Package $theirPackage;

    protected function setUp(): void
    {
        parent::setUp();

        $this->mine = TravelAgency::factory()->create();
        $this->theirs = TravelAgency::factory()->create();
        $this->myPackage = $this->packageFor($this->mine);
        $this->theirPackage = $this->packageFor($this->theirs);
    }

    private function packageFor(TravelAgency $agency, array $state = []): Package
    {
        $destination = Destination::factory()->create(['travel_agency_id' => $agency->id]);

        return Package::factory()->create(['destination_id' => $destination->id] + $state);
    }

    public function test_agency_can_only_be_edited_by_its_owner(): void
    {
        $this->assertTrue(Gate::forUser($this->mine->owner)->allows('update', $this->mine));
        $this->assertFalse(Gate::forUser($this->mine->owner)->allows('update', $this->theirs));
        $this->assertFalse(Gate::forUser(User::factory()->customer()->create())->allows('update', $this->mine));
    }

    public function test_agencies_are_publicly_visible_but_never_deletable(): void
    {
        $this->assertTrue(Gate::forUser(null)->allows('view', $this->mine));
        $this->assertFalse(Gate::forUser($this->mine->owner)->allows('delete', $this->mine));
    }

    public function test_an_agent_with_an_agency_cannot_create_a_second_one(): void
    {
        $this->assertFalse(Gate::forUser($this->mine->owner)->allows('create', TravelAgency::class));
        $this->assertTrue(Gate::forUser(User::factory()->agent()->create())->allows('create', TravelAgency::class));
        $this->assertFalse(Gate::forUser(User::factory()->customer()->create())->allows('create', TravelAgency::class));
    }

    public function test_agents_manage_only_their_own_destinations_and_packages(): void
    {
        $agent = $this->mine->owner;

        // Published packages are public to view, so only management abilities are denied across agencies.
        foreach (['update', 'delete'] as $ability) {
            $this->assertTrue(Gate::forUser($agent)->allows($ability, $this->myPackage), "own package: $ability");
            $this->assertFalse(Gate::forUser($agent)->allows($ability, $this->theirPackage), "other agency package: $ability");
        }

        foreach (['view', 'update', 'delete'] as $ability) {
            $this->assertTrue(Gate::forUser($agent)->allows($ability, $this->myPackage->destination), "own destination: $ability");
            $this->assertFalse(Gate::forUser($agent)->allows($ability, $this->theirPackage->destination), "other agency destination: $ability");
        }
    }

    public function test_customers_cannot_manage_catalogue_records(): void
    {
        $customer = User::factory()->customer()->create();

        foreach (['update', 'delete'] as $ability) {
            $this->assertFalse(Gate::forUser($customer)->allows($ability, $this->myPackage));
            $this->assertFalse(Gate::forUser($customer)->allows($ability, $this->myPackage->destination));
        }
        $this->assertFalse(Gate::forUser($customer)->allows('create', Package::class));
        $this->assertFalse(Gate::forUser($customer)->allows('viewAny', Package::class));
    }

    public function test_draft_packages_are_hidden_from_everyone_but_the_owner(): void
    {
        $draft = $this->packageFor($this->mine, ['status' => 'draft']);

        $this->assertTrue(Gate::forUser($this->mine->owner)->allows('view', $draft));
        $this->assertFalse(Gate::forUser($this->theirs->owner)->allows('view', $draft));
        $this->assertFalse(Gate::forUser(User::factory()->customer()->create())->allows('view', $draft));
        $this->assertFalse(Gate::forUser(null)->allows('view', $draft));

        // Published packages are public.
        $this->assertTrue(Gate::forUser(null)->allows('view', $this->myPackage));
    }

    public function test_package_children_follow_the_package_owner(): void
    {
        $mine = [
            Itinerary::factory()->for($this->myPackage)->create(),
            Activity::factory()->for($this->myPackage)->create(),
            Departure::factory()->for($this->myPackage)->create(),
        ];
        $theirs = [
            Itinerary::factory()->for($this->theirPackage)->create(),
            Activity::factory()->for($this->theirPackage)->create(),
            Departure::factory()->for($this->theirPackage)->create(),
        ];

        $agent = $this->mine->owner;

        foreach ($mine as $record) {
            foreach (['view', 'update', 'delete'] as $ability) {
                $this->assertTrue(Gate::forUser($agent)->allows($ability, $record), class_basename($record)." $ability (own)");
            }
        }
        foreach ($theirs as $record) {
            foreach (['view', 'update', 'delete'] as $ability) {
                $this->assertFalse(Gate::forUser($agent)->allows($ability, $record), class_basename($record)." $ability (other agency)");
            }
        }
    }

    public function test_children_can_only_be_added_to_a_package_the_agent_owns(): void
    {
        $agent = $this->mine->owner;

        foreach ([Itinerary::class, Activity::class, Departure::class] as $model) {
            $this->assertTrue(Gate::forUser($agent)->allows('create', [$model, $this->myPackage]), "$model on own package");
            $this->assertFalse(Gate::forUser($agent)->allows('create', [$model, $this->theirPackage]), "$model on other package");
            $this->assertFalse(Gate::forUser($agent)->allows('create', $model), "$model without a package");
            $this->assertFalse(
                Gate::forUser(User::factory()->customer()->create())->allows('create', [$model, $this->myPackage]),
                "$model by a customer"
            );
        }
    }

    public function test_bookings_are_visible_to_their_customer_and_the_selling_agent_only(): void
    {
        $departure = Departure::factory()->for($this->myPackage)->create();
        $booking = Booking::factory()->for($departure)->create();
        $owner = $booking->customer;

        $this->assertTrue(Gate::forUser($owner)->allows('view', $booking));
        $this->assertTrue(Gate::forUser($this->mine->owner)->allows('view', $booking));

        $this->assertFalse(Gate::forUser(User::factory()->customer()->create())->allows('view', $booking), 'another customer');
        $this->assertFalse(Gate::forUser($this->theirs->owner)->allows('view', $booking), 'another agency');
        $this->assertFalse(Gate::forUser(null)->allows('view', $booking), 'a guest');
    }

    public function test_only_the_selling_agent_manages_a_booking(): void
    {
        $booking = Booking::factory()->for(Departure::factory()->for($this->myPackage))->create();

        $this->assertTrue(Gate::forUser($this->mine->owner)->allows('manage', $booking));
        $this->assertFalse(Gate::forUser($this->theirs->owner)->allows('manage', $booking));
        $this->assertFalse(Gate::forUser($booking->customer)->allows('manage', $booking));
    }

    public function test_only_customers_create_bookings(): void
    {
        $this->assertTrue(Gate::forUser(User::factory()->customer()->create())->allows('create', Booking::class));
        $this->assertFalse(Gate::forUser($this->mine->owner)->allows('create', Booking::class));
    }

    public function test_customer_cancels_only_their_own_booking_and_only_while_allowed(): void
    {
        $pending = Booking::factory()->create();
        $completed = Booking::factory()->completed()->create();

        $this->assertTrue(Gate::forUser($pending->customer)->allows('cancel', $pending));
        $this->assertFalse(Gate::forUser(User::factory()->customer()->create())->allows('cancel', $pending));
        $this->assertFalse(Gate::forUser($completed->customer)->allows('cancel', $completed), 'completed trips cannot be cancelled');
    }

    public function test_one_review_per_completed_booking_by_its_customer(): void
    {
        $completed = Booking::factory()->completed()->create();
        $pending = Booking::factory()->create();

        $this->assertTrue(Gate::forUser($completed->customer)->allows('review', $completed));
        $this->assertFalse(Gate::forUser(User::factory()->customer()->create())->allows('review', $completed), 'not their booking');
        $this->assertFalse(Gate::forUser($pending->customer)->allows('review', $pending), 'trip not completed');

        Review::factory()->create(['booking_id' => $completed->id, 'package_id' => $completed->departure->package_id, 'customer_id' => $completed->customer_id]);
        $this->assertFalse(Gate::forUser($completed->customer)->allows('review', $completed->fresh()), 'already reviewed');
    }

    public function test_reviews_are_public_but_cannot_be_edited_or_deleted(): void
    {
        $review = Review::factory()->create();

        $this->assertTrue(Gate::forUser(null)->allows('view', $review));
        $this->assertFalse(Gate::forUser($review->customer)->allows('update', $review));
        $this->assertFalse(Gate::forUser($review->customer)->allows('delete', $review));
    }
}
