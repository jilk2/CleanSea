/**
 * Lets visitors pause the moving parts of an area, such as the swimming fish and the animated ocean gif (WCAG 2.2.2).
 * Starts paused for visitors who ask their system for less motion.
 *
 * Usage: x-data="pausableAnimation" on the area, :class="{ 'animations-paused': paused }" on it,
 * data-animated on every animated gif inside it, and a button with x-on:click="toggle".
 */
export default () => ({
    paused: window.matchMedia('(prefers-reduced-motion: reduce)').matches,

    init() {
        if (this.paused) {
            this.animatedImages().forEach((image) => this.freeze(image));
        }
    },

    toggle() {
        this.paused = ! this.paused;

        this.animatedImages().forEach((image) => {
            if (this.paused) {
                this.freeze(image);
            } else {
                image.src = image.dataset.animatedSrc ?? image.src;
            }
        });
    },

    animatedImages() {
        return [...this.$el.querySelectorAll('img[data-animated]')];
    },

    /**
     * Shows only the current frame of a gif by drawing it on a canvas and showing that picture instead.
     */
    freeze(image) {
        image.dataset.animatedSrc ??= image.src;

        const drawStill = () => {
            const canvas = document.createElement('canvas');
            canvas.width = image.naturalWidth;
            canvas.height = image.naturalHeight;
            canvas.getContext('2d').drawImage(image, 0, 0);
            image.src = canvas.toDataURL();
        };

        if (image.complete && image.naturalWidth > 0) {
            drawStill();
        } else {
            image.addEventListener('load', drawStill, { once: true });
        }
    },
});
