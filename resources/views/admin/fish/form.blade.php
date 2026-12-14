{{-- The fields shared by the create and edit fish forms. --}}
<div class="grid gap-6">
    <div class="grid gap-6 sm:grid-cols-2">
        <label class="form-label">
            Name
            <input class="form-input" type="text" name="name" value="{{ old('name', $fish->name) }}" required maxlength="255">
            @error('name') <span class="form-error">{{ $message }}</span> @enderror
        </label>

        <label class="form-label">
            Region
            <input class="form-input" type="text" name="region" value="{{ old('region', $fish->region) }}" required maxlength="255">
            <span class="text-sm font-normal text-ink-muted">Where the fish lives, for example North Sea.</span>
            @error('region') <span class="form-error">{{ $message }}</span> @enderror
        </label>
    </div>

    <label class="form-label">
        Description
        <textarea class="form-input py-2" name="description" rows="4" required>{{ old('description', $fish->description) }}</textarea>
        @error('description') <span class="form-error">{{ $message }}</span> @enderror
    </label>

    <label class="form-label">
        Unlock criteria
        <input class="form-input" type="text" name="criteria" value="{{ old('criteria', $fish->criteria) }}" required maxlength="255">
        <span class="text-sm font-normal text-ink-muted">What a user has to do to add this fish to their fishdex, for example "Make your first donation."</span>
        @error('criteria') <span class="form-error">{{ $message }}</span> @enderror
    </label>

    <div class="grid gap-6 sm:grid-cols-2">
        <div class="grid content-start gap-3">
            @if ($fish->icon_path)
                <figure class="grid gap-2">
                    <img src="{{ asset($fish->icon_path) }}" alt="" class="h-20 w-20 rounded object-contain">
                    <figcaption class="text-sm text-ink-muted">Current icon. Upload a new one to replace it.</figcaption>
                </figure>
            @endif

            <label class="form-label">
                Icon
                <input class="form-input py-2" type="file" name="icon" accept="image/jpeg,image/png,image/webp" @required(! $fish->id)>
                <span class="text-sm font-normal text-ink-muted">JPG, PNG or WebP, at most 2 MB.</span>
                @error('icon') <span class="form-error">{{ $message }}</span> @enderror
            </label>
        </div>

        <div class="grid content-start gap-3">
            @if ($fish->image_path)
                <figure class="grid gap-2">
                    <img src="{{ asset($fish->image_path) }}" alt="" class="h-20 w-full rounded object-contain">
                    <figcaption class="text-sm text-ink-muted">Current image. Upload a new one to replace it.</figcaption>
                </figure>
            @endif

            <label class="form-label">
                Image
                <input class="form-input py-2" type="file" name="image" accept="image/jpeg,image/png,image/webp" @required(! $fish->id)>
                <span class="text-sm font-normal text-ink-muted">JPG, PNG or WebP, at most 4 MB.</span>
                @error('image') <span class="form-error">{{ $message }}</span> @enderror
            </label>
        </div>
    </div>
</div>
