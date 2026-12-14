<x-admin.form-page title="New fish" :action="route('admin.fish.store')" submit-label="Add fish"
    :cancel-url="route('admin.fish.index')" with-files>
    @include('admin.fish.form')
</x-admin.form-page>
