/**
 * hint.js — opens the shared hint dialog (components/hint-dialog.php) from the
 * small "?" buttons placed next to field labels (components/hint.php).
 *
 * 1. Each "?" button carries its own heading and text in data-hint-title and
 *    data-hint-text (translated by PHP).
 * 2. On tap, those texts are copied into the single dialog of the page, which
 *    then opens with showModal().
 * 3. "Compris" closes it natively (<form method="dialog">), and so does the
 *    Escape key. A tap on the dark backdrop closes it too (handled below).
 */

const hintButtons = document.querySelectorAll('.dv-hint-button'); // every "?" button of the page
const hintDialog = document.getElementById('hint-dialog');        // the shared <dialog>
const hintTitle = document.getElementById('hint-dialog-title');   // its heading
const hintText = document.getElementById('hint-dialog-text');     // its explanation

/**
 * Fill the dialog with the texts of the tapped button, then open it.
 * @param {HTMLButtonElement} button The "?" button that was tapped.
 */
function openHint(button) {
    // textContent inserts plain text: even a "<b>" in a translation is shown as-is, never run as HTML.
    hintTitle.textContent = button.dataset.hintTitle;
    hintText.textContent = button.dataset.hintText;
    hintDialog.showModal();
}

// -- 1 & 2. Open --
// The guard keeps the page working if a hint was rendered without its dialog.
if (hintDialog !== null) {
    hintButtons.forEach(function (button) {
        button.addEventListener('click', function () {
            openHint(button);
        });
    });

    // -- 3. Close on the backdrop --
    // The <dialog> has no padding, its visible card is the child .content:
    // `event.target === hintDialog` therefore means "outside the card".
    hintDialog.addEventListener('click', function (event) {
        if (event.target === hintDialog) {
            hintDialog.close();
        }
    });
}
