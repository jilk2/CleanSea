<x-dlayout>
    <main class="relative isolate min-h-[calc(100vh-4rem)] overflow-hidden bg-gradient-to-br from-[#003b55] via-[#087d98] to-[#8ed3dc] px-4 py-8 sm:px-6 lg:py-12">
        <div aria-hidden="true" class="pointer-events-none absolute -left-24 top-0 h-80 w-80 rounded-full bg-cyan-100/20 blur-3xl"></div>
        <div aria-hidden="true" class="pointer-events-none absolute -bottom-28 -right-12 h-96 w-96 rounded-full bg-blue-950/20 blur-3xl"></div>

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

            <form class="donation__checkout-form overflow-hidden rounded-sm border border-slate-300/80 bg-[#f7f7f8] shadow-2xl" method="POST" action="{{ route('donate.store') }}">
                @csrf

                <h2 class="sr-only">Donation details</h2>

                <fieldset class="min-w-0 border-0 p-0">
                    <legend class="sr-only">Frequency</legend>
                    <div class="grid grid-cols-2 border-b border-[#003b55]/25">
                        <label class="cursor-pointer">
                            <input class="peer sr-only" type="radio" name="frequency" value="one_time" checked>
                            <span class="flex min-h-16 items-center justify-center border-r border-[#003b55]/25 bg-white px-4 font-mono text-base font-semibold text-[#003b55] transition peer-checked:bg-[#003b55] peer-checked:text-white peer-focus-visible:ring-2 peer-focus-visible:ring-inset peer-focus-visible:ring-cyan-400">
                                One time
                            </span>
                        </label>
                        <label class="cursor-pointer">
                            <input class="peer sr-only" type="radio" name="frequency" value="monthly">
                            <span class="flex min-h-16 items-center justify-center bg-white px-4 font-mono text-base font-semibold text-[#003b55] transition peer-checked:bg-[#003b55] peer-checked:text-white peer-focus-visible:ring-2 peer-focus-visible:ring-inset peer-focus-visible:ring-cyan-400">
                                Monthly
                            </span>
                        </label>
                    </div>
                </fieldset>

                <div class="space-y-6 p-5 sm:p-8">
                    <div>
                        <p class="mb-3 text-sm leading-5 text-slate-700">
                            Choose a country and the project you would like to support.
                        </p>
                        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                            <label class="grid min-w-0 gap-2 text-sm font-semibold text-[#003b55]" for="donation-country">
                                Country
                                <select class="min-h-11 w-full rounded-sm border border-slate-400 bg-white px-3 text-sm text-slate-900 shadow-sm focus:border-[#087d98] focus:outline-none focus:ring-2 focus:ring-cyan-600/30" id="donation-country" name="country">
                                    <option value="" @selected(! old('country'))>Select a country</option>
                                    @foreach ($projectsByCountry as $country => $projects)
                                        <option value="{{ $country }}" @selected(old('country') === $country)>
                                            {{ $country }}
                                        </option>
                                    @endforeach
                                </select>
                            </label>

                            <label class="grid min-w-0 gap-2 text-sm font-semibold text-[#003b55]" for="donation-project">
                                Project
                                <select class="min-h-11 w-full rounded-sm border border-slate-400 bg-white px-3 text-sm text-slate-900 shadow-sm focus:border-[#087d98] focus:outline-none focus:ring-2 focus:ring-cyan-600/30 disabled:cursor-not-allowed disabled:bg-slate-100 disabled:text-slate-500" id="donation-project" name="project_id" disabled>
                                    <option value="">Select a project</option>
                                    @foreach ($projectsByCountry as $country => $projects)
                                        <optgroup label="{{ $country }}" data-country="{{ $country }}" hidden>
                                            @foreach ($projects as $project)
                                                <option
                                                    value="{{ $project->id }}"
                                                    @selected((string) old('project_id') === (string) $project->id)
                                                >
                                                    {{ $project->name }}
                                                </option>
                                            @endforeach
                                        </optgroup>
                                    @endforeach
                                </select>
                            </label>
                        </div>
                    </div>

                    <div>
                        <p class="mb-3 text-sm font-semibold text-[#003b55]">Select an amount to donate</p>
                        <input type="hidden" id="donation-amount" name="amount" value="10">
                        <div class="grid grid-cols-3 gap-2 sm:gap-3" aria-label="Suggested donation amounts">
                            <button class="min-h-12 border border-[#003b55]/30 bg-white px-2 font-mono text-sm font-bold text-[#003b55] transition hover:border-[#003b55] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-cyan-600 aria-[pressed=true]:border-[#003b55] aria-[pressed=true]:bg-[#003b55] aria-[pressed=true]:text-white" type="button" data-amount="5" aria-pressed="false">€5</button>
                            <button class="min-h-12 border border-[#003b55]/30 bg-white px-2 font-mono text-sm font-bold text-[#003b55] transition hover:border-[#003b55] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-cyan-600 aria-[pressed=true]:border-[#003b55] aria-[pressed=true]:bg-[#003b55] aria-[pressed=true]:text-white" type="button" data-amount="10" aria-pressed="true">€10</button>
                            <button class="min-h-12 border border-[#003b55]/30 bg-white px-2 font-mono text-sm font-bold text-[#003b55] transition hover:border-[#003b55] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-cyan-600 aria-[pressed=true]:border-[#003b55] aria-[pressed=true]:bg-[#003b55] aria-[pressed=true]:text-white" type="button" data-amount="25" aria-pressed="false">€25</button>
                        </div>
                        <label class="mt-3 grid gap-2 text-sm font-semibold text-[#003b55]" for="donation-custom-amount">
                            Or enter a custom amount
                            <input class="min-h-12 w-full rounded-sm border border-slate-400 bg-white px-3 text-sm font-normal text-slate-900 shadow-sm placeholder:text-slate-500 focus:border-[#087d98] focus:outline-none focus:ring-2 focus:ring-cyan-600/30" id="donation-custom-amount" type="text" inputmode="decimal" maxlength="8" pattern="[0-9]{1,5}(\.[0-9]{1,2})?" data-minimum-amount="0.50" data-maximum-amount="99999" placeholder="0.50–99,999" aria-label="Custom donation amount (up to 5 whole-number digits)">
                        </label>
                    </div>

                    <fieldset class="min-w-0 border-0 p-0">
                        <legend class="mb-2 text-sm font-semibold text-[#003b55]">Currency</legend>
                        <div class="inline-flex border border-[#003b55]/30 bg-white p-1">
                            <label class="cursor-pointer">
                                <input class="peer sr-only" type="radio" name="currency" value="EUR" checked>
                                <span class="block px-4 py-2 font-mono text-xs font-semibold text-[#003b55] transition peer-checked:bg-[#003b55] peer-checked:text-white peer-focus-visible:outline peer-focus-visible:outline-2 peer-focus-visible:outline-cyan-500">EUR €</span>
                            </label>
                            <label class="cursor-pointer">
                                <input class="peer sr-only" type="radio" name="currency" value="USD">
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
    </main>
</x-dlayout>
