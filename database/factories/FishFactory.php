<?php

namespace Database\Factories;

use App\Enums\FishCriterion;
use App\Models\Fish;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Fish>
 */
class FishFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->unique()->word(),
            'description' => fake()->sentence(),
            'icon_path' => 'images/fish/test-icon.png',
            'image_path' => 'images/fish/test.png',
            'region' => fake()->country(),
            'criteria' => FishCriterion::Registered->value,
            'criteria_value' => null,
        ];
    }

    /**
     * Indicate that the fish is earned with a number of paid donations.
     */
    public function donationCount(int $count = 1): static
    {
        return $this->state(fn (array $attributes) => [
            'criteria' => FishCriterion::DonationCount->value,
            'criteria_value' => (string) $count,
        ]);
    }

    /**
     * Indicate that the fish is earned with a total donated amount, in cents.
     */
    public function donationTotal(int $cents): static
    {
        return $this->state(fn (array $attributes) => [
            'criteria' => FishCriterion::DonationTotal->value,
            'criteria_value' => (string) $cents,
        ]);
    }

    /**
     * Indicate that the fish is earned with a paid donation to a project in the given country.
     */
    public function donatedToCountry(string $country): static
    {
        return $this->state(fn (array $attributes) => [
            'criteria' => FishCriterion::DonatedToCountry->value,
            'criteria_value' => $country,
        ]);
    }
}
