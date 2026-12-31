# Architecture — Déjà-vu
lien vers le site: https://deja-vu.nouveau-souffle.ch/
## Overview

Server-side PHP app (no framework). The entry points in `public/` handle HTTP requests, delegate business logic to repositories in `src/`, and render reusable PHP components. The outfit-generation algorithm lives in its own folder, `src/algorithm/`.

---

## Repository Architecture

```text
clothes-match/
├── .agent/
│   ├── AGENTS.md                       # Project rules for coding agents (loaded by CLAUDE.md)
│   ├── figma.md                        # Rules for writing in the Figma file
│   └── skills/                         # Figma-to-code skills (figma-sync-tokens, figma-sync-component, figma-sync-screen)
├── compose.yaml                        # Docker Compose stack (Apache+PHP 8.5, MariaDB 12, phpMyAdmin, Mailpit)
├── links.md                            # Link to Figma mockup and MCD/MLD references
├── information/
│   └── cahier-des-charges.md           # Old project specifications & feature priorities (MVP 1/2/3)
├── modele-de-donnees/
│   ├── schema.sql                      # DDL for seasons, users, items, outfits
│   ├── MCD.drawio.png                  # Conceptual data model
│   └── MLD.drawio.png                  # Logical data model
├── .github/workflows/deploy.yml        # Automated FTPS deployment on push to main
└── app/
    ├── README.md                       # Architecture overview & production URL
    ├── data/
    │   ├── synthetic-data.sql          # Seed script (5 seasons, sample users, 17 items, 4 outfits)
    │   └── ratings.csv                 # Color-pair harmony ratings used to train model.json
    ├── public/                         # Web root — directly accessible over HTTP
    │   ├── welcome.php                 # 01 · Landing page (demo, register, login)
    │   ├── login.php / register.php    # 02 / 03 · Authentication forms
    │   ├── forgotPassword.php          # Password reset request + "Demande envoyée" (TODO: no token back-end)
    │   ├── resetPassword.php           # New password form + "Lien expiré" (TODO: no token back-end)
    │   ├── terms.php / privacy.php     # 13 / 14 · Conditions d'utilisation / Confidentialité (long-text partial)
    │   ├── index.php                   # 04 / 08 · Home: latest outfit + reroll, or empty state
    │   ├── wardrobe.php                # 05 · Wardrobe grid with category filters (counts) & heart ratings
    │   ├── addItem.php                 # 06 · Form to add a clothing item (photo + HSV picker + metadata)
    │   ├── editItem.php                # 06 · Edit / delete a clothing item (same layout as addItem.php)
    │   ├── generateOutfit.php          # 07 · Starting piece picker, optional season & harmony slider
    │   ├── account.php                 # 09 · Profile, password, language, stats, logout
    │   ├── admin.php                   # 10 · Admin overview (counts + category distribution)
    │   ├── 404.php / 403.php           # 11 / 12 · Error pages
    │   ├── 500.php                     # Technical failure, displayed by src/errorHandler.php
    │   ├── api/
    │   │   ├── removeBackground.php    # cURL proxy to ClearBackdrop API
    │   │   └── ClearDropAPI.md         # Background-removal documentation
    │   ├── components/                 # Flat shared PHP partials, rendered with render('<name>', [...])
    │   │   ├── head.php                # Shared <head> (Google Fonts + css/styles.css + meta)
    │   │   ├── footer.php              # Shared <footer> (always kept at page bottom)
    │   │   ├── top-menu.php            # Sticky top menu: logo + optional back / cancel / account action
    │   │   ├── bottom-navigation.php   # Fixed tab bar (Garde-robe, Tenues, Compte) on logged-in pages
    │   │   ├── language-select.php     # FR / EN / DE pills (account page)
    │   │   ├── garment-tile.php        # Clothing photo tile (+ compact heart rating)
    │   │   ├── item-rating.php         # 5 heart radios (form input, slidable via itemRating.js)
    │   │   ├── outfit-preview.php      # Outfit grid (top, jacket, bottom, accessory, shoes)
    │   │   ├── weather-summary.php     # Static weather sample (TODO: no weather back-end)
    │   │   ├── season-select.php       # 4 season cards + optional "Toutes saisons" button (single-choice radios)
    │   │   ├── wardrobe-filters.php    # Category chips with item counts
    │   │   ├── wardrobe-empty.php      # Empty-state card with call to action
    │   │   ├── color-picker.php        # Colour swatch that opens the HSV area + hue slider (addItem / editItem)
    │   │   ├── confirm-dialog.php      # Confirmation <dialog> (logout, delete account, delete item)
    │   │   ├── hint.php                # "?" button next to a field label
    │   │   ├── hint-dialog.php         # The single <dialog> that shows the text of the tapped "?" button
    │   │   ├── demo-banner.php         # "Mode démo" banner + link to register.php (demo account)
    │   │   ├── message.php             # Status message (error, success...): translates the keys of Message
    │   │   ├── long-text.php           # Title, intro and sections of terms.php / privacy.php
    │   │   └── photo-upload.php        # Photo card used by addItem.js (background removal)
    │   ├── css/
    │   │   ├── styles.css              # Entry point importing reset, theme, components, and page CSS files
    │   │   ├── reset.css               # Global reset (+ [hidden] rule)
    │   │   ├── theme.css               # Figma-synced --dv-* tokens (:root), shared body & footer rules
    │   │   ├── components.css          # Shared .dv-* component styles (imported right after theme.css)
    │   │   ├── auth.css                # Layout for welcome, login, register, forgotPassword and resetPassword
    │   │   ├── error.css               # Layout for 403.php, 404.php and 500.php
    │   │   ├── index.css               # Layout for index.php
    │   │   ├── generateOutfit.css      # Layout for generateOutfit.php
    │   │   ├── wardrobe.css            # Layout for wardrobe.php
    │   │   ├── addItem.css             # Layout for addItem.php and editItem.php
    │   │   ├── colorPicker.css         # Empty (the picker is styled by .dv-color-picker in components.css)
    │   │   ├── account.css             # Layout for account.php
    │   │   └── admin.css               # Layout for admin.php
    │   ├── js/
    │   │   ├── buttonLoading.js        # Spinner (aria-busy) on the clicked submit button
    │   │   ├── addItem.js              # Client-side resize + eager background-removal fetch + transparent border crop + preview
    │   │   ├── colorPicker.js          # Canvas-based HSV square + hue slider + hidden inputs sync + open/close
    │   │   ├── confirmDialog.js        # Opens confirm-dialog.php from buttons with data-dialog="<id>"
    │   │   ├── generateOutfit.js       # Starting-piece picker (<dialog>): mark a tile, then "Choisir"
    │   │   ├── hint.js                 # Opens hint-dialog.php with the text of the tapped "?" button
    │   │   ├── itemRating.js           # Slide across the heart rating with a finger / mouse
    │   │   └── passwordToggle.js       # "Afficher / Masquer" password visibility toggle
    │   └── img/
    │       ├── logo_light.svg / logo_dark.svg
    │       ├── icons/                  # Figma-exported SVG icons (currentColor, inlined with renderIcon())
    │       ├── illustrations/          # Illustrations of the error pages
    │       ├── examples/               # Example garment photos for welcome.php
    │       ├── tmp/                    # Temporary background-removed PNGs before form submit
    │       └── uploads/                # Final item photos: <user_secret_token>/item_<id>.<ext>
    └── src/                            # Back-end logic — not a web entry point
        ├── Database.php                # Singleton PDO wrapper reading DB_* env vars
        ├── constants.php               # Language list, HSV LIMITS, ALLOWED_IMAGE_TYPES, algorithm constants
        ├── renderer.php                # render($component, $data) + renderIcon($name, $attrs) inline-SVG helper
        ├── autoLoader.php              # Loads the classes of src/ automatically
        ├── errorHandler.php            # Logs every exception nobody caught, then shows 500.php
        ├── Auth.php                    # Static: login, logout, verifyUser, verifyAdmin, isDemo
        ├── InputValidator.php          # Static: form validation, returns translation keys (never translated text)
        ├── emails/
        │   ├── Email.php               # Abstract e-mail: subject, HTML body, plain-text body
        │   ├── EmailManager.php        # Sends Emails to one recipient over SMTP with PHPMailer (MAIL_* and FROM_EMAIL env vars)
        │   ├── PHPMailer/              # Vendored PHPMailer library (no Composer)
        │   ├── email-types/            # One class per e-mail (WelcomeEmail, ResetPasswordEmail): fills the template variables
        │   └── templates/              # E-mail HTML (inline styles: e-mail clients need them); links built from APP_URL
        │       └── partials/           # Shared header (logo, card) and footer (legal links, credit)
        ├── models/
        │   ├── Color.php               # HSV color value object + toOklab() perceptual conversion
        │   ├── Season.php              # Season entity (id 1..5, name, avgTemperature, iconName)
        │   ├── Message.php             # Status message: holds translation keys, rendered by components/message.php
        │   ├── Item.php                # Clothing item entity (id, category, color, season, user_rate, img_url)
        │   ├── Outfit.php              # Outfit entity (top, bottom, shoes, optional jacket/accessory + metadata)
        │   └── User.php                # User entity (id, name, email, password, secretToken, role)
        ├── repositories/
        │   ├── Repository.php          # Abstract base repository holding protected PDO $pdo
        │   ├── IGet.php / IDelete.php  # Minimal CRUD interfaces
        │   ├── ImageStorage.php        # Saves item photos in img/uploads/<user_secret_token>/
        │   ├── ItemRepository.php      # Item queries, insert, update and soft delete
        │   ├── OutfitRepository.php    # Outfit insert, getById, and getLatestByUserId()
        │   ├── PasswordResetRepository.php # Stores the hashed token and expiry date of a password reset
        │   ├── SeasonRepository.php    # Season queries and getMaxTemperatureDifference()
        │   └── UserRepository.php      # User lookup, insert, update and demo account id
        ├── algorithm/
        │   ├── OutfitGenerator.php     # Core outfit selection engine
        │   ├── ColorModel.php          # Pure-PHP linear model: weighted sum of 8 color-pair features
        │   ├── model.json              # Exported scaler + 8 weights + intercept
        │   └── pipeline.ipynb          # Python training notebook for model.json
        └── i18n/
            ├── AGENTS.md               # Mandatory rules for translation files
            ├── Translator.php          # Static: reads ?lang= / language cookie and returns translation array
            └── languages/
                ├── fr.php              # Default language (French)
                ├── en.php              # English
                └── de.php              # German
```

### Database Schema (`modele-de-donnees/schema.sql`)
- `seasons`: `id` (`1` winter, `2` spring, `3` summer, `4` autumn, `5` all seasons; also the display order), `name`, `avg_temperature`, `icon_name` (file name in `img/icons/` without `.svg`, e.g. `weather-snowy`)
- `users`: `id`, `name`, `email` (unique), `password`, `secret_token` (32-char unique token used as the user's upload folder name), `role`
- `password_resets`: `id`, `hashed_token` (SHA-256 of the token sent by email, unique), `expires_at`, `user_id`
- `items`: `id`, `img_url`, `category` (`top`, `bottom`, `shoes`, `jacket`, `accessory`), `season_id`, `hue` (`0`–`360`), `saturation`, `brightness`, `user_rate` (`1`–`5`), `user_id`, `is_deleted` (soft delete: hidden everywhere except in past outfits)
- `outfits`: `id`, `id_top`, `id_bottom`, `id_shoes`, `id_jacket` (nullable), `id_accessory` (nullable), `timestamp`, `season_harmony` (`0`–`1`, where `color_harmony = 1 - season_harmony`), `seed_item_id` (nullable), `season_wish_id` (nullable)
