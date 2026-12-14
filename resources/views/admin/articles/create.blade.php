<x-admin.form-page title="New article" :action="route('admin.articles.store')" submit-label="Publish article"
    :cancel-url="route('admin.articles.index')" with-files>
    @include('admin.articles.form')
</x-admin.form-page>
