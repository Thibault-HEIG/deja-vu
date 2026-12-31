# figma.md — Writing in the Déjà-vu Figma file

Read this before **creating, moving or editing anything** in the Figma Design System (file key `TOn5CsKjnT1tFKFv4m8CqS`).
To go the other way (Figma → code), use the `figma-sync-*` skills in `.agent/skills/`.

## 1. Where things go

Every page has one job. Choose the page **before** drawing: a component is never created on a screen page, even temporarily.

| Page | Contains | Examples |
| :--- | :--- | :--- |
| `Welcome` | The original logo artwork | — |
| `Colors` | Palette swatches, token → CSS reference | — |
| `Fonts` | Type scale specimens | — |
| `Icons` | `icon/*` components, 24 × 24 | `icon/heart` |
| `Small components` | **One** control or **one** piece of information | buttons, fields, chips, tiles, ratings, status messages, logos |
| `Big components` | Blocks that **assemble** several small components, or a full-width part of a screen | modals, pickers, navigation bars, forms, banners, footers, e-mail blocks |
| `All pages` | Screens of the user journey **and all their states** (open modal, error, loading, demo) | `05 · Garde-robe`, `09 · Se déconnecter` |
| `Special screens` | Screens outside the user journey | e-mails, 403 / 404, administration |

**Small or big?** Ask in this order, and stop at the first yes:
1. Does it open above a screen, or span the full width of one (modal, menu, footer, banner)? → `Big components`
2. Does it belong only to e-mails? → `Big components`, board `E-mails`
3. Does it contain two or more small components that work together (several fields, several chips)? → `Big components`
4. Otherwise → `Small components`. An icon, or one helper inside a control (the "Afficher" link of `password-field`), does not make it big.

**A modal is two things:** its master goes in `Big components` (board `Dialogs`). The screen that shows it open goes in `All pages`, next to its parent screen, and uses an **instance**.

### Boards and sections

Nothing floats loose on a page. Add to the existing group that fits; create a new one only if none does.

- **`Small components`** — `Buttons · Déjà-vu` (usage guide, no component inside), `Component library · Buttons & ratings`, `Brand & text actions`, section `Compact controls, tiles & feedback`.
- **`Big components`** — `Mobile components · Navigation & account`, `· Outfit controls`, `· Outfit & pieces`, `· Wardrobe & capture`, `· Dialogs`, `· E-mails`, and `Component library · Mobile screen sections`.
- **`All pages`** — one section per part of the journey: `Accès`, `Accueil`, `Garde-robe`, `Ajouter & modifier`, `Composer une tenue`, `Ta tenue`, `Mon compte`, `Pages légales`.
- **`Special screens`** — sections `Administration`, `Erreurs`, `E-mails`.

In a component board, each component has its own frame: title (`type/heading/h2`), one-line description (`type/body/small`), then the component. In a screen section, the default screen comes first and its states follow on the same row, 80 px apart.

### Prototype links limit what can move

Figma prototype links only work **between frames of the same page**. Before moving a screen to another page, read its `reactions` and those pointing to it. This is why:
- password-reset and legal screens stay in `All pages`;
- e-mails carry no prototype link;
- `10 · Administration · Destination du prototype` exists in `All pages` as the target of the administrator link. The reference is `10 · Administration` in `Special screens`: **edit both together**.

## 2. No hardcoded values

A hardcoded value keeps its old look when the token changes, and the code sync cannot name it. Bind **every** value below.

| Property | Bind to |
| :--- | :--- |
| Fill, stroke | `color/*` from `Semantic`. Use `Palette` directly only when no semantic color fits. |
| Text | A `type/*` text style (it sets font, size, line height and tracking at once) |
| Padding, gap | `Space/*`, or `mobile/safe-area` for the side margins of a screen |
| Corner radius | `radius/control`, `Radius/Card`, `Radius/Pill`; `Space/4` or `Space/8` for small corners |
| Stroke weight | `border/width`, `border/pressed-width`, `border/focus-width`, `focus/width` |
| Control and icon size | `control/*/height`, `icon/*/size`, `rating/target` |
| Screen / content width | `mobile/navigation-width` (390), `mobile/content-width` (343) |
| Icon, logo, button, any existing block | An **instance** of the component, never a redrawn or detached copy |

- **No token matches?** Use the closest one if the difference is not visible. Otherwise **ask** before creating a token: a new token must also be added to `app/public/css/theme.css` (skill `figma-sync-tokens`).
- **Centering content:** center the children of `Page body`, set their width to `mobile/content-width`, and use `mobile/safe-area` as side padding. Never compute a margin such as `23.5`.
- **Allowed raw values:** vector artwork (logos, illustrations), photos, the hue and saturation gradients of `color-picker`, and the sample color shown in it.
- **Known gaps, waiting for a decision** (do not copy them): radius 19 on the focus ring of `garment-tile`, radius 12 on the thumbnail of `starting-piece`, bottom padding 3 in `color-picker`, gap 18 and line height 22 in `email-step`, signature at 22 px in `E-mail · Bienvenue`.

