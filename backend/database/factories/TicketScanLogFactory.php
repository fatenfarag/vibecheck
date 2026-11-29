<?php

namespace Database\Factories;

use App\Models\Event;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class TicketScanLogFactory extends Factory
{
    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'event_id' => Event::factory(),
            'ticket_id' => Ticket::factory(),
            'gate_staff_user_id' => User::factory(),
            'outcome' => fake()->randomElement(["valid","invalid","used"]),
            'failure_reason' => fake()->regexify('[A-Za-z0-9]{100}'),
            'scanned_at' => fake()->dateTime(),
        ];
    }
}
