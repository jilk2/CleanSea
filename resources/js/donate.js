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
    const countryInput = form.querySelector('#donation-country');
    const projectInput = form.querySelector('#donation-project');
    const projectPicker = form.querySelector('#donation-project-picker');
    const projectPickerToggle = form.querySelector('#donation-project-picker-toggle');
    const projectPickerMenu = form.querySelector('#donation-project-menu');
    const projectPickerValue = form.querySelector('#donation-project-picker-value');
    const projectPickerChevron = form.querySelector('[data-picker-chevron]');
    const countryOptions = [...form.querySelectorAll('[data-country-option]')];
    const projectOptions = [...form.querySelectorAll('[data-project-option]')];
    const projectListHeading = form.querySelector('#donation-project-list-heading');
    const projectListPrompt = form.querySelector('#donation-project-list-prompt');
    const projectErrorElement = form.querySelector('#donation-project-error');
    const impactElement = document.querySelector('#donation-impact-calculation');
    const projectArticles = [...document.querySelectorAll('[data-project-article]')];
    const projectArticleEmpty = document.querySelector('[data-project-article-empty]');
    const projectArticleMissing = document.querySelector('[data-project-article-missing]');
    const unlockableFishGroups = [...document.querySelectorAll('[data-unlockable-fish]')];
    let activeCountry = countryInput.value;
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

    const setProjectPickerOpen = (isOpen) => {
        projectPickerMenu.hidden = !isOpen;
        projectPickerToggle.setAttribute('aria-expanded', String(isOpen));
        projectPickerChevron.classList.toggle('rotate-180', isOpen);
    };

    /**
     * Show the article about the selected project in the section below the form.
     */
    const updateProjectArticle = () => {
        const selectedProjectId = projectInput.value;
        let hasArticle = false;

        projectArticles.forEach((article) => {
            article.hidden = article.dataset.projectId !== selectedProjectId;
            hasArticle ||= !article.hidden;
        });

        if (projectArticleEmpty) {
            projectArticleEmpty.hidden = selectedProjectId !== '';
        }

        if (projectArticleMissing) {
            projectArticleMissing.hidden = selectedProjectId === '' || hasArticle;
        }
    };

    const updateProjectPicker = () => {
        let selectedProject = projectOptions.find((option) => option.dataset.projectId === projectInput.value);

        if (selectedProject && (!activeCountry || selectedProject.dataset.country !== activeCountry)) {
            activeCountry = selectedProject.dataset.country;
        }

        if (!countryOptions.some((option) => option.dataset.country === activeCountry)) {
            activeCountry = '';
        }

        countryInput.value = activeCountry;

        if (selectedProject && selectedProject.dataset.country !== activeCountry) {
            projectInput.value = '';
            selectedProject = undefined;
        }

        countryOptions.forEach((option) => {
            option.setAttribute('aria-pressed', String(option.dataset.country === activeCountry));
        });

        projectOptions.forEach((option) => {
            option.hidden = option.dataset.country !== activeCountry;
            option.setAttribute('aria-pressed', String(option === selectedProject));
        });

        projectListHeading.textContent = activeCountry ? `${activeCountry} projects` : 'Projects';
        projectListPrompt.hidden = activeCountry !== '';
        projectPickerValue.textContent = selectedProject
            ? `${activeCountry} > ${selectedProject.textContent.trim()}`
            : activeCountry
                ? `${activeCountry} > Select a project`
                : 'Select a country';
        updateProjectArticle();

        unlockableFishGroups.forEach((group) => {
            group.hidden = group.dataset.country !== activeCountry;
        });
    };

    const setSelectedAmount = (selectedButton) => {
        amountButtons.forEach((button) => {
            button.setAttribute('aria-pressed', String(button === selectedButton));
        });
    };

    amountButtons.forEach((button) => {
        button.addEventListener('click', () => {
            setSelectedAmount(button);
            customAmountInput.value = '';
            customAmountInput.setCustomValidity('');
            amountInput.value = button.dataset.amount;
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
        // Typing a custom amount deselects the preset amounts.
        setSelectedAmount(null);
        updateDonationImpact();
    });

    projectPickerToggle.addEventListener('click', () => {
        setProjectPickerOpen(projectPickerMenu.hidden);
    });
    // The article "?" button only exists on the donate page, not on the edit page.
    form.querySelector('#donation-project-info-toggle')?.addEventListener('click', () => {
        setProjectPickerOpen(false);
        window.dispatchEvent(new CustomEvent('open-modal', { detail: 'donation-project-article' }));
    });
    projectPicker.addEventListener('click', (event) => {
        const countryOption = event.target.closest('[data-country-option]');

        if (countryOption) {
            activeCountry = countryOption.dataset.country;
            countryInput.value = activeCountry;

            const selectedProject = projectOptions.find((option) => option.dataset.projectId === projectInput.value);

            if (selectedProject && selectedProject.dataset.country !== activeCountry) {
                projectInput.value = '';
            }

            updateProjectPicker();

            return;
        }

        const projectOption = event.target.closest('[data-project-option]');

        if (projectOption) {
            activeCountry = projectOption.dataset.country;
            countryInput.value = activeCountry;
            projectInput.value = projectOption.dataset.projectId;
            projectErrorElement.hidden = true;
            updateProjectPicker();
            setProjectPickerOpen(false);
            projectPickerToggle.focus();
        }
    });
    projectPicker.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && !projectPickerMenu.hidden) {
            setProjectPickerOpen(false);
            projectPickerToggle.focus();
        }
    });
    document.addEventListener('click', (event) => {
        if (!projectPicker.contains(event.target)) {
            setProjectPickerOpen(false);
        }
    });
    frequencyInputs.forEach((input) => input.addEventListener('change', updateDonationImpact));
    const updateAmountLabels = () => {
        const currency = form.querySelector('input[name="currency"]:checked').value;

        amountButtons.forEach((button) => {
            button.textContent = formatCurrency(Number(button.dataset.amount), currency);
        });
    };

    currencyInputs.forEach((input) => input.addEventListener('change', updateAmountLabels));

    /**
     * Save a guest's monthly donation in the background and ask them to log in or register in a modal.
     * Falls back to a normal submit (which shows validation errors) if the background request fails.
     */
    const saveDonationAndAskForAccount = async () => {
        try {
            const response = await fetch(form.action, {
                method: 'POST',
                headers: { Accept: 'application/json' },
                body: new FormData(form),
            });

            if (!response.ok) {
                throw new Error(`Saving the donation failed with status ${response.status}.`);
            }

            const result = await response.json();

            if (result.requires_account) {
                // After logging in or registering, continue to the confirmation page instead of this page.
                document.querySelectorAll('[data-auth-return-to]').forEach((input) => {
                    input.value = result.return_to;
                });
                window.dispatchEvent(new CustomEvent('auth-tab', { detail: 'register' }));
                window.dispatchEvent(new CustomEvent('open-modal', { detail: 'auth' }));

                return;
            }

            window.location.assign(result.redirect);
        } catch (error) {
            console.error(error);
            form.submit();
        }
    };

    form.addEventListener('submit', (event) => {
        if (!projectInput.value) {
            event.preventDefault();
            projectErrorElement.hidden = false;
            setProjectPickerOpen(true);
            projectPickerToggle.focus();

            return;
        }

        const amount = Number(amountInput.value);

        if (!Number.isFinite(amount) || amount < minimumAmount || amount > maximumAmount) {
            event.preventDefault();
            customAmountInput.setCustomValidity(
                `Enter a donation amount between ${minimumAmount.toFixed(2)} and ${maximumAmount}.`,
            );
            customAmountInput.reportValidity();

            return;
        }

        const isMonthly = form.querySelector('input[name="frequency"]:checked').value === 'monthly';

        if (isMonthly && form.dataset.monthlyRequiresAccount === 'true') {
            event.preventDefault();
            saveDonationAndAskForAccount();
        }
    });

    updateAmountLabels();
    updateProjectPicker();
    updateDonationImpact();
}

const businessToggle = document.querySelector('#donation-business');

if (businessToggle) {
    const companyField = document.querySelector('#donation-company-field');
    const businessInputs = companyField.querySelectorAll('input');

    const updateCompanyField = () => {
        companyField.classList.toggle('hidden', !businessToggle.checked);
        companyField.classList.toggle('grid', businessToggle.checked);
        businessToggle.setAttribute('aria-expanded', String(businessToggle.checked));

        businessInputs.forEach((input) => {
            input.required = businessToggle.checked && input.hasAttribute('data-business-required');

            if (!businessToggle.checked) {
                input.value = '';
            }
        });
    };

    businessToggle.addEventListener('change', updateCompanyField);
    updateCompanyField();
}
