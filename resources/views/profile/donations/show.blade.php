<x-layout>
    <div class="flex min-h-[calc(100vh-4rem)] flex-col items-center justify-center gap-4 bg-[#F4F4F6] px-4 text-[#F4F4F6]">
        <section class="flex w-full max-w-[500px] justify-between">
            <div class="bg-[#003755] border-solid border-2 border-[#001D58] px-3"><a href="#">edit</a></div>
            <div class="bg-[#003755] border-solid border-2 border-[#001D58] px-3"><a href="{{ route('profile.donations.history') }}">history</a></div>
        </section>

        <div class="flex min-h-20 w-full max-w-[500px] flex-col items-center justify-center bg-[#003755] px-4 py-4 text-[#F4F4F6]">
            <h2 class="font-bold">Next donation Amount</h2>
            <p>€5</p>
            <h2 class="font-bold">Donation to</h2>
            <p>Jamaica - Montego Bay</p>
            <div class="flex flex-row gap-10">
                <h2 class="font-bold">Next Payment</h2>
                <p>12 December</p>
            </div>

            <div class="flex flex-row gap-10">
                <h2 class="font-bold">Payment Frequency</h2>
                <p>Monthly</p>
            </div>

            {{-- <div class="flex flex-row gap-10">
                <h2 class="font-bold">Payment Method</h2>
                <p>wero</p>
            </div> --}}

        </div>
    </div>
</x-layout>