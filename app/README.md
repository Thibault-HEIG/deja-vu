# Architecture — Déjà-vu
lien vers le site: https://deja-vu.nouveau-souffle.ch/
## Overview

Server-side PHP app (no framework). The entry points in `public/` handle HTTP requests, delegate business logic to repositories in `src/`, and render reusable PHP components. The outfit-generation algorithm lives in its own sub-namespace under `src/algorithm/`.

---

## Repository Architecture

```text
clothes-match/
├── .agent/skills/                      # Figma-to-code prompt skills (figma-sync-tokens, figma-sync-component, figma-sync-screen)
├── compose.yaml                        # Docker Compose stack (Apache+PHP 8.5, MariaDB 12, phpMyAdmin, Mailpit)
├── links.md                            # Link to Figma mockup and MCD/MLD references
├── plan/
│   ├── cahier-des-charges.md           # Old project specifications & feature priorities (MVP 1/2/3)
│   └── figma-design-system-bugs.md     # Verified audit of Figma Design System defects & gaps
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
    │   ├── components/                 # Flat shared PHP partials (head, footer, and synced .dv-* partials)
    │   │   ├── head.php                # Shared <head> partial (Google Fonts + css/styles.css + meta)
    │   │   └── footer.php              # Shared <footer> partial (always kept at page bottom)
    │   ├── css/
    │   │   ├── styles.css              # Entry point importing reset, theme, components, and page CSS files
    │   │   ├── reset.css               # Global reset
    │   │   ├── theme.css               # Figma-synced --dv-* tokens (:root), shared body & footer rules
    │   │   ├── components.css          # Shared .dv-* component styles (imported right after theme.css)
    │   │   ├── index.css               # Page layout styles for index.php and wardrobe.php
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
