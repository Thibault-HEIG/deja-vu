/**
 * addItem.js — Handles eager background removal on file selection.
 *
 * When the user selects a photo:
 * 1. Shows an instant local preview.
 * 2. Calls removeBackground.php to strip the background.
 * 3. On success, crops the transparent borders so every garment fills its frame,
 *    then displays the cropped PNG and puts it in the file input for submission.
 * 4. On failure, notifies the user and falls back to uploading the raw photo.
 */

const photoInput   = document.getElementById('photo');
const previewImg   = document.getElementById('photo-preview');
const photoStatus  = document.getElementById('photo-status');
const tmpFileInput = document.getElementById('tmp_file');
const submitBtn    = document.querySelector('[type="submit"]');

// Alpha goes from 0 (transparent) to 255 (opaque). Below this value a pixel is
// invisible to the eye, so it must not count as part of the garment.
const MIN_VISIBLE_ALPHA = 10;

// Longest side of the cropped PNG, in pixels. Sharp on phone screens, and keeps
// the file under PHP's 2 MB upload limit (PNG is much heavier than JPEG).
const CROPPED_MAX_SIZE = 800;

photoInput.addEventListener('change', async () => {
    let file = photoInput.files[0];
    if (!file) return;

    setStatus('loading', photoStatus.dataset.loading);
    submitBtn.disabled = true;

    // The server prefers the hidden path over the file input: empty it so that
    // the new photo is saved, and not the one already stored for this item.
    tmpFileInput.value  = '';
    photoInput.required = true;

    try {
        file = await resizeImage(file);
        setPhotoInputFile(file);

        // Immediate local preview for responsive UX
        previewImg.src    = URL.createObjectURL(file);
        previewImg.hidden = false;

        const formData = new FormData();
        formData.append('photo', file);

        const response = await fetch("api/removeBackground.php", {
					method: "POST",
					body: formData,
				});

        const data = await response.json();

        if (!response.ok || data.error) {
            throw new Error(data.error || photoStatus.dataset.error);
        }

        const croppedFile = await cropTransparentBorders(data.tmpFile);
        setPhotoInputFile(croppedFile);
        previewImg.src = URL.createObjectURL(croppedFile);
        setStatus('done', photoStatus.dataset.done);

    } catch (err) {
        // Fallback: the file input still holds the raw photo, so the form submits it
        console.error('Erreur traitement photo:', err);
        setStatus('error', photoStatus.dataset.error);
    } finally {
        submitBtn.disabled = false;
    }
});

/**
 * Downscales an image to fit max dimensions and compresses to JPEG.
 */
async function resizeImage(file, max = 1200) {
    const bmp = await createImageBitmap(file);
    const scale = Math.min(1, max / Math.max(bmp.width, bmp.height));
    if (scale === 1 && file.size <= 2 * 1024 * 1024) return file;

    const canvas = document.createElement('canvas');
    canvas.width = Math.round(bmp.width * scale);
    canvas.height = Math.round(bmp.height * scale);
    canvas.getContext('2d').drawImage(bmp, 0, 0, canvas.width, canvas.height);
    bmp.close();

    const blob = await new Promise(r => canvas.toBlob(r, 'image/jpeg', 0.85));
    return new File([blob], file.name.replace(/\.[^.]+$/, '') + '.jpg', { type: 'image/jpeg' });
}

/**
 * Crops a PNG to its visible pixels, so that the garment touches all four edges.
 * @param {string} pngUrl Path of the PNG without background
 * @returns {Promise<File>} The cropped PNG, ready to be uploaded
 */
async function cropTransparentBorders(pngUrl) {
    const response = await fetch(pngUrl);
    const bmp = await createImageBitmap(await response.blob());

    const canvas = document.createElement('canvas');
    canvas.width = bmp.width;
    canvas.height = bmp.height;
    const context = canvas.getContext('2d');
    context.drawImage(bmp, 0, 0);

    // getImageData() returns one flat array with 4 values per pixel, row after row:
    // [red, green, blue, alpha, red, green, blue, alpha, ...]
    const pixels = context.getImageData(0, 0, bmp.width, bmp.height).data;

    // Start with inverted limits: the first visible pixel replaces all four.
    let left = bmp.width;
    let top = bmp.height;
    let right = -1;
    let bottom = -1;

    for (let y = 0; y < bmp.height; y++) {
        for (let x = 0; x < bmp.width; x++) {
            const alpha = pixels[(y * bmp.width + x) * 4 + 3];
            if (alpha >= MIN_VISIBLE_ALPHA) {
                left = Math.min(left, x);
                right = Math.max(right, x);
                top = Math.min(top, y);
                bottom = Math.max(bottom, y);
            }
        }
    }

    if (right === -1) {
        throw new Error('No visible pixel in the image');
    }

    // +1 because both limits are included: from pixel 3 to pixel 5 there are 3 pixels.
    const width = right - left + 1;
    const height = bottom - top + 1;
    const scale = Math.min(1, CROPPED_MAX_SIZE / Math.max(width, height));

    // Changing the size of a canvas also erases it, so it can be used again.
    canvas.width = Math.round(width * scale);
    canvas.height = Math.round(height * scale);
    context.drawImage(bmp, left, top, width, height, 0, 0, canvas.width, canvas.height);
    bmp.close();

    // PNG and not JPEG: JPEG has no transparency.
    const blob = await new Promise(r => canvas.toBlob(r, 'image/png'));
    return new File([blob], 'cropped.png', { type: 'image/png' });
}

/**
 * Replaces the photo that the form will submit.
 * Browsers only accept a FileList in input.files, and DataTransfer is the way to build one.
 */
function setPhotoInputFile(file) {
    const dataTransfer = new DataTransfer();
    dataTransfer.items.add(file);
    photoInput.files = dataTransfer.files;
}

/**
 * Updates the status message below the file input.
 * @param {'idle'|'loading'|'done'|'error'} state
 * @param {string} message
 */
function setStatus(state, message) {
    photoStatus.textContent   = message;
    photoStatus.dataset.state = state;

    // aria-busy tells screen readers (and the CSS) that the photo card is working.
    const photoCard = photoStatus.closest('.dv-photo-upload');
    if (photoCard) {
        photoCard.setAttribute('aria-busy', state === 'loading' ? 'true' : 'false');
    }
}

