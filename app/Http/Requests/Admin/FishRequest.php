<?php

namespace App\Http\Requests\Admin;

use App\Enums\FishCriterion;
use App\Models\Project;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class FishRequest extends FormRequest
{
    /**
     * Only administrators may manage the fish of the fishdex.
     */
    public function authorize(): bool
    {
        return $this->user()?->can('access-admin') ?? false;
    }

    /**
     * Each unlock criterion has its own field for its value; only the field of the chosen criterion is required.
     * A new fish needs an icon and an image; when editing, the current ones are kept unless new ones are uploaded.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $imageRequirement = $this->isMethod('POST') ? 'required' : 'nullable';

        return [
            'name' => ['required', 'string', 'max:255'],
            'region' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'criteria' => ['required', Rule::enum(FishCriterion::class)],
            'donation_count' => [
                Rule::excludeIf($this->chosenCriterion() !== FishCriterion::DonationCount),
                'required', 'integer', 'min:1', 'max:1000',
            ],
            'christmas_donation_count' => [
                Rule::excludeIf($this->chosenCriterion() !== FishCriterion::ChristmasDonationCount),
                'required', 'integer', 'min:1', 'max:1000',
            ],
            'donation_total' => [
                Rule::excludeIf($this->chosenCriterion() !== FishCriterion::DonationTotal),
                'required', 'numeric', 'decimal:0,2', 'min:0.01', 'max:1000000',
            ],
            'country' => [
                Rule::excludeIf($this->chosenCriterion() !== FishCriterion::DonatedToCountry),
                'required', 'string', Rule::exists(Project::class, 'country')->whereNot('status', Project::STATUS_COMPLETED),
            ],
            'icon' => [$imageRequirement, 'image', 'mimes:gif', 'max:2048'],
            'image' => [$imageRequirement, 'image', 'mimes:gif', 'max:4096'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'criteria' => 'unlock criterion',
            'donation_count' => 'number of donations',
            'christmas_donation_count' => 'number of December donations',
            'donation_total' => 'total donated',
            'image' => 'GIF',
        ];
    }

    /**
     * The validated fish details, with the value of the chosen criterion in the form FishCriterion expects.
     *
     * @return array{name: string, region: string, description: string, criteria: string, criteria_value: string|null}
     */
    public function fishAttributes(): array
    {
        $criterion = $this->chosenCriterion();

        return [
            ...$this->safe()->only(['name', 'region', 'description']),
            'criteria' => $criterion->value,
            'criteria_value' => match ($criterion) {
                FishCriterion::Registered, FishCriterion::NewsletterSubscriber => null,
                FishCriterion::DonationCount => (string) $this->integer('donation_count'),
                FishCriterion::DonationTotal => (string) (int) round($this->float('donation_total') * 100),
                FishCriterion::DonatedToCountry => $this->string('country')->toString(),
                FishCriterion::ChristmasDonationCount => (string) $this->integer('christmas_donation_count'),
            },
        ];
    }

    private function chosenCriterion(): ?FishCriterion
    {
        return $this->enum('criteria', FishCriterion::class);
    }
}
