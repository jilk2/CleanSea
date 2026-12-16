<x-layout title="Support tickets | CleanSea">
    <div class="page">
        <div class="mx-auto max-w-5xl">
            <div class="flex flex-col gap-5 sm:flex-row sm:items-end sm:justify-between">
                <h1 class="page-title">My tickets</h1>
                <button type="button"
                        x-data
                        x-on:click="$dispatch('open-modal', 'create-ticket')"
                        aria-haspopup="dialog"
                        class="btn-primary">
                    Create ticket
                </button>
            </div>

            @if (session('status'))
                <p class="alert-status mt-6" role="status">{{ session('status') }}</p>
            @endif

            <section class="mt-8" aria-label="Your tickets">
                <div class="space-y-4">
                    @forelse ($tickets as $ticket)
                        <article class="rounded border border-ocean/15 bg-white p-5 shadow-md sm:p-6">
                            <div class="flex items-start justify-between gap-4">
                                <h2 class="font-mono text-xl font-bold leading-tight text-ink">{{ $ticket->subject }}</h2>
                                <span class="shrink-0 rounded bg-ocean px-3 py-1 text-sm font-semibold text-mist">
                                    <span class="sr-only">Status: </span>{{ $ticket->status }}
                                </span>
                            </div>
                            <p class="mt-3 whitespace-pre-line text-base leading-7 text-ink">{{ $ticket->message }}</p>
                            <p class="form-hint mt-4">
                                Ticket #{{ $ticket->id }}
                                @if ($ticket->category)
                                    &middot; {{ $ticket->category->label() }}
                                @endif
                                &middot; Submitted {{ $ticket->created_at->format('d-m-Y') }}
                            </p>

                            @foreach ($ticket->replies as $reply)
                                <div class="mt-4 rounded border border-l-4 border-ocean/15 border-l-aqua bg-mist p-4">
                                    <p class="text-sm text-ink-muted">
                                        <span class="font-semibold text-ocean">CleanSea support</span> replied on {{ $reply->created_at->format('d-m-Y') }}
                                    </p>
                                    <p class="mt-2 whitespace-pre-line text-base leading-7 text-ink">{{ $reply->message }}</p>
                                </div>
                            @endforeach
                        </article>
                    @empty
                        <div class="card text-base text-ink-muted">
                            You have not submitted any support tickets yet.
                        </div>
                    @endforelse
                </div>
            </section>
        </div>

        <x-modal name="create-ticket" :show="$errors->any()" maxWidth="xl" bare centered focusable>
            <div class="relative w-full overflow-hidden rounded bg-white text-ink shadow-xl">
                <div class="flex items-start justify-between gap-4 border-b border-ocean/15 px-6 py-5 sm:px-8">
                    <div>
                        <h2 class="font-mono text-2xl font-bold">New support ticket</h2>
                        <p class="mt-1 text-base text-ink-muted">
                            Tell us what you need help with. Fields marked <span class="text-red-700" aria-hidden="true">*</span><span class="sr-only">with an asterisk</span> are required.
                        </p>
                    </div>
                    <button type="button"
                            x-on:click="$dispatch('close')"
                            class="shrink-0 rounded p-2 text-ink transition-colors hover:bg-ink hover:text-mist"
                            aria-label="Close">
                        <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                            <path d="M6.28 5.22a.75.75 0 0 0-1.06 1.06L8.94 10l-3.72 3.72a.75.75 0 1 0 1.06 1.06L10 11.06l3.72 3.72a.75.75 0 1 0 1.06-1.06L11.06 10l3.72-3.72a.75.75 0 0 0-1.06-1.06L10 8.94 6.28 5.22Z"/>
                        </svg>
                    </button>
                </div>

                <form method="POST" action="{{ route('tickets.store') }}" class="grid gap-6 px-6 py-6 sm:px-8">
                    @csrf

                    @if ($errors->any())
                        <p class="alert-error" role="alert">
                            {{ trans_choice('{1} One field needs your attention.|[2,*] :count fields need your attention.', $errors->count()) }}
                        </p>
                    @endif

                    <div class="grid gap-2">
                        <label class="form-label" for="ticket-category">
                            <span>Topic <span class="text-red-700" aria-hidden="true">*</span></span>
                        </label>
                        <select id="ticket-category"
                                name="category"
                                required
                                aria-describedby="ticket-category-hint{{ $errors->has('category') ? ' ticket-category-error' : '' }}"
                                @if ($errors->has('category')) aria-invalid="true" @endif
                                class="form-input">
                            <option value="" disabled @selected(old('category') === null)>Choose a topic</option>
                            @foreach (\App\Enums\SupportTicketCategory::cases() as $category)
                                <option value="{{ $category->value }}" @selected(old('category') === $category->value)>{{ $category->label() }}</option>
                            @endforeach
                        </select>
                        <p class="form-hint" id="ticket-category-hint">This helps us pass your question to the right person.</p>
                        @error('category')
                            <p class="form-error" id="ticket-category-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="grid gap-2">
                        <label class="form-label" for="ticket-subject">
                            <span>Subject <span class="text-red-700" aria-hidden="true">*</span></span>
                        </label>
                        <input id="ticket-subject"
                               name="subject"
                               type="text"
                               value="{{ old('subject') }}"
                               maxlength="120"
                               required
                               placeholder="For example: I want to change my monthly amount"
                               @if ($errors->has('subject')) aria-invalid="true" aria-describedby="ticket-subject-error" @endif
                               class="form-input">
                        @error('subject')
                            <p class="form-error" id="ticket-subject-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="grid gap-2" x-data="{ length: {{ mb_strlen((string) old('message', '')) }} }">
                        <label class="form-label" for="ticket-message">
                            <span>Message <span class="text-red-700" aria-hidden="true">*</span></span>
                        </label>
                        <textarea id="ticket-message"
                                  name="message"
                                  rows="7"
                                  maxlength="2000"
                                  required
                                  x-on:input="length = $event.target.value.length"
                                  aria-describedby="ticket-message-hint{{ $errors->has('message') ? ' ticket-message-error' : '' }}"
                                  @if ($errors->has('message')) aria-invalid="true" @endif
                                  class="form-textarea">{{ old('message') }}</textarea>
                        <div class="flex flex-wrap justify-between gap-x-4 gap-y-1">
                            <p class="form-hint" id="ticket-message-hint">
                                Include what you tried and, for a donation, the date and amount.
                            </p>
                            <p class="form-hint tabular-nums" aria-hidden="true"><span x-text="length">{{ mb_strlen((string) old('message', '')) }}</span> / 2000</p>
                        </div>
                        @error('message')
                            <p class="form-error" id="ticket-message-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex flex-col gap-4 border-t border-ocean/15 pt-6 sm:flex-row sm:items-center sm:justify-between">
                        <p class="form-hint">
                            We reply by email to {{ auth()->user()->email }} and on this page.
                        </p>
                        <div class="flex shrink-0 gap-3">
                            <button type="button" class="btn-outline" x-on:click="$dispatch('close')">Cancel</button>
                            <button type="submit" class="btn-primary">Submit ticket</button>
                        </div>
                    </div>
                </form>
            </div>
        </x-modal>
    </div>
</x-layout>
