/**
 * itemRating.js — Slide across the hearts of the item rating
 *
 * The rating (components/item-rating.php) already works without this script:
 * it is made of 5 native radio buttons, so a tap on a heart or the arrow keys
 * pick a score. This script only adds a nicer touch gesture:
 *
 * 1. When a finger (or the mouse) presses on the hearts, we "capture" the
 *    pointer, so we keep receiving its moves even outside the hearts.
 * 2. While it moves, we look at its horizontal position and check the radio
 *    of the heart under it (sliding right fills more hearts).
 * 3. When the finger is lifted, the slide stops. The checked radio is sent
 *    with the form like any other input.
 */

// Every heart row of the page (there may be several ratings)
const ratingRows = document.querySelectorAll('.dv-item-rating .hearts');

/**
 * Checks the radio of the heart under the horizontal position `clientX`.
 *
 * @param {HTMLElement} row         The ".hearts" container.
 * @param {number}      clientX     Pointer position from the left of the window (px).
 * @param {string}      pointerType "mouse", "touch" or "pen" (from the pointer event).
 */
function pickHeartAt(row, clientX, pointerType) {
    const labels = row.querySelectorAll('label');

    // Start with the first heart, then keep every heart whose left edge is
    // before the pointer: the last one kept is the heart under the finger.
    // (Positions left of the first heart give 1, right of the last give 5.)
    let chosenLabel = labels[0];
    for (let i = 0; i < labels.length; i++) {
        // getBoundingClientRect() gives the position of the element on screen.
        const box = labels[i].getBoundingClientRect();
        if (clientX >= box.left) {
            chosenLabel = labels[i];
        }
    }

    // `htmlFor` is the "for" attribute of the label: the id of its radio.
    const radio = document.getElementById(chosenLabel.htmlFor);
    if (!radio.checked) {
        radio.checked = true;
        // Tell other scripts that the value changed, as a real click would.
        radio.dispatchEvent(new Event('change', { bubbles: true }));
        // With a mouse, focus the chosen heart so the arrow keys continue
        // from here. On touch there is no keyboard: focusing would only draw
        // the focus ring around the heart.
        if (pointerType === 'mouse') {
            radio.focus({ preventScroll: true });
        }
    }
}

ratingRows.forEach(function (row) {
    let isSliding = false;

    row.addEventListener('pointerdown', function (event) {
        // A disabled <fieldset> also disables its radios: do nothing.
        if (row.closest('fieldset').disabled) {
            return;
        }
        isSliding = true;
        // setPointerCapture() sends all next moves of this finger/mouse to
        // `row`, even if the pointer leaves it while sliding.
        row.setPointerCapture(event.pointerId);
        pickHeartAt(row, event.clientX, event.pointerType);
    });

    row.addEventListener('pointermove', function (event) {
        if (isSliding) {
            pickHeartAt(row, event.clientX, event.pointerType);
        }
    });

    // The slide ends when the finger is lifted or the browser cancels it.
    row.addEventListener('pointerup', function () {
        isSliding = false;
    });
    row.addEventListener('pointercancel', function () {
        isSliding = false;
    });
});
