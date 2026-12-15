/**
 * Shows only the first frame of every image with a data-still attribute, so an animated gif stands still.
 * The image is drawn on a canvas once it has loaded, and the canvas picture replaces the gif.
 */
function freezeImage(image) {
    const canvas = document.createElement('canvas');
    canvas.width = image.naturalWidth;
    canvas.height = image.naturalHeight;
    canvas.getContext('2d').drawImage(image, 0, 0);

    image.src = canvas.toDataURL();
}

document.querySelectorAll('img[data-still]').forEach((image) => {
    if (image.complete && image.naturalWidth > 0) {
        freezeImage(image);
    } else {
        image.addEventListener('load', () => freezeImage(image), { once: true });
    }
});
