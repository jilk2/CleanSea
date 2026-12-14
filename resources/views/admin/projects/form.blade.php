@use('App\Models\Project')

{{-- The fields shared by the create and edit project forms. --}}
<div class="grid gap-6">
    <label class="form-label">
        Name
        <input class="form-input" type="text" name="name" value="{{ old('name', $project->name) }}" required maxlength="255">
        @error('name') <span class="form-error">{{ $message }}</span> @enderror
    </label>

    <div class="grid gap-6 sm:grid-cols-2">
        <label class="form-label">
            Region
            <input class="form-input" type="text" name="region" value="{{ old('region', $project->region) }}" required maxlength="255">
            <span class="text-sm font-normal text-ink-muted">For example Asia, Europe or Caribbean.</span>
            @error('region') <span class="form-error">{{ $message }}</span> @enderror
        </label>

        <label class="form-label">
            Country
            <input class="form-input" type="text" name="country" value="{{ old('country', $project->country) }}" required maxlength="255">
            @error('country') <span class="form-error">{{ $message }}</span> @enderror
        </label>
    </div>

    <div class="grid gap-6 sm:grid-cols-2">
        <label class="form-label">
            Goal (kg)
            <input class="form-input" type="number" name="target_amount" value="{{ old('target_amount', $project->target_amount) }}" required min="1" step="1">
            <span class="text-sm font-normal text-ink-muted">How many kilograms of waste the project aims to collect.</span>
            @error('target_amount') <span class="form-error">{{ $message }}</span> @enderror
        </label>

        <label class="form-label">
            Progress (%)
            <input class="form-input" type="number" name="progress" value="{{ old('progress', $project->progress) }}" required min="0" max="100" step="1">
            <span class="text-sm font-normal text-ink-muted">How much of the goal has been reached, from 0 to 100.</span>
            @error('progress') <span class="form-error">{{ $message }}</span> @enderror
        </label>
    </div>

    <label class="form-label">
        Status
        <select class="form-input" name="status" required>
            @foreach (Project::STATUSES as $status)
                <option value="{{ $status }}" @selected(old('status', $project->status) === $status)>{{ $status }}</option>
            @endforeach
        </select>
        @error('status') <span class="form-error">{{ $message }}</span> @enderror
    </label>
</div>
