<x-layout lang="en">

<div class="flex flex-col items-center bg-[#F4F4F6] min-h-[calc(100vh-4rem)] pt-12">
    <header class="lg:mb-20">
        <section class="bg-[#003755] px-10 py-2 lg:rounded-[10px]">
            <p class="text-white">You have donated {{ $donations->count() }} {{ $donations->count() === 1 ? 'time' : 'times' }}, thank you for your help</p>
        </section>
    </header>
    <div class="flex flex-col gap-2">
        @if (count($years) > 0)
            <button type="button" x-data x-on:click="$dispatch('open-modal', 'download-year')"
                class="self-end rounded-md border border-[#001D58] bg-[#003755] px-5 py-1 text-sm font-semibold text-white shadow-md transition-colors hover:bg-[#004766]">
                Download per year
            </button>
        @endif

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
                        <td class="bg-[#003755]/70"><a href="{{ route('account.donations.pdf', $donation) }}"><img class="h-10 mx-auto" src="{{ asset('images/download.png') }}" alt="download button"></a>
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

<x-modal name="download-year" maxWidth="sm" focusable>
    <form method="GET" action="{{ route('account.donations.pdf.year') }}" class="bg-[#f7f7f8] p-6" x-on:submit="$dispatch('close')">
        <h2 class="font-mono text-xl font-bold text-[#003b55]">Download receipts</h2>
        <p class="mt-2 text-sm text-slate-700">Choose a year to download all its receipts in one PDF.</p>

        <label class="mt-4 grid gap-2 text-sm font-semibold text-[#003b55]" for="download-year-select">
            Year
            <select id="download-year-select" name="year"
                class="min-h-11 rounded-sm border border-slate-400 bg-white px-3 text-sm font-normal text-slate-900">
                @foreach ($years as $year)
                    <option value="{{ $year }}">{{ $year }}</option>
                @endforeach
            </select>
        </label>

        <div class="mt-6 grid grid-cols-2 gap-3">
            <button type="button" x-on:click="$dispatch('close')"
                class="min-h-11 border border-[#003b55] px-4 font-mono text-sm font-semibold text-[#003b55] transition hover:bg-cyan-50">
                Return
            </button>
            <button type="submit"
                class="min-h-11 bg-[#003b55] px-4 font-mono text-sm font-semibold text-white transition hover:bg-[#07516c]">
                Download
            </button>
        </div>
    </form>
</x-modal>
</x-layout>
