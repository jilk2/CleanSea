@use('App\Enums\FishCriterion')

{{-- The fields shared by the create and edit fish forms. --}}
@php
    $criterion = FishCriterion::tryFrom((string) old('criteria', $fish->criteria?->value)) ?? FishCriterion::Registered;
    $savedValueFor = fn (FishCriterion $savedCriterion): ?string => $fish->criteria === $savedCriterion ? $fish->criteria_value : null;
    $savedDonationTotal = $savedValueFor(FishCriterion::DonationTotal);
@endphp

<x-admin.form-section title="Details">
    <div class="grid gap-6 sm:grid-cols-2">
        <x-admin.field name="name" label="Name" :value="$fish->name" maxlength="255" />

        <x-admin.field name="region" label="Region" :value="$fish->region" maxlength="255"
            hint="Where the fish lives, for example North Sea." />
    </div>

    <x-admin.field name="description" label="Description" as="textarea" :value="$fish->description" rows="4" />
</x-admin.form-section>

<x-admin.form-section title="Unlocking" description="Users collect the fish in their fishdex as soon as they meet this requirement.">
    {{-- Only the value field of the chosen criterion is shown. The others start hidden, so the page is right before Alpine starts. --}}
    <div class="grid gap-6 sm:grid-cols-2" x-data="{ criterion: {{ Js::from($criterion->value) }} }">
        <x-admin.field name="criteria" label="Unlock criterion" as="select" :value="$criterion->value" x-model="criterion"
            :options="collect(FishCriterion::cases())->mapWithKeys(fn (FishCriterion $case) => [$case->value => $case->typeLabel()])" />

        <div x-show="criterion === @js(FishCriterion::DonationCount->value)"
             @if ($criterion !== FishCriterion::DonationCount) style="display: none" @endif>
            <x-admin.field name="donation_count" label="Number of donations" type="number" min="1" step="1"
                :value="$savedValueFor(FishCriterion::DonationCount)"
                hint="Paid donations the user needs to have made." />
        </div>

        <div x-show="criterion === @js(FishCriterion::DonationTotal->value)"
             @if ($criterion !== FishCriterion::DonationTotal) style="display: none" @endif>
            <x-admin.field name="donation_total" label="Total donated (€)" type="number" min="0.01" step="0.01"
                :value="$savedDonationTotal === null ? null : number_format((int) $savedDonationTotal / 100, 2, '.', '')"
                hint="The amount the user needs to have donated in total." />
        </div>

        <div x-show="criterion === @js(FishCriterion::DonatedToCountry->value)"
             @if ($criterion !== FishCriterion::DonatedToCountry) style="display: none" @endif>
            <x-admin.field name="country" label="Country" as="select" placeholder="Choose a country"
                :value="$savedValueFor(FishCriterion::DonatedToCountry)" :options="$countries"
                hint="The user needs to have donated to a project in this country." />
        </div>

        <div x-show="criterion === @js(FishCriterion::ChristmasDonationCount->value)"
             @if ($criterion !== FishCriterion::ChristmasDonationCount) style="display: none" @endif>
            <x-admin.field name="christmas_donation_count" label="Number of December donations" type="number" min="1" step="1"
                :value="$savedValueFor(FishCriterion::ChristmasDonationCount)"
                hint="Paid donations in December the user needs to have made, over all years together." />
        </div>
    </div>
</x-admin.form-section>

<x-admin.form-section title="Images">
    <div class="grid gap-6 sm:grid-cols-2">
        <x-admin.field name="icon" label="Icon" as="image"
            :current-image="$fish->icon_path ? asset('storage/'.$fish->icon_path) : null"
            :optional="$fish->exists"
            accept="image/gif"
            hint="Shown in the admin overview. A GIF, at most 2 MB." />

        <x-admin.field name="image" label="GIF" as="image"
            :current-image="$fish->image_path ? asset('storage/'.$fish->image_path) : null"
            :optional="$fish->exists"
            accept="image/gif"
            hint="The animated fish shown in the fishdex once collected. A GIF, at most 4 MB." />
    </div>
</x-admin.form-section>
