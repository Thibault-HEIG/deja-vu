# AGENTS.md — Déjà-vu (`clothes-match`)

> Authoritative guide for understanding, extending, and preserving code quality in **Déjà-vu**.

---

## 1. Project Overview

- **Project name:** **Déjà-vu** (production site: `https://deja-vu.nouveau-souffle.ch/`)
- **Academic context:** HEIG-VD — *Programmation Serveur 2 (ProgServ2)*, created by **Thibault Moret** and **Loana Babey**.
- **Goal:** A digital wardrobe web app where users photograph and catalog their clothes (with automatic background removal) and compose harmonious daily outfits using a weighted color-and-season matching algorithm.
- **Brand & product positioning:** **Déjà-vu is NOT an AI tool.** It pairs items using a weighted scoring algorithm and an offline-trained color harmony curve. Never use AI-hype vocabulary (*AI*, *generate*, *smart*, *agent*, *prompt*, *model*, *magic*) in user-facing copy; use everyday styling verbs (*create*, *compose*, *pick* / *créer*, *composer*, *choisir*).

---

## 2. Tech Stack & Environment

### Core Technologies
- **Back-end:** **PHP 8.5** on **Apache** (`compose.yaml`). Vanilla PHP only — **no framework, no Composer**.
- **Database:** **MariaDB 12** (`clothes_match` schema) accessed via a singleton `PDO` connection (`app/src/Database.php`) with prepared statements.
- **Front-end:** Server-rendered **HTML5**, vanilla **CSS3** (native CSS nesting + `--dv-*` custom properties in `app/public/css/theme.css`, Google Fonts CDN for `Cormorant Garamond` and `DM Sans`), and vanilla **JavaScript** — **no npm, no bundler, no frontend frameworks**. Mobile-only (`390px` design reference; desktop responsiveness skipped).
- **External API:** **ClearBackdrop** (`https://clearbackdrop.com/api/v1/remove-background`), called via a server-side PHP cURL proxy (`app/public/api/removeBackground.php`) to isolate clothing photos onto transparent PNGs.
- **Color Harmony Engine:** A **linear (ridge regression) model** trained offline in Python (`app/src/algorithm/pipeline.ipynb` from `app/data/ratings.csv`), exported as 8 weights and a scaler to `app/src/algorithm/model.json`, and evaluated at runtime in pure PHP (`app/src/algorithm/ColorModel.php`) over 8 symmetric features computed in OKLab, a perceptual color space (`Color::toOklab()`). The OKLab constants and feature formulas exist in both the notebook and PHP and must stay identical.

### Local Docker Stack (`compose.yaml`)
Start all local services with `docker compose up`:

| Service | Container / Image | Port / URL | Purpose |
| :--- | :--- | :--- | :--- |
| `apache` | `php:8.5-apache` + `pdo_mysql` | `http://localhost:8080/app/public/index.php` | Serves PHP pages (`DocumentRoot` is `/var/www/html`, mapped to repo root) |
| `mariadb` | `mariadb:12` | `3306` | Relational database (`clothes_match`) |
| `phpmyadmin` | `phpmyadmin/phpmyadmin:5` | `http://localhost:9090` | Web UI for MariaDB (`PMA_HOST=mariadb`) |
| `mailpit` | `axllent/mailpit:v1.30` | `http://localhost:8025` (SMTP `1025`) | Local SMTP catch-all for testing emails |

### Environment Variables (`.env`)
Never hardcode secrets or commit `.env` / `.env.prod`. Apache receives `.env` via `env_file` in `compose.yaml`:
- `DB_HOST` (`mariadb` inside Docker)
- `DB_PORT` (`3306`)
- `DB_NAME` (`clothes_match`)
- `DB_USER`
- `DB_PASSWORD`
- `BG_REMOVER_API` (ClearBackdrop API key used by `app/public/api/removeBackground.php`)
- `APP_ENV` (`dev` locally; picks the fallback of `APP_URL` in `app/src/emails/Email.php`)
- `APP_URL` (public URL of `app/public/`, **with trailing slash**: `http://localhost:8080/app/public/` locally, `https://deja-vu.nouveau-souffle.ch/` in production). Every link and the logo in emails start with it; never build those links from `$_SERVER['HTTP_HOST']`, which the browser controls.
- `MAIL_HOST`, `MAIL_PORT` (`mailpit` / `1025` locally; Infomaniak SMTP over SSL, port `465`, in production)
- `MAIL_AUTHENTICATION` (`false` for Mailpit; `true` also turns on SSL encryption in `EmailManager`)
- `MAIL_USERNAME`, `MAIL_PASSWORD` (SMTP account, only read when `MAIL_AUTHENTICATION` is `true`)
- `FROM_EMAIL` (sender address; falls back to `no-reply@mailpit.localhost`)
- `FROM_NAME` (defined in `.env.prod` but not read yet: `EmailManager` always uses `Déjà-vu`)

