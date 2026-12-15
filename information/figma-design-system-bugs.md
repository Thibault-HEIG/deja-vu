# Figma design-system bugs — Déjà-vu

Inconsistencies found in the Figma file (`TOn5CsKjnT1tFKFv4m8CqS`) while syncing it to code.
The code follows Figma anyway; each bullet says what was done in code when it matters.

## Variables (tokens)

- **Hardcoded semantic colours with no palette primitive:** `color/action/secondary` (#e9a756), `color/rating/outline` (#9b8580), `color/text/secondary` (#71665a), `color/text/placeholder` (#7e7469), `color/border/input` (#968b7f). They are raw hex values in the Semantic collection instead of aliases to `Déjà-vu / Palette`. Copied as hex in `theme.css`.
- **`color/rating/selected` aliases `color/action/secondary`**, a semantic token that is itself hardcoded (semantic → semantic → hex).
- **No Semantic FLOAT aliases the Layout collection:** for example `rating/gap` (4) should alias `Space/4` and `mobile/safe-area` (16) should alias `Space/16`. `radius/control` (16) is in Semantic but Layout has no matching `Radius/*` (only `Card` 24 and `Pill` 999).
- **Missing `CSS: --dv-…` descriptions** on: `color/rating/*`, `opacity/disabled`, `border/focus-width`, `border/pressed-width`, `radius/control`, `mobile/*`, `color/text/secondary`, `color/text/placeholder`, `color/border/input`, `rating/stroke/*`, `color/harmony/*`, `color/action/secondary`.
- **Name collision:** `color/action/secondary` (a colour) sits next to the group `color/action/secondary/default|hover`. In CSS this becomes `--dv-color-action-secondary` vs `--dv-color-action-secondary-default`, which is easy to confuse.
- **Mixed naming case:** the Layout collection uses `Space/4`, `Radius/Card` (capital letters); Palette and Semantic are lowercase.
- **Spelling:** `color/harmony/colour` (British) next to `color/...` (American).
- **Palette `warning` / `success` are aliases inside the primitive collection** (→ `yellow`, `green`). They behave like semantic tokens.
- **`opacity/disabled` is stored as 40** (percent) while every other value is in px. Converted to `0.4` in code.
- **Two focus widths:** `focus/width` (3) and `border/focus-width` (2). The effect style `focus/button` uses `focus/width`; it is unclear where `border/focus-width` should be used.
- **Two "type/*/tracking" tokens are 0 and only duplicate body values:** `type/form-label/tracking`, `type/control-endpoint/tracking`.

## Text styles

- **No font-weight variables:** weights (Medium 500, Regular 400, SemiBold 600) only live in the text styles. Added `--dv-font-weight-*` and `--dv-type-<style>-weight` in code.
- **`type/eyebrow` has `textCase: ORIGINAL`:** every eyebrow is typed in capitals by hand instead of using the style's text case (UPPER). Code should use `text-transform: uppercase`.
- **`type/form-label` and `type/control-endpoint` reuse other styles' variables** (`type/body/default/*`, `type/body/large/size`) instead of having their own size / line-height variables.

## Styles

- **Paint style `control/harmony-blend`** is a gradient from #ffdbaf (= `secondary-light`, not bound) to #d1ddff (no primitive at all). Its stops are not bound to variables.
- **Bottom navigation height (89px)** is not a variable; it comes from 8 + 64 + 16 padding plus 1px. Added `--dv-bottom-navigation-height` in code.

## Icons & logos

- **`icon/hanger` overflows its 24×24 frame** (exported at 26×24). Re-fitted to the 24px box (scale 0.9) in `img/icons/hanger.svg`.
- **`icon/params` and `icon/hint` export at 25×24** (content offset by 0.5px). Normalised to a 24×24 viewBox.
- **`icon/weather-cloudy` has a useless clip-path** (`clip0_8_3621`, filled `white`). Removed in code.
- **Icon strokes export as #282118** (`palette/black`) instead of a variable; normalised to `currentColor`. (The former 2px stroke on `params`, `hint`, `loading` is now 1.75 in Figma — fixed.)
- **Not on the Icons page (6:84):** star (rating), settings, season icons (spring/summer/autumn/winter), eye / eye-off (password toggle), language. Any icon drawn inside a component instead should be moved to the Icons page. The old files `star.svg`, `settings.svg`, `profile.svg`, `add.svg`, `seasons/*.svg` are kept because pages, CSS or the database still use them.
- **Logo naming:** `logo/dark` is filled with `primary-dark` (#95A3FD) and `logo/light` with `primary-light` (#B9CAF8). The names describe the colour, not the background they are meant for. The fills are raw hex, not bound to the palette.

## Components · tiles, ratings, outfit, weather, data

- **Empty rating heart colour disagrees with itself:** the `rating-heart` master (10:383) strokes the empty heart in `color/rating/outline` (#9B8580, "muted neutral" in the description), but every `item-rating` / `item-rating-compact` variant and screen (05, 06) overrides it with #E9A756 (= `rating/selected`). Code follows the screens: empty hearts use `--dv-color-rating-selected`; `--dv-color-rating-outline` is unused.
- **Rating heart strokes are raw hex** (#E9A756 / #9B8580) in the exported vectors, not bound to the rating variables.
- **`weather-summary` master ≠ its screen instances:** the master (14:979) has a subtle background, 16px padding and primary-coloured captions; on 04 and 08 the instance has no background, no padding and `text/secondary` captions. Code: plain row by default (screens), `.card` modifier for the master look.
- **`outfit-preview` rows are 172px in the master (14:835) but ~121px on screen 08** (instance fixed to 388px high). Code follows screen 08 (388px, 3 equal rows).
- **`starting-piece` thumbnail radius is 12px**, not bound to any radius variable (Layout has only Card 24, Pill 999, Semantic control 16).
- **`item-rating` description asks for a "Clear rating" control** (board 8:3748 note) that no variant or screen draws. Not implemented (score 1..5 is required by the back-end).
- **`distribution-bar` share width is a fixed px per variant** (share=38/16/24/12/10); real data needs a percentage. Code uses a native `<meter>`.
- **`wardrobe-summary` button (80:2176) uses the hanger icon in a layer named "Leading icon"** with a design-review annotation about the *reload* icon attached to it — the annotation is on the wrong node.
- **`season-option` icons are 20px** in every variant, but the weather icon descriptions say `--dv-icon-lg-size` (24px). Code uses 20px (`--dv-icon-md-size`).
- **`season-select` copy/semantics differ:** Figma descriptions mention "item seasons use native checkbox" / multiple seasons, but the app stores one season per item. Code uses single-choice radios only.
- **`wardrobe-filters` master (14:1382) ≠ screen 05 (45:1734):** the master has a "Catégories" card title and centred chips; the screen has no card/title and the count is right-aligned. Code follows screen 05 (title kept as the `<nav>` `aria-label`).
- **`category-chip` description says native button + `aria-pressed`**, but the wardrobe filter is navigation (`?category=`). Code uses links with `aria-current="page"`.
- **`wardrobe-empty` copy differs between master (14:1629 "Tout commence par une pièce.") and screen 04 ("Ajoutez votre première pièce.")**, and both use "vous". Code follows screen 04 with tu.
- **`harmony-range` / `color-picker` hard values:** rail 8px with 4px radius, hue track 12px/6px radius, SV area 12px radius and the 128px swatch are not bound to variables. The harmony gradient is raw hex (#ffdbaf → #d1ddff) in the component, not the `control/harmony-blend` style.
- **`color-picker` SV cursor shadow** is a raw 35% black drop shadow (no effect style). Code uses `color-mix()` on `--dv-color-border-default`.
- **`category-select` trigger border uses `color/surface/subtle`** (a surface colour) as its border colour, unlike other fields that use `color/border/input`.
- **`photo-upload` dropzone height (180px)** comes from the fixed 330px card height, not from a variable or content.

## Buttons, fields, chrome, status messages (phase 2 · A)

- **Board 8:3748 is named "Icon button library" but contains the item rating** (eyebrow text "02 / ITEM RATING", layer name "03 / MADE FOR THE PIECES YOU LOVE"). There is no icon-button master: `.dv-icon-button` (44px round, tertiary states) is built from the button tokens.
- **Button library eyebrow text says "01 / THE COMPLETE BUTTON LIBRARY"** but its layer is named "02 / …" (same number as the rating board's text).
- **Button "hard shadow" (right/bottom border 4px) has no variable**; code uses `--dv-space-4`. Pressed = 1px border on all sides.
- **Button loading state keeps the reload icon** in the matrix (8:3854), but the login/signup loading boxes show `icon/loading`. Code spins whatever icon the page renders while `aria-busy="true"`.
- **Design-review annotation about the reload icon is attached to the Authentication boxes frame (14:331) and the button matrix**, not to `icon/reload` itself.
- **Disabled opacity is exported as `calc(var(--dv-opacity-disabled-percent)/100)`** — the variable name does not match `opacity/disabled`.
- **Password visibility action text uses raw values** (DM Sans Medium 12/18, +0.1) instead of the `type/caption` style; width 60px is fixed.
- **Field height 52px is a raw value** (equals `control/lg-height` but is not bound).
- **Checkbox (consent) radius 4px and size 20px are raw values**; there is no checkbox component, only layers inside the signup box. Code: `.dv-checkbox` (radius `--dv-space-4`).
- **Auth boxes and fields use "vous"** ("Ravie de vous revoir.", "Vérifiez votre adresse e-mail.", "Votre mot de passe"). Code copy uses tu.
- **Top menu logo is `logo/dark` at 63.5×34.5** (half-pixel size). Code uses 64×35.
- **Status message has no Figma tokens for its tints:** surface opacities 7% / 16% / 18% / 60% and badge tints 19% / 58% / 60% are layer opacities; warning and information badges are flattened SVGs with raw hex (#EACE5B, #EDF2FF, #282118). Code uses `color-mix()` with the status tokens and two new icons `warning.svg` / `information.svg` (not on the Icons page 6:84).
- **Status message titles in Figma are English** ("Error", "Success"…) on a French UI. Code uses translated keys `status_*`.
- **Bottom navigation prop is `active=outfit`** while the tab label is "Tenues" (plural). Code key: `'outfits'`.
- **Language selector is built from `category-chip`**, whose description asks for `<button aria-pressed>`; language choice is navigation (`?lang=xx`). Code uses links with `aria-current="true"`.
- **09 · Mon compte page-introduction subtitle (email) uses `type/body/small` (14/22)**, while `.dv-page-heading` subtitles elsewhere use `type/caption` (12/18). Code keeps the component caption style.
- **09 · Mon compte tertiary buttons ("Se déconnecter", "Supprimer mon compte") override the label colour and drop the 16px inline padding**; the button component has no muted/destructive variant. Code: `account.css` sets the colour and lines the text up with a negative margin.
- **10 · Administration distribution-bar share is a fixed variant (`38|16|24|12|10`)** and percentages are typed text ("38 %"); code draws a `<meter>` from real data and rounds to whole percents.

## Screens 05 · Garde-robe / 06 · Ajouter une pièce (phase 3 · S3)

- **06 marks "Saison de préférence" as "Optionnel"**, but the back-end (`getSeasonInputErrors()`) requires a season 1–4 for every item. Code keeps the group required (spring checked by default) and hides the "Optionnel" hint.
- **05 page subtitle "5 pièces" uses `type/body/small` (14/22)** while the shared `.dv-page-heading` subtitle is `type/caption` (12/18), as on the other screens.
- **06 "Couleur" and "Préférence" titles use `type/form-label` (16/24 SemiBold)**; other form groups on the same screen ("Type de vêtement", "Saison de préférence", "Photo du vêtement") use `type/label` (14/20).
- **06 hint copy uses "vous"** ("Choisissez une photo nette, sur fond uni."). Code uses tu.

## Screens 01–03, 11, 12 (phase 3 · S1)

- **`11 · 404` (87:2001) has only "Retour à l'accueil"** in the node tree, while an older export of the screen also showed a tertiary "Revenir en arrière". Code follows the node (one action).
- **SVG export of the 403/404 illustrations (87:2036, 87:2017) includes frame backgrounds** (a #1E1E1E rect, the 390×844 canvas rect and the vignette shape). They were removed from `img/illustrations/*.svg`; the artwork itself is unchanged.
- **The design-review annotation about the reload icon sits on the welcome "Essayer la garde-robe démo" button** (39:851), which uses `icon/arrow-right`.
- **Eyebrow on 403/404 is `color/text/secondary`**, while `.dv-page-heading .eyebrow` (built from other screens) uses the primary text colour. `error.css` overrides it on those screens.
- **403/404 raw values:** vignette height 256px, message width 306px and illustration 302×228 are not bound to variables.
- **Screens 01 and 12 use "vous"** ("Plus de vous.", "Composez avec ce que vous avez.", "Essayez avec un autre compte."). Code copy uses tu.

## Screens 04 · Accueil vide / 07 · Composer une tenue / 08 · Votre tenue (phase 3 · S2)

- **07 "Composer ma tenue" leading icon is `icon/outfits`, but its design-review annotation talks about the reload icon** (arrowheads). Code uses `outfits` as drawn; the annotation belongs to `icon/reload` (08 "Une autre tenue").
- **07 season-select is in preference mode with no "Toutes les saisons" action** (only the adapted mode 14:1091 has it), so a chosen season cannot be cleared. Code adds a tertiary "Toutes saisons" button under the group (shown only when a season is checked).
- **04 greeting "Bonjour Camille" is a plain body/default text and 04 has no page heading**; code marks it up as the page `<h1>` (styled as body/default, secondary) for accessibility.
- **04 / 07 / 08 copy uses "vous"** ("Votre tenue", "Ajoutez votre première pièce.", "Pour composer vos premières tenues."). Code uses tu ("Ta tenue"…).
- **04 page body gap is 32px, 08 is 24px** for the same intro → main → actions structure.
