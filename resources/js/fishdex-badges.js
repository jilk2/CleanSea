const badgeSlotButtons = [...document.querySelectorAll('[data-badge-slot]')];
const badgeFishForms = [...document.querySelectorAll('[data-badge-fish-form]')];

document.querySelectorAll('img[data-unflip-on-error]').forEach((image) => {
    const unflipImage = () => image.classList.remove('-scale-x-100');

    image.addEventListener('error', unflipImage, { once: true });

    if (image.complete && image.naturalWidth === 0) {
        unflipImage();
    }
});

if (badgeSlotButtons.length > 0 && badgeFishForms.length > 0) {
    badgeSlotButtons.forEach((slotButton) => {
        slotButton.addEventListener('click', () => {
            const isDeselecting = slotButton.getAttribute('aria-pressed') === 'true';
            const selectedSlot = isDeselecting ? null : slotButton.dataset.badgeSlot;

            badgeSlotButtons.forEach((button) => {
                const isSelected = selectedSlot !== null && button === slotButton;

                button.setAttribute('aria-pressed', String(isSelected));
                button.classList.toggle('ring-aqua', isSelected);
                button.classList.toggle('ring-transparent', !isSelected);
            });

            badgeFishForms.forEach((form) => {
                form.querySelector('[data-badge-slot-input]').value = selectedSlot ?? '';
                form.querySelector('button[type="submit"]').disabled = selectedSlot === null;
            });
        });
    });
}