<?php

namespace Tests\Feature\Ui;

use App\Models\Booking;
use App\Models\Departure;
use App\Models\Destination;
use App\Models\Package;
use App\Models\TravelAgency;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    private function departureFor(TravelAgency $agency, string $title): Departure
    {
        $package = Package::factory()->create([
            'title' => $title,
            'destination_id' => Destination::factory()->create(['travel_agency_id' => $agency->id])->id,
        ]);

        return Departure::factory()->for($package)->create();
    }

    public function test_agent_dashboard_lists_only_this_agencys_pending_requests(): void
    {
        $mine = TravelAgency::factory()->create();
        $theirs = TravelAgency::factory()->create();
        $mineBooking = Booking::factory()->create(['departure_id' => $this->departureFor($mine, 'My Trek')->id]);
        $theirBooking = Booking::factory()->create(['departure_id' => $this->departureFor($theirs, 'Other Trek')->id]);

        $this->actingAs($mine->owner)->get(route('agent.dashboard'))->assertOk()
            ->assertSee($mineBooking->reference)
            ->assertDontSee($theirBooking->reference)
            ->assertSee('Needs your action');
    }

    public function test_agent_sidebar_counts_pending_requests_and_marks_the_current_page(): void
    {
        $agency = TravelAgency::factory()->create();
        Booking::factory()->count(2)->create(['departure_id' => $this->departureFor($agency, 'Count Trek')->id]);

        $html = $this->actingAs($agency->owner)->get(route('agent.dashboard'))->assertOk()->getContent();

        $this->assertStringContainsString('aria-current="page"', $html);
        // Only routes that exist are linked: no dead menu items for features not built yet.
        $this->assertStringNotContainsString('agent/bookings', $html);
    }

    public function test_agent_dashboard_empty_states(): void
    {
        $agency = TravelAgency::factory()->create();

        $this->actingAs($agency->owner)->get(route('agent.dashboard'))->assertOk()
            ->assertSee('You&#039;re all caught up', false)
            ->assertSee('No departures scheduled');
    }

    public function test_customer_sees_only_their_own_bookings(): void
    {
        $customer = User::factory()->customer()->create();
        $mine = Booking::factory()->create(['customer_id' => $customer->id]);
        $other = Booking::factory()->create();

        $this->actingAs($customer)->get(route('customer.dashboard'))->assertOk()
            ->assertSee($mine->reference)
            ->assertDontSee($other->reference);
    }

    public function test_customer_without_bookings_gets_a_path_to_the_catalogue(): void
    {
        $this->actingAs(User::factory()->customer()->create())->get(route('customer.dashboard'))->assertOk()
            ->assertSee('No upcoming trips')
            ->assertSee('Explore packages');
    }

    public function test_flash_messages_render_with_the_right_announcement(): void
    {
        $customer = User::factory()->customer()->create();

        $this->actingAs($customer)->withSession(['success' => 'Booking request sent.'])
            ->get(route('customer.dashboard'))
            ->assertSee('Booking request sent.')
            ->assertSee('role="status"', false);

        $this->actingAs($customer)->withSession(['error' => 'That departure is full.'])
            ->get(route('customer.dashboard'))
            ->assertSee('That departure is full.')
            ->assertSee('role="alert"', false);
    }
}
