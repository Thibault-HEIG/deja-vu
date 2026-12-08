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
- **Front-end:** Server-rendered **HTML5**, vanilla **CSS3** (native CSS nesting + CSS custom properties in `app/public/css/theme.css`), and vanilla **JavaScript** — **no npm, no bundler, no frontend frameworks**.
- **External API:** **ClearBackdrop** (`https://clearbackdrop.com/api/v1/remove-background`), called via a server-side PHP cURL proxy (`app/public/api/removeBackground.php`) to isolate clothing photos onto transparent PNGs.
- **Color Harmony Engine:** An **RBF Kernel Ridge Regression** model trained offline in Python (`app/src/algorithm/pipeline.ipynb` from `app/data/ratings.csv`), exported as weights/support vectors to `app/src/algorithm/model.json`, and evaluated at runtime in pure PHP (`app/src/algorithm/ColorModel.php`) over 15 symmetric HSV features and a softplus neutral-color boundary (`Color::isNeutral()`).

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

### Deployment
- GitHub Actions (`.github/workflows/deploy.yml`) deploys automatically via FTPS (`SamKirkland/FTP-Deploy-Action@v4.3.5`) to Infomaniak (`sites/deja-vu.nouveau-souffle.ch/`) on push to `main`, excluding repo metadata, docs, and local dev folders.

---

## 3. Repository Architecture & File Map

```text
clothes-match/
├── compose.yaml                        # Docker Compose stack (Apache+PHP 8.5, MariaDB 12, phpMyAdmin, Mailpit)
├── links.md                            # Link to Figma mockup and MCD/MLD references
├── plan/
│   └── cahier-des-charges.md           # Old project specifications & feature priorities (MVP 1/2/3)
├── modele-de-donnees/
│   ├── schema.sql                      # DDL for seasons, users, clothes, results
│   ├── MCD.drawio.png                  # Conceptual data model
│   └── MLD.drawio.png                  # Logical data model
├── .github/workflows/deploy.yml        # Automated FTPS deployment on push to main
└── app/
    ├── README.md                       # Architecture overview & production URL
    ├── data/
    │   ├── synthetic-data.sql          # Seed script (4 seasons, sample users, 17 items, 4 outfits)
    │   └── ratings.csv                 # Color-pair harmony ratings used to train model.json
    ├── public/                         # Web root — directly accessible over HTTP
    │   ├── index.php                   # Home page: displays latest outfit + reroll button
    │   ├── wardrobe.php                # Wardrobe grid with category filters & star ratings
    │   ├── addItem.php                 # Form to add a clothing item (photo + HSV picker + metadata)
    │   ├── generateOutfit.php          # Form to configure harmony slider, target season & seed item popup
    │   ├── api/
    │   │   ├── removeBackground.php    # cURL proxy to ClearBackdrop API
    │   │   └── ClearDropAPI.md         # Background-removal documentation
    │   ├── components/
    │   │   ├── head.php                # Shared <head> partial (meta + css/styles.css + title)
    │   │   └── footer.php              # Shared <footer> partial
    │   ├── css/
    │   │   ├── styles.css              # Entry point importing reset, theme, index, addItem, generateOutfit
    │   │   ├── reset.css               # Global reset
    │   │   ├── theme.css               # Brand design tokens (:root variables), shared body & footer styles
    │   │   ├── index.css               # Styles for index.php and wardrobe.php
    │   │   ├── addItem.css             # Form styles for addItem.php
    │   │   ├── generateOutfit.css      # Seed trigger & wardrobe picker popup styles for generateOutfit.php
    │   │   └── colorPicker.css         # Styles for the custom HSV canvas picker
    │   ├── js/
    │   │   ├── addItem.js              # Client-side resize + eager background-removal fetch + preview
    │   │   ├── colorPicker.js          # Canvas-based HSV square + hue slider + hidden inputs sync
    │   │   └── generateOutfit.js       # Wardrobe picker popup modal logic
    │   └── img/
    │       ├── logo_light.svg / logo_dark.svg
    │       ├── icons/                  # SVG icons (hanger, add, stars, seasons)
    │       ├── tmp/                    # Temporary background-removed PNGs before form submit
    │       └── uploads/                # Final item photos: <user_secret_token>/item_<id>.<ext>
    └── src/                            # Back-end logic — not a web entry point
        ├── Database.php                # Singleton PDO wrapper reading DB_* env vars
        ├── constants.php               # Language list, HSV LIMITS, ALLOWED_IMAGE_TYPES, algorithm constants
        ├── renderer.php                # render($component, $data) helper using extract(..., EXTR_SKIP)
        ├── databaseSecurity.php        # Form input validation helpers (image, category, season, HSV, rate)
        ├── utilsFunctions.php          # Error handler, login verifier, auto class loader
        ├── models/
        │   ├── Color.php               # HSV color value object + isNeutral() softplus curve
        │   ├── Season.php              # Season entity (id 1..4, name, avgTemperature, iconUrl)
        │   ├── Item.php                # Clothing item entity (id, category, color, season, user_rate, img_url)
        │   ├── Outfit.php              # Outfit entity (top, bottom, shoes, optional jacket/accessory + metadata)
        │   └── User.php                # User entity (id, name, email, password, secretToken, role)
        ├── repositories/
        │   ├── Repository.php          # Abstract base repository holding protected PDO $pdo
        │   ├── IGet.php / IDelete.php  # Minimal CRUD interfaces
        │   ├── ItemRepository.php      # Item queries, insert, and moveToActualImgPath()
        │   ├── OutfitRepository.php    # Outfit insert, getById, and getLatestOutfitByUserId()
        │   ├── SeasonRepository.php    # Season queries and getMaxTemperatureDifference()
        │   └── UserRepository.php      # User lookup and secret_token retrieval
        ├── algorithm/
        │   ├── OutfitGenerator.php     # Core outfit selection engine
        │   ├── ColorModel.php          # Pure-PHP RBF Kernel Ridge Regression evaluator
        │   ├── model.json              # Exported scaler + dual_coef + X_fit support vectors
        │   └── pipeline.ipynb          # Python training notebook for model.json
        └── i18n/
            ├── AGENTS.md               # Mandatory rules for translation files
            ├── translationsLoader.php  # Reads ?lang= / language cookie and returns translation array
            └── languages/
                ├── fr.php              # Default language (French)
                ├── en.php              # English
                └── de.php              # German
```

