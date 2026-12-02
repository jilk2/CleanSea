<x-dlayout>
    <main class="donation">
        <form class="donation__form donation__checkout-form" method="POST" action="{{ route('donate.store') }}">
            @csrf

            <h1 class="donation__title">Donate</h1>

            <fieldset class="donation__fieldset">
                <legend class="donation__label">Frequency</legend>
                <div class="donation__frequencies">
                    <label class="donation__frequency">
                        <input type="radio" name="frequency" value="one_time" checked>
                        <span>One-time</span>
                    </label>
                    <label class="donation__frequency">
                        <input type="radio" name="frequency" value="monthly">
                        <span>Monthly</span>
                    </label>
                </div>
            </fieldset>



            <input type="hidden" id="donation-amount" name="amount" value="25">
            <div class="donation__amounts" aria-label="Suggested donation amounts">
                <button class="donation__amount" type="button" data-amount="5" aria-pressed="false">€5</button>
                <button class="donation__amount" type="button" data-amount="10" aria-pressed="true">€10</button>
                <button class="donation__amount" type="button" data-amount="25" aria-pressed="false">€25</button>
            </div>
            
            <input
                class="donation__custom-amount"
                id="donation-custom-amount"
                type="number"
                min="1"
                step="1"
                inputmode="decimal"
                placeholder="Enter a custom amount"
                aria-label="Custom donation amount"
            >

            
            <div class="donation__amount-heading">
                <span class="donation__label">Choose currency</span>
                <fieldset class="donation__currency-options">
                    <legend class="donation__sr-only">Currency</legend>
                    <label class="donation__currency-option">
                        <input type="radio" name="currency" value="EUR" checked>
                        <span>EUR €</span>
                    </label>
                    <label class="donation__currency-option">
                        <input type="radio" name="currency" value="USD">
                        <span>USD $</span>
                    </label>
                </fieldset>
            </div>

            <div class="donation__summary" aria-live="polite">
                <span>
                    <span class="donation__summary-label">Approximate yearly contribution</span>
                    <span class="donation__summary-detail" id="donation-summary-detail">One-time donation</span>
                </span>
                <strong class="donation__summary-total" id="donation-summary-total">€25</strong>
            </div>


            <button class="donation__submit" type="submit">Continue</button>

            <p class="donation__terms">
                Your donation supports CleanSea's work to protect the ocean.
            </p>
        </form>
    </main>
</x-dlayout>