### Deployment
- GitHub Actions (`.github/workflows/deploy.yml`) deploys automatically via FTPS (`SamKirkland/FTP-Deploy-Action@v4.3.5`) to Infomaniak (`sites/deja-vu.nouveau-souffle.ch/`) on push to `main`, excluding repo metadata, docs, and local dev folders.

---

## 3. Repository Architecture & File Map

See `app/README.md`

## 4. Code Style & Beginner-Friendly Syntax Guidelines

Preserving clarity for HEIG-VD students is a **top priority**. Write explicit, straightforward, well-commented code rather than terse abstractions or advanced syntax tricks. Avoid oververifying everything or catching every possible edge case, focus on readability first while ensuring security best practises.

### A. PHP Conventions
- **No namespaces or Composer:** At the top of the file, `require_once __DIR__ . '/...'` only what is not a class (`autoLoader.php`, `renderer.php`, `constants.php`). `app/src/autoLoader.php` then finds every class of `app/src/` by its file name, so one class per file, with the same name.
- **Explicit class properties, constructors, and getters:** Declare typed `private` properties on separate lines, assign them manually in `__construct()`, and write explicit getter methods. **Do not** use PHP 8 constructor property promotion. Mark interface implementations with `#[Override]`.
- **Classic, linear control flow:** Prefer readable `foreach` and standard `for ($i = 0; $i < count($arr); $i++)` loops over chained `array_map()` / `array_filter()` or arrow functions (`fn($x) => ...`). For `usort()`, write a standard anonymous `function ($a, $b) { ... }`.
- **Explicit PDO queries:** Always use `$this->pdo->prepare(...)` with named placeholders (`:user_id`, `:category`), and manually hydrate model entities (`new Item(...)`, `new Season(...)`, `new Color(...)`).
- **Controller/view separation in public pages:** Put all `require_once`, repository calls, and `POST` handling above `?>`. Inside the HTML below, keep logic to simple `foreach` loops and `if` blocks, always escape output with `<?= htmlspecialchars(...) ?>`, and use `render('head', [...])` and `render('footer')` for shared partials.
- **Shared static classes, never re-implemented in a page:** `Auth` (`verifyUser()`, `verifyAdmin()`, `login()`, `logout()`, `isDemo()`), `InputValidator` (form checks) and `Translator::setAndGetTranslations()` (fills `$t`). A page is closed to the shared demo account unless it calls `Auth::verifyUser(allowDemo: true)`.
- **Errors shown to users are translation keys, never text:** validators and `catch` blocks add keys such as `'err_rate'` to `$errors`, and `(new Message('error', $errors, 'form_has_errors'))->display()` translates and shows them.
- **Error handling:** pick the tool by situation:

  | Situation | Tool |
  | :--- | :--- |
  | Invalid user input | `InputValidator` returns a list of keys, checked **before** creating any `Color`, `Season` or `Item` (their constructors throw) |
  | Nothing found | Return `null` or `[]` (`getByEmail()` without a match is a normal answer) |
  | An operation failed | `throw` an exception with a short English message for the log. Never return `false` or `''` |
  | A form writes something (insert, update, delete, photo, email) | `try / catch (Exception $exception)` **in the page**: `error_log($exception)`, then add a key to `$errors` if the user needs to know |
  | Nobody caught it (e.g. the database is down on page load) | `app/src/errorHandler.php` logs it and shows `500.php` |

  - Classes of `app/src/` throw and never catch: only the page knows how to react.
  - Never show `$exception->getMessage()` to users: the `catch` chooses the key. If the user can't act on the problem, use `'err_unknown'`.
- **Keep constants centralized:** Put shared thresholds, HSV `LIMITS`, allowed MIME types, and algorithm weights in `app/src/constants.php`.

