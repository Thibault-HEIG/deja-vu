/**
 * generateOutfit.js — Starting-piece picker and "all seasons" button
 *
 * How it works:
 * 1. Clicking the "Pièce de départ" card (#seed-trigger) opens the picker,
 *    a native <dialog> shown as a bottom sheet.
 * 2. The picker shows every piece of the wardrobe as a button with its photo.
 * 3. Clicking a piece selects it: we store its id in the hidden <input>
 *    #seed-item-id (sent with the form), show its photo in the card and
 *    change the action text from "Choisir" to "Changer".
 * 4. "Aucune sélection" clears the choice; the close button, the Escape key
 *    or a click on the dark backdrop close the picker without changing it.
 * 5. The season is optional: "Toutes saisons" (#season-clear) unchecks the
 *    season radios so no season is sent.
 */

// Starting-piece card and form field
const trigger = document.getElementById('seed-trigger');          // "Pièce de départ" card (button)
const hiddenInput = document.getElementById('seed-item-id');      // hidden form field with the item id
const thumbnail = trigger.querySelector('.thumbnail');            // 64px square: hanger icon or photo
const placeholder = trigger.querySelector('.placeholder');        // hanger icon shown when nothing is chosen
const actionLabel = trigger.querySelector('.action');             // "Choisir" / "Changer"

// Picker (bottom sheet)
const picker = document.getElementById('seed-picker');            // <dialog>
const closeButton = document.getElementById('seed-picker-close'); // round "×" button
const clearButton = document.getElementById('seed-picker-clear'); // "Aucune sélection"
const pieces = document.querySelectorAll('#seed-picker .piece');  // one button per wardrobe piece

// Optional season
const seasonRadios = document.querySelectorAll('.dv-season-select input[type="radio"]');
const seasonClearButton = document.getElementById('season-clear'); // "Toutes saisons"

/**
 * Shows the chosen piece in the card, or the hanger icon when `imageSrc` is empty.
 */
function showSelection(imageSrc) {
    let image = thumbnail.querySelector('img');

    if (imageSrc === '') {
        // No piece: remove the photo and show the hanger icon again
        if (image !== null) {
            image.remove();
        }
        placeholder.hidden = false;
        actionLabel.textContent = trigger.dataset.labelEmpty;
        return;
    }

    // A piece: create the <img> the first time, then only change its src
    if (image === null) {
        image = document.createElement('img');
        image.alt = '';
        thumbnail.appendChild(image);
    }
    image.src = imageSrc;
    placeholder.hidden = true;
    actionLabel.textContent = trigger.dataset.labelSelected;
}

/**
 * Marks the chosen piece in the picker with aria-pressed="true" (the others get "false").
 */
function markPressedPiece(itemId) {
    pieces.forEach(function (piece) {
        // `dataset.id` reads the data-id="..." attribute written by PHP
        piece.setAttribute('aria-pressed', piece.dataset.id === itemId ? 'true' : 'false');
    });
}

// -- 1. Open the picker --
// showModal() displays the <dialog> above the page, adds the ::backdrop,
// keeps the keyboard focus inside it and closes it on Escape.
trigger.addEventListener('click', function () {
    picker.showModal();
});

// -- 4. Close without changing anything --
closeButton.addEventListener('click', function () {
    picker.close();
});

// A click on the backdrop is received by the <dialog> element itself
// (`event.target`), because all the visible content is inside .sheet.
picker.addEventListener('click', function (event) {
    if (event.target === picker) {
        picker.close();
    }
});

// When the picker closes (any way), give the focus back to the card.
picker.addEventListener('close', function () {
    trigger.focus();
});

// -- 3. Select a piece --
pieces.forEach(function (piece) {
    piece.addEventListener('click', function () {
        hiddenInput.value = piece.dataset.id;
        showSelection(piece.querySelector('img').src);
        markPressedPiece(piece.dataset.id);
        picker.close();
    });
});

// -- 4. Clear the selection --
clearButton.addEventListener('click', function () {
    hiddenInput.value = '';
    showSelection('');
    markPressedPiece('');
    picker.close();
});

// -- 5. Optional season: "Toutes saisons" unchecks every season --
seasonClearButton.addEventListener('click', function () {
    seasonRadios.forEach(function (radio) {
        radio.checked = false;
    });
    seasonClearButton.hidden = true;
    // Keep the keyboard focus on the season group, not on a hidden button
    seasonRadios[0].focus();
});

// Show "Toutes saisons" again as soon as a season is chosen
seasonRadios.forEach(function (radio) {
    radio.addEventListener('change', function () {
        seasonClearButton.hidden = false;
    });
});
