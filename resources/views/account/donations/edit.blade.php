<x-dlayout>
    <main class="relative isolate min-h-[calc(100vh-4rem)] overflow-hidden bg-gradient-to-br from-[#003b55] via-[#087d98] to-[#8ed3dc] px-4 py-8 sm:px-6 lg:py-12">
        <div aria-hidden="true" class="pointer-events-none absolute -left-24 top-0 h-80 w-80 rounded-full bg-cyan-100/20 blur-3xl"></div>
        <div aria-hidden="true" class="pointer-events-none absolute -bottom-28 -right-12 h-96 w-96 rounded-full bg-blue-950/20 blur-3xl"></div>

        <div class="relative mx-auto grid w-full max-w-6xl grid-cols-1 items-stretch gap-5 lg:grid-cols-2">
            <section class="flex flex-col justify-between rounded-sm border border-white/70 bg-white/95 p-6 shadow-2xl sm:p-9">
                <div>
                    <h1 class="max-w-xl font-mono text-l font-bold leading-tight tracking-tight text-[#003b55] sm:text-4xl">
                        Adjust your monthly donation
                    </h1>
                    <dl class="mt-6 grid gap-2 text-base text-slate-700">
                        <div>
                            <dt class="inline font-semibold text-[#003b55]">Current amount:</dt>
                            <dd class="inline">€{{ number_format($donation->amount / 100, 2, ',', '.') }}</dd>
                        </div>
                        <div>
                            <dt class="inline font-semibold text-[#003b55]">Donation to:</dt>
                            <dd class="inline">{{ $donation->project->country }} - {{ $donation->project->name }}</dd>
                        </div>
                        <div>
                            <dt class="inline font-semibold text-[#003b55]">Next payment:</dt>
                            <dd class="inline">{{ $donation->next_payment?->format('d/m/Y') ?? '-' }}</dd>
                        </div>
                        @if ($donation->paused_at)
                            <div>
                                <dt class="inline font-semibold text-[#003b55]">Paused since:</dt>
                                <dd class="inline">{{ $donation->paused_at->format('d/m/Y') }}</dd>
                            </div>
                        @endif
                    </dl>

                    <div class="mt-8 grid grid-cols-1 gap-3">
                        <button class="min-h-12 border border-red-700 px-5 font-mono text-base font-semibold text-red-700 transition hover:bg-red-50 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-red-600"
                            type="button" x-data x-on:click="$dispatch('open-modal', 'confirm-stop-donation')">
                            Stop
                        </button>
                    </div>

                    <x-modal name="confirm-stop-donation" maxWidth="md" focusable>
                        <div class="bg-[#f7f7f8] p-6">
                            <h2 class="font-mono text-xl font-bold text-[#003b55]">
                                Are you sure you want to stop?
                            </h2>
                            <p class="mt-3 text-sm text-slate-700">
                                @if ($donation->paused_at)
                                    Your donation is already paused. Stopping it ends your monthly donation for good.
                                @else
                                    Would you rather pause your donation? You can resume it at any time. Stopping ends your monthly donation for good.
                                @endif
                            </p>

                            <div class="mt-6 grid gap-3 sm:grid-cols-3">
                                <button class="min-h-12 border border-[#003b55] px-4 font-mono text-sm font-semibold text-[#003b55] transition hover:bg-cyan-50"
                                    type="button" x-on:click="$dispatch('close')">
                                    Return
                                </button>

                                @unless ($donation->paused_at)
                                    <form method="POST" action="{{ route('account.donations.monthly.pause', $donation) }}">
                                        @csrf
                                        @method('PATCH')
                                        <button class="min-h-12 w-full bg-[#003b55] px-4 font-mono text-sm font-semibold text-white transition hover:bg-[#07516c]"
                                            type="submit">
                                            Pause
                                        </button>
                                    </form>
                                @endunless

                                <form method="POST" action="{{ route('account.donations.monthly.stop', $donation) }}">
                                    @csrf
                                    @method('PATCH')
                                    <button class="min-h-12 w-full border border-red-700 bg-red-700 px-4 font-mono text-sm font-semibold text-white transition hover:bg-red-800"
                                        type="submit">
                                        Stop
                                    </button>
                                </form>
                            </div>
                        </div>
                    </x-modal>
                </div>

                <div class="mt-10 rounded-sm bg-[#003b55] p-6 text-white sm:p-8">
                    <p class="font-mono text-xs font-semibold uppercase tracking-[0.2em] text-cyan-200">
                        Your impact
                    </p>
                    <p
                        class="mt-3 font-mono text-2xl font-bold leading-snug sm:text-3xl"
                        id="donation-impact-calculation"
                        data-impact-endpoint="{{ route('donate.impact') }}"
                    >
                        Calculating your impact...
                    </p>
                    <p class="mt-3 text-sm leading-6 text-white/80">
                        Monthly estimates are shown per year.
                    </p>
                </div>
            </section>

            @php
                $selectedAmount = (string) old('amount', $donation->amount / 100);
                $isPresetAmount = in_array((float) $selectedAmount, [5.0, 10.0, 25.0], true);
            @endphp

            <form
                class="donation__checkout-form overflow-hidden rounded-sm border border-slate-300/80 bg-[#f7f7f8] shadow-2xl"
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
                    <div class="border-b border-red-300 bg-red-50 px-5 py-4 text-sm text-red-800 sm:px-8" role="alert">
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
                            <span class="text-sm font-semibold text-[#003b55]" id="donation-project-picker-label">
                                Country and project <span class="text-red-700" aria-hidden="true">*</span>
                            </span>
                            <div class="relative" id="donation-project-picker">
                                <button
                                    class="flex min-h-11 w-full items-center justify-between gap-3 rounded-sm border border-slate-400 bg-white px-3 text-left text-sm font-normal text-slate-900 shadow-sm focus:border-[#087d98] focus:outline-none focus:ring-2 focus:ring-cyan-600/30"
                                    id="donation-project-picker-toggle"
                                    type="button"
                                    aria-expanded="false"
                                    aria-controls="donation-project-menu"
                                    aria-required="true"
                                    aria-describedby="donation-project-error"
                                >
                                    <span id="donation-project-picker-value">Select a country</span>
                                    <svg class="h-4 w-4 shrink-0 text-slate-600 transition-transform" data-picker-chevron aria-hidden="true" viewBox="0 0 20 20" fill="currentColor">
                                        <path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 0 1 1.06.02L10 11.168l3.71-3.938a.75.75 0 1 1 1.09 1.032l-4.25 4.51a.75.75 0 0 1-1.09 0l-4.25-4.51a.75.75 0 0 1 .02-1.06Z" clip-rule="evenodd" />
                                    </svg>
                                </button>
                                <input type="hidden" id="donation-country" name="country" value="{{ old('country', $donation->project->country) }}">
                                <input type="hidden" id="donation-project" name="project_id" value="{{ old('project_id', $donation->project_id) }}">

                                <div
                                    class="absolute left-0 right-0 top-full z-20 mt-2 rounded-sm border border-slate-300 bg-white p-3 shadow-xl"
                                    id="donation-project-menu"
                                    aria-labelledby="donation-project-picker-label"
                                    hidden
                                >
                                    <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                                        <section class="min-w-0">
                                            <h3 class="mb-2 text-xs font-semibold uppercase tracking-wide text-slate-500">Countries</h3>
                                            <div class="grid gap-1">
                                                @foreach ($projectsByCountry as $country => $projects)
                                                    <button
                                                        class="flex min-h-11 w-full items-center justify-between gap-3 rounded-sm px-3 text-left text-sm text-[#003b55] transition hover:bg-cyan-50 focus-visible:outline focus-visible:outline-2 focus-visible:outline-cyan-600 aria-[pressed=true]:bg-cyan-100 aria-[pressed=true]:font-semibold"
                                                        type="button"
                                                        data-country-option
                                                        data-country="{{ $country }}"
                                                        aria-pressed="false"
                                                    >
                                                        <span>{{ $country }}</span>
                                                        <svg class="h-4 w-4 shrink-0 text-slate-500" aria-hidden="true" viewBox="0 0 20 20" fill="currentColor">
                                                            <path fill-rule="evenodd" d="M7.21 14.77a.75.75 0 0 1 .02-1.06L11.168 10 7.23 6.29a.75.75 0 1 1 1.032-1.09l4.51 4.25a.75.75 0 0 1 0 1.09l-4.51 4.25a.75.75 0 0 1-1.06-.02Z" clip-rule="evenodd" />
                                                        </svg>
                                                    </button>
                                                @endforeach
                                            </div>
                                        </section>

                                        <section class="min-w-0 border-t border-slate-200 pt-3 sm:border-l sm:border-t-0 sm:pl-3 sm:pt-0">
                                            <h3 class="mb-2 text-xs font-semibold uppercase tracking-wide text-slate-500" id="donation-project-list-heading" aria-live="polite">
                                                Projects
                                            </h3>
                                            <p class="py-2 text-sm text-slate-500" id="donation-project-list-prompt">
                                                Select a country to see its projects.
                                            </p>
                                            <div class="grid gap-1" id="donation-project-list">
                                                @foreach ($projectsByCountry as $country => $projects)
                                                    @foreach ($projects as $project)
                                                        <button
                                                            class="min-h-11 w-full rounded-sm px-3 text-left text-sm text-[#003b55] transition hover:bg-cyan-50 focus-visible:outline focus-visible:outline-2 focus-visible:outline-cyan-600 aria-[pressed=true]:bg-cyan-100 aria-[pressed=true]:font-semibold"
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
                        <p class="mb-3 text-sm font-semibold text-[#003b55]">Select an amount to donate</p>
                        <input type="hidden" id="donation-amount" name="amount" value="{{ $selectedAmount }}">
                        <div class="grid grid-cols-3 gap-2 sm:gap-3" aria-label="Suggested donation amounts">
                            <button class="min-h-12 border border-[#003b55]/30 bg-white px-2 font-mono text-sm font-bold text-[#003b55] transition hover:border-[#003b55] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-cyan-600 aria-[pressed=true]:border-[#003b55] aria-[pressed=true]:bg-[#003b55] aria-[pressed=true]:text-white" type="button" data-amount="5" aria-pressed="{{ (float) $selectedAmount === 5.0 ? 'true' : 'false' }}">€5</button>
                            <button class="min-h-12 border border-[#003b55]/30 bg-white px-2 font-mono text-sm font-bold text-[#003b55] transition hover:border-[#003b55] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-cyan-600 aria-[pressed=true]:border-[#003b55] aria-[pressed=true]:bg-[#003b55] aria-[pressed=true]:text-white" type="button" data-amount="10" aria-pressed="{{ (float) $selectedAmount === 10.0 ? 'true' : 'false' }}">€10</button>
                            <button class="min-h-12 border border-[#003b55]/30 bg-white px-2 font-mono text-sm font-bold text-[#003b55] transition hover:border-[#003b55] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-cyan-600 aria-[pressed=true]:border-[#003b55] aria-[pressed=true]:bg-[#003b55] aria-[pressed=true]:text-white" type="button" data-amount="25" aria-pressed="{{ (float) $selectedAmount === 25.0 ? 'true' : 'false' }}">€25</button>
                        </div>
                        <label class="mt-3 grid gap-2 text-sm font-semibold text-[#003b55]" for="donation-custom-amount">
                            Or enter a custom amount
                            <input class="min-h-12 w-full rounded-sm border border-slate-400 bg-white px-3 text-sm font-normal text-slate-900 shadow-sm placeholder:text-slate-500 focus:border-[#087d98] focus:outline-none focus:ring-2 focus:ring-cyan-600/30" id="donation-custom-amount" type="text" inputmode="decimal" maxlength="8" pattern="[0-9]{1,5}(\.[0-9]{1,2})?" data-minimum-amount="0.50" data-maximum-amount="99999" value="{{ $isPresetAmount ? '' : $selectedAmount }}" placeholder="0.50–99,999" aria-label="Custom donation amount (up to 5 whole-number digits)">
                        </label>
                    </div>

                    <div class="grid gap-3 sm:grid-cols-2">
                        <a class="flex min-h-14 items-center justify-center border border-[#003b55] px-5 font-mono text-base font-semibold text-[#003b55] transition hover:bg-cyan-50 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-cyan-600" href="{{ route('account.donations.monthly') }}">
                            Cancel
                        </a>
                        <button class="min-h-14 bg-[#003b55] px-5 font-mono text-base font-semibold text-white transition hover:bg-[#07516c] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-cyan-600" type="submit">
                            Save changes
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </main>
</x-dlayout>
