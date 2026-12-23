<?php

namespace Database\Factories;

use App\Models\TravelAgency;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<TravelAgency> */
class TravelAgencyFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory()->agent(),
            'name' => fake()->unique()->company().' Travels',
            'description' => fake()->paragraph(),
            'email' => fake()->unique()->companyEmail(),
            'phone' => fake()->numerify('+977 01-#######'),
            'address' => fake()->streetAddress(),
            'city' => fake()->city(),
            'country' => fake()->country(),
        ];
    }
}
