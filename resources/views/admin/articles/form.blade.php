{{-- The fields shared by the create and edit article forms. --}}
<x-admin.form-section title="Content">
    <x-admin.field name="title" label="Title" :value="$article->title" maxlength="255" />

    <x-admin.field name="project_id" label="Project" as="select" :value="$article->project_id"
        placeholder="Choose a project"
        :options="$projects->mapWithKeys(fn ($project) => [$project->id => $project->country.' - '.$project->name])"
        hint="The project the article is an update about." />

    <x-admin.field name="summary" label="Summary" as="textarea" :value="$article->summary" rows="3" maxlength="1000"
        hint="Shown on the updates overview, at most 1000 characters." />

    <x-admin.field name="text" label="Text" as="textarea" :value="$article->text" rows="12" />
</x-admin.form-section>

<x-admin.form-section title="Header image">
    <x-admin.field name="image" label="Header image" as="image"
        :current-image="$article->image_path ? asset($article->image_path) : null"
        :optional="$article->exists"
        hint="JPG, PNG or WebP, at most 4 MB." />
</x-admin.form-section>
