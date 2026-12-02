<x-dlayout>
    <main class="relative isolate min-h-[calc(100vh-4rem)] overflow-hidden bg-gradient-to-br from-[#003b55] via-[#087d98] to-[#8ed3dc] px-4 py-8 sm:px-6 lg:py-12">
        <div aria-hidden="true" class="pointer-events-none absolute -left-24 top-0 h-80 w-80 rounded-full bg-cyan-100/20 blur-3xl"></div>
        <div aria-hidden="true" class="pointer-events-none absolute -bottom-28 -right-12 h-96 w-96 rounded-full bg-blue-950/20 blur-3xl"></div>

        <div class="relative mx-auto grid w-full max-w-6xl grid-cols-1 items-stretch gap-5 lg:grid-cols-2">
            <section class="flex flex-col justify-between rounded-sm border border-white/70 bg-white/95 p-6 shadow-2xl sm:p-9">
                <div>
                    <h1 class="mt-4 font-mono text-3xl font-bold leading-tight tracking-tight text-[#003b55] sm:text-4xl">
                        Cleaner oceans start with your support.
                    </h1>
                    <p class="mt-6 text-base leading-7 text-slate-700 sm:text-lg">
                        Add your details to continue.
                    </p>
                </div>

                                <div class="flex items-center justify-between gap-4 border border-[#087d98]/20 bg-cyan-50 px-4 py-4">
                    <span>
                        <span class="block text-xs font-semibold uppercase tracking-wide text-slate-600">Your donation</span>
                        <span class="mt-1 block text-sm text-[#003b55]">
                            {{ $donation['frequency'] === 'monthly' ? 'Monthly donation' : 'One-time donation' }}
                        </span>
                    </span>
                    <strong class="shrink-0 font-mono text-xl font-bold text-[#003b55]">
                        {{ $donation['currency'] }} {{ $donation['amount'] }}
                    </strong>
                </div>

                <div class="mt-10 rounded-sm bg-[#003b55] p-6 text-white sm:p-8">
                    <p class="font-mono text-xs font-semibold uppercase tracking-[0.2em] text-cyan-200">
                        Your impact
                    </p>
                    <p
                        class="mt-3 font-mono text-2xl font-bold leading-snug sm:text-3xl"
                        id="donation-impact-calculation"
                    >
                        {{ $impactEstimate }}
                    </p>
                    <p class="mt-3 text-sm leading-6 text-white/80">
                        Monthly estimates are shown per year. USD uses the same numeric amount as EUR.
                    </p>
                </div>
            </section>

            <form class="rounded-sm border border-slate-300/80 bg-[#f7f7f8] p-5 shadow-2xl sm:p-8" method="POST" action="{{ route('donate.thank-you') }}" aria-label="Donation contact details">
                @csrf
                <h2 class="mb-6 font-mono text-2xl font-bold text-[#003b55] text-center" >
                    <strong>Confirm</strong>
                </h2>



                @if (! empty($donation['country']) || $projectName)
                    <div class="mt-3 grid grid-cols-1 gap-3 border border-slate-300 bg-white p-4 text-sm sm:grid-cols-2">
                        @if (! empty($donation['country']))
                            <p><span class="font-semibold text-[#003b55]">Country:</span> {{ $donation['country'] }}</p>
                        @endif
                        @if ($projectName)
                            <p><span class="font-semibold text-[#003b55]">Project:</span> {{ $projectName }}</p>
                        @endif
                    </div>
                @endif

                <label class="mt-6 flex cursor-pointer items-center gap-3 text-sm font-semibold text-[#003b55]" for="donation-business">
                    <input
                        class="peer sr-only"
                        id="donation-business"
                        name="is_business"
                        type="checkbox"
                        value="1"
                        role="switch"
                        aria-controls="donation-company-field"
                        aria-expanded="false"
                        @checked(old('is_business'))
                    >
                    <span aria-hidden="true" class="relative h-6 w-11 rounded-full bg-slate-300 transition before:absolute before:left-1 before:top-1 before:h-4 before:w-4 before:rounded-full before:bg-white before:transition before:content-[''] peer-checked:bg-[#003b55] peer-checked:before:translate-x-5 peer-focus-visible:ring-2 peer-focus-visible:ring-cyan-600"></span>
                    <span>Business donation</span>
                </label>

                <label class="hidden mt-4 grid gap-2 text-sm font-semibold text-[#003b55]" id="donation-company-field" for="donation-company-name">
                    Company name
                    <input class="min-h-11 w-full rounded-sm border border-slate-400 bg-white px-3 text-sm font-normal text-slate-900 shadow-sm focus:border-[#087d98] focus:outline-none focus:ring-2 focus:ring-cyan-600/30" id="donation-company-name" name="company_name" type="text" value="{{ old('company_name') }}" autocomplete="organization">
                </label>

                <fieldset class="mt-7 grid min-w-0 gap-4 border-0 p-0">
                    <legend class="text-sm font-bold text-[#003b55]">Your details</legend>

                    <label class="grid gap-2 text-sm font-semibold text-[#003b55]" for="donation-name">
                        Name
                        <input class="min-h-11 w-full rounded-sm border border-slate-400 bg-white px-3 text-sm font-normal text-slate-900 shadow-sm focus:border-[#087d98] focus:outline-none focus:ring-2 focus:ring-cyan-600/30" id="donation-name" name="name" type="text" value="{{ old('name', $name) }}" autocomplete="given-name" required>
                    </label>

                    <label class="grid gap-2 text-sm font-semibold text-[#003b55]" for="donation-surname">
                        Surname
                        <input class="min-h-11 w-full rounded-sm border border-slate-400 bg-white px-3 text-sm font-normal text-slate-900 shadow-sm focus:border-[#087d98] focus:outline-none focus:ring-2 focus:ring-cyan-600/30" id="donation-surname" name="surname" type="text" value="{{ old('surname', $surname) }}" autocomplete="family-name" required>
                    </label>

                    <label class="grid gap-2 text-sm font-semibold text-[#003b55]" for="donation-email">
                        Email
                        <input class="min-h-11 w-full rounded-sm border border-slate-400 bg-white px-3 text-sm font-normal text-slate-900 shadow-sm focus:border-[#087d98] focus:outline-none focus:ring-2 focus:ring-cyan-600/30" id="donation-email" name="email" type="email" value="{{ old('email', $email) }}" autocomplete="email" required>
                    </label>
                </fieldset>

                <div class="mt-8 grid gap-3 sm:grid-cols-3">
                    <button class="min-h-12 bg-[#003b55] px-4 font-mono text-sm font-semibold text-white transition hover:bg-[#07516c] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-cyan-600 sm:col-span-1" type="submit">
                        Submit donation
                    </button>
                    <button class="min-h-12 border border-[#003b55] px-4 font-mono text-sm font-semibold text-[#003b55] transition hover:bg-cyan-50 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-cyan-600" type="button" onclick="window.history.back()">
                        Go back
                    </button>
                    <a class="flex min-h-12 items-center justify-center border border-[#003b55] px-4 text-center font-mono text-sm font-semibold text-[#003b55] transition hover:bg-cyan-50 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-cyan-600" href="{{ route('donate.create') }}">
                        Back to donation page
                    </a>
                </div>
            </form>
        </div>
    </main>
</x-dlayout>