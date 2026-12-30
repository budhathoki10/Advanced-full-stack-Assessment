<?php

namespace Tests\Feature\Agent;

use App\Models\Destination;
use App\Models\TravelAgency;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DestinationDeleteTest extends TestCase
{
    use RefreshDatabase;

    public function test_agent_can_delete_an_unused_destination(): void
    {
        $agency = TravelAgency::factory()->create();
        $destination = Destination::factory()->for($agency, 'agency')->create();

        $this->actingAs($agency->owner)
            ->delete(route('agent.destinations.destroy', $destination))
            ->assertRedirect(route('agent.destinations.index'))
            ->assertSessionHas('success');

        $this->assertModelMissing($destination);
    }

    public function test_destination_with_bookings_is_not_deleted(): void
    {
        $agency = TravelAgency::factory()->create();
        $destination = Destination::factory()->for($agency, 'agency')->create(['name' => 'Pokhara']);
        $departure = \App\Models\Departure::factory()->create(['destination_id' => $destination->id]);
        \App\Models\Booking::factory()->create(['departure_id' => $departure->id]);

        $this->actingAs($agency->owner)
            ->delete(route('agent.destinations.destroy', $destination))
            ->assertRedirect(route('agent.destinations.edit', $destination))
            ->assertSessionHas('error');

        $this->assertModelExists($destination);

        $this->get(route('agent.destinations.edit', $destination))
            ->assertSee('Destinations with bookings cannot be deleted.');
    }

    public function test_edit_page_offers_combined_delete_confirmation(): void
    {
        $agency = TravelAgency::factory()->create();
        $unused = Destination::factory()->for($agency, 'agency')->create();
        $used = Destination::factory()->for($agency, 'agency')->create();

        $this->actingAs($agency->owner)
            ->get(route('agent.destinations.edit', $unused))
            ->assertOk()
            ->assertSee('id="delete-destination"', false)
            ->assertSee(route('agent.destinations.destroy', $unused), false);

        $this->get(route('agent.destinations.edit', $used))
            ->assertOk()
            ->assertSee('id="delete-destination"', false)
            ->assertSee('Destinations with bookings cannot be deleted.');
    }

    public function test_agent_cannot_delete_another_agencys_destination(): void
    {
        $agency = TravelAgency::factory()->create();
        $other = Destination::factory()->for(TravelAgency::factory()->create(), 'agency')->create();

        $this->actingAs($agency->owner)
            ->delete(route('agent.destinations.destroy', $other))
            ->assertForbidden();

        $this->assertModelExists($other);
    }

    public function test_customers_and_guests_cannot_delete(): void
    {
        $destination = Destination::factory()->create();

        $this->delete(route('agent.destinations.destroy', $destination))->assertRedirect(route('login'));

        $this->actingAs(User::factory()->customer()->create())
            ->delete(route('agent.destinations.destroy', $destination))
            ->assertForbidden();

        $this->assertModelExists($destination);
    }
}
