<x-admin.form-page title="New quote" :action="route('admin.quotes.store')" submit-label="Add quote" with-files
    :cancel-url="route('admin.quotes.index')">
    @include('admin.quotes.form')
</x-admin.form-page>
