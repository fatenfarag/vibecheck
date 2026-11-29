<?php

namespace Database\Factories;

use App\Models\Order;
use App\Models\TicketType;
use Illuminate\Database\Eloquent\Factories\Factory;

class OrderItemFactory extends Factory
{
    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'order_id' => Order::factory(),
            'ticket_type_id' => TicketType::factory(),
            'quantity' => fake()->randomNumber(),
            'unit_price' => fake()->randomFloat(2, 0, 9999999999.99),
            'line_total' => fake()->randomFloat(2, 0, 9999999999.99),
        ];
    }
}
