---
name: figma-sync-screen
description: >-
  Transcribe or update a Figma screen (`01 · Bienvenue` to
  `14 · Confidentialité`, with its states) from `TOn5CsKjnT1tFKFv4m8CqS` into
  `app/public/*.php`, page-level CSS in `app/public/css/`, and
  `app/src/i18n/languages/`. Use when porting a full screen, updating page
  layout, or aligning PHP templates with Figma screens.
---

# Sync Figma Screen to PHP, CSS & i18n

Read the target screen live via Figma MCP (`TOn5CsKjnT1tFKFv4m8CqS`) — load `figma-design-to-code` first, call `create_session`, then fetch `get_design_context` + screenshot.

## 1. Find the Screen and its Page

A state (open dialog, error, demo) keeps the number of its screen and is rendered by the same PHP page.

| Figma screen | PHP page | Page CSS |
| :--- | :--- | :--- |
| `01 · Bienvenue` | `welcome.php` | `auth.css` |
| `02 · Connexion` (+ `Envoi en cours`) | `login.php` | `auth.css` |
| `02 · Connexion · Mot de passe oublié`, `Demande envoyée` | `forgotPassword.php` | `auth.css` |
| `02 · Connexion · Nouveau mot de passe`, `Lien expiré` | `resetPassword.php` | `auth.css` |
| `03 · Inscription` | `register.php` | `auth.css` |
| `04 · Accueil vide`, `04 · Accueil · Aucune tenue`, `08 · Ta tenue` | `index.php` | `index.css` |
| `05 · Garde-robe` | `wardrobe.php` | `wardrobe.css` |
| `06 · Ajouter une pièce` | `addItem.php` | `addItem.css` |
| `06 · Modifier un vêtement` | `editItem.php` | `addItem.css` |
| `07 · Composer une tenue` | `generateOutfit.php` | `generateOutfit.css` |
| `09 · …`, `09a · Mon compte · Administrateur` | `account.php` | `account.css` |
| `10 · Administration` | `admin.php` | `admin.css` |
| `11 · 404`, `12 · 403` | `404.php`, `403.php` | `error.css` |
| `13 · Conditions d’utilisation`, `14 · Confidentialité` | `terms.php`, `privacy.php` | none (`long-text` partial) |
| `E-mail · …` | `app/src/emails/templates/` | none (inline styles, required by e-mail clients) |

- Screens `01`–`09`, `13` and `14` are on the page `All pages`; `10`, `11`, `12` and the e-mails are on `Special screens`. Read `10 · Administration` there, not its copy `· Destination du prototype`.
- `· Démo` screens are the same PHP page with `$isDemo = Auth::isDemo()`: read-only, no `Compte` tab, plus `demo-banner` on `index.php` and `wardrobe.php`.

## 2. Layer Boundaries (Components vs. Page CSS)

- **Compose first:** Use `render(...)` partials from `app/public/components/` and `.dv-*` classes from `app/public/css/components.css`.
- **Page CSS for the rest:** Keep `app/public/css/<page>.css` strictly for page layout (section spacing, grids, header/body stacking) and screen-unique sections (`.dv-example-wardrobe`, `.dv-wardrobe-summary`, `.dv-activity-overview`, `.dv-inventory-distribution`). Never duplicate `.dv-*` component styling or redeclare `--dv-*` tokens in page CSS.

## 3. Mobile-Only Layout & Footer Clearance

- **Skip desktop responsiveness entirely:** build to Figma's `390px` mobile frame / `343px` content width (`<main class="dv-container">`, centered on wider screens, no desktop breakpoints).
- **Keep [footer.php](../../../app/public/components/footer.php)** at the bottom of every page, even when the Figma screen does not draw it. Exceptions: `forgotPassword.php` and `resetPassword.php` have none.
- **Bottom navigation:** on logged-in pages (`04`–`09`, not `10`), render `bottom-navigation` right before `footer`. `theme.css` then adds the clearance; do not add your own.

## 4. Preserving Backend Logic & Handling Gaps

- **Never drop existing PHP backend logic:** preserve `Auth::verifyUser()`, `Auth::verifyAdmin()`, repository calls, `InputValidator` validation, and `POST` handlers unless explicitly instructed.
- **Always ask before editing the backend PHP code.**
- **Figma UI without PHP backend:** Render a static version matching Figma with a clear `// TODO:` comment. Current gaps, which already carry one:
  - `forgotPassword.php` / `resetPassword.php`: no reset token is created, checked or e-mailed, and the new password is not saved.
  - `register.php`: the consent checkbox is not stored.
  - `account.php`: `UserRepository::deleteById()` is not implemented, so an account cannot be deleted.
  - `04` / `08`: `weather-summary` shows sample data.
- **PHP state absent in Figma** (for example the empty wardrobe in `wardrobe.php`): style it with `--dv-*` tokens and existing `.dv-*` components.
- **Errors:** show them with `(new Message('error', $errors, 'form_has_errors'))->display()`, and add `aria-invalid` + `.dv-field-error` on the field when Figma shows it.
- **Loading:** no skeleton loaders. Use `js/buttonLoading.js` (`aria-busy="true"` on submit) and the `photo-upload` async state only.

## 5. Translations (`i18n`)

- Follow [app/src/i18n/AGENTS.md](../../../app/src/i18n/AGENTS.md) across `fr.php`, `en.php`, and `de.php` (same key order, no AI vocabulary, admin page included).

## Verification

1. `php -l` on every modified PHP page.
2. Run the PHP i18n parity check from [app/src/i18n/AGENTS.md](../../../app/src/i18n/AGENTS.md) (exit code `0`).
3. Verify at `390px` viewport width against the Figma screenshot (spacing, typography, no horizontal scroll, footer visible above `bottom-navigation`).
