@if (! empty($donation['country']) || $projectName)
    <div class="panel mt-3 grid grid-cols-1 gap-3 text-base sm:grid-cols-2">
        @if (! empty($donation['country']))
            <p><span class="font-semibold">Country:</span> {{ $donation['country'] }}</p>
        @endif
        @if ($projectName)
            <p><span class="font-semibold">Project:</span> {{ $projectName }}</p>
        @endif
    </div>
@endif
