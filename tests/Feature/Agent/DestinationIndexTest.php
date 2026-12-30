<?php

namespace Tests\Feature\Agent;

use App\Models\Destination;
use App\Models\Package;
use App\Models\TravelAgency;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DestinationIndexTest extends TestCase
{
    use RefreshDatabase;

    public function test_agent_sees_only_their_own_agencys_destinations(): void
    {
        $agency = TravelAgency::factory()->create();
        $other = TravelAgency::factory()->create();
        Destination::factory()->for($agency, 'agency')->create(['name' => 'Pokhara', 'country' => 'Nepal']);
        Destination::factory()->for($other, 'agency')->create(['name' => 'Reykjavik', 'country' => 'Iceland']);

        $this->actingAs($agency->owner)
            ->get(route('agent.destinations.index'))
            ->assertOk()
            ->assertSee('Pokhara')
            ->assertDontSee('Reykjavik');
    }

    public function test_empty_state_is_shown_when_agency_has_no_destinations(): void
    {
        $agency = TravelAgency::factory()->create();

        $this->actingAs($agency->owner)
            ->get(route('agent.destinations.index'))
            ->assertOk()
            ->assertSee('No destinations yet');
    }

    public function test_destinations_are_listed_alphabetically(): void
    {
        $agency = TravelAgency::factory()->create();
        Destination::factory()->for($agency, 'agency')->create(['name' => 'Zulu']);
        Destination::factory()->for($agency, 'agency')->create(['name' => 'Alpha']);

        $this->actingAs($agency->owner)
            ->get(route('agent.destinations.index'))
            ->assertSeeInOrder(['Alpha', 'Zulu']);
    }

    public function test_package_count_and_pagination(): void
    {
        $agency = TravelAgency::factory()->create();
        $destinations = Destination::factory()->count(11)->for($agency, 'agency')->create();
        $withPackages = Destination::factory()->for($agency, 'agency')->create(['name' => '0 First']);
        Package::factory()->count(3)->create(['destination_id' => $withPackages->id]);

        $this->actingAs($agency->owner);

        $first = $this->get(route('agent.destinations.index'))->assertOk()->viewData('destinations');
        $this->assertCount(10, $first);
        $this->assertSame(12, $first->total());

        $row = $first->firstWhere('id', $withPackages->id);
        $this->assertSame(3, $row->packages_count);

        $this->get(route('agent.destinations.index', ['page' => 2]))->assertOk();
        $this->assertCount(2, $this->get(route('agent.destinations.index', ['page' => 2]))->viewData('destinations'));
    }

    public function test_customers_and_agents_without_an_agency_cannot_view(): void
    {
        $this->actingAs(User::factory()->customer()->create())
            ->get(route('agent.destinations.index'))->assertForbidden();

        $this->actingAs(User::factory()->agent()->create())
            ->get(route('agent.destinations.index'))->assertForbidden();
    }

    public function test_guests_are_redirected_to_login(): void
    {
        $this->get(route('agent.destinations.index'))->assertRedirect(route('login'));
    }

    public function test_delete_is_offered_only_for_destinations_without_packages(): void
    {
        $agency = TravelAgency::factory()->create();
        $unused = Destination::factory()->for($agency, 'agency')->create(['name' => 'Unused place']);
        $used = Destination::factory()->for($agency, 'agency')->create(['name' => 'Busy place']);
        Package::factory()->create(['destination_id' => $used->id]);

        $this->actingAs($agency->owner)
            ->get(route('agent.destinations.index'))
            ->assertOk()
            ->assertSee('id="delete-destination-'.$unused->id.'"', false)
            ->assertDontSee('id="delete-destination-'.$used->id.'"', false)
            ->assertSee('Delete Unused place?')
            ->assertDontSee('Delete Busy place?');
    }
}
