/**
 * buttonLoading.js — "loading" state of .dv-button while a form is sent
 * (Figma button 8:4058, state=loading). Shared by the forms that reload the page.
 *
 * 1. The browser fires `submit` only once the form passed its native checks
 *    (`required`, `type="email"`...), so an invalid form never shows a spinner.
 * 2. `event.submitter` is the button that was clicked (a form can have several,
 *    e.g. "Enregistrer" and "Supprimer" on editItem.php).
 * 3. aria-busy="true" on that button draws the spinner (components.css) and
 *    tells screen readers the action is in progress. The CSS also sets
 *    pointer-events: none, so a second click cannot send the form twice.
 * 4. A button with data-label-loading also changes its text while loading
 *    (Figma "Connexion · Envoi en cours": "Se connecter" becomes "Connexion…").
 *    Buttons without it keep their label, as the Figma button spec asks.
 * 5. The form gets aria-busy="true" too (progress cursor on .dv-auth-box), and a
 *    second submit while it is busy (e.g. pressing Enter again) is cancelled.
 * 6. When the browser restores the page from its back/forward cache, the busy
 *    state is removed, so the button is not stuck on its spinner.
 */

// Every form of the page that is sent to the server
const loadingForms = document.querySelectorAll('form');

function startLoading(form, button) {
    form.setAttribute('aria-busy', 'true');
    button.setAttribute('aria-busy', 'true');

    // dataset.labelLoading reads the data-label-loading attribute written by PHP
    if (button.dataset.labelLoading) {
        button.dataset.labelDefault = button.textContent;
        button.textContent = button.dataset.labelLoading;
    }
}

function stopLoading(form) {
    form.removeAttribute('aria-busy');

    const busyButtons = form.querySelectorAll('[aria-busy="true"]');
    busyButtons.forEach(function (button) {
        button.removeAttribute('aria-busy');
        if (button.dataset.labelDefault) {
            button.textContent = button.dataset.labelDefault;
        }
    });
}

loadingForms.forEach(function (form) {
    form.addEventListener('submit', function (event) {
        // Already sending: pointer-events blocks a second click, but not the Enter key
        if (form.getAttribute('aria-busy') === 'true') {
            event.preventDefault();
            return;
        }

        // submitter is null when the form is sent by code (form.requestSubmit())
        const clickedButton = event.submitter;
        if (!clickedButton || !clickedButton.classList.contains('dv-button')) {
            return;
        }

        // aria-busy and not `disabled`: the browser builds the sent data after this
        // event, and a disabled button is left out of it. editItem.php needs the
        // name of the clicked button to tell "save" from "delete".
        startLoading(form, clickedButton);
    });
});

// `pageshow` also fires when the Back button restores the page from the cache;
// event.persisted is true only in that case.
window.addEventListener('pageshow', function (event) {
    if (event.persisted) {
        loadingForms.forEach(stopLoading);
    }
});
