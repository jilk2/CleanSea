const form = document.querySelector('.donation__checkout-form');

const formatCurrency = (amount, currency) => new Intl.NumberFormat(undefined, {
    style: 'currency',
    currency,
    minimumFractionDigits: 0,
    maximumFractionDigits: 2,
}).format(amount);

if (form) {
    const amountInput = form.querySelector('#donation-amount');
    const customAmountInput = form.querySelector('#donation-custom-amount');
    const minimumAmount = Number(customAmountInput.dataset.minimumAmount);
    const maximumAmount = Number(customAmountInput.dataset.maximumAmount);
    const currencyInputs = [...form.querySelectorAll('input[name="currency"]')];
    const amountButtons = [...form.querySelectorAll('button[data-amount]')];
    const frequencyInputs = [...form.querySelectorAll('input[name="frequency"]')];
    const countrySelect = form.querySelector('#donation-country');
    const projectSelect = form.querySelector('#donation-project');
    const impactElement = document.querySelector('#donation-impact-calculation');
    let impactUpdateTimeout;
    let impactRequestController;
    const sanitizeCustomAmount = (value) => {
        const sanitizedValue = value.replace(/[^\d.]/g, '');
        const decimalIndex = sanitizedValue.indexOf('.');
        const integerPart = (decimalIndex === -1
            ? sanitizedValue
            : sanitizedValue.slice(0, decimalIndex)
        ).slice(0, 5);

        if (decimalIndex === -1) {
            return integerPart;
        }

        const fractionalPart = sanitizedValue
            .slice(decimalIndex + 1)
            .replace(/\./g, '')
            .slice(0, 2);

        return `${integerPart || '0'}.${fractionalPart}`;
    };
    const updateDonationImpact = () => {
        window.clearTimeout(impactUpdateTimeout);
        impactRequestController?.abort();

        const amount = Number(amountInput.value);
        const frequency = form.querySelector('input[name="frequency"]:checked').value;

        if (!Number.isFinite(amount) || amount < minimumAmount || amount > maximumAmount) {
            impactElement.textContent = 'Enter a valid donation amount to see your impact.';
            return;
        }

        impactUpdateTimeout = window.setTimeout(async () => {
            const requestController = new AbortController();
            impactRequestController = requestController;
            const query = new URLSearchParams({
                amount: String(amount),
                frequency,
            });

            try {
                const response = await fetch(
                    `${impactElement.dataset.impactEndpoint}?${query.toString()}`,
                    {
                        headers: { Accept: 'application/json' },
                        signal: requestController.signal,
                    },
                );

                if (!response.ok) {
                    throw new Error(`Impact estimate request failed with status ${response.status}.`);
                }

                const result = await response.json();

                if (typeof result.impact !== 'string') {
                    throw new Error('The impact estimate response was invalid.');
                }

                if (!requestController.signal.aborted) {
                    impactElement.textContent = result.impact;
                }
            } catch (error) {
                if (error.name === 'AbortError') {
                    return;
                }

                console.error('Unable to fetch the donation impact estimate.', error);
                impactElement.textContent = 'Impact estimate unavailable.';
            }
        }, 150);
    };

    const updateProjects = () => {
        const selectedCountry = countrySelect.value;
        const selectedProject = projectSelect.selectedOptions[0];

        projectSelect.querySelectorAll('optgroup').forEach((group) => {
            group.hidden = selectedCountry !== '' && group.dataset.country !== selectedCountry;
        });

        const selectedProjectCountry = selectedProject?.parentElement.dataset.country;

        if (selectedCountry !== '' && selectedProjectCountry !== selectedCountry) {
            projectSelect.value = '';
        }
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

            updateDonationImpact();
        });
    });

    customAmountInput.addEventListener('input', () => {
        const sanitizedAmount = sanitizeCustomAmount(customAmountInput.value);

        if (sanitizedAmount !== customAmountInput.value) {
            customAmountInput.value = sanitizedAmount;
        }

        const amount = Number(sanitizedAmount);
        amountInput.value = sanitizedAmount !== ''
            && Number.isFinite(amount)
            && amount >= minimumAmount
            && amount <= maximumAmount
            ? String(amount)
            : '';
        customAmountInput.setCustomValidity('');
        setSelectedAmount(amountButtons.find((button) => button.hasAttribute('data-custom-amount')));
        updateDonationImpact();
    });

    countrySelect.addEventListener('change', updateProjects);
    projectSelect.addEventListener('change', () => {
        const selectedProjectCountry = projectSelect.selectedOptions[0]?.parentElement.dataset.country;

        if (selectedProjectCountry) {
            countrySelect.value = selectedProjectCountry;
        }

        updateProjects();
    });
    frequencyInputs.forEach((input) => input.addEventListener('change', updateDonationImpact));
    currencyInputs.forEach((input) => input.addEventListener('change', () => {
        amountButtons.forEach((button) => {
            if (button.dataset.amount) {
                button.textContent = formatCurrency(
                    Number(button.dataset.amount),
                    form.querySelector('input[name="currency"]:checked').value,
                );
            }
        });
    }));

    form.addEventListener('submit', (event) => {
        const amount = Number(amountInput.value);

        if (!Number.isFinite(amount) || amount < minimumAmount || amount > maximumAmount) {
            event.preventDefault();
            customAmountInput.setCustomValidity(
                `Enter a donation amount between ${minimumAmount.toFixed(2)} and ${maximumAmount}.`,
            );
            customAmountInput.reportValidity();
        }
    });

    updateProjects();
    updateDonationImpact();
}

const businessToggle = document.querySelector('#donation-business');

if (businessToggle) {
    const companyField = document.querySelector('#donation-company-field');
    const companyNameInput = companyField.querySelector('input');

    const updateCompanyField = () => {
        companyField.classList.toggle('hidden', !businessToggle.checked);
        companyNameInput.required = businessToggle.checked;
        businessToggle.setAttribute('aria-expanded', String(businessToggle.checked));

        if (!businessToggle.checked) {
            companyNameInput.value = '';
        }
    };

    businessToggle.addEventListener('change', updateCompanyField);
    updateCompanyField();
}
