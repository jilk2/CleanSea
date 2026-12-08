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
