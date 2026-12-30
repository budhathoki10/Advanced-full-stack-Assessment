<?php

namespace Database\Factories;

use App\Models\Itinerary;
use App\Models\Destination;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Itinerary> */
class ItineraryFactory extends Factory
{
    public function definition(): array
    {
        return [
            'destination_id' => Destination::factory(),
            'day_number' => 1,
            'title' => fake()->sentence(4),
            'description' => fake()->paragraph(),
        ];
    }
}
