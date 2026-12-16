<x-mail::message>
# Finish creating your account, {{ $user->name }}

Someone, hopefully you, wants to create a CleanSea account with this email address. You have donated with this address before, so we keep those donations ready for you.

Choose a password with the button below, and your earlier donations will be saved in your new account.

<x-mail::button :url="$claimUrl">
Create my account
</x-mail::button>

This link works for {{ $linkLifetimeDays }} days. If you did not ask for this, you can ignore this email: nothing changes until the link is used.

Thanks,<br>
{{ config('app.name') }}
</x-mail::message>
