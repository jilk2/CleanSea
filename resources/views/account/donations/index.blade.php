<x-settings-layout title="Donation history | CleanSea">
    <div class="flex w-full flex-col gap-6">
        @if (session('status'))
            <p class="alert-status" role="status">{{ session('status') }}</p>
        @endif

        <div class="flex flex-wrap items-end justify-between gap-4">
            <h1 class="page-title">Donation history</h1>

            @if (count($years) > 0)
                <button type="button" class="btn-primary" x-data x-on:click="$dispatch('open-modal', 'download-year')">
                    Download per year
                </button>
            @endif
        </div>

        <p class="card-dark p-4 sm:p-5 text-base">
            You have donated {{ $donations->count() }} {{ $donations->count() === 1 ? 'time' : 'times' }}, thank you for your help
        </p>

        <div class="overflow-x-auto rounded shadow-md">
            <table class="w-full border-collapse text-left text-base">
                <caption class="sr-only">Your donations</caption>
                <thead>
                    <tr>
                        <th scope="col">Date</th>
                        <th scope="col">Amount</th>
                        <th scope="col">Project</th>
                        <th scope="col">Country</th>
                        <th scope="col">Status</th>
                        <th scope="col"><span class="sr-only">Receipt</span></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($donations as $donation)
                        <tr>
                            <td class="whitespace-nowrap font-mono">{{ $donation->created_at->format('d/m/Y') }}</td>
                            <td class="whitespace-nowrap font-mono">€{{ number_format($donation->amount / 100, 2, ',', '.') }}</td>
                            <td>{{ $donation->project->name }}</td>
                            <td>{{ $donation->project->country }}</td>
                            <td>
                                @if (! $donation->monthly || $donation->stopped_at)
                                    Fulfilled
                                @elseif ($donation->paused_at)
                                    Paused
                                @else
                                    Ongoing
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('account.donations.pdf', $donation) }}" class="btn-outline btn-sm whitespace-nowrap">
                                    Download receipt<span class="sr-only"> of {{ $donation->created_at->format('d/m/Y') }}</span>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-6 text-center">You haven't made any donations yet</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <x-modal name="download-year" maxWidth="sm" focusable>
        <form method="GET" action="{{ route('account.donations.pdf.year') }}" class="bg-white p-6" x-on:submit="$dispatch('close')">
            <h2 class="section-title text-xl">Download receipts</h2>
            <p class="mt-4 text-base">Choose a year to download all its receipts in one PDF.</p>

            <label class="form-label mt-4" for="download-year-select">
                Year
                <select id="download-year-select" name="year" class="form-input">
                    @foreach ($years as $year)
                        <option value="{{ $year }}">{{ $year }}</option>
                    @endforeach
                </select>
            </label>

            <div class="mt-6 grid grid-cols-2 gap-3">
                <button type="button" class="btn-outline" x-on:click="$dispatch('close')">
                    Return
                </button>
                <button type="submit" class="btn-primary">
                    Download
                </button>
            </div>
        </form>
    </x-modal>
</x-settings-layout>
