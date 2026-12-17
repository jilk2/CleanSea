<?php

use App\Enums\FishCriterion;
use App\Models\Fish;
use App\Models\Project;

it('gives every seeded country exactly one fish that can still be unlocked there', function () {
    $this->seed();

    $countryFish = Fish::query()->where('criteria', FishCriterion::DonatedToCountry)->pluck('criteria_value');
    $countries = Project::query()->where('country', '!=', 'Global')->distinct()->pluck('country');
    $countriesAcceptingDonations = Project::query()->acceptingDonations()->distinct()->pluck('country');

    expect($countryFish->sort()->values()->all())->toBe($countries->sort()->values()->all())
        ->and($countryFish->diff($countriesAcceptingDonations))->toBeEmpty();
});
