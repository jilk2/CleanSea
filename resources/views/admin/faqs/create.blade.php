<x-admin.form-page title="New FAQ article" :action="route('admin.faqs.store')" submit-label="Add FAQ article"
    :cancel-url="route('admin.faqs.index')">
    @include('admin.faqs.form')
</x-admin.form-page>
