<?php

namespace Database\Factories;

use App\Models\Booking;
use App\Models\Review;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Review> */
class ReviewFactory extends Factory
{
    public function definition(): array
    {
        return [
            'booking_id' => Booking::factory()->completed(),
            'destination_id' => fn (array $a) => Booking::find($a['booking_id'])->departure->destination_id,
            'customer_id' => fn (array $a) => Booking::find($a['booking_id'])->customer_id,
            'rating' => fake()->numberBetween(3, 5),
            'title' => fake()->sentence(4),
            'comment' => fake()->paragraph(),
        ];
    }
}
