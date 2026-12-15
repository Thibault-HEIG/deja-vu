# Figma Design System — Bugs & Inconsistencies Report

Audit of Figma file `TOn5CsKjnT1tFKFv4m8CqS` (_déjà-vu - Design System_),
covering pages `Welcome` (`6:42`), `Colors` (`0:1`), `Typographies` (`6:87`),
`Icons` (`6:84`), `Buttons` (`6:86`), and `Components` (`6:85`).

---

## 1. Tokens, Variables & Styles

1. **All 111 variables use `ALL_SCOPES` (`Palette`, `Layout`, `Semantic`)**
   - Every variable in `Déjà-vu / Palette` (`14`), `Déjà-vu / Layout` (`12`),
     and `Déjà-vu / Semantic` (`85`) has `scopes: ["ALL_SCOPES"]`.
   - **Impact:** Spacing, radius, text colors, and surface fills pollute every
     Figma property picker instead of being scoped (`FRAME_FILL`, `TEXT_FILL`,
     `GAP`, `CORNER_RADIUS`, etc.).

2. **Token naming drift between Variables and Component Descriptions**
   - Variables use slash notation (`Radius/Pill`, `icon/lg/size`,
     `color/rating/selected`).
   - Component descriptions reference CSS custom properties with a `--dv-`
     prefix that does not exist as a documented mapping table in Figma:
     - `button` (`8:4058`): `--dv-radius-pill`, `--dv-icon-lg-size`
     - `item-rating` (`10:952`) & `item-rating-compact` (`14:1808`):
       `--dv-color-rating-selected`

3. **`Typographies` board count mismatch & missing specimen entries (`6:87`)**
   - The board footer text states `11 reusable text styles / 01`, whereas the
     file actually defines **13** local text styles.
   - `type/form-label` (`DM Sans SemiBold 16/24`) and `type/control-endpoint`
     (`DM Sans SemiBold 18/24`) exist in local styles and are missing from the
     `02 / THE TYPE SCALE` showcase; neither binds `letterSpacing` to a
     variable.

4. **Unbound text style inside `season-select` (`14:1207`)**
   - The `"Optionnel"` text node in `mode=preference, selection=none` and
     `mode=preference, selection=winter` uses raw `DM Sans Medium 12` instead of
     a bound local text style (`type/caption`).

---

## 2. Icons (`6:84`)

5. **Inconsistent stroke weights (`2px` instead of `1.75px`)**
   - `icon/stroke` is `1.75`, and all icon descriptions specify
     `outline stroke1.75px`, but 3 icons use `strokeWeight: 2` with no variable
     binding on `strokeWeight`:
     - `icon/params` (`8:3651`)
     - `icon/hint` (`49:2760`)
     - `icon/loading` (`49:2777`)

6. **Copy-pasted component descriptions**
   - `icon/arrow-left` (`49:2745`), `icon/hint` (`49:2760`), and `icon/loading`
     (`49:2777`) all start with `SVG icon/arrow-right.`.
   - `icon/params` (`8:3651`) starts with `SVG icon/filter.`.

7. **Mismatched specimen wrapper names on the `Icons` board**
   - `icon/weather-sunny` (`8:3609`) sits inside `T-shirt specimen`
   - `icon/reload` (`8:3617`) sits inside `Sparkles specimen`
   - `icon/weather-cloudy` (`8:3621`) sits inside `Shuffle specimen`
   - `icon/weather-rainy` (`8:3663`) sits inside `Calendar specimen`
   - `icon/weather-snowy` (`8:3684`) sits inside `Wardrobe specimen`

---

## 3. Components (`6:85` & `6:86`)

9. **`season-select` (`14:1207`) description vs. actual variant properties**
   - Description states:
     `Props mode=single|multiple; selection=none|winter|spring|summer|autumn|spring-summer.`
   - Actual Figma variant properties are `mode=["preference","adapted"]` and
     `selection=["none","winter","spring"]` (`summer`, `autumn`, and
     `spring-summer` are missing, and `mode` uses different enum values).

10. **`color-picker` (`14:1372`) has an unused `colorName` property & missing
    CSS class spec**
    - Declares component property `colorName#14:133`
      (`defaultValue: "Bleu doux"`), yet no text layer inside so delete it.
      either `state=closed` or `state=open` binds or renders `colorName`.
    - Description omits a `.dv-*` CSS class name.

11. **`top-menu` (`45:1703`) height mismatch (`56px` vs. `76px`)**
    - Description states `"Compact 390×56 top menu"`, while all variants and
      screen instances render at `390×76`. Change the description to 76.

12. **`garment-tile/*` duplicated into 5 identical single-variant component
    sets**
    - `garment-tile/top` (`14:776`), `garment-tile/jacket` (`14:790`),
      `garment-tile/bottom` (`14:804`), `garment-tile/accessory` (`14:818`), and
      `garment-tile/shoes` (`14:832`) are 5 separate component sets with
      identical layout and only 1 variant (`state=filled`). They should be one
      `garment-tile` component set (or have a `category` property if needed).

13. **Missing `.dv-*` CSS class names in component descriptions**
    - 7 component sets omit a `CSS .dv-*` declaration in `description`:
      `starting-piece` (`14:936`), `season-select` (`14:1207`), `harmony-range`
      (`14:1320`), `color-picker` (`14:1372`), `password-visibility-action`
      (`45:1630`), `top-menu` (`45:1703`), and `language-select` (`72:1547`).

14. **`button` (`8:4058`) and `item-rating` (`10:952`) organization & default
    size**
    - Both sit on the `Buttons` page (`6:86`) instead of `Components` (`6:85`).
    - `button` defaults to `size=sm` (`36px` height), which violates the
      system's own `44px` minimum mobile touch-target rule documented on the
      component boards (the description acknowledges this by saying
      `"library default variant is sm, so set size explicitly"`).

15. **`language-select` (`72:1547`) is unorganized on the canvas**
    - Placed loosely at `(1360, 3340)` on `Components` outside any documentation
      board (`Mobile components · ...` or `Brand & compact navigation`).

---

## 4. Screens, Copy & Coverage Gaps (`6:85`)

17. **Board specification vs. canvas contents (`14:326`)**
    - The component board header says
      `"No desktop layouts or assembled screens"`, yet `Components` contains 10
      assembled mobile screens (`39:613`–`39:775`) and 10 loading screens
      (`39:1544`–`39:2415`).

18. **Uncomponentized screen sections**
    - Screen `01 · Bienvenue`: `Example wardrobe` is a raw frame.
    - Screen `09 · Mon compte`: `Wardrobe summary` is a raw frame (uses stats
      styling with no component definition).
    - Screen `10 · Administration`: `Activity overview` and
      `Inventory distribution` are raw frames (no metric card or distribution
      bar component exists).

19. **Missing interactive flows / screens needed by the app**
    - Seed-item picker modal (`generateOutfit.php` `.popup-overlay`)
    - Item detail / edit / delete screen or modal (referenced by `garment-tile`
      description: _"A wardrobe card may open item details as one large
      target"_)
    - Logout confirmation modal
    - Form error banner / validation summary (used across PHP forms via
      `displayErrors()`)
    - `403` Forbidden error screen (`403.php`)
    - Footer (`footer.php`) and desktop layouts (intentionally excluded per
      mobile-only scope)
