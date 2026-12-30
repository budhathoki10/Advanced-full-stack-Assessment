<?php

namespace Tests\Feature\Agent;

use App\Models\Activity;
use App\Models\Departure;
use App\Models\Destination;
use App\Models\Itinerary;
use App\Models\TravelAgency;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class DestinationTripTest extends TestCase
{
    use RefreshDatabase;

    private function details(array $changes = []): array
    {
        return array_replace([
            'name' => 'Pokhara', 'country' => 'Nepal', 'latitude' => 28.2, 'longitude' => 83.9,
            'title' => 'Pokhara Adventure', 'base_price' => '15000.50', 'duration_days' => 3,
        ], $changes);
    }

    public function test_one_destination_record_stores_location_price_and_duration(): void
    {
        $agency = TravelAgency::factory()->create();
        $this->actingAs($agency->owner)->post(route('agent.destinations.store'), $this->details() + [
            'status' => 'published', 'travel_agency_id' => 999,
        ])->assertSessionHasNoErrors()->assertRedirect(route('agent.destinations.index'));

        $destination = Destination::sole();
        $this->assertSame($agency->id, $destination->travel_agency_id);
        $this->assertSame('Pokhara', $destination->name);
        $this->assertSame('15000.50', $destination->base_price);
        $this->assertSame('draft', $destination->status->value);
        $this->assertFalse(Schema::hasTable('packages'));
        $this->get(route('agent.destinations.index'))->assertSee('Pokhara Adventure')->assertSee('15,000.50');
        $this->get(route('agent.destinations.edit', $destination))
            ->assertOk()->assertSee('value="15000.50"', false)->assertSee('value="3"', false);

        $this->put(route('agent.destinations.update', $destination), $this->details([
            'base_price' => 18000, 'duration_days' => 4, 'status' => 'published',
        ]))->assertSessionHasNoErrors();

        $this->assertSame(1, Destination::count());
        $this->assertSame('18000.00', $destination->fresh()->base_price);
        $this->assertSame(4, $destination->fresh()->duration_days);
        $this->assertSame('draft', $destination->fresh()->status->value);
    }

    public function test_invalid_price_or_duration_does_not_save_a_destination(): void
    {
        $agency = TravelAgency::factory()->create();
        $this->actingAs($agency->owner);
        foreach ([0, -1, '10.001'] as $price) {
            $this->post(route('agent.destinations.store'), $this->details(['base_price' => $price]))
                ->assertSessionHasErrors('base_price');
        }
        foreach ([0, 366, 1.5] as $days) {
            $this->post(route('agent.destinations.store'), $this->details(['duration_days' => $days]))
                ->assertSessionHasErrors('duration_days');
        }
        $this->assertSame(0, Destination::count());
    }

    public function test_invalid_edit_preserves_existing_location_and_trip_details(): void
    {
        $destination = Destination::factory()->create(['name' => 'Pokhara', 'base_price' => '15000.50']);
        $this->actingAs($destination->agency->owner)
            ->put(route('agent.destinations.update', $destination), $this->details([
                'name' => 'Kathmandu', 'base_price' => -1,
            ]))->assertSessionHasErrors('base_price');
        $this->assertSame('Pokhara', $destination->fresh()->name);
        $this->assertSame('15000.50', $destination->fresh()->base_price);
    }

    public function test_deleting_an_unbooked_destination_also_deletes_its_trip_children(): void
    {
        $destination = Destination::factory()->create();
        $itinerary = Itinerary::factory()->for($destination)->create();
        $activity = Activity::factory()->for($destination)->create();
        $departure = Departure::factory()->for($destination)->create();

        $this->actingAs($destination->agency->owner)
            ->delete(route('agent.destinations.destroy', $destination))->assertSessionHas('success');

        foreach ([$destination, $itinerary, $activity, $departure] as $record) {
            $this->assertModelMissing($record);
        }
    }
}
