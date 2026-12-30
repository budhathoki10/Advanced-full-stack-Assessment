<?php

namespace Database\Factories;

use App\Enums\BookingStatus;
use App\Enums\PaymentStatus;
use App\Models\Booking;
use App\Models\Departure;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Booking> */
class BookingFactory extends Factory
{
    public function definition(): array
    {
        return [
            'customer_id' => User::factory()->customer(),
            'departure_id' => Departure::factory(),
            'travellers' => fake()->numberBetween(1, 4),
            'status' => BookingStatus::Pending,
            'payment_status' => PaymentStatus::Unpaid,
            'unit_price' => fn (array $a) => Departure::find($a['departure_id'])->destination->base_price,
            'activities_total' => 0,
            'total_price' => fn (array $a) => round($a['unit_price'] * $a['travellers'] + $a['activities_total'], 2),
            'amount_paid' => 0,
        ];
    }

    public function confirmed(): static
    {
        return $this->state(fn () => ['status' => BookingStatus::Confirmed, 'confirmed_at' => now()]);
    }

    public function completed(): static
    {
        return $this->state(fn () => [
            'status' => BookingStatus::Completed,
            'payment_status' => PaymentStatus::Paid,
            'confirmed_at' => now()->subWeeks(6),
        ])->afterMaking(fn (Booking $b) => $b->amount_paid = $b->total_price);
    }

    public function cancelled(): static
    {
        return $this->state(fn () => ['status' => BookingStatus::Cancelled, 'cancelled_at' => now()]);
    }
}
