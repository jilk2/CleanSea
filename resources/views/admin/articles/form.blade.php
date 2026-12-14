{{-- The fields shared by the create and edit article forms. --}}
<div class="grid gap-6">
    <label class="form-label">
        Title
        <input class="form-input" type="text" name="title" value="{{ old('title', $article->title) }}" required maxlength="255">
        @error('title') <span class="form-error">{{ $message }}</span> @enderror
    </label>

    <label class="form-label">
        Project
        <select class="form-input" name="project_id" required>
            <option value="" disabled @selected(! old('project_id', $article->project_id))>Choose a project</option>
            @foreach ($projects as $project)
                <option value="{{ $project->id }}" @selected((int) old('project_id', $article->project_id) === $project->id)>
                    {{ $project->country }} - {{ $project->name }}
                </option>
            @endforeach
        </select>
        @error('project_id') <span class="form-error">{{ $message }}</span> @enderror
    </label>

    <label class="form-label">
        Summary
        <textarea class="form-input py-2" name="summary" rows="3" required maxlength="1000">{{ old('summary', $article->summary) }}</textarea>
        @error('summary') <span class="form-error">{{ $message }}</span> @enderror
    </label>

    <label class="form-label">
        Text
        <textarea class="form-input py-2" name="text" rows="12" required>{{ old('text', $article->text) }}</textarea>
        @error('text') <span class="form-error">{{ $message }}</span> @enderror
    </label>

    <div class="grid gap-3">
        @if ($article->image_path)
            <figure class="grid gap-2">
                <img src="{{ asset($article->image_path) }}" alt="" class="h-40 w-full rounded object-cover">
                <figcaption class="text-sm text-ink-muted">Current header image. Upload a new one to replace it.</figcaption>
            </figure>
        @endif

        <label class="form-label">
            Header image
            <input class="form-input py-2" type="file" name="image" accept="image/jpeg,image/png,image/webp" @required(! $article->exists)>
            <span class="text-sm font-normal text-ink-muted">JPG, PNG or WebP, at most 4 MB.</span>
            @error('image') <span class="form-error">{{ $message }}</span> @enderror
        </label>
    </div>
</div>
