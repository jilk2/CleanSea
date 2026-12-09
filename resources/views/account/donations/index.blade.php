<x-layout lang="en">

<div class="flex flex-col items-center bg-[#F4F4F6] min-h-[calc(100vh-4rem)] pt-12">
    <header class="lg:mb-20">
        <section class="bg-[#003755] px-10 py-2 lg:rounded-[10px]">
            <p class="text-white">You have donated {{ $donations->count() }} {{ $donations->count() === 1 ? 'time' : 'times' }}, thank you for your help</p>
        </section>
    </header>
    <div class="flex">
        <table class="border-2 border-solid justify-center lg:w-[76vw]">
            <thead>
                <tr class="border-2 border-solid">
                    <th>Date</th>
                    <th>Amount</th>
                    <th>Project</th>
                    <th>Country</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody class="text-center">
                @forelse ($donations as $donation)
                    <tr>
                        <td class="bg-[#003755]">{{ $donation->created_at->format('d/m/Y') }}</td>
                        <td class="bg-[#003755]/70">€{{ number_format($donation->amount / 100, 2, ',', '.') }}</td>
                        <td class="bg-[#003755]/70">{{ $donation->project->name }}</td>
                        <td class="bg-[#003755]/70">{{ $donation->project->country }}</td>
                        <td class="bg-[#003755]/70">
                            @if (! $donation->monthly || $donation->stopped_at)
                                Fulfilled
                            @elseif ($donation->paused_at)
                                Paused
                            @else
                                Ongoing
                            @endif
                        </td>
                        <td class="bg-[#003755]/70"><a href="{{ route('account.donations.pdf') }}"><img class="h-10 mx-auto" src="{{ asset('images/download.png') }}" alt="download button"></a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="py-4 text-[#1E1720]">You haven't made any donations yet</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
</x-layout>
