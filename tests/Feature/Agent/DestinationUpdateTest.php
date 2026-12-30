<?php

namespace Tests\Feature\Agent;

use App\Models\Destination;
use App\Models\TravelAgency;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DestinationUpdateTest extends TestCase
{
    use RefreshDatabase;

    private function changes(array $overrides = []): array
    {
        return array_replace([
            'title' => 'Pokhara Tour',
            'base_price' => '15000',
            'duration_days' => 3,
            'name' => 'Pokhara Lakeside',
            'country' => 'Nepal',
            'description' => 'Updated description.',
            'latitude' => '28.2100000',
            'longitude' => '83.9900000',
        ], $overrides);
    }

    public function test_edit_form_is_prefilled_with_the_saved_details(): void
    {
        $agency = TravelAgency::factory()->create();
        $destination = Destination::factory()->for($agency, 'agency')->create(['name' => 'Pokhara', 'country' => 'Nepal']);

        $this->actingAs($agency->owner)
            ->get(route('agent.destinations.edit', $destination))
            ->assertOk()
            ->assertSee('value="Pokhara"', false)
            ->assertSee('value="Nepal"', false);
    }

    public function test_agent_can_update_their_destination(): void
    {
        $agency = TravelAgency::factory()->create();
        $other = TravelAgency::factory()->create();
        $destination = Destination::factory()->for($agency, 'agency')->create();

        $this->actingAs($agency->owner)
            ->put(route('agent.destinations.update', $destination), $this->changes() + [
                'travel_agency_id' => $other->id,
            ])
            ->assertRedirect(route('agent.destinations.index'))
            ->assertSessionHas('success');

        $destination->refresh();
        $this->assertSame('Pokhara Lakeside', $destination->name);
        $this->assertSame('Updated description.', $destination->description);
        $this->assertSame('28.2100000', $destination->latitude);
        $this->assertSame($agency->id, $destination->travel_agency_id);
    }

    public function test_saving_without_changing_the_name_is_not_a_duplicate(): void
    {
        $agency = TravelAgency::factory()->create();
        $destination = Destination::factory()->for($agency, 'agency')->create(['name' => 'Pokhara', 'country' => 'Nepal']);

        $this->actingAs($agency->owner)
            ->put(route('agent.destinations.update', $destination), $this->changes(['name' => 'Pokhara']))
            ->assertSessionHasNoErrors();
    }

    public function test_renaming_onto_another_destination_in_same_country_is_rejected(): void
    {
        $agency = TravelAgency::factory()->create();
        Destination::factory()->for($agency, 'agency')->create(['name' => 'Kathmandu', 'country' => 'Nepal']);
        $destination = Destination::factory()->for($agency, 'agency')->create(['name' => 'Pokhara', 'country' => 'Nepal']);

        $this->actingAs($agency->owner)
            ->put(route('agent.destinations.update', $destination), $this->changes(['name' => 'Kathmandu']))
            ->assertSessionHasErrors('name');

        $this->assertSame('Pokhara', $destination->fresh()->name);
    }

    public function test_invalid_coordinates_are_rejected(): void
    {
        $agency = TravelAgency::factory()->create();
        $destination = Destination::factory()->for($agency, 'agency')->create();

        $this->actingAs($agency->owner)
            ->put(route('agent.destinations.update', $destination), $this->changes(['latitude' => 95, 'longitude' => 200]))
            ->assertSessionHasErrors(['latitude', 'longitude']);
    }

    public function test_agent_cannot_edit_or_update_another_agencys_destination(): void
    {
        $agency = TravelAgency::factory()->create();
        $other = Destination::factory()->for(TravelAgency::factory()->create(), 'agency')->create(['name' => 'Reykjavik']);

        $this->actingAs($agency->owner)
            ->get(route('agent.destinations.edit', $other))->assertForbidden();
        $this->put(route('agent.destinations.update', $other), $this->changes())->assertForbidden();

        $this->assertSame('Reykjavik', $other->fresh()->name);
    }

    public function test_customers_and_guests_cannot_update(): void
    {
        $destination = Destination::factory()->create();

        $this->put(route('agent.destinations.update', $destination), $this->changes())
            ->assertRedirect(route('login'));

        $this->actingAs(User::factory()->customer()->create())
            ->put(route('agent.destinations.update', $destination), $this->changes())
            ->assertForbidden();
    }
}
