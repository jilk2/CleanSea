@use('App\Models\Project')

{{-- The fields shared by the create and edit project forms. --}}
<x-admin.form-section title="Details">
    <x-admin.field name="name" label="Name" :value="$project->name" maxlength="255" />

    <div class="grid gap-6 sm:grid-cols-2">
        <x-admin.field name="region" label="Region" :value="$project->region" maxlength="255"
            hint="For example Asia, Europe or Caribbean." />

        <x-admin.field name="country" label="Country" :value="$project->country" maxlength="255"
            hint="Donors choose a project by its country." />
    </div>
</x-admin.form-section>

<x-admin.form-section title="Progress">
    <div class="grid gap-6 sm:grid-cols-2">
        <x-admin.field name="target_amount" label="Goal (kg)" type="number" :value="$project->target_amount" min="1" step="1"
            hint="How many kilograms of waste the project aims to collect." />

        <x-admin.field name="progress" label="Progress (%)" type="number" :value="$project->progress" min="0" max="100" step="1"
            hint="How much of the goal has been reached, from 0 to 100." />
    </div>

    <x-admin.field name="status" label="Status" as="select" :value="$project->status"
        :options="array_combine(Project::STATUSES, Project::STATUSES)" />
</x-admin.form-section>
