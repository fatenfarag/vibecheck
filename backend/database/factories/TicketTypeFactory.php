<?php

namespace Database\Factories;

use App\Models\Event;
use Illuminate\Database\Eloquent\Factories\Factory;

class TicketTypeFactory extends Factory
{
    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'event_id' => Event::factory(),
            'name' => fake()->name(),
            'description' => fake()->text(),
            'price' => fake()->randomFloat(2, 0, 9999999999.99),
            'total_quantity' => fake()->randomNumber(),
            'sales_starts_at' => fake()->dateTime(),
            'sales_ends_at' => fake()->dateTime(),
            'is_active' => fake()->boolean(),
        ];
    }
}
