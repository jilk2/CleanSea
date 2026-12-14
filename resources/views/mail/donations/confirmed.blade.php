<x-mail::message>
# Thank you for your donation, {{ $donation->user->name }}

We have received your donation. This email is your confirmation, please keep it for your records.

<x-mail::table>
| | |
|:--|:--|
| **Amount** | €{{ number_format($donation->amount / 100, 2, ',', '.') }} |
| **Project** | {{ $donation->project->country }} – {{ $donation->project->name }} |
| **Date** | {{ $donation->created_at->format('d/m/Y') }} |
</x-mail::table>

<x-mail::button :url="route('account.fishdex')">
See your fishdex
</x-mail::button>

{{ $organisation['name'] }}<br>
{{ $organisation['address'] }}<br>
{{ $organisation['email'] }} · Chamber of Commerce (KvK) {{ $organisation['chamber_of_commerce_number'] }}
</x-mail::message>