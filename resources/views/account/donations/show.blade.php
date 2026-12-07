<x-layout>
                <a
                href="{{ route('account.donations.history') }}"
                class="absolute right-[max(1.75rem,calc(50vw_-_250px))] top-[calc(50vh_-_4rem)] inline-flex w-fit items-center justify-center rounded-md border border-[#001D58] bg-[#003755] px-5 py-1 text-sm font-semibold text-white shadow-md transition-colors hover:bg-[#004766] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#003755]"
            >
                History
            </a>
    <div class="flex min-h-[calc(100vh-4rem)] flex-col items-center justify-center gap-9 bg-[#F4F4F6] px-7 text-[#1E1720]">
        <section class="flex w-full max-w-[500px] justify-end">

        </section>

        <section class="w-full max-w-[500px] rounded-md border border-[#003755] bg-[#F4F4F6] px-1.5 py-2 font-mono text-sm">
            <div class="flex flex-col gap-1 sm:flex-row sm:justify-between">
                <p><span class="font-bold">Amount:</span> €25</p>
                <p><span class="font-bold">Next Payment:</span> 12/06/2026</p>
            </div>

            <p class="mt-2"><span class="font-bold">Donation to:</span> Jamaica - Montego Bay</p>

            <div class="mt-3 flex gap-1.5">
                <button type="button" class="rounded-md border border-[#001D58] bg-[#003755] px-3 py-0.5 font-sans text-sm font-semibold text-white shadow">
                    Pause
                </button>
                <button type="button" class="rounded-md border border-[#001D58] bg-[#003755] px-3 py-0.5 font-sans text-sm font-semibold text-white shadow">
                    Stop
                </button>
                <button type="button" class="rounded-md border border-[#001D58] bg-[#003755] px-3 py-0.5 font-sans text-sm font-semibold text-white shadow">
                    Edit
                </button>
            </div>
        </section>
    </div>
</x-layout>
