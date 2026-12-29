<?php

namespace Tests\Feature\Agent;

use App\Models\TravelAgency;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AgencyProfileTest extends TestCase
{
    use RefreshDatabase;

    public function test_agent_can_edit_only_their_own_agency_profile(): void
    {
        $agency = TravelAgency::factory()->create();
        $otherAgency = TravelAgency::factory()->create();

        $this->actingAs($agency->owner)
            ->get(route('agent.agency.edit'))
            ->assertOk()
            ->assertSee($agency->name)
            ->assertDontSee($otherAgency->name);

        $this->put(route('agent.agency.update'), [
            'name' => 'Summit Trail Co',
            'description' => 'Guided trips in Nepal.',
            'email' => '  HELLO@SUMMIT.TEST  ',
            'phone' => '+977 01-4412345',
            'address' => 'Lakeside Road',
            'city' => 'Pokhara',
            'country' => 'Nepal',
            'user_id' => $otherAgency->user_id,
            'slug' => 'changed-by-form',
        ])->assertRedirect(route('agent.agency.edit'));

        $agency->refresh();
        $this->assertSame('Summit Trail Co', $agency->name);
        $this->assertSame('hello@summit.test', $agency->email);
        $this->assertSame('Pokhara', $agency->city);
        $this->assertNotSame('changed-by-form', $agency->slug);
        $this->assertSame($agency->owner->id, $agency->user_id);
        $this->assertNotSame('Summit Trail Co', $otherAgency->fresh()->name);
    }

    public function test_invalid_profile_details_are_not_saved(): void
    {
        $agency = TravelAgency::factory()->create();
        $otherAgency = TravelAgency::factory()->create();

        $this->actingAs($agency->owner)->put(route('agent.agency.update'), [
            'name' => $otherAgency->name,
            'email' => 'not-an-email',
            'phone' => 'abc',
        ])->assertSessionHasErrors(['name', 'email', 'phone']);

        $this->assertSame($agency->name, $agency->fresh()->name);
    }

    public function test_customers_and_agents_without_an_agency_cannot_edit(): void
    {
        $customer = User::factory()->customer()->create();
        $this->actingAs($customer)->get(route('agent.agency.edit'))->assertForbidden();
        $this->put(route('agent.agency.update'), [])->assertForbidden();

        $agent = User::factory()->agent()->create();
        $this->actingAs($agent)->get(route('agent.agency.edit'))->assertForbidden();
        $this->put(route('agent.agency.update'), [])->assertForbidden();
    }
}
