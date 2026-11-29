<?php

namespace Database\Factories;

use App\Models\Role;
use Illuminate\Database\Eloquent\Factories\Factory;

class ModelHasRoleFactory extends Factory
{
    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'role_id' => Role::factory(),
            'model_type' => fake()->regexify('[A-Za-z0-9]{255}'),
            'model_id' => fake()->randomNumber(),
        ];
    }
}
