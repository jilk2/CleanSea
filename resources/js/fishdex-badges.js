const badgeSlotButtons = [...document.querySelectorAll('[data-badge-slot]')];
const badgeFishForms = [...document.querySelectorAll('[data-badge-fish-form]')];

document.querySelectorAll('img[data-unflip-on-error]').forEach((image) => {
    const unflipImage = () => image.classList.remove('-scale-x-100');

    image.addEventListener('error', unflipImage, { once: true });

    if (image.complete && image.naturalWidth === 0) {
        unflipImage();
    }
});

/**
 * Pressing a collected fish equips it when a badge slot is selected, and otherwise opens its details.
 * The buttons start disabled, so without JavaScript a fish is never submitted without a slot.
 */
let selectedSlot = null;

function describeFishButton(form) {
    const button = form.querySelector('button[type="submit"]');
    const fishName = form.dataset.fishName;

    form.querySelector('[data-badge-slot-input]').value = selectedSlot ?? '';
    button.setAttribute('aria-label', selectedSlot === null
        ? `Show details of ${fishName}`
        : `Equip ${fishName} in badge slot ${selectedSlot}`);
    button.toggleAttribute('aria-haspopup', selectedSlot === null);
}

badgeFishForms.forEach((form) => {
    const button = form.querySelector('button[type="submit"]');

    button.disabled = false;
    describeFishButton(form);

    button.addEventListener('click', (event) => {
        if (selectedSlot !== null) {
            return;
        }

        event.preventDefault();
        window.dispatchEvent(new CustomEvent('open-modal', { detail: form.dataset.fishModal }));
    });
});

badgeSlotButtons.forEach((slotButton) => {
    slotButton.addEventListener('click', () => {
        const isDeselecting = slotButton.getAttribute('aria-pressed') === 'true';
        selectedSlot = isDeselecting ? null : slotButton.dataset.badgeSlot;

        badgeSlotButtons.forEach((button) => {
            const isSelected = selectedSlot !== null && button === slotButton;

            button.setAttribute('aria-pressed', String(isSelected));
            button.classList.toggle('ring-aqua', isSelected);
            button.classList.toggle('ring-transparent', !isSelected);
        });

        badgeFishForms.forEach(describeFishButton);
    });
});
