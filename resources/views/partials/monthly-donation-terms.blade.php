{{-- A monthly donation can only be confirmed after agreeing to the terms and conditions. --}}
<label class="mt-7 flex cursor-pointer items-start gap-3 text-sm font-semibold text-[#003b55]" for="donation-accept-terms">
    <input class="mt-0.5 h-4 w-4 shrink-0 rounded-sm border-slate-400 text-[#003b55] focus:ring-cyan-600" id="donation-accept-terms" name="accept_terms" type="checkbox" value="1" @checked(old('accept_terms')) required>
    <span>
        I agree to the
        <a class="text-[#087d98] underline underline-offset-4 hover:text-[#003b55]" href="{{ route('donate.terms') }}" target="_blank" rel="noopener">terms and conditions</a>
        of monthly donations.
    </span>
</label>
