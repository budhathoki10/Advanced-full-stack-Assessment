<?php

namespace Database\Factories;

use App\Enums\PackageStatus;
use App\Models\Destination;
use App\Models\Package;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Package> */
class PackageFactory extends Factory
{
    public function definition(): array
    {
        return [
            'destination_id' => Destination::factory(),
            // Keep the package under the same agency as its destination.
            'travel_agency_id' => fn (array $attrs) => Destination::find($attrs['destination_id'])->travel_agency_id,
            'title' => fake()->unique()->words(3, true).' escape',
            'summary' => fake()->sentence(14),
            'description' => fake()->paragraphs(2, true),
            'base_price' => fake()->randomFloat(2, 250, 3500),
            'duration_days' => fake()->numberBetween(2, 14),
            'status' => PackageStatus::Published,
        ];
    }

    public function draft(): static
    {
        return $this->state(fn () => ['status' => PackageStatus::Draft]);
    }
}
