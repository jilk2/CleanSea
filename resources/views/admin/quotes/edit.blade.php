<x-admin.form-page title="Edit quote" :action="route('admin.quotes.update', $quote)" method="PUT" submit-label="Save changes" with-files
    :cancel-url="route('admin.quotes.index')">
    @include('admin.quotes.form')
</x-admin.form-page>
