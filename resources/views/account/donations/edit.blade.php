<x-dlayout title="Adjust your monthly donation | CleanSea">
    <div class="page">

        <div class="relative mx-auto grid w-full max-w-6xl grid-cols-1 items-stretch gap-5 lg:grid-cols-2">
            <section class="card flex flex-col justify-between">
                <div>
                    <h1 class="page-title max-w-xl">
                        Adjust your monthly donation
                    </h1>
                    <dl class="mt-6 grid gap-2 text-base text-ink">
                        <div>
                            <dt class="inline font-semibold">Current amount:</dt>
                            <dd class="inline">€{{ number_format($donation->amount / 100, 2, ',', '.') }}</dd>
                        </div>
                        <div>
                            <dt class="inline font-semibold">Donation to:</dt>
                            <dd class="inline">{{ $donation->project->country }} - {{ $donation->project->name }}</dd>
                        </div>
                        <div>
                            <dt class="inline font-semibold">Next payment:</dt>
                            <dd class="inline">{{ $donation->next_payment?->format('d/m/Y') ?? '-' }}</dd>
                        </div>
                        @if ($donation->paused_at)
                            <div>
                                <dt class="inline font-semibold">Paused since:</dt>
                                <dd class="inline">{{ $donation->paused_at->format('d/m/Y') }}</dd>
                            </div>
                        @endif
                    </dl>

                    <div class="mt-8 grid grid-cols-1 gap-3">
                        <button class="btn-danger-outline"
                            type="button" x-data x-on:click="$dispatch('open-modal', 'confirm-stop-donation-{{ $donation->id }}')">
                            Cancel donation
                        </button>
                    </div>

                    <x-account.stop-donation-modal :donation="$donation" />
                </div>

                <div class="on-dark mt-10 rounded bg-ocean p-6 text-mist sm:p-8">
                    <p class="font-mono text-sm font-bold uppercase tracking-[0.15em] text-aqua">
                        Your impact
                    </p>
                    <p
                        class="mt-3 font-mono text-2xl font-bold leading-snug sm:text-3xl"
                        id="donation-impact-calculation"
                        aria-live="polite"
                        data-impact-endpoint="{{ route('donate.impact') }}"
                    >
                        Calculating your impact...
                    </p>
                    <p class="mt-3 text-base leading-6">
                        Monthly estimates are shown per year.
                    </p>
                </div>
            </section>

            @php
                $selectedAmount = (string) old('amount', $donation->amount / 100);
                $isPresetAmount = in_array((float) $selectedAmount, [5.0, 10.0, 25.0], true);
            @endphp

            <form
                class="donation__checkout-form rounded border border-ocean/15 bg-white shadow-md"
                method="POST"
                action="{{ route('account.donations.monthly.update', $donation) }}"
            >
                @csrf
                @method('PUT')

                <h2 class="sr-only">Donation details</h2>

                {{-- donate.js reads the frequency and currency, so they have to exist even though they can't be changed here. --}}
                <input class="hidden" type="radio" name="frequency" value="monthly" checked>
                <input class="hidden" type="radio" name="currency" value="EUR" checked>

                @if ($errors->any())
                    <div class="rounded-t border-b border-red-700 bg-red-50 px-5 py-4 text-sm text-red-800 sm:px-8" role="alert">
                        <ul class="list-disc space-y-1 pl-5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="space-y-6 p-5 sm:p-8">
                    <div>
                        <div class="grid gap-2">
                            <span class="text-base font-semibold text-ink" id="donation-project-picker-label">
                                Country and project <span class="text-red-700" aria-hidden="true">*</span>
                            </span>
                            <div class="relative" id="donation-project-picker">
                                <button
                                    class="flex min-h-12 w-full items-center justify-between gap-3 rounded border border-ink/50 bg-white px-3 text-left text-base font-normal text-ink focus:border-ocean focus:outline-none focus:ring-2 focus:ring-ocean"
                                    id="donation-project-picker-toggle"
                                    type="button"
                                    aria-expanded="false"
                                    aria-controls="donation-project-menu"
                                    aria-labelledby="donation-project-picker-label donation-project-picker-value"
                                    aria-required="true"
                                    aria-describedby="donation-project-error"
                                >
                                    <span id="donation-project-picker-value">Select a country</span>
                                    <svg class="h-4 w-4 shrink-0 text-ink-muted transition-transform" data-picker-chevron aria-hidden="true" viewBox="0 0 20 20" fill="currentColor">
                                        <path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 0 1 1.06.02L10 11.168l3.71-3.938a.75.75 0 1 1 1.09 1.032l-4.25 4.51a.75.75 0 0 1-1.09 0l-4.25-4.51a.75.75 0 0 1 .02-1.06Z" clip-rule="evenodd" />
                                    </svg>
                                </button>
                                <input type="hidden" id="donation-country" name="country" value="{{ old('country', $donation->project->country) }}">
                                <input type="hidden" id="donation-project" name="project_id" value="{{ old('project_id', $donation->project_id) }}">

                                <div
                                    class="absolute left-0 right-0 top-full z-20 mt-2 max-h-[min(28rem,70vh)] overflow-y-auto overscroll-contain rounded border border-ocean/15 bg-white p-3 shadow-md sm:overflow-visible"
                                    id="donation-project-menu"
                                    role="group"
                                    aria-labelledby="donation-project-picker-label"
                                    hidden
                                >
                                    <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                                        <section class="min-w-0">
                                            <h3 class="mb-2 text-sm font-semibold uppercase tracking-wide text-ink-muted">Countries</h3>
                                            <div class="grid gap-1 sm:max-h-72 sm:overflow-y-auto sm:overscroll-contain sm:pr-1">
                                                @foreach ($projectsByCountry as $country => $projects)
                                                    <button
                                                        class="flex min-h-11 w-full items-center justify-between gap-3 rounded px-3 text-left text-base text-ink transition hover:bg-mist aria-[pressed=true]:bg-ocean aria-[pressed=true]:text-mist aria-[pressed=true]:font-semibold"
                                                        type="button"
                                                        data-country-option
                                                        data-country="{{ $country }}"
                                                        aria-pressed="false"
                                                    >
                                                        <span>{{ $country }}</span>
                                                        <svg class="h-4 w-4 shrink-0 text-ink-muted" aria-hidden="true" viewBox="0 0 20 20" fill="currentColor">
                                                            <path fill-rule="evenodd" d="M7.21 14.77a.75.75 0 0 1 .02-1.06L11.168 10 7.23 6.29a.75.75 0 1 1 1.032-1.09l4.51 4.25a.75.75 0 0 1 0 1.09l-4.51 4.25a.75.75 0 0 1-1.06-.02Z" clip-rule="evenodd" />
                                                        </svg>
                                                    </button>
                                                @endforeach
                                            </div>
                                        </section>

                                        <section class="min-w-0 border-t border-ocean/15 pt-3 sm:border-l sm:border-t-0 sm:pl-3 sm:pt-0">
                                            <h3 class="mb-2 text-sm font-semibold uppercase tracking-wide text-ink-muted" id="donation-project-list-heading" aria-live="polite">
                                                Projects
                                            </h3>
                                            <p class="py-2 text-sm text-ink-muted" id="donation-project-list-prompt">
                                                Select a country to see its projects.
                                            </p>
                                            <div class="grid gap-1 sm:max-h-72 sm:overflow-y-auto sm:overscroll-contain sm:pr-1" id="donation-project-list">
                                                @foreach ($projectsByCountry as $country => $projects)
                                                    @foreach ($projects as $project)
                                                        <button
                                                            class="min-h-11 w-full rounded px-3 text-left text-base text-ink transition hover:bg-mist aria-[pressed=true]:bg-ocean aria-[pressed=true]:text-mist aria-[pressed=true]:font-semibold"
                                                            type="button"
                                                            data-project-option
                                                            data-project-id="{{ $project->id }}"
                                                            data-country="{{ $country }}"
                                                            aria-pressed="false"
                                                            hidden
                                                        >
                                                            {{ $project->name }}
                                                        </button>
                                                    @endforeach
                                                @endforeach
                                            </div>
                                        </section>
                                    </div>
                                </div>
                            </div>
                            <p class="text-sm text-red-700" id="donation-project-error" role="alert" hidden>
                                Please select a project for your donation.
                            </p>
                        </div>
                    </div>

                    <div>
                        <p class="mb-3 text-base font-semibold text-ink" id="donation-amount-label">Select an amount to donate</p>
                        <input type="hidden" id="donation-amount" name="amount" value="{{ $selectedAmount }}">
                        <div class="grid grid-cols-3 gap-2 sm:gap-3" role="group" aria-labelledby="donation-amount-label">
                            <button class="min-h-12 rounded border-2 border-ocean/40 bg-white px-2 font-mono text-base font-bold text-ink transition hover:border-ink hover:bg-ink hover:text-mist aria-[pressed=true]:border-ocean aria-[pressed=true]:bg-ocean aria-[pressed=true]:text-mist" type="button" data-amount="5" aria-pressed="{{ (float) $selectedAmount === 5.0 ? 'true' : 'false' }}">€5</button>
                            <button class="min-h-12 rounded border-2 border-ocean/40 bg-white px-2 font-mono text-base font-bold text-ink transition hover:border-ink hover:bg-ink hover:text-mist aria-[pressed=true]:border-ocean aria-[pressed=true]:bg-ocean aria-[pressed=true]:text-mist" type="button" data-amount="10" aria-pressed="{{ (float) $selectedAmount === 10.0 ? 'true' : 'false' }}">€10</button>
                            <button class="min-h-12 rounded border-2 border-ocean/40 bg-white px-2 font-mono text-base font-bold text-ink transition hover:border-ink hover:bg-ink hover:text-mist aria-[pressed=true]:border-ocean aria-[pressed=true]:bg-ocean aria-[pressed=true]:text-mist" type="button" data-amount="25" aria-pressed="{{ (float) $selectedAmount === 25.0 ? 'true' : 'false' }}">€25</button>
                        </div>
                        <label class="form-label mt-3" for="donation-custom-amount">
                            Or enter a custom amount
                            <input class="form-input min-h-12" id="donation-custom-amount" type="text" inputmode="decimal" maxlength="8" pattern="[0-9]{1,5}(\.[0-9]{1,2})?" data-minimum-amount="0.50" data-maximum-amount="99999" value="{{ $isPresetAmount ? '' : $selectedAmount }}" placeholder="0.50–99,999" aria-describedby="donation-custom-amount-hint">
                            <span class="form-hint" id="donation-custom-amount-hint">Between 0.50 and 99,999.</span>
                        </label>
                    </div>

                    <div class="grid gap-3 sm:grid-cols-2">
                        <a class="btn-outline min-h-14" href="{{ route('account.donations.monthly') }}">
                            Cancel
                        </a>
                        <button class="btn-primary min-h-14" type="submit">
                            Save changes
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</x-dlayout>