### B. JavaScript Conventions
- **Plain, readable scripts:** Self-contained `.js` files per interactive page (`addItem.js`, `colorPicker.js`, `generateOutfit.js`) plus small progressive-enhancement UI scripts when shared across pages (`itemRating.js`, `passwordToggle.js`, `buttonLoading.js`, `confirmDialog.js`, `hint.js`), loaded at the bottom of `<body>` with `<script src="js/..."></script>`. **No ES modules (`import`/`export`), no JS classes, no frameworks, no build step.**
- **Numbered overview header:** Start each script with a JSDoc comment explaining the user flow in numbered steps (`1.`, `2.`, `3.`, ...).
- **DOM references at the top:** Group all `const` DOM lookups at the top of the file using `document.getElementById` or `document.querySelector` / `document.querySelectorAll`, with short comments describing each element.
- **Named functions and readable event listeners:** Prefer clear `function myAction() { ... }` declarations and `addEventListener('click', function (event) { ... })` handlers. Briefly explain non-obvious browser APIs in comments (e.g., `event.target`, `dataset`, `setPointerCapture`, `DataTransfer`, `canvas`) so intermediate learners understand *why* it works.
- **No hardcoded UI strings in JS:** Read translated strings from `data-*` attributes rendered by PHP (e.g., `photoStatus.dataset.loading`, `trigger.dataset.labelSelected`).
- **State via 3-tier semantics:** Prefer native DOM/ARIA attributes (`disabled`, `aria-pressed`, `aria-invalid`, `aria-busy`, `aria-expanded`, `hidden`), and use classes or `data-*` attributes (`classList.add('open')`, `element.dataset.state = 'loading'`) only for custom UI states — never mutate inline CSS styles for state. Only exception: values computed at runtime, like the picked color and cursor position in `colorPicker.js`.
- **Document every `fetch()` / API call:** Document endpoint, HTTP method, parameters, expected JSON response, and error fallback behavior.

### C. CSS Conventions
- **No inline CSS or `<style>` tags:** All styling lives in `app/public/css/` and is imported through `app/public/css/styles.css`.
- **Design tokens (`app/public/css/theme.css`):** Overwritten from Figma using `--dv-*` custom properties (Layer 1 primitives + Layer 2 semantic aliases). Never redeclare tokens in component or page CSS files.
- **Two-layer component vs. page CSS:**
  - `app/public/css/components.css` defines reusable design-system components using explicit `.dv-*` root classes (`.dv-button`, `.dv-field`, `.dv-garment-tile`, etc.) with native CSS nesting for children and structural modifiers (`.primary`, `.md`, `.open`).
  - Page CSS files (`index.css`, `addItem.css`, `generateOutfit.css`, `account.css`, etc.) own **only page-level layout** and screen-specific sections, targeting semantic elements scoped inside their parent section.
- **3-tier state styling:** Style interactive states with native pseudo-classes (`:hover`, `:active`, `:focus-visible`, `:disabled`) and semantic attributes (`&[aria-current="true"]`, `&[aria-pressed="true"]`, `&[aria-invalid="true"]`, `&[aria-busy="true"]`) instead of `.is-*` classes; reserve classes/`data-state` for structural variants or custom async states (`&[data-state="loading"]`, `&.open`).
- **Mobile-only layout & footer clearance:** Target Figma's `390px` mobile frame (`343px` content reference) and skip desktop responsiveness. Keep `footer.php` at the bottom of every page (except `forgotPassword.php` and `resetPassword.php`, which have none in Figma). `theme.css` already keeps it clear of the fixed `bottom-navigation`: render the navigation right before the footer.

---

## 5. Working Rules

- **Keep scope tight:** Only modify files directly related to the task. Do not change `modele-de-donnees/schema.sql`, `.github/workflows/deploy.yml` or `compose.yaml`, and do not delete files, unless explicitly requested.
- **Always ask before making a change to the back-end**. Developers must understand 100% of the back-end PHP code.
- **Before writing in Figma** (new component, new screen, any edit), read `.agent/figma.md`: which page each thing goes on, naming, and no hardcoded values.
- **Figma is the source of truth** for design. If you find contradictions or you are unsure of what to do, just ask. Or simply mention the choice you made if you're confident enough.
- **Comments describe the code as it is, never its history.** Before writing a comment, ask: would it make sense to someone reading this file for the first time, who never saw the previous version or the bug? If not, delete it. The *what changed and why* belongs in the commit message, not the code.

## 6. Definition of Done

A task is done only when every box applies. If one can't be met or checked, say which one and why in your final report.

- [ ] **Beginner-friendly:** follows §4. No new dependency (PHP/JS library, CDN script, external API) unless the user asked for it. PHPMailer, Google Fonts and ClearBackdrop are the allowed exceptions.
- [ ] **No inline CSS/JS:** no `style="..."`, `<style>`, inline `<script>` or `on*=""` handlers. Code lives in `app/public/css/` and `app/public/js/`.
- [ ] **PHP compiles:** `php -l <file>` passes for every edited `.php` file.
- [ ] **Everything translated:** no hardcoded user-facing text, including page `<title>`, labels, errors, JS messages (via `data-*`), `alt` / `aria-label` / `placeholder`, and emails. Rules and parity check in `app/src/i18n/AGENTS.md` (the check must exit `0`).
- [ ] **Secure:** output escaped with `htmlspecialchars()`, SQL uses prepared statements, no secrets in code.
- [ ] **Visually checked:** if Docker is running, the page is opened at 390px width, matches Figma, and has no JS console errors. If it isn't running, say so.
- [ ] **In scope:** only related files changed (§5), and back-end changes were approved first.
- [ ] **Docs current:** `app/README.md` is updated if the architecture or DB schema changed.
