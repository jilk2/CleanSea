<x-mail::message>
# Thank you for your monthly donation, {{ $donation->user->name }}

This email confirms your monthly donation and the terms you agreed to. Please keep it for your records.

<x-mail::table>
| | |
|:--|:--|
| **Amount** | €{{ number_format($donation->amount / 100, 2, ',', '.') }} per month |
| **Project** | {{ $donation->project->country }} – {{ $donation->project->name }} |
| **Start date** | {{ $donation->created_at->format('d/m/Y') }} (first payment made) |
| **Next payment** | {{ $donation->next_payment?->format('d/m/Y') ?? '-' }} |
| **Agreed to on** | {{ $donation->terms_accepted_at?->format('d/m/Y H:i') ?? '-' }} (terms version {{ $donation->terms_version ?? '-' }}) |
</x-mail::table>

## Terms of your monthly donation

- The amount above is charged every 30 days until you cancel. A payment date past the 28th moves to the 1st of the next month.
- There is no minimum term. You can pause or cancel at any time, free of charge, in your account under **Monthly donations**.
- Cancelling takes effect immediately: no further payments are taken after you cancel.
- We use your name and email address only to process your donation and send you receipts.

Read the full [terms and conditions]({{ route('donate.terms') }}).

<x-mail::button :url="$manageUrl">
Manage or cancel your donation
</x-mail::button>

{{ $organisation['name'] }}<br>
{{ $organisation['address'] }}<br>
{{ $organisation['email'] }} · Chamber of Commerce (KvK) {{ $organisation['chamber_of_commerce_number'] }}
</x-mail::message>
