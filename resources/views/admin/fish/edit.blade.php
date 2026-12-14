<x-admin.form-page title="Edit fish" :action="route('admin.fish.update', $fish)" method="PUT" submit-label="Save changes"
    :cancel-url="route('admin.fish.index')" with-files>
    @include('admin.fish.form')
</x-admin.form-page>
