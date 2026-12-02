const form = document.querySelector('.donation__checkout-form');

if (form) {
    const amountInput = form.querySelector('#donation-amount');
    const customAmountInput = form.querySelector('#donation-custom-amount');
    const currencyInputs = [...form.querySelectorAll('input[name="currency"]')];
    const amountButtons = [...form.querySelectorAll('.donation__amount')];
    const frequencyInputs = [...form.querySelectorAll('input[name="frequency"]')];
    const summaryTotal = form.querySelector('#donation-summary-total');
    const summaryDetail = form.querySelector('#donation-summary-detail');

    const formatCurrency = (amount) => new Intl.NumberFormat(undefined, {
        style: 'currency',
        currency: form.querySelector('input[name="currency"]:checked').value,
        minimumFractionDigits: 0,
        maximumFractionDigits: 2,
    }).format(amount);

    const updateSummary = () => {
        const amount = Number(amountInput.value);
        const isMonthly = form.querySelector('input[name="frequency"]:checked').value === 'monthly';

        if (!Number.isFinite(amount) || amount <= 0) {
            summaryTotal.textContent = '—';
            summaryDetail.textContent = 'Enter an amount to see your yearly total';
            return;
        }

        summaryTotal.textContent = formatCurrency(amount * (isMonthly ? 12 : 1));
        summaryDetail.textContent = isMonthly
            ? `${formatCurrency(amount)} each month`
            : 'One-time donation';
    };

    const setSelectedAmount = (selectedButton) => {
        amountButtons.forEach((button) => {
            button.setAttribute('aria-pressed', String(button === selectedButton));
        });
    };

    amountButtons.forEach((button) => {
        button.addEventListener('click', () => {
            setSelectedAmount(button);

            if (button.hasAttribute('data-custom-amount')) {
                customAmountInput.required = true;
                customAmountInput.focus();
                amountInput.value = customAmountInput.value;
            } else {
                customAmountInput.value = '';
                customAmountInput.required = false;
                customAmountInput.setCustomValidity('');
                amountInput.value = button.dataset.amount;
            }

            updateSummary();
        });
    });

    customAmountInput.addEventListener('input', () => {
        const amount = Number(customAmountInput.value);
        amountInput.value = customAmountInput.value !== '' && Number.isFinite(amount) && amount >= 1
            ? String(amount)
            : '';
        customAmountInput.setCustomValidity('');
        setSelectedAmount(amountButtons.find((button) => button.hasAttribute('data-custom-amount')));
        updateSummary();
    });

    frequencyInputs.forEach((input) => input.addEventListener('change', updateSummary));
    currencyInputs.forEach((input) => input.addEventListener('change', () => {
        amountButtons.forEach((button) => {
            if (button.dataset.amount) {
                button.textContent = formatCurrency(Number(button.dataset.amount));
            }
        });
        updateSummary();
    }));

    form.addEventListener('submit', (event) => {
        const amount = Number(amountInput.value);

        if (!Number.isFinite(amount) || amount < 1) {
            event.preventDefault();
            customAmountInput.setCustomValidity('Enter a donation amount of at least 1.');
            customAmountInput.reportValidity();
        }
    });

    updateSummary();
}
