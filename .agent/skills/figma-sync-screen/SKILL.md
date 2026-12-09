---
name: figma-sync-screen
description: >-
  Transcribe or update one of the 10 Figma screens (`01 · Bienvenue` to
  `10 · Administration`) in `TOn5CsKjnT1tFKFv4m8CqS` into `app/public/*.php`,
  page-level CSS in `app/public/css/`, and `app/src/i18n/languages/`. Use when
  porting a full screen, updating page layout, or aligning PHP templates with
  Figma screens.
---

# Sync Figma Screen to PHP, CSS & i18n

Read the target screen live via Figma MCP (`TOn5CsKjnT1tFKFv4m8CqS`) — load `figma-design-to-code` first, call `create_session`, then fetch `get_design_context` + screenshot. Ignore `· Chargement` skeleton screens.

## 1. Layer Boundaries (Components vs. Page CSS)

- **Compose first:** Use `render(...)` partials from `app/public/components/` and `.dv-*` classes from `app/public/css/components.css`.
- **Page CSS for the rest:** Keep `app/public/css/<page>.css` strictly for page layout (section spacing, grids, header/body stacking) and screen-unique sections (`Example wardrobe`, `Wardrobe summary`, `Activity overview`, `Inventory distribution`). Never duplicate `.dv-*` component styling or redeclare `--dv-*` tokens in page CSS.

## 2. Mobile-Only Layout & Footer Clearance

- **Skip desktop responsiveness entirely:** build to Figma's `390px` mobile frame / `343px` content width (centered on wider screens, no desktop breakpoints).
- **Always keep [footer.php](../../../app/public/components/footer.php)** at the bottom of every page.
- On screens that render `bottom-navigation.php` (logged-in pages `04`–`09`), keep sufficient bottom padding below `<main>`/`<footer>` (`>= 89px + env(safe-area-inset-bottom) + 24px`) so the fixed nav bar never overlaps content or the footer.

## 3. Preserving Backend Logic & Handling Gaps

- **Never drop existing PHP backend logic:** preserve `verifyLogin()`, `verifyAdmin()`, repository calls, `databaseSecurity.php` validation, and `POST` handlers unless explicitly instructed.
- **Figma UI without PHP backend:** Render a static UI version matching Figma with a clear `// TODO:` comment, keeping existing backend fields functional:
  - `01 · Bienvenue` (`welcome.php`) + `"Essayer la garde-robe démo"`
  - `02 · Connexion` (`login.php`) `"Mot de passe oublié ?"`
  - `03 · Inscription` (`register.php`) consent checkbox (note any `confirm_password` mismatch with `// TODO:`)
  - `04` / `08` `weather-summary` sample card
  - `06` `color-picker` `colorName` / confirm UI (keep `hue`, `saturation`, `brightness` inputs)
- **PHP UI absent in Figma:** Style existing PHP surfaces (seed-item `.popup-overlay` in `generateOutfit.php`, `errorHandler()` summaries, logout confirmation modal, `403.php`, item detail/edit) using `--dv-*` tokens and `.dv-*` controls.
- **No skeleton loaders:** Skip all `· Chargement` screens (`aria-busy="true"` on submit and `photo-upload` async state only).
- Aways ask before editing the backend PHP code.

## 4. Translations (`i18n`)

- Follow [app/src/i18n/AGENTS.md](../../../app/src/i18n/AGENTS.md) across `fr.php`, `en.php`, and `de.php` (same key order, no AI vocabulary on end-user screens).
- **Admin exception:** keep `"Tenues générées"` on `admin.php` (`10 · Administration`) as internal admin copy.

## Verification

1. `php -l` on every modified PHP page.
2. Run the PHP i18n parity check from [app/src/i18n/AGENTS.md](../../../app/src/i18n/AGENTS.md) (exit code `0`).
3. Verify at `390px` viewport width against the Figma screenshot (spacing, typography, no horizontal scroll, footer visible above `bottom-navigation`).
