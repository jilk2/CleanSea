{{-- A monthly donation can only be confirmed after agreeing to the terms and conditions. --}}
<label class="mt-7 flex cursor-pointer items-start gap-3 text-base font-semibold text-ink" for="donation-accept-terms">
    <input class="mt-0.5 h-5 w-5 shrink-0 rounded border-ink/60 text-ocean focus:ring-ocean" id="donation-accept-terms" name="accept_terms" type="checkbox" value="1" @checked(old('accept_terms')) required>
    <span>
        I agree to the
        <a class="link" href="{{ route('donate.terms') }}" target="_blank" rel="noopener">terms and conditions<span class="sr-only"> (opens in a new tab)</span></a>
        of monthly donations.
    </span>
</label>
