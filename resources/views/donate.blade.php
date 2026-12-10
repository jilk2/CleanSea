<x-dlayout>
    <x-donation-page>

        <div class="relative mx-auto grid w-full max-w-6xl grid-cols-1 items-stretch gap-5 lg:grid-cols-2">
            <section class="flex flex-col justify-between rounded-sm border border-white/70 bg-white/95 p-6 shadow-2xl sm:p-9">
                <div>
                    <h1 class="max-w-xl font-mono text-3xl font-bold leading-tight tracking-tight text-[#003b55] sm:text-4xl">
                        Your donation helps us clean our oceans of plastic.
                    </h1>
                    <p class="mt-6 max-w-xl text-base leading-7 text-slate-700 sm:text-lg">
                        Every contribution helps CleanSea remove plastic, protect marine life, and create healthier coastlines.
                    </p>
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
                        {{ $initialImpactEstimate }}
                    </p>
                    <p class="mt-3 text-sm leading-6 text-white/80">
                        Monthly estimates are shown per year. USD uses the same numeric amount as EUR.
                    </p>
                </div>
            </section>

            @php
                $selectedFrequency = old('frequency', $formDefaults['frequency']);
                $selectedCurrency = old('currency', $formDefaults['currency']);
                $selectedAmount = (string) old('amount', $formDefaults['amount']);
                $presetAmounts = [5, 10, 25];
                $isPresetAmount = in_array((float) $selectedAmount, $presetAmounts, false);
            @endphp

            <form
                class="donation__checkout-form overflow-hidden rounded-sm border border-slate-300/80 bg-[#f7f7f8] shadow-2xl"
                method="POST"
                action="{{ route('donate.store') }}"
                data-monthly-requires-account="{{ auth()->guest() ? 'true' : 'false' }}"
            >
                @csrf

                <h2 class="sr-only">Donation details</h2>

                @if ($errors->any())
                    <div class="border-b border-red-300 bg-red-50 px-5 py-4 text-sm text-red-800 sm:px-8" role="alert">
                        <ul class="list-disc space-y-1 pl-5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <fieldset class="min-w-0 border-0 p-0">
                    <legend class="sr-only">Frequency</legend>
                    <div class="grid grid-cols-2 border-b border-[#003b55]/25">
                        <label class="cursor-pointer">
                            <input class="peer sr-only" type="radio" name="frequency" value="one_time" @checked($selectedFrequency === 'one_time')>
                            <span class="flex min-h-16 items-center justify-center border-r border-[#003b55]/25 bg-white px-4 font-mono text-base font-semibold text-[#003b55] transition peer-checked:bg-[#003b55] peer-checked:text-white peer-focus-visible:ring-2 peer-focus-visible:ring-inset peer-focus-visible:ring-cyan-400">
                                One time
                            </span>
                        </label>
                        <label class="cursor-pointer">
                            <input class="peer sr-only" type="radio" name="frequency" value="monthly" @checked($selectedFrequency === 'monthly')>
                            <span class="flex min-h-16 items-center justify-center bg-white px-4 font-mono text-base font-semibold text-[#003b55] transition peer-checked:bg-[#003b55] peer-checked:text-white peer-focus-visible:ring-2 peer-focus-visible:ring-inset peer-focus-visible:ring-cyan-400">
                                Monthly
                            </span>
                        </label>
                    </div>
                </fieldset>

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
                                    <span class="min-w-0 truncate" id="donation-project-picker-value">Select a country</span>
                                    <span class="ml-auto h-6 w-6 shrink-0" aria-hidden="true"></span>
                                    <svg class="h-4 w-4 shrink-0 text-slate-600 transition-transform" data-picker-chevron aria-hidden="true" viewBox="0 0 20 20" fill="currentColor">
                                        <path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 0 1 1.06.02L10 11.168l3.71-3.938a.75.75 0 1 1 1.09 1.032l-4.25 4.51a.75.75 0 0 1-1.09 0l-4.25-4.51a.75.75 0 0 1 .02-1.06Z" clip-rule="evenodd" />
                                    </svg>
                                </button>
                                <button
                                    class="absolute right-10 top-[1.375rem] flex h-6 w-6 -translate-y-1/2 items-center justify-center rounded-full border border-[#003b55]/40 bg-white font-mono text-xs font-bold text-[#003b55] transition hover:border-[#003b55] hover:bg-cyan-50 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-cyan-600"
                                    id="donation-project-info-toggle"
                                    type="button"
                                    aria-label="About the selected project"
                                    aria-haspopup="dialog"
                                    title="About the selected project"
                                >
                                    ?
                                </button>
                                <input type="hidden" id="donation-country" name="country" value="{{ old('country', $formDefaults['country']) }}">
                                <input type="hidden" id="donation-project" name="project_id" value="{{ old('project_id', $formDefaults['project_id']) }}">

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
                            @foreach ($presetAmounts as $presetAmount)
                                <button class="min-h-12 border border-[#003b55]/30 bg-white px-2 font-mono text-sm font-bold text-[#003b55] transition hover:border-[#003b55] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-cyan-600 aria-[pressed=true]:border-[#003b55] aria-[pressed=true]:bg-[#003b55] aria-[pressed=true]:text-white" type="button" data-amount="{{ $presetAmount }}" aria-pressed="{{ (float) $selectedAmount === (float) $presetAmount ? 'true' : 'false' }}">€{{ $presetAmount }}</button>
                            @endforeach
                        </div>
                        <label class="mt-3 grid gap-2 text-sm font-semibold text-[#003b55]" for="donation-custom-amount">
                            Or enter a custom amount
                            <input class="min-h-12 w-full rounded-sm border border-slate-400 bg-white px-3 text-sm font-normal text-slate-900 shadow-sm placeholder:text-slate-500 focus:border-[#087d98] focus:outline-none focus:ring-2 focus:ring-cyan-600/30" id="donation-custom-amount" type="text" inputmode="decimal" maxlength="8" pattern="[0-9]{1,5}(\.[0-9]{1,2})?" data-minimum-amount="0.50" data-maximum-amount="99999" value="{{ $isPresetAmount ? '' : $selectedAmount }}" placeholder="0.50–99,999" aria-label="Custom donation amount (up to 5 whole-number digits)">
                        </label>
                    </div>

                    <fieldset class="min-w-0 border-0 p-0">
                        <legend class="mb-2 text-sm font-semibold text-[#003b55]">Currency</legend>
                        <div class="inline-flex border border-[#003b55]/30 bg-white p-1">
                            <label class="cursor-pointer">
                                <input class="peer sr-only" type="radio" name="currency" value="EUR" @checked($selectedCurrency === 'EUR')>
                                <span class="block px-4 py-2 font-mono text-xs font-semibold text-[#003b55] transition peer-checked:bg-[#003b55] peer-checked:text-white peer-focus-visible:outline peer-focus-visible:outline-2 peer-focus-visible:outline-cyan-500">EUR €</span>
                            </label>
                            <label class="cursor-pointer">
                                <input class="peer sr-only" type="radio" name="currency" value="USD" @checked($selectedCurrency === 'USD')>
                                <span class="block px-4 py-2 font-mono text-xs font-semibold text-[#003b55] transition peer-checked:bg-[#003b55] peer-checked:text-white peer-focus-visible:outline peer-focus-visible:outline-2 peer-focus-visible:outline-cyan-500">USD $</span>
                            </label>
                        </div>
                    </fieldset>

                    <div class="grid gap-3 sm:grid-cols-2">
                        <button class="min-h-14 border border-[#003b55] px-5 font-mono text-base font-semibold text-[#003b55] transition hover:bg-cyan-50 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-cyan-600" type="button" onclick="window.history.back()">
                            Go back
                        </button>
                        <button class="min-h-14 bg-[#003b55] px-5 font-mono text-base font-semibold text-white transition hover:bg-[#07516c] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-cyan-600" type="submit">
                            Continue
                        </button>
                    </div>

                    <p class="text-center text-xs leading-5 text-slate-600">
                        Your donation supports CleanSea's work to protect the ocean.
                    </p>
                </div>
            </form>
        </div>

        <x-modal name="donation-project-article" maxWidth="lg" focusable>
            <div class="bg-[#f7f7f8] p-6 sm:p-8" aria-live="polite">
                <p class="font-mono text-xs font-semibold uppercase tracking-[0.2em] text-[#087d98]">
                    About this project
                </p>

                <p class="mt-3 text-sm leading-6 text-slate-700" data-project-article-empty>
                    Select a project to read the latest update about it.
                </p>

                @foreach ($projectArticles as $projectId => $article)
                    <article class="mt-3" data-project-article data-project-id="{{ $projectId }}" hidden>
                        <h2 class="font-mono text-xl font-bold leading-tight text-[#003b55]">
                            {{ $article->title }}
                        </h2>
                        <p class="mt-3 whitespace-pre-line text-sm leading-6 text-slate-700">{{ $article->summary }}</p>
                        <a class="mt-4 inline-block font-mono text-sm font-semibold text-[#087d98] underline-offset-4 hover:underline focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-cyan-600" href="{{ route('updates.show', $article) }}">
                            Read the full article
                        </a>
                    </article>
                @endforeach

                <p class="mt-3 text-sm leading-6 text-slate-700" data-project-article-missing hidden>
                    There are no articles about this project yet.
                </p>

                <button class="mt-6 min-h-12 w-full border border-[#003b55] px-4 font-mono text-sm font-semibold text-[#003b55] transition hover:bg-cyan-50 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-cyan-600" type="button" x-on:click="$dispatch('close')">
                    Close
                </button>
            </div>
        </x-modal>
    </x-donation-page>
</x-dlayout>
