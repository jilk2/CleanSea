<x-dlayout>
<div class="min-h-screen bg-[#f4f4f6] pt-16">
    <div class="mx-auto flex max-w-4xl gap-24">

        {{--left--}}
        <div class="flex flex-col items-center">
            <div class="mb-3 flex items-center gap-4">
                <span>{{ $user->name }}</span>
                <span class="bg-[#0026FF] px-5 py-1 text-black">Tag</span>
            </div>

            <div class="flex h-44 w-44 items-center justify-center rounded-full border border-[#170812]">
                <img src="{{asset('storage/images/profile-placeholder.png')}}"
                     alt="Profile picture"
                     class="h-full w-full rounded-full object-cover">
            </div>

            {{--circles for badges later--}}
            <div class="mt-3 flex gap-3">
                <div class="h-10 w-10 rounded-full bg-gray-400"></div>
                <div class="h-10 w-10 rounded-full bg-gray-400"></div>
                <div class="h-10 w-10 rounded-full bg-gray-400"></div>
            </div>

            <p class="mt-8">Member since {{ $user->created_at->format('d-m-Y') }}</p>

            <button class="rounded bg-[#003755] px-3 py-1 text-[#f4f4f6]">
                Edit profile
            </button>

        </div>


        {{--tabs--}}
        <div class="flex-1">
            <div class="relative z-10 -mb-0.5 flex gap-1">
                <a href="{{ route('account') }}"
                   class="relative z-20 rounded-t-xl border-2 border-b-0 border-[#170812] bg-[#003755] px-10 py-2 text-[#f4f4f6]">
                    Info
                </a>

                <a href="{{ route('account.fishdex') }}"
                   class="rounded-t-xl border-2 border-[#170812] bg-[#002D46] px-8 py-2 text-[#f4f4f6]">
                    Fishdex
                </a>
            </div>

            {{--info container--}}
            <div class="rounded-b-xl rounded-tr-xl rounded-tl-none border-2 border-[#170812] bg-[#003755] p-6 text-[#f4f4f6]">
                <p>Current streak: 1</p>
                <p class="mt-6">Total donations: {{ $totalDonations }}</p>
                <p class="mt-6">Your impact: {{ number_format($totalImpact, 0, ',', '.') }} bottles</p>

                {{--impact visualization--}}
                <img src="{{ asset('storage/images/bottles.jpg') }}"
                     alt="Your donation impact"
                     class="mt-2 h-32 w-40 object-contain object-left">

                <p class="mt-2 mb-1">
                    Most recent donation:
                    @if ($latestDonation)
                        €{{ number_format($latestDonation->amount / 100, 2, ',', '.') }}
                    @else
                        No donations yet
                    @endif
                </p>
                <div class="flex gap-2">
                    <a href="{{ route('account.donations.history') }}"
                       class="rounded bg-[#01CBE1] px-3 py-1 text-[#170812]">
                        View full donation history
                    </a>

                    <a href="{{ route('account.donations.history') }}"
                       class="rounded bg-[#01CBE1] px-3 py-1 text-[#170812]">
                        View ongoing donations
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
</x-dlayout>
