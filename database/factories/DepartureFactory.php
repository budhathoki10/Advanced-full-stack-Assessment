<?php

namespace Database\Factories;

use App\Models\Departure;
use App\Models\Destination;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Carbon;

/** @extends Factory<Departure> */
class DepartureFactory extends Factory
{
    public function definition(): array
    {
        $departs = Carbon::instance(fake()->dateTimeBetween('+2 weeks', '+6 months'))->startOfDay();

        return [
            'destination_id' => Destination::factory(),
            'departs_on' => $departs,
            'returns_on' => fn (array $attrs) => Carbon::parse($attrs['departs_on'])
                ->addDays(Destination::find($attrs['destination_id'])->duration_days - 1),
            'capacity' => fake()->numberBetween(8, 20),
            'seats_taken' => 0,
        ];
    }

    public function past(): static
    {
        return $this->state(fn () => [
            'departs_on' => Carbon::instance(fake()->dateTimeBetween('-6 months', '-3 weeks'))->startOfDay(),
        ]);
    }
}
