<?php

namespace Database\Factories;

use App\Enums\DestinationStatus;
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
            'title' => fake()->unique()->words(3, true).' escape',
            'summary' => fake()->sentence(14),
            'description' => fake()->paragraph(),
            'latitude' => fake()->latitude(),
            'longitude' => fake()->longitude(),
            'base_price' => fake()->randomFloat(2, 250, 3500),
            'duration_days' => fake()->numberBetween(2, 14),
            'status' => DestinationStatus::Draft,
        ];
    }

    public function published(): static
    {
        return $this->state(fn () => ['status' => DestinationStatus::Published]);
    }

    public function draft(): static
    {
        return $this->state(fn () => ['status' => DestinationStatus::Draft]);
    }
}
