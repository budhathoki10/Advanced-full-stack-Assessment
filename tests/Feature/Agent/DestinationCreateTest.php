<?php

namespace Tests\Feature\Agent;

use App\Models\Destination;
use App\Models\TravelAgency;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DestinationCreateTest extends TestCase
{
    use RefreshDatabase;

    private function details(): array
    {
        return [
            'name' => 'Pokhara',
            'country' => 'Nepal',
            'description' => 'Lakeside and mountain views.',
            'latitude' => '28.2096000',
            'longitude' => '83.9856000',
        ];
    }

    public function test_agent_can_open_form_and_create_destination_for_own_agency(): void
    {
        $agency = TravelAgency::factory()->create();
        $otherAgency = TravelAgency::factory()->create();

        $this->actingAs($agency->owner)
            ->get(route('agent.destinations.create'))
            ->assertOk()
            ->assertSee('Latitude')
            ->assertSee('Longitude');

        $this->post(route('agent.destinations.store'), $this->details() + ['title' => 'Pokhara Tour', 'base_price' => '15000', 'duration_days' => 3] + [
            'travel_agency_id' => $otherAgency->id,
        ])->assertRedirect(route('agent.destinations.index'));

        $destination = Destination::sole();
        $this->assertSame($agency->id, $destination->travel_agency_id);
        $this->assertSame('Pokhara', $destination->name);
        $this->assertSame('28.2096000', $destination->latitude);
        $this->assertSame('83.9856000', $destination->longitude);
    }

    public function test_duplicate_name_and_country_are_rejected_within_same_agency(): void
    {
        $agency = TravelAgency::factory()->create();
        Destination::factory()->create($this->details() + ['travel_agency_id' => $agency->id]);

        $this->actingAs($agency->owner)
            ->post(route('agent.destinations.store'), $this->details() + ['title' => 'Pokhara Tour', 'base_price' => '15000', 'duration_days' => 3])
            ->assertSessionHasErrors('name');

        $this->assertSame(1, Destination::count());
    }

    public function test_invalid_coordinates_are_rejected(): void
    {
        $agency = TravelAgency::factory()->create();

        $this->actingAs($agency->owner)
            ->post(route('agent.destinations.store'), array_replace($this->details(), [
                'latitude' => 91,
                'longitude' => -181,
            ]))
            ->assertSessionHasErrors(['latitude', 'longitude']);

        $this->assertDatabaseCount('destinations', 0);
    }

    public function test_malformed_country_is_reported_as_a_validation_error(): void
    {
        $agency = TravelAgency::factory()->create();

        $this->actingAs($agency->owner)
            ->post(route('agent.destinations.store'), array_replace($this->details(), [
                'country' => ['Nepal'],
            ]))
            ->assertSessionHasErrors('country');

        $this->assertDatabaseCount('destinations', 0);
    }

    public function test_customers_and_agents_without_an_agency_cannot_create(): void
    {
        foreach ([User::factory()->customer()->create(), User::factory()->agent()->create()] as $user) {
            $this->actingAs($user)->get(route('agent.destinations.create'))->assertForbidden();
            $this->post(route('agent.destinations.store'), $this->details() + ['title' => 'Pokhara Tour', 'base_price' => '15000', 'duration_days' => 3])->assertForbidden();
        }

        $this->assertDatabaseCount('destinations', 0);
    }
}
