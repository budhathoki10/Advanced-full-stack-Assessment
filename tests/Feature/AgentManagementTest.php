<?php

namespace Tests\Feature;

use App\Models\Destination;
use App\Models\Package;
use App\Models\TravelAgency;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AgentManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_agent_creates_a_destination_and_published_package(): void
    {
        $agency = TravelAgency::factory()->create();
        $this->actingAs($agency->owner);

        $this->get(route('agent.destinations.create'))->assertOk();

        $this->post(route('agent.destinations.store'), [
            'name' => 'Pokhara', 'country' => 'Nepal',
            'latitude' => '28.2096', 'longitude' => '83.9856',
        ])->assertRedirect(route('agent.destinations.index'));

        $destination = Destination::firstOrFail();
        $this->assertSame($agency->id, $destination->travel_agency_id);
        $this->get(route('agent.packages.create'))->assertOk();

        $this->post(route('agent.packages.store'), [
            'destination_id' => $destination->id,
            'title' => 'Pokhara Weekend', 'base_price' => '250.00',
            'duration_days' => 3, 'status' => 'published',
        ])->assertRedirect(route('agent.packages.index'));

        $package = Package::firstOrFail();
        $this->assertSame($agency->id, $package->travel_agency_id);
        $this->get('/')->assertSee('Pokhara Weekend');
    }

    public function test_agent_cannot_use_another_agencys_destination_or_edit_its_package(): void
    {
        $mine = TravelAgency::factory()->create();
        $theirs = TravelAgency::factory()->create();
        $destination = Destination::factory()->create(['travel_agency_id' => $theirs->id]);
        $package = Package::factory()->create([
            'travel_agency_id' => $theirs->id,
            'destination_id' => $destination->id,
        ]);

        $this->actingAs($mine->owner);
        $this->post(route('agent.packages.store'), [
            'destination_id' => $destination->id,
            'title' => 'Wrong agency', 'base_price' => '250.00',
            'duration_days' => 3, 'status' => 'published',
        ])->assertSessionHasErrors('destination_id');
        $this->get(route('agent.packages.edit', $package))->assertForbidden();
        $this->put(route('agent.packages.update', $package), [])->assertForbidden();
    }

    public function test_customers_cannot_manage_agent_records(): void
    {
        $this->actingAs(User::factory()->customer()->create());
        $this->get(route('agent.packages.index'))->assertForbidden();
        $this->get(route('agent.destinations.index'))->assertForbidden();
    }
}
