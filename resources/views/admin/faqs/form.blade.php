@use('App\Models\Faq')

{{-- The fields shared by the create and edit FAQ forms. --}}
<div class="grid gap-6">
    <label class="form-label">
        Topic
        <select class="form-input" name="topic" required>
            <option value="" disabled @selected(! old('topic', $faq->topic))>Choose a topic</option>
            @foreach (Faq::TOPICS as $topic => $topicLabel)
                <option value="{{ $topic }}" @selected(old('topic', $faq->topic) === $topic)>{{ $topicLabel }}</option>
            @endforeach
        </select>
        <span class="text-sm font-normal text-ink-muted">The section of the FAQ page the question is listed under.</span>
        @error('topic') <span class="form-error">{{ $message }}</span> @enderror
    </label>

    <label class="form-label">
        Question
        <input class="form-input" type="text" name="question" value="{{ old('question', $faq->question) }}" required maxlength="255">
        @error('question') <span class="form-error">{{ $message }}</span> @enderror
    </label>

    <label class="form-label">
        Answer
        <textarea class="form-input py-2" name="answer" rows="8" required>{{ old('answer', $faq->answer) }}</textarea>
        @error('answer') <span class="form-error">{{ $message }}</span> @enderror
    </label>
</div>