### Database Schema (`modele-de-donnees/schema.sql`)
- `seasons`: `id` (`1`–`4`), `name`, `avg_temperature`, `icon_url`
- `users`: `id`, `name`, `email` (unique), `password`, `secret_token` (32-char unique token used as the user's upload folder name), `role`
- `clothes`: `id`, `img_url`, `category` (`top`, `bottom`, `shoes`, `jacket`, `accessory`), `season_id`, `hue` (`0`–`360`), `saturation`, `brightness`, `user_rate` (`1`–`5`), `user_id`
- `results`: `id`, `id_top`, `id_bottom`, `id_shoes`, `id_jacket` (nullable), `id_accessory` (nullable), `timestamp`, `season_harmony` (`0`–`1`, where `color_harmony = 1 - season_harmony`), `seed_item_id` (nullable), `season_wish_id` (nullable)

---

## 4. Code Style & Beginner-Friendly Syntax Guidelines

Preserving clarity for HEIG-VD students is a **top priority**. Write explicit, straightforward, well-commented code rather than terse abstractions or advanced syntax tricks. Avoid oververifying everything or catching every possible edge case, focus on readability first while ensuring security best practises.

### A. PHP Conventions
- **No namespaces or Composer:** Load dependencies explicitly at the top of the file with `require_once __DIR__ . '/...'` and use the auto-loader for classes.
- **Explicit class properties, constructors, and getters:** Declare typed `private` properties on separate lines, assign them manually in `__construct()`, and write explicit getter methods. **Do not** use PHP 8 constructor property promotion. Mark interface implementations with `#[Override]`.
- **Classic, linear control flow:** Prefer readable `foreach` and standard `for ($i = 0; $i < count($arr); $i++)` loops over chained `array_map()` / `array_filter()` or arrow functions (`fn($x) => ...`). For `usort()`, write a standard anonymous `function ($a, $b) { ... }`.
- **Explicit PDO queries:** Always use `$this->pdo->prepare(...)` with named placeholders (`:user_id`, `:category`), wrap database calls in `try / catch (PDOException $exception)`, and manually hydrate model entities (`new Item(...)`, `new Season(...)`, `new Color(...)`).
- **Controller/view separation in public pages:** Put all `require_once`, repository calls, and `POST` handling above `?>`. Inside the HTML below, keep logic to simple `foreach` loops and `if` blocks, always escape output with `<?= htmlspecialchars(...) ?>`, and use `render('head', [...])` and `render('footer')` for shared partials.
- **Keep constants centralized:** Put shared thresholds, HSV `LIMITS` (`h: [0, 360]`, `s: [0, 70]`, `v: [20, 90]`), allowed MIME types, and algorithm weights in `app/src/constants.php`.

### B. JavaScript Conventions
- **Plain, page-scoped scripts:** One self-contained `.js` file per interactive page (`addItem.js`, `colorPicker.js`, `generateOutfit.js`), loaded at the bottom of `<body>` with `<script src="js/..."></script>`. **No ES modules (`import`/`export`), no JS classes, no frameworks, no build step.**
- **Numbered overview header:** Start each script with a JSDoc comment explaining the user flow in numbered steps (`1.`, `2.`, `3.`, ...).
- **DOM references at the top:** Group all `const` DOM lookups at the top of the file using `document.getElementById` or `document.querySelector` / `document.querySelectorAll`, with short comments describing each element.
- **Named functions and readable event listeners:** Prefer clear `function myAction() { ... }` declarations and `addEventListener('click', function (event) { ... })` handlers. Briefly explain non-obvious browser APIs in comments (e.g., `event.target`, `dataset`, `setPointerCapture`, `DataTransfer`, `canvas`) so intermediate learners understand *why* it works.
- **No hardcoded UI strings in JS:** Read translated strings from `data-*` attributes rendered by PHP (e.g., `photoStatus.dataset.loading`, `trigger.dataset.labelSelected`).
- **State via classes or `data-*` attributes:** Toggle UI states with `classList.add('open')` / `classList.remove('has-selection')` or `element.dataset.state = 'loading'` instead of mutating inline CSS styles.
- **Document every `fetch()` / API call:** Document endpoint, HTTP method, parameters, expected JSON response, and error fallback behavior.

### C. CSS Conventions
- **No inline CSS or `<style>` tags:** All styling lives in `app/public/css/` and is imported through `app/public/css/styles.css` (note: any inline style on the temporary language switcher is a `TO-DO` to remove, not a pattern to copy).
- **Design tokens (`app/public/css/theme.css`):** Always use the existing `:root` custom properties (`--clr-*`, `--font-*`, `--gap-*`, `--radius-*`, `--transition`). Never redeclare tokens in page-specific CSS files.
- **Native CSS nesting mirroring HTML structure:** Nest selectors to match the page markup (`#outfit { #outfit-container { .items-top { ... } } }`), and use `&` for states (`&:hover`, `&[aria-current="true"]`, `&[data-state="loading"]`).
- **Minimal classes:** Avoid single-use utility classes. Target semantic elements (`header`, `nav`, `form`, `label`, `select`, `button[type="submit"]`) scoped inside their parent section or container; add a class only when it earns its existence across multiple elements or represents a reusable state.

---

## 6. Internationalization (`i18n`)

When adding, modifying, or removing any text key in `app/src/i18n/languages/`, read and follow **`app/src/i18n/AGENTS.md`** in full.

---

## 7. Quick Checks & Working Rules

- **Verify PHP syntax** after editing any `.php` file: `php -l <path/to/file.php>`
- **Verify i18n key parity** after editing translations: run the PHP check in `app/src/i18n/AGENTS.md`.
- **Keep scope tight:** Only modify files directly related to the task. Avoid adding external packages/dependencies, changing `modele-de-donnees/schema.sql`, deleting files, or changing `.github/workflows/deploy.yml` / `compose.yaml` unless explicitly requested.
