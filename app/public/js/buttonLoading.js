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
 */

// Every form of the page that is sent to the server
const loadingForms = document.querySelectorAll('form');

loadingForms.forEach(function (form) {
    form.addEventListener('submit', function (event) {
        const clickedButton = event.submitter;

        // TODO(human): mark the clicked button as loading (see the header comment).
    });
});
