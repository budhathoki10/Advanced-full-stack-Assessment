<?php

namespace Tests\Feature\Ui;

use App\Models\Departure;
use App\Models\Destination;
use App\Models\Package;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CatalogueTest extends TestCase
{
    use RefreshDatabase;

    private function package(array $state = [], array $destination = []): Package
    {
        return Package::factory()->create([
            'destination_id' => Destination::factory()->create($destination)->id,
        ] + $state);
    }

    public function test_home_renders_for_guests_with_sign_in_links(): void
    {
        $this->get('/')->assertOk()
            ->assertSee('Plan the trip.')
            ->assertSee(route('login'))
            ->assertSee(route('register'));
    }

    public function test_only_published_packages_are_listed(): void
    {
        $this->package(['title' => 'Annapurna Sunrise Walk']);
        $this->package(['title' => 'Secret Draft Trip'], [])->update(['status' => 'draft']);

        $this->get('/')->assertOk()
            ->assertSee('Annapurna Sunrise Walk')
            ->assertDontSee('Secret Draft Trip');
    }

    public function test_search_matches_title_destination_and_country(): void
    {
        $this->package(['title' => 'Temple Trail'], ['name' => 'Kyoto', 'country' => 'Japan']);
        $this->package(['title' => 'Jungle Week'], ['name' => 'Chitwan', 'country' => 'Nepal']);

        $this->get('/?q=japan')->assertOk()->assertSee('Temple Trail')->assertDontSee('Jungle Week');
        $this->get('/?q=chitwan')->assertOk()->assertSee('Jungle Week')->assertDontSee('Temple Trail');
        $this->get('/?q=temple')->assertOk()->assertSee('Temple Trail');
    }

    public function test_search_treats_wildcards_literally(): void
    {
        $this->package(['title' => 'Everest Base Camp']);

        $this->get('/?q=%25')->assertOk()->assertDontSee('Everest Base Camp')->assertSee('No packages match');
    }

    public function test_empty_states_explain_what_to_do_next(): void
    {
        $this->get('/')->assertOk()->assertSee('No packages published yet');

        $this->package();
        $this->get('/?q=atlantis')->assertOk()->assertSee('No packages match “atlantis”', false)->assertSee('Show all packages');
    }

    public function test_card_shows_next_departure_with_seats_left(): void
    {
        $package = $this->package(['title' => 'Lake Weekend']);
        Departure::factory()->for($package)->create(['departs_on' => today()->addDays(10), 'capacity' => 10, 'seats_taken' => 7]);

        $this->get('/')->assertOk()->assertSee('3 seats left')->assertSee('Next: '.today()->addDays(10)->format('j M'));
    }

    public function test_long_results_are_paginated(): void
    {
        foreach (range(1, 11) as $i) {
            $this->package(['created_at' => now()->subMinutes($i)]);
        }

        $this->get('/')->assertOk()->assertSee('aria-label="Pagination"', false)->assertSee('11 packages');
    }
}
