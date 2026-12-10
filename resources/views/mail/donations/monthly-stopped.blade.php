<x-mail::message>
# Your monthly donation has been cancelled

Hi {{ $donation->user->name }},

This email confirms that your monthly donation of €{{ number_format($donation->amount / 100, 2, ',', '.') }} to {{ $donation->project->country }} – {{ $donation->project->name }} was cancelled on {{ $donation->stopped_at?->format('d/m/Y') }}. No further payments will be taken.

Thank you for supporting our work to clean the oceans.

{{ $organisation['name'] }}<br>
{{ $organisation['address'] }}<br>
{{ $organisation['email'] }} · Chamber of Commerce (KvK) {{ $organisation['chamber_of_commerce_number'] }}
</x-mail::message>
