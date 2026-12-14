<?php

namespace Database\Factories;

use App\Models\Project;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Project>
 */
class ProjectFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->city().' Cleanup',
            'target_amount' => fake()->numberBetween(10000, 100000),
            'progress' => fake()->numberBetween(0, 100),
            'region' => fake()->randomElement(['Asia', 'Europe', 'Caribbean']),
            'country' => fake()->country(),
            'status' => 'In Progress',
        ];
    }
}
