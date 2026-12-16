/**
 * confirmDialog.js — opens and closes the confirmation dialogs
 * (components/confirm-dialog.php, Figma confirm-dialog 110:2867).
 *
 * 1. A button with data-dialog="<id>" opens the <dialog id="<id>"> instead of
 *    doing its normal action (preventDefault). Without JavaScript the button
 *    still works normally, so logging out or deleting is never blocked.
 * 2. "Annuler" (data-dialog-close), the Escape key or a click on the dark
 *    backdrop close the dialog without doing anything.
 * 3. In the delete-account dialog the red button (data-requires-password)
 *    stays disabled until a password is typed (Figma "account-empty" state).
 * 4. A dialog rendered with data-open-on-load (wrong password sent) opens
 *    by itself when the page loads, so the error is shown in context.
 */

const dialogOpeners = document.querySelectorAll('[data-dialog]');     // buttons that ask for a confirmation
const confirmDialogs = document.querySelectorAll('.dv-confirm-dialog'); // every <dialog> of the page

// -- 1. Open --
dialogOpeners.forEach(function (opener) {
    opener.addEventListener('click', function (event) {
        const dialog = document.getElementById(opener.dataset.dialog);
        if (dialog === null) {
            return;
        }
        // Stop the submit (or link) and ask first. showModal() adds the ::backdrop,
        // keeps the keyboard focus inside the dialog and closes it on Escape.
        event.preventDefault();
        dialog.showModal();
    });
});

confirmDialogs.forEach(function (dialog) {
    // -- 2. Close: "Annuler" --
    dialog.querySelectorAll('[data-dialog-close]').forEach(function (closeButton) {
        closeButton.addEventListener('click', function () {
            dialog.close();
        });
    });

    // -- 2. Close: click on the backdrop --
    // The backdrop is part of the <dialog> element itself, while the visible card
    // is its child .content: so `event.target === dialog` means "outside the card".
    dialog.addEventListener('click', function (event) {
        if (event.target === dialog) {
            dialog.close();
        }
    });

    // -- 3. Password required before the destructive action --
    const confirmButton = dialog.querySelector('[data-requires-password]');
    const passwordInput = dialog.querySelector('input[type="password"]');
    if (confirmButton !== null && passwordInput !== null) {
        function updateConfirmButton() {
            confirmButton.disabled = passwordInput.value === '';
        }
        passwordInput.addEventListener('input', updateConfirmButton);
        updateConfirmButton();
    }

    // -- 4. Reopen after a server error --
    if (dialog.hasAttribute('data-open-on-load')) {
        dialog.showModal();
    }
});
