<?php

namespace Database\Factories;

use App\Enums\SupportTicketCategory;
use App\Models\SupportTicket;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<SupportTicket>
 */
class SupportTicketFactory extends Factory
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
            'category' => fake()->randomElement(SupportTicketCategory::cases()),
            'subject' => fake()->sentence(4),
            'message' => fake()->paragraph(),
            'status' => SupportTicket::STATUS_OPEN,
        ];
    }

    /**
     * Indicate that the ticket has been resolved.
     */
    public function resolved(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => SupportTicket::STATUS_RESOLVED,
        ]);
    }
}
