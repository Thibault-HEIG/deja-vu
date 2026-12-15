---
name: figma-sync-component
description: >-
  Transcribe or update a Figma component from the Déjà-vu Design System
  (`TOn5CsKjnT1tFKFv4m8CqS`) into `app/public/css/components.css`, flat PHP
  partials in `app/public/components/`, and optional progressive-enhancement JS.
  Use when implementing or updating buttons, fields, tiles, navigation, rating,
  season selectors, filters, or upload components from Figma.
---

# Sync Figma Component to PHP & CSS

Read the target component live via Figma MCP (`TOn5CsKjnT1tFKFv4m8CqS`) — load `figma-design-to-code` first, call `create_session`, then fetch `get_design_context` + screenshot (and `node.description` via `use_figma` when specs live there).

## 1. The Abstraction Sweet Spot

Keep `app/public/components/` **flat and minimal** — never mirror Figma's atom/molecule/organism folders (`atoms/`, `molecules/`), and never split identical category variants into separate files.

### Tier A — Pure CSS in `app/public/css/components.css` (No PHP Partial)
Single-tag primitives stay directly in page HTML using `.dv-*` root classes with native CSS nesting:
- **Atoms:** `.dv-button` (always default to `md` `44px` on mobile, ignoring Figma's `sm` `36px` library default), `.dv-category-chip`, `.dv-field` (`text-field`, `password-field` + `.dv-password-toggle`), `.dv-category-select` (native `<select>`), `.dv-harmony-range`, `.dv-wardrobe-add-tile`.
- **Single-page blocks (keep markup in their `.php` screen):** `.dv-auth-box` (`login.php` / `register.php`), `.dv-color-picker` (`addItem.php`), `.dv-starting-piece` (`generateOutfit.php`).

### Tier B — Flat PHP Partials in `app/public/components/`
Only create a PHP partial when multi-node HTML, escaping, and `$t[...]` copy repeat:
- **Chrome:** `head.php`, `footer.php`, `top-menu.php`, `bottom-navigation.php` (renders tabs inline; no separate `navigation-tab.php`).
- **Repeated blocks:** `garment-tile.php` (collapses all 5 Figma `garment-tile/*` sets + renders `item-rating-compact` inline), `outfit-preview.php`, `weather-summary.php`, `wardrobe-filters.php`, `wardrobe-empty.php`, `language-select.php`.
- **Repeated form groups:** `season-select.php` (renders options inline; no `season-option.php`), `item-rating.php`, `photo-upload.php`.

## 2. 3-Tier State Styling (No `.is-*` Classes)

1. **Native pseudo-classes:** `:hover`, `:active`, `:focus-visible`, `:disabled`.
2. **Native HTML / ARIA attributes:** `aria-current="page"`, `aria-pressed="true"`, `aria-invalid="true"`, `aria-busy="true"`, `aria-expanded="true"`, `hidden`.
3. **Classes or `data-state` only for structural variants or custom async states:** `.primary`/`.secondary`/`.tertiary`, `.sm`/`.md`/`.lg`, `.open`, `.has-selection`, `[data-state="idle|loading|done|error"]`.

## 3. Code & Design-System Overrides

- **CSS:** Put all `.dv-*` rules in `app/public/css/components.css` (imported right after `theme.css` in `app/public/css/styles.css`). Reference `--dv-*` tokens only.
- **Icons:** Render via `renderIcon('...')` when color changes with CSS state; use `aria-hidden="true"` when paired with text, or `aria-label` when standalone.
- **`item-rating.php`:** Render 5 native `<input type="radio" name="rate" value="1..5">` (`44px` `<label>` targets) + plain JS (`pointerdown`/`pointermove` + `setPointerCapture`) so users can both slide across hearts and use keyboard arrows/taps.
- **`season-select.php`:** Single-selection `<input type="radio">` only (ignore Figma's `multiple` mentions).
- **Unfinished Figma UI:** Render `weather-summary.php` and `color-picker`'s `colorName`/confirm UI statically with `// TODO:` comments while keeping existing numeric inputs (`hue`, `saturation`, `brightness`) functional.
- **No skeletons:** Do not create skeleton loader components.
- **PHP partials:** Document `$data` keys in a file-top comment, escape outputs with `htmlspecialchars()`, and source all copy from `$t[...]` (`app/src/i18n/AGENTS.md`).

## Verification

1. `php -l` on every edited/created `.php` file.
2. i18n parity check from [app/src/i18n/AGENTS.md](../../../app/src/i18n/AGENTS.md) if keys changed.
3. Visual check against Figma screenshot (`44px` minimum touch targets, `--dv-*` colors/fonts, focus ring).
