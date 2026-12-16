<x-mail::message>
# Thank you for your donation, {{ $donation->user->name }}

We have received your donation. This email is your confirmation, please keep it for your records.

<x-mail::table>
| Your donation | |
|:--|:--|
| **Type** | {{ $donation->monthly ? 'Monthly donation' : 'One-time donation' }} |
| **Amount** | €{{ number_format($donation->amount / 100, 2, ',', '.') }}{{ $donation->monthly ? ' per month' : '' }} |
| **Project** | {{ $donation->project->country }} – {{ $donation->project->name }} |
| **Date** | {{ $donation->created_at->format('d/m/Y') }} |
@if ($donation->monthly)
| **Next payment** | {{ $donation->next_payment?->format('d/m/Y') ?? '-' }} |
@endif
</x-mail::table>

@if ($donation->monthly)
You can pause or cancel your monthly donation at any time in your account. Read the full [terms and conditions]({{ route('donate.terms') }}).

<x-mail::button :url="route('account.donations.monthly')">
Manage your monthly donation
</x-mail::button>
@endif

<x-mail::button :url="route('account.fishdex')">
See your fishdex
</x-mail::button>

{{ $organisation['name'] }}<br>
{{ $organisation['address'] }}<br>
{{ $organisation['email'] }} · Chamber of Commerce (KvK) {{ $organisation['chamber_of_commerce_number'] }}
</x-mail::message>
