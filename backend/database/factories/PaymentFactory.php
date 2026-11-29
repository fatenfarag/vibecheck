<?php

namespace Database\Factories;

use App\Models\Order;
use Illuminate\Database\Eloquent\Factories\Factory;

class PaymentFactory extends Factory
{
    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'order_id' => Order::factory(),
            'gateway' => fake()->regexify('[A-Za-z0-9]{100}'),
            'environment' => fake()->randomElement(["test"]),
            'gateway_payment_id' => fake()->regexify('[A-Za-z0-9]{255}'),
            'gateway_event_id' => fake()->regexify('[A-Za-z0-9]{255}'),
            'status' => fake()->randomElement(["pending","succeeded","failed","expired"]),
            'amount' => fake()->randomFloat(2, 0, 9999999999.99),
            'currency' => fake()->randomLetter(),
            'idempotency_key' => fake()->regexify('[A-Za-z0-9]{100}'),
            'failure_code' => fake()->regexify('[A-Za-z0-9]{100}'),
            'failure_message' => fake()->regexify('[A-Za-z0-9]{500}'),
            'paid_at' => fake()->dateTime(),
        ];
    }
}
