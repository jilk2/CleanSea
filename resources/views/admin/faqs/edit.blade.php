<x-admin.form-page title="Edit FAQ article" :action="route('admin.faqs.update', $faq)" method="PUT" submit-label="Save changes"
    :cancel-url="route('admin.faqs.index')">
    @include('admin.faqs.form')
</x-admin.form-page>
