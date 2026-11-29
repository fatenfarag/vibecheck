<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class EventFactory extends Factory
{
    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'organizer_user_id' => User::factory(),
            'title' => fake()->sentence(4),
            'description' => fake()->text(),
            'starts_at' => fake()->dateTime(),
            'ends_at' => fake()->dateTime(),
            'venue' => fake()->regexify('[A-Za-z0-9]{255}'),
            'image_path' => fake()->regexify('[A-Za-z0-9]{2048}'),
            'status' => fake()->randomElement(["draft","published","unpublished","rejected","suspended"]),
            'published_at' => fake()->dateTime(),
        ];
    }
}
