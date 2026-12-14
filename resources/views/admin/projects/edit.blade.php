<x-admin.form-page title="Edit project" :action="route('admin.projects.update', $project)" method="PUT" submit-label="Save changes"
    :cancel-url="route('admin.projects.index')">
    @include('admin.projects.form')
</x-admin.form-page>
