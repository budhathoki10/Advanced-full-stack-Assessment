<?php

namespace Database\Factories;

use App\Models\Destination;
use App\Models\TravelAgency;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Destination> */
class DestinationFactory extends Factory
{
    public function definition(): array
    {
        return [
            'travel_agency_id' => TravelAgency::factory(),
            'name' => fake()->unique()->city(),
            'country' => fake()->country(),
            'description' => fake()->paragraph(),
            'latitude' => fake()->latitude(),
            'longitude' => fake()->longitude(),
        ];
    }
}
