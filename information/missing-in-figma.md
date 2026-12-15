# Missing in Figma — Déjà-vu

Screens, states and components the PHP app needs that have **no design** in the Figma file
(`TOn5CsKjnT1tFKFv4m8CqS`). Until a design exists, they are styled from the existing `--dv-*`
tokens and `.dv-*` components, with a `// TODO:` comment in the code where useful.

## Missing screens

| Page / flow | Where in the code | What is missing |
| :--- | :--- | :--- |
| Edit an item | `app/public/editItem.php` | No "Modifier un vêtement" screen. It reuses the layout of `06 · Ajouter une pièce`, plus a delete button. |
| Demo wardrobe | `app/public/demo/demo-index.php`, `demo/demo-wardrobe.php` | No demo variants of `05` and `08` (for example, a banner saying you are in the demo). |
| Forgot password | `login.php` link "Mot de passe oublié ?" | No reset-password screen or email, and no back-end. The link is static. |
| Terms and privacy | `register.php` consent checkbox | No pages for the terms of use or the privacy policy. |
| Home: items but no outfit yet | `index.php` | `04 · Accueil vide` only covers an empty wardrobe. There is no state for "the wardrobe has items, but no outfit has been composed yet". |

## Missing components and states

| Component / state | Where in the code | What is missing |
| :--- | :--- | :--- |
| Starting-piece picker (popup) | `generateOutfit.php` `.popup-overlay` + `js/generateOutfit.js` | No modal / bottom sheet for picking an item from the wardrobe. |
| Logout confirmation | `account.php` | No confirmation dialog. |
| Delete-account confirmation + back-end | `account.php` "Supprimer mon compte" | No dialog, and no back-end for deleting an account. |
| Link to the admin page | `account.php` (only when `$_SESSION['role'] === 'admin'`) | `09 · Mon compte` has no entry point to `10 · Administration`. Code adds a muted tertiary "Administration" button under the page actions. |
| Muted / destructive tertiary button | `account.php` "Se déconnecter" (text-secondary), "Supprimer mon compte" (status-error) | Figma colours these tertiary instances by override; `button` (8:4058) has no muted or destructive variant, so `account.css` sets the colour. |
| Delete-item confirmation | `editItem.php` | No confirmation dialog, and no destructive button style. |
| Empty wardrobe page | `wardrobe.php` (user with 0 items) | `05 · Garde-robe` has no empty state. Code shows the heading ("0 pièces") + the `wardrobe-empty` card from `04` instead of filters and gallery. |
| Background-removal states | `addItem.php` `#photo-status` (`idle / loading / done / error`) | Only the empty photo-upload state is designed. |
| Color name / confirm UI | `06` color picker | The design shows only a swatch: no hue slider, no colour name, no confirm action. |
| Weather data | `components/weather-summary.php` | Only static sample values; no design for "weather unavailable" and no data source (static with `// TODO:`). |
| Garment tile hover / pressed | `components/garment-tile.php` (wardrobe link tiles) | The tile opens the item but has no hover, pressed or focus state in Figma (code adds the shared focus ring only). |
| Season preference "none" | `components/season-select.php` (optional mode, `generateOutfit.php`) | Preference mode has no way to clear a chosen season (the "Toute saison" button only exists in the adapted mode 14:1091). |
| Footer | `components/footer.php` | No footer in any screen; it keeps its old content and simple caption styling from `theme.css`. |
| Button / form loading state on pages | `login.php`, `register.php`, every POST form | Pages submit normally (no JS), so the Figma `aria-busy` loading state is only available as CSS. |
| Status message with several messages | `Message::display()` (validation errors) | Figma shows one title + one line; the app can show a list of errors. Code renders a list under the title. |
| Confirm-password field | `register.php` (`confirm_password`) | `03 · Inscription` has a single password field, but the back-end (`getPasswordInputErrors()`) checks a confirmation. Code keeps a second `.dv-password-field` with a `// TODO:`. |
| Server-side field errors in auth boxes | `login.php`, `register.php` | The login-box error state shows one line inside the box; the pages print the full `.dv-status-message` above the box instead. |