## 3. Naming

- **Components:** English kebab-case, same name as the CSS class without `dv-` (`confirm-dialog` → `.dv-confirm-dialog`). Existing exceptions, where the class named in the Figma description may not exist in the code:

  | Figma | Code |
  | :--- | :--- |
  | `text-field` | `.dv-field` |
  | `password-visibility-action` | `.dv-password-toggle` |
  | `login-box`, `create-account-box` | `.dv-auth-box` |
  | `button-tertiary` | `.dv-button.tertiary` |
  | `navigation-tab` | `a` inside `.dv-bottom-navigation` |
  | `piece-picker-tile` | `.piece` inside `.dv-piece-picker` |
  | `status-message-list` | `.dv-status-message` with several messages |
- **Variants:** lowercase English, `property=value` (`state=default`, `size=md`). Never `État=…` or `Property 1=…`.
- **Screens:** `NN · Écran · État` in French, with ` · ` as the only separator (`06 · Ajouter une pièce · Aide couleur`). A state keeps the number of its screen. E-mails: `E-mail · Sujet`.
- **Description:** every component has one: CSS class, properties, and the PHP partial that renders it.

Never rename an existing variant property, screen or component without searching the repo for its old name first (`grep -rn`): the code comments cite Figma names and node IDs.

## 4. Workflow

1. **Search first.** List the components of the target page. If one exists, add a variant to it instead of creating a lookalike.
2. **Save a version** (`save_file_version`) before moving, renaming or deleting several things.
3. **Build bottom-up:** token → small component → big component → screen. A screen contains instances and layout frames only.
4. **Move, never copy then delete.** Moving a master keeps its ID, so its instances and the IDs cited in the code still work.
5. **Never delete** a screen or component without asking.

## 5. Before you finish

- [ ] The new element is on the right page (§1), inside a board or section, without overlapping anything.
- [ ] No component master sits in `All pages` or `Special screens`.
- [ ] The script below returns nothing on the pages you edited, apart from the allowed values and known gaps of §2.
- [ ] Prototype links still point to a screen of the same page.
- [ ] You looked at a screenshot of the result.

```js
// Read-only, for use_figma. Run it once per edited page: replace PAGE_ID.
// Lists masters on a screen page, and values that are not bound to a token.
const page = await figma.getNodeByIdAsync('PAGE_ID');
await figma.setCurrentPageAsync(page);

const isScreenPage = ['All pages', 'Special screens'].includes(page.name);
const problems = [];

function checkNode(node) {
  const bound = node.boundVariables || {};
  const report = (what) => problems.push(`${node.id} "${node.name}": ${what}`);
  const isComponentSet = node.type === 'COMPONENT_SET';
  const isContainer = isComponentSet || node.type === 'SECTION'; // their default outline is drawn by Figma

  if (isScreenPage && (isComponentSet || node.type === 'COMPONENT')) report('component master on a screen page');

  // Vector artwork (logos, illustrations) keeps its own colors.
  if (!isContainer && node.type !== 'VECTOR') {
    for (const property of ['fills', 'strokes']) {
      const styleId = property === 'fills' ? node.fillStyleId : node.strokeStyleId;
      if (!Array.isArray(node[property]) || styleId) continue;
      for (const paint of node[property]) {
        const isBound = paint.boundVariables && paint.boundVariables.color;
        if (paint.type === 'SOLID' && paint.visible !== false && !isBound) report(`raw color in ${property}`);
      }
    }
    if (node.type === 'TEXT' && !node.textStyleId && !bound.fontSize) report('text without a type/* style');
    if (node.topLeftRadius && !bound.topLeftRadius) report(`raw radius ${node.topLeftRadius}`);
  }

  if (node.layoutMode && node.layoutMode !== 'NONE') {
    for (const property of ['paddingTop', 'paddingRight', 'paddingBottom', 'paddingLeft', 'itemSpacing']) {
      const isAutomaticGap = property === 'itemSpacing' && node.primaryAxisAlignItems === 'SPACE_BETWEEN';
      if (node[property] && !bound[property] && !isAutomaticGap) report(`raw ${property} ${node[property]}`);
    }
  }

  // An instance is checked through its master.
  if (node.children && node.type !== 'INSTANCE') node.children.forEach(checkNode);
}

page.children.forEach(checkNode);
return { count: problems.length, problems: problems.slice(0, 100) };
```
