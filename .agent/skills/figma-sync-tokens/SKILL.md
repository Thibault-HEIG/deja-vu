---
name: figma-sync-tokens
description: >-
  Sync Figma design tokens, typography styles, Google Fonts, and SVG icons/logos
  from the Déjà-vu Figma Design System (`TOn5CsKjnT1tFKFv4m8CqS`) into
  `app/public/css/theme.css`, `app/public/components/head.php`,
  `app/src/renderer.php`, and `app/public/img/`. Use when initializing or updating
  colors, spacing, radii, typography, or icons from Figma.
---

# Sync Figma Tokens, Typography & Icons

Read variables, text styles, and SVG assets live from Figma (`TOn5CsKjnT1tFKFv4m8CqS`) — do not hardcode or cache Figma values outside code.

## 1. MCP Workflow

1. Call `create_session` (`fileKey: "TOn5CsKjnT1tFKFv4m8CqS"`).
2. Load `figma-use` before read-only `use_figma` calls (to read variable collections, aliases, and text styles), and `figma-design-to-code` before `get_design_context`.
3. Workflow is strictly **Figma → Code**. Report any new Figma inconsistency to the user, and add unbound values to the known gaps in [.agent/figma.md](../../figma.md) §2.

## 2. Update `app/public/css/theme.css`

Update the tokens in `:root` from Figma's three variable collections (`Déjà-vu / Palette`, `Layout`, `Semantic`) using deterministic `--dv-*` naming (`/` → `-`, lowercase):
- **Layer 1 (`Palette` & `Layout`):** `--dv-palette-<name>`, `--dv-space-<n>`, `--dv-radius-<name>`.
- **Layer 2 (`Semantic`):** `--dv-<path-kebab>`, preserving Figma `VARIABLE_ALIAS` targets via `var(--dv-palette-*)` / `var(--dv-space-*)`. Convert numeric dimensions to `px` and `opacity/disabled` (`0–100`) to decimal (`0.4`).
- **Code-only tokens, keep them:** `--dv-bottom-navigation-height` and the `--dv-font-weight-*` values have no Figma variable. `_figma/*` variables are Figma helpers: do not export them.
- **Font weights differ from Figma, ask before changing them:** the code uses bold (`700`) for `heading/h1`, `label`, `form-label`, `control-endpoint` and `eyebrow`; Figma uses Medium for `h1` and SemiBold for the others.
- **Shared base rules in `theme.css`, not tokens (do not overwrite):**
  - `body` using `--dv-font-family-ui`, `--dv-color-surface-canvas`, `--dv-color-text-primary`, centered at mobile width (`--dv-mobile-navigation-width`, no desktop responsive breakpoints).
  - Shared `footer` styles plus bottom clearance when `bottom-navigation` is present (`padding-bottom` >= nav height + `env(safe-area-inset-bottom)` + gap).
  - `.sr-only` utility for visually hidden accessible labels.

## 3. Google Fonts in `app/public/components/head.php`

Load the families used in Figma's `Fonts` page (`Cormorant Garamond` 500 normal & italic, `DM Sans` 400/500/600) from Google Fonts CDN before `styles.css`.

## 4. Icons & Logos (`app/public/img/` + `app/src/renderer.php`)

- Export the `icon/*` components of the `Icons` page to `app/public/img/icons/<name>.svg` and `logo/dark`, `logo/light` to `app/public/img/logo_dark.svg` / `logo_light.svg`.
- Normalize every icon SVG to `viewBox="0 0 24 24"`, `width="24"`, `height="24"`, `stroke="currentColor"` (and `fill="currentColor"` on solid dots), `stroke-width="1.75"` (Figma token `icon/stroke`).
- `information.svg` and `warning.svg` (status messages) exist only in the code: the `Icons` page has no component for them.
- Provide `renderIcon(string $name, array $attrs = []): string` in [app/src/renderer.php](../../../app/src/renderer.php) to inline SVGs so `currentColor` responds to CSS states (`<img src="...svg">` cannot inherit CSS `color`).

## Verification

1. `php -l app/public/components/head.php` and `php -l app/src/renderer.php`.
2. Confirm exported icons in `app/public/img/icons/` are non-empty, use `currentColor`, and have no hardcoded hex strokes/fills.
