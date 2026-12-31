/**
 * generateOutfit.js — Starting-piece picker and optional season
 *
 * How it works:
 * 1. Clicking the "Pièce de départ" card (#seed-trigger) opens the picker,
 *    a native <dialog> centred on the screen (Figma piece-picker 110:3356).
 * 2. The picker shows every piece of the wardrobe as a button with its photo.
 *    Tapping a tile only marks it (aria-pressed); tapping the marked tile
 *    again unmarks it, which is how the starting piece is removed.
 * 3. The picker's button applies the marked tile: we store its id in the hidden
 *    <input> #seed-item-id (sent with the form), show its photo in the card and
 *    change the action text from "Choisir" to "Changer". While no tile is
 *    marked, the button reads "Aucun" and applies "no starting piece".
 * 4. The close button, the Escape key or a click on the dark backdrop close
 *    the picker without changing the chosen piece.
 * 5. The season is optional: clicking the season that is already checked
 *    unchecks it, so no season is sent (radios cannot do this natively).
 */

// Starting-piece card and form field
const trigger = document.getElementById('seed-trigger');          // "Pièce de départ" card (button)
const hiddenInput = document.getElementById('seed-item-id');      // hidden form field with the item id
const thumbnail = trigger.querySelector('.thumbnail');            // 64px square: hanger icon or photo
const placeholder = trigger.querySelector('.placeholder');        // hanger icon shown when nothing is chosen
const actionLabel = trigger.querySelector('.action');             // "Choisir" / "Changer"

// Picker (modal)
const picker = document.getElementById('seed-picker');                // <dialog>
const closeButton = document.getElementById('seed-picker-close');     // round "×" button
const confirmButton = document.getElementById('seed-picker-confirm'); // "Choisir" / "Aucun"
const pieces = document.querySelectorAll('#seed-picker .piece');      // one button per wardrobe piece

// Tile marked in the open picker, not applied yet ('' = none)
let markedPieceId = hiddenInput.value;

// Optional season
const seasonRadios = document.querySelectorAll('.dv-season-select input[type="radio"]');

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
 * Marks one tile with aria-pressed="true" (the others get "false") and
 * labels the picker's button: "Choisir" for a marked tile, "Aucun" for none.
 */
function markPiece(itemId) {
    markedPieceId = itemId;
    pieces.forEach(function (piece) {
        // `dataset.id` reads the data-id="..." attribute written by PHP
        piece.setAttribute('aria-pressed', piece.dataset.id === itemId ? 'true' : 'false');
    });
    confirmButton.textContent = itemId === '' ? confirmButton.dataset.labelNone : confirmButton.dataset.labelSelect;
}

// -- 1. Open the picker --
// showModal() displays the <dialog> above the page, adds the ::backdrop,
// keeps the keyboard focus inside it and closes it on Escape.
// Each opening starts from the piece already chosen (a closed picker forgets its marks).
trigger.addEventListener('click', function () {
    markPiece(hiddenInput.value);
    picker.showModal();
});

// -- 4. Close without changing anything --
closeButton.addEventListener('click', function () {
    picker.close();
});

// A click on the backdrop is received by the <dialog> element itself
// (`event.target`), because all the visible content is inside .content.
picker.addEventListener('click', function (event) {
    if (event.target === picker) {
        picker.close();
    }
});

// When the picker closes (any way), give the focus back to the card.
picker.addEventListener('close', function () {
    trigger.focus();
});

// -- 2. Mark (or unmark) a tile --
pieces.forEach(function (piece) {
    piece.addEventListener('click', function () {
        markPiece(piece.dataset.id === markedPieceId ? '' : piece.dataset.id);
    });
});

// -- 3. Apply the marked tile --
confirmButton.addEventListener('click', function () {
    const markedPiece = document.querySelector('#seed-picker .piece[aria-pressed="true"]');
    hiddenInput.value = markedPieceId;
    showSelection(markedPiece === null ? '' : markedPiece.querySelector('img').src);
    picker.close();
});

// -- 5. Optional season: clicking the checked season unchecks it --
// By the time `click` fires, the browser has already checked the radio, so we
// cannot tell "was it checked before?" from inside `click`. We record it just
// before: `pointerdown` for mouse/touch, `keydown` Space for the keyboard.
// Clicking the <label> (the visible card) also fires `click` on the radio.
seasonRadios.forEach(function (radio) {
    let wasChecked = false;

    function rememberState() {
        wasChecked = radio.checked;
    }

    radio.addEventListener('pointerdown', rememberState);
    radio.labels.forEach(function (label) {
        label.addEventListener('pointerdown', rememberState);
    });
    radio.addEventListener('keydown', function (event) {
        if (event.key === ' ') {
            rememberState();
        }
    });

    radio.addEventListener('click', function () {
        if (wasChecked) {
            radio.checked = false;
        }
        wasChecked = false;
    });
});
