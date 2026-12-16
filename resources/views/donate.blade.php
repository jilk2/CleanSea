<x-dlayout>
    <x-donation-page>

        <div class="relative mx-auto grid w-full max-w-6xl grid-cols-1 items-stretch gap-5 lg:grid-cols-2">
            <section class="card flex flex-col justify-between">
                <div>
                    <h1 class="page-title max-w-xl">
                        Your donation helps us clean our oceans of plastic.
                    </h1>
                    <p class="mt-6 max-w-xl text-lg leading-8">
                        Every contribution helps CleanSea remove plastic, protect marine life, and create healthier coastlines.
                    </p>
                </div>

                <div class="mt-10 flex flex-col gap-4">
                    {{-- The fish a donation to the selected country unlocks. donate.js shows the group of the selected country. --}}
                    @foreach ($unlockableFishByCountry as $country => $unlockableFish)
                        <div class="w-fit max-w-full rounded bg-mist p-3"
                             data-unlockable-fish
                             data-country="{{ $country }}"
                             @if ($country !== old('country', $formDefaults['country'])) hidden @endif>
                            <p class="text-sm font-semibold text-ocean">Unlock by donating to {{ $country }}</p>

                            <ul class="mt-2 flex flex-wrap gap-2">
                                @foreach ($unlockableFish as $fish)
                                    <li class="group relative" tabindex="0">
                                        @if ($collectedFishIds->contains($fish->id))
                                            <img src="{{ asset('storage/' . $fish->image_path) }}"
                                                 alt="{{ $fish->name }}"
                                                 class="h-[30px] w-[30px] rounded object-cover">
                                        @else
                                            <img src="{{ asset('images/fish/fish-question.png') }}"
                                                 alt="Undiscovered fish: {{ $fish->requirement() }}"
                                                 class="h-[30px] w-[30px] rounded bg-white object-contain p-0.5">
                                        @endif

                                        <span class="pointer-events-none absolute bottom-full left-0 z-20 mb-1 whitespace-nowrap rounded bg-ink px-2 py-1 text-xs font-semibold text-mist opacity-0 shadow-md transition-opacity group-hover:opacity-100 group-focus:opacity-100" aria-hidden="true">
                                            {{ $collectedFishIds->contains($fish->id) ? $fish->name : $fish->requirement() }}
                                        </span>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @endforeach

                    <div class="on-dark rounded bg-ocean p-6 text-mist sm:p-8">
                        <p
                            class="font-mono text-2xl font-bold leading-snug sm:text-3xl"
                            id="donation-impact-calculation"
                            aria-live="polite"
                            data-impact-endpoint="{{ route('donate.impact') }}"
                        >
                            {{ $initialImpactEstimate }}
                        </p>
                        <p class="mt-1 text-lg leading-7">of plastic your donation keeps out of the ocean.</p>
                        <p class="mt-4 text-sm leading-6 text-mist/85">
                            Monthly estimates are shown per year. USD uses the same numeric amount as EUR.
                        </p>
                    </div>

                    <aside class="flex flex-col gap-4 rounded border-2 border-aqua bg-aqua/10 p-5 sm:flex-row sm:items-center" aria-labelledby="donate-fishdex-heading">
                        <div class="flex shrink-0 -space-x-4" aria-hidden="true">
                            @foreach (['02_clownvis', '03_blauwe_tang', '12_gele_tang'] as $fishImage)
                                <img src="{{ asset('images/fishdex/'.$fishImage.'.gif') }}" alt="" data-still
                                     class="h-16 w-16 rounded-full border-2 border-white bg-aqua object-contain p-1.5 shadow-md">
                            @endforeach
                        </div>
                        <div>
                            <h2 class="font-mono text-xl font-bold leading-tight text-ink" id="donate-fishdex-heading">
                                Collect fish for your Fishdex
                            </h2>
                            <p class="mt-2 text-base leading-6 text-ink">
                                @auth
                                    Your donations can unlock new fish for your Fishdex.
                                @else
                                    With an account, your donations unlock fish for your own Fishdex. You get your first one just for signing up.
                                @endauth
                            </p>
                            @guest
                                <p class="mt-2 text-base font-semibold leading-6 text-ink">
                                    You can donate without an account, but you need to log in to see your Fishdex, your donation history and your receipts.
                                </p>
                            @endguest
                            @auth
                                <a class="btn-primary btn-sm mt-3" href="{{ route('account.fishdex') }}">See which fish you still have to find</a>
                            @else
                                <div class="mt-3 flex flex-wrap gap-2">
                                    <a class="btn-primary btn-sm" href="{{ route('register') }}"
                                       x-on:click.prevent="$dispatch('auth-tab', 'register'); $dispatch('open-modal', 'auth')">
                                        Create an account
                                    </a>
                                    <a class="btn-outline btn-sm" href="{{ route('login') }}"
                                       x-on:click.prevent="$dispatch('auth-tab', 'login'); $dispatch('open-modal', 'auth')">
                                        Log in
                                    </a>
                                </div>
                            @endauth
                        </div>
                    </aside>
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
                class="donation__checkout-form rounded border border-ocean/15 bg-white shadow-md"
                method="POST"
                action="{{ route('donate.store') }}"
                data-monthly-requires-account="{{ auth()->guest() ? 'true' : 'false' }}"
            >
                @csrf

                <h2 class="sr-only">Donation details</h2>

                @if ($errors->any())
                    <div class="rounded-t border-b border-red-700 bg-red-50 px-5 py-4 text-sm text-red-800 sm:px-8" role="alert">
                        <ul class="list-disc space-y-1 pl-5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <fieldset class="min-w-0 border-0 p-0">
                    <legend class="sr-only">Frequency</legend>
                    <div @class(['grid grid-cols-2 border-b border-ocean/25', 'overflow-hidden rounded-t' => ! $errors->any()])>
                        <label class="cursor-pointer">
                            <input class="peer sr-only" type="radio" name="frequency" value="one_time" @checked($selectedFrequency === 'one_time')>
                            <span class="flex min-h-16 items-center justify-center border-r border-ocean/25 bg-white px-4 font-mono text-lg font-bold text-ink transition hover:bg-ink hover:text-mist peer-checked:bg-ocean peer-checked:text-mist peer-focus-visible:ring-4 peer-focus-visible:ring-inset peer-focus-visible:ring-ocean peer-checked:peer-focus-visible:ring-aqua">
                                One time
                            </span>
                        </label>
                        <label class="cursor-pointer">
                            <input class="peer sr-only" type="radio" name="frequency" value="monthly" @checked($selectedFrequency === 'monthly')>
                            <span class="flex min-h-16 items-center justify-center bg-white px-4 font-mono text-lg font-bold text-ink transition hover:bg-ink hover:text-mist peer-checked:bg-ocean peer-checked:text-mist peer-focus-visible:ring-4 peer-focus-visible:ring-inset peer-focus-visible:ring-ocean peer-checked:peer-focus-visible:ring-aqua">
                                Monthly
                            </span>
                        </label>
                    </div>
                </fieldset>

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
                                    <span class="min-w-0 truncate" id="donation-project-picker-value">Select a country</span>
                                    <span class="ml-auto h-6 w-6 shrink-0" aria-hidden="true"></span>
                                    <svg class="h-4 w-4 shrink-0 text-ink-muted transition-transform" data-picker-chevron aria-hidden="true" viewBox="0 0 20 20" fill="currentColor">
                                        <path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 0 1 1.06.02L10 11.168l3.71-3.938a.75.75 0 1 1 1.09 1.032l-4.25 4.51a.75.75 0 0 1-1.09 0l-4.25-4.51a.75.75 0 0 1 .02-1.06Z" clip-rule="evenodd" />
                                    </svg>
                                </button>
                                <button
                                    class="absolute right-10 top-[1.5rem] flex h-6 w-6 -translate-y-1/2 items-center justify-center rounded-full border-2 border-ocean bg-white font-mono text-xs font-bold text-ink transition hover:border-ink hover:bg-ink hover:text-mist"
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
                                    class="absolute left-0 right-0 top-full z-20 mt-2 max-h-[min(28rem,70vh)] overflow-y-auto overscroll-contain rounded border border-ocean/15 bg-white p-3 shadow-md sm:overflow-visible"
                                    id="donation-project-menu"
                                    role="group"
                                    aria-labelledby="donation-project-picker-label"
                                    hidden
                                >
                                    <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                                        <section class="min-w-0">
                                            <h3 class="mb-2 text-sm font-semibold text-ink-muted">Countries</h3>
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
                                            <h3 class="mb-2 text-sm font-semibold text-ink-muted" id="donation-project-list-heading" aria-live="polite">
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
                            @foreach ($presetAmounts as $presetAmount)
                                <button class="min-h-12 rounded border-2 border-ocean/40 bg-white px-2 font-mono text-base font-bold text-ink transition hover:border-ink hover:bg-ink hover:text-mist aria-[pressed=true]:border-ocean aria-[pressed=true]:bg-ocean aria-[pressed=true]:text-mist" type="button" data-amount="{{ $presetAmount }}" aria-pressed="{{ (float) $selectedAmount === (float) $presetAmount ? 'true' : 'false' }}">€{{ $presetAmount }}</button>
                            @endforeach
                        </div>
                        <label class="form-label mt-3" for="donation-custom-amount">
                            Or enter a custom amount
                            <input class="form-input min-h-12" id="donation-custom-amount" type="text" inputmode="decimal" maxlength="8" pattern="[0-9]{1,5}(\.[0-9]{1,2})?" data-minimum-amount="0.50" data-maximum-amount="99999" value="{{ $isPresetAmount ? '' : $selectedAmount }}" placeholder="0.50–99,999" aria-describedby="donation-custom-amount-hint">
                            <span class="form-hint" id="donation-custom-amount-hint">Between 0.50 and 99,999.</span>
                        </label>
                    </div>

                    <fieldset class="min-w-0 border-0 p-0">
                        <legend class="mb-2 text-base font-semibold text-ink">Currency</legend>
                        <div class="inline-flex gap-1 rounded border border-ocean/40 bg-white p-1">
                            <label class="cursor-pointer">
                                <input class="peer sr-only" type="radio" name="currency" value="EUR" @checked($selectedCurrency === 'EUR')>
                                <span class="block rounded px-4 py-2 font-mono text-sm font-bold text-ink transition hover:bg-ink hover:text-mist peer-checked:bg-ocean peer-checked:text-mist peer-focus-visible:ring-4 peer-focus-visible:ring-inset peer-focus-visible:ring-ocean peer-checked:peer-focus-visible:ring-aqua">EUR €</span>
                            </label>
                            <label class="cursor-pointer">
                                <input class="peer sr-only" type="radio" name="currency" value="USD" @checked($selectedCurrency === 'USD')>
                                <span class="block rounded px-4 py-2 font-mono text-sm font-bold text-ink transition hover:bg-ink hover:text-mist peer-checked:bg-ocean peer-checked:text-mist peer-focus-visible:ring-4 peer-focus-visible:ring-inset peer-focus-visible:ring-ocean peer-checked:peer-focus-visible:ring-aqua">USD $</span>
                            </label>
                        </div>
                    </fieldset>

                    <div class="grid gap-3 sm:grid-cols-2">
                        <button class="btn-outline min-h-14" type="button" onclick="window.history.back()">
                            Go back
                        </button>
                        <button class="btn-primary min-h-14" type="submit">
                            Continue
                        </button>
                    </div>

                    <p class="text-center text-sm leading-5 text-ink-muted">
                        Your donation supports CleanSea's work to protect the ocean.
                    </p>
                </div>
            </form>
        </div>

        <x-modal name="donation-project-article" maxWidth="lg" label="About this project" focusable>
            <div class="bg-white p-6 sm:p-8" aria-live="polite">
                <p class="text-base leading-7" data-project-article-empty>
                    Select a project to read the latest update about it.
                </p>

                @foreach ($projectArticles as $projectId => $article)
                    <article data-project-article data-project-id="{{ $projectId }}" hidden>
                        <h2 class="section-title text-xl">
                            {{ $article->title }}
                        </h2>
                        <p class="mt-3 whitespace-pre-line text-base leading-7">{{ $article->summary }}</p>
                        <a class="link mt-4 inline-block" href="{{ route('updates.show', $article) }}">
                            Read the full article
                        </a>
                    </article>
                @endforeach

                <p class="mt-3 text-base leading-7" data-project-article-missing hidden>
                    There are no articles about this project yet.
                </p>

                <button class="btn-outline mt-6 w-full" type="button" x-on:click="$dispatch('close')">
                    Close
                </button>
            </div>
        </x-modal>
    </x-donation-page>
</x-dlayout>
