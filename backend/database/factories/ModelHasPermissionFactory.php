<?php

namespace Database\Factories;

use App\Models\Permission;
use Illuminate\Database\Eloquent\Factories\Factory;

class ModelHasPermissionFactory extends Factory
{
    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'permission_id' => Permission::factory(),
            'model_type' => fake()->regexify('[A-Za-z0-9]{255}'),
            'model_id' => fake()->randomNumber(),
        ];
    }
}
