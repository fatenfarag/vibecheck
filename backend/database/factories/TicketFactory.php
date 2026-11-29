<?php

namespace Database\Factories;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\TicketType;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class TicketFactory extends Factory
{
    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'order_id' => Order::factory(),
            'order_item_id' => OrderItem::factory(),
            'ticket_type_id' => TicketType::factory(),
            'attendee_user_id' => User::factory(),
            'ticket_number' => fake()->regexify('[A-Za-z0-9]{40}'),
            'qr_token_hash' => fake()->randomLetter(),
            'status' => fake()->randomElement(["valid","used","cancelled"]),
            'issued_at' => fake()->dateTime(),
            'redeemed_at' => fake()->dateTime(),
            'redeemed_by_user_id' => User::factory(),
            'cancelled_at' => fake()->dateTime(),
        ];
    }
}
