/**
 * passwordToggle.js — "Afficher / Masquer" button inside password fields
 * (Figma password-visibility-action 45:1630). Shared by login, register,
 * resetPassword and account.
 *
 * Expected markup (rendered by PHP):
 *   <div class="dv-password-field">
 *     <input id="password" type="password" ...>
 *     <button type="button" class="dv-password-toggle" aria-controls="password"
 *             aria-pressed="false" data-label-show="Afficher" data-label-hide="Masquer" hidden>Afficher</button>
 *   </div>
 *
 * 1. The button is rendered with `hidden`: without JavaScript it would do nothing,
 *    so it only appears once this script runs.
 * 2. A click switches the input between type="password" (dots) and type="text" (readable).
 * 3. aria-pressed="true" tells screen readers the password is visible; the button
 *    text switches between the translated labels stored in data-label-show / data-label-hide.
 */

// Every visibility button of the page (there can be several password fields)
const passwordToggleButtons = document.querySelectorAll('.dv-password-toggle');

/**
 * Shows or hides the password of the input linked to the button.
 * `aria-controls` holds the id of that input.
 */
function togglePasswordVisibility(button) {
    const input = document.getElementById(button.getAttribute('aria-controls'));
    if (input === null) {
        return;
    }

    const passwordIsHidden = input.type === 'password';

    if (passwordIsHidden) {
        input.type = 'text';
        button.setAttribute('aria-pressed', 'true');
        // `dataset.labelHide` reads the data-label-hide attribute
        button.textContent = button.dataset.labelHide;
    } else {
        input.type = 'password';
        button.setAttribute('aria-pressed', 'false');
        button.textContent = button.dataset.labelShow;
    }
}

passwordToggleButtons.forEach(function (button) {
    // Step 1: the button is useful now that JavaScript runs
    button.hidden = false;

    // Steps 2 and 3
    button.addEventListener('click', function () {
        togglePasswordVisibility(button);
    });
});
