<?php

namespace Database\Factories;

use App\Models\Itinerary;
use App\Models\Package;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Itinerary> */
class ItineraryFactory extends Factory
{
    public function definition(): array
    {
        return [
            'package_id' => Package::factory(),
            'day_number' => 1,
            'title' => fake()->sentence(4),
            'description' => fake()->paragraph(),
        ];
    }
}
