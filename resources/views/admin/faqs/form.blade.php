@use('App\Models\Faq')

{{-- The fields shared by the create and edit FAQ forms. --}}
<x-admin.form-section title="Question">
    <x-admin.field name="topic" label="Topic" as="select" :value="$faq->topic"
        placeholder="Choose a topic" :options="Faq::TOPICS"
        hint="The section of the FAQ page the question is listed under." />

    <x-admin.field name="question" label="Question" :value="$faq->question" maxlength="255" />

    <x-admin.field name="answer" label="Answer" as="textarea" :value="$faq->answer" rows="8" />
</x-admin.form-section>
