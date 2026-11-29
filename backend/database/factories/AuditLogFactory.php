<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class AuditLogFactory extends Factory
{
    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'actor_user_id' => User::factory(),
            'action' => fake()->regexify('[A-Za-z0-9]{150}'),
            'subject_type' => fake()->regexify('[A-Za-z0-9]{255}'),
            'subject_id' => fake()->randomNumber(),
            'metadata' => '{}',
            'created_at' => fake()->dateTime(),
        ];
    }
}
