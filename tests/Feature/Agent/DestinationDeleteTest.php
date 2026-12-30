<?php

namespace Tests\Feature\Agent;

use App\Models\Destination;
use App\Models\Package;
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

    public function test_destination_used_by_packages_is_not_deleted_and_the_agent_is_told_why(): void
    {
        $agency = TravelAgency::factory()->create();
        $destination = Destination::factory()->for($agency, 'agency')->create(['name' => 'Pokhara']);
        Package::factory()->count(2)->create(['destination_id' => $destination->id]);

        $this->actingAs($agency->owner)
            ->delete(route('agent.destinations.destroy', $destination))
            ->assertRedirect(route('agent.destinations.edit', $destination))
            ->assertSessionHas('error');

        $this->assertModelExists($destination);

        $this->get(route('agent.destinations.edit', $destination))
            ->assertSee('used by 2 packages');
    }

    public function test_edit_page_offers_delete_only_when_no_package_uses_the_destination(): void
    {
        $agency = TravelAgency::factory()->create();
        $unused = Destination::factory()->for($agency, 'agency')->create();
        $used = Destination::factory()->for($agency, 'agency')->create();
        Package::factory()->create(['destination_id' => $used->id]);

        $this->actingAs($agency->owner)
            ->get(route('agent.destinations.edit', $unused))
            ->assertOk()
            ->assertSee('id="delete-destination"', false)
            ->assertSee(route('agent.destinations.destroy', $unused), false);

        $this->get(route('agent.destinations.edit', $used))
            ->assertOk()
            ->assertDontSee('id="delete-destination"', false)
            ->assertSee("so it can't be deleted", false);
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
