---
name: figma-sync-component
description: >-
  Transcribe or update a Figma component from the Déjà-vu Design System
  (`TOn5CsKjnT1tFKFv4m8CqS`) into `app/public/css/components.css`, flat PHP
  partials in `app/public/components/`, and optional progressive-enhancement JS.
  Use when implementing or updating buttons, fields, tiles, navigation, rating,
  season selectors, filters, dialogs, hints, status messages, or upload
  components from Figma.
---

# Sync Figma Component to PHP & CSS

Read the target component live via Figma MCP (`TOn5CsKjnT1tFKFv4m8CqS`) — load `figma-design-to-code` first, call `create_session`, then fetch `get_design_context` + screenshot (and `node.description` via `use_figma` when specs live there).

Masters are on the pages `Small components` and `Big components`. Some have another name in the code: see the table in [.agent/figma.md](../../figma.md) §3 before you create a class.

## 1. The Abstraction Sweet Spot

Keep `app/public/components/` **flat and minimal** — never mirror Figma's small/big split with folders, and never split identical category variants into separate files.

### Tier A — Pure CSS in `app/public/css/components.css` (No PHP Partial)
The markup stays in the page, using `.dv-*` root classes with native CSS nesting:
- **Controls:** `.dv-button` (always default to `md` `44px`; `sm` `36px` is for dense areas only), `.dv-icon-button`, `.dv-field` (`text-field`, `password-field` + `.dv-password-toggle`), `.dv-checkbox`, `.dv-category-select` (native `<select>`), `.dv-harmony-range`, `.dv-wardrobe-add-tile`.
- **Page blocks:** `.dv-page-heading`, `.dv-auth-box` (`login.php`, `register.php`, `forgotPassword.php`, `resetPassword.php`), `.dv-starting-piece` and `.dv-piece-picker` (`generateOutfit.php`), `.dv-metric-card` (`account.php`, `admin.php`), `.dv-distribution-bar` (`admin.php`).

### Tier B — Flat PHP Partials in `app/public/components/`
Only create a PHP partial when multi-node HTML, escaping, and `$t[...]` copy repeat:
- **Chrome:** `head.php`, `footer.php`, `top-menu.php`, `bottom-navigation.php` (renders tabs inline; no separate `navigation-tab.php`).
- **Repeated blocks:** `garment-tile.php` (every category and the outfit frame; renders `item-rating-compact` inline), `outfit-preview.php`, `weather-summary.php`, `wardrobe-filters.php` (renders `.dv-category-chip` inline), `wardrobe-empty.php`, `language-select.php`, `demo-banner.php`, `long-text.php`.
- **Form groups:** `season-select.php` (renders options inline; no `season-option.php`), `item-rating.php`, `photo-upload.php`, `color-picker.php`.
- **Dialogs and feedback:** `confirm-dialog.php`, `hint.php` + `hint-dialog.php`, `message.php` (never rendered directly: use `(new Message(...))->display()`).

A partial that shows a "?" (`color-picker`, `season-select`, `item-rating`) needs `render('hint-dialog')` once in the page, and `js/hint.js`.

## 2. 3-Tier State Styling (No `.is-*` Classes)

1. **Native pseudo-classes:** `:hover`, `:active`, `:focus-visible`, `:disabled`.
2. **Native HTML / ARIA attributes:** `aria-current="page"`, `aria-pressed="true"`, `aria-invalid="true"`, `aria-busy="true"`, `aria-expanded="true"`, `hidden`, `inert`.
3. **Classes or `data-state` only for structural variants or custom async states:** `.primary`/`.secondary`/`.tertiary`, `.destructive`, `.sm`/`.md`/`.lg`, `[data-state="idle|loading|done|error"]`.

## 3. Code & Design-System Overrides

- **CSS:** Put all `.dv-*` rules in `app/public/css/components.css` (imported right after `theme.css` in `app/public/css/styles.css`). Reference `--dv-*` tokens only.
- **Icons:** Render via `renderIcon('...')`. It adds `aria-hidden="true"` by itself; pass `aria-label` when the icon stands alone.
- **Dialogs:** Use a native `<dialog>` opened with `showModal()`. For a confirmation, render `confirm-dialog` and put `data-dialog="<id>"` on the button (`js/confirmDialog.js`); no new script.
- **`item-rating.php`:** 5 native `<input type="radio" name="rate" value="1..5">` (`44px` `<label>` targets) + plain JS (`pointerdown`/`pointermove` + `setPointerCapture`) so users can both slide across hearts and use keyboard arrows/taps.
- **`season-select.php`:** Single-selection `<input type="radio">` only (ignore the checkbox mention in Figma's `season-option`).
- **`category-chip` and `wardrobe-filters`:** Links with `aria-current="page"`, so filtering works without JS (Figma's description says buttons with `aria-pressed`).
- **`weather-summary.php`:** Static sample data with a `// TODO:` comment, because there is no weather back-end.
- **No skeletons:** Do not create skeleton loader components.
- **PHP partials:** Document `$data` keys in a file-top comment, escape outputs with `htmlspecialchars()`, and source all copy from `$t[...]` (`app/src/i18n/AGENTS.md`).

## Verification

1. `php -l` on every edited/created `.php` file.
2. i18n parity check from [app/src/i18n/AGENTS.md](../../../app/src/i18n/AGENTS.md) if keys changed.
3. Visual check against Figma screenshot (`44px` minimum touch targets, `--dv-*` colors/fonts, focus ring).
4. `app/README.md` lists the new partial or script, if you added one.
