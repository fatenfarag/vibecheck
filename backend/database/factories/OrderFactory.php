<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class OrderFactory extends Factory
{
    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'attendee_user_id' => User::factory(),
            'order_number' => fake()->regexify('[A-Za-z0-9]{40}'),
            'status' => fake()->randomElement(["pending","paid","failed","expired"]),
            'total_amount' => fake()->randomFloat(2, 0, 9999999999.99),
            'reservation_expires_at' => fake()->dateTime(),
            'idempotency_key' => fake()->regexify('[A-Za-z0-9]{100}'),
            'paid_at' => fake()->dateTime(),
        ];
    }
}
