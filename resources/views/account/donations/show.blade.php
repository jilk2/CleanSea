<x-layout>
    <div class="min-h-[calc(100vh-4rem)] bg-[#F4F4F6] py-6">
        <div class="mx-auto flex w-full max-w-[556px] flex-col gap-6 px-7">
            <a
                href="{{ route('account.donations.history') }}"
                class="inline-flex items-center justify-center self-end rounded-md border border-[#001D58] bg-[#003755] px-5 py-1 text-sm font-semibold text-white shadow-md transition-colors hover:bg-[#004766] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#003755]"
            >
                History
            </a>

            <x-account.donation-management-card
                amount="€25"
                next-payment="12/06/2026"
                recipient="Jamaica - Montego Bay"
                :history-url="route('account.donations.history')"
            >
                <button type="button" class="rounded-md border border-[#001D58] bg-[#003755] px-3 py-0.5 font-sans text-sm font-semibold text-white shadow">
                    Pause
                </button>
                <button type="button" class="rounded-md border border-[#001D58] bg-[#003755] px-3 py-0.5 font-sans text-sm font-semibold text-white shadow">
                    Stop
                </button>
                <button type="button" class="rounded-md border border-[#001D58] bg-[#003755] px-3 py-0.5 font-sans text-sm font-semibold text-white shadow">
                    Edit
                </button>
            </x-account.donation-management-card>

            <x-account.donation-management-card
                amount="€25"
                next-payment="12/06/2026"
                recipient="Jamaica - Montego Bay"
                :history-url="route('account.donations.history')"
            >
                <button type="button" class="rounded-md border border-[#001D58] bg-[#003755] px-3 py-0.5 font-sans text-sm font-semibold text-white shadow">
                    Pause
                </button>
                <button type="button" class="rounded-md border border-[#001D58] bg-[#003755] px-3 py-0.5 font-sans text-sm font-semibold text-white shadow">
                    Stop
                </button>
                <button type="button" class="rounded-md border border-[#001D58] bg-[#003755] px-3 py-0.5 font-sans text-sm font-semibold text-white shadow">
                    Edit
                </button>
            </x-account.donation-management-card>
        </div>
    </div>
</x-layout>
