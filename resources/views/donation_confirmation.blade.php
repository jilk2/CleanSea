<x-dlayout>
    <main class="donation">
        <form class="donation__form" aria-label="Donation contact details">
            <h1 class="donation__title">Donation confirmation</h1>

            <div class="donation__summary">
                <span>
                    <span class="donation__summary-label">Your donation</span>
                    <span class="donation__summary-detail">
                        {{ $donation['frequency'] === 'monthly' ? 'Monthly donation' : 'One-time donation' }}
                    </span>
                </span>
                <strong class="donation__summary-total">
                    {{ $donation['currency'] }} {{ $donation['amount'] }}
                </strong>
            </div>

            <fieldset class="donation__contact-fields">
                <legend class="donation__label">Your details</legend>

                <label class="donation__contact-field" for="donation-name">
                    Name
                    <input
                        class="donation__contact-input"
                        id="donation-name"
                        name="name"
                        type="text"
                        value="{{ $name }}"
                        autocomplete="given-name"
                        required
                    >
                </label>

                <label class="donation__contact-field" for="donation-surname">
                    Surname
                    <input
                        class="donation__contact-input"
                        id="donation-surname"
                        name="surname"
                        type="text"
                        value="{{ $surname }}"
                        autocomplete="family-name"
                        required
                    >
                </label>

                <label class="donation__contact-field" for="donation-email">
                    Email
                    <input
                        class="donation__contact-input"
                        id="donation-email"
                        name="email"
                        type="email"
                        value="{{ $email }}"
                        autocomplete="email"
                        required
                    >
                </label>
            </fieldset>
        </form>
    </main>
</x-dlayout>