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
@if ($donation->company_name)
| **Company** | {{ $donation->company_name }} |
@endif
@if ($donation->kvk_number)
| **KvK number** | {{ $donation->kvk_number }} |
@endif
@if ($donation->vat_number)
| **VAT number** | {{ $donation->vat_number }} |
@endif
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

@if ($claimUrl)
## Create an account to see your Fishdex and donations

You donated without an account, so you cannot see your Fishdex, your donation history or your receipts yet. **You need to log in to an account to use them.**

Create a free account with the button below: this donation is saved in it straight away, and you get your first fish for signing up.

<x-mail::button :url="$claimUrl">
Create my account
</x-mail::button>

This link works for {{ $linkLifetimeDays }} days. After that, you can still create an account on our website with this email address.
@else
<x-mail::button :url="route('account.fishdex')">
See your fishdex
</x-mail::button>
@endif

{{ $organisation['name'] }}<br>
{{ $organisation['address'] }}<br>
{{ $organisation['email'] }} · Chamber of Commerce (KvK) {{ $organisation['chamber_of_commerce_number'] }}
</x-mail::message>
