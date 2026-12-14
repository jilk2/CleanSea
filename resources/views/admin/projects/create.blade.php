<x-admin.form-page title="New project" :action="route('admin.projects.store')" submit-label="Add project"
    :cancel-url="route('admin.projects.index')">
    @include('admin.projects.form')
</x-admin.form-page>
