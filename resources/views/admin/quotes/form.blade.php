{{-- The fields shared by the create and edit quote forms. --}}
<x-admin.form-section title="Quote" description="One random quote is shown on the homepage every time it loads.">
    <x-admin.field name="quote" label="Quote" as="textarea" :value="$quote->quote" rows="4" maxlength="500"
        hint="Without quotation marks, those are added on the homepage. At most 500 characters." />

    <x-admin.field name="name" label="Employee name" :value="$quote->name" maxlength="255" />
</x-admin.form-section>

<x-admin.form-section title="Photo">
    <x-admin.field name="image" label="Photo of the employee" as="image"
        :current-image="$quote->exists ? $quote->imageUrl() : null"
        :optional="$quote->exists"
        hint="Shown next to the quote. JPG, PNG or WebP, at most 2 MB." />
</x-admin.form-section>
