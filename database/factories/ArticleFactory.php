<?php

namespace Database\Factories;

use App\Models\Article;
use App\Models\Project;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Article>
 */
class ArticleFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'project_id' => Project::factory(),
            'title' => fake()->sentence(4),
            'summary' => fake()->sentence(),
            'text' => fake()->paragraphs(3, true),
            'image_path' => 'images/update-header1.png',
        ];
    }

    /**
     * Indicate that the article is archived and hidden from visitors.
     */
    public function archived(): static
    {
        return $this->state(fn (array $attributes) => [
            'archived_at' => now(),
        ]);
    }
}
