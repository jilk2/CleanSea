<x-admin.form-page title="Edit article" :action="route('admin.articles.update', $article)" method="PUT" submit-label="Save changes"
    :cancel-url="route('admin.articles.index')" with-files>
    @include('admin.articles.form')
</x-admin.form-page>
