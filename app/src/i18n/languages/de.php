<?php
return [
    // Shared static copy
    'lang' => 'de',
    'back' => '← Zurück',
    'cancel' => '← Abbrechen',
    'site_description' => "Déjà-vu - Das richtige Outfit zur richtigen Zeit",
    'footer_project' => 'Projekt für den Kurs Serverprogrammierung 2 an der',

    // index.php: header and hero
    'nav_wardrobe' => 'Kleiderschrank',
    'index_title' => 'Was ziehe ich heute an?',
    'hello' => 'Hallo',
    'index_subtitle' => 'Ein Outfit aus dem, was du bereits besitzt',
    'days' => ['Montag', 'Dienstag', 'Mittwoch', 'Donnerstag', 'Freitag', 'Samstag', 'Sonntag'],
    'months' => [1 => 'Januar', 'Februar', 'März', 'April', 'Mai', 'Juni', 'Juli', 'August', 'September', 'Oktober', 'November', 'Dezember'],

    // index.php outfit section and generateOutfit.php submit action
    'empty_wardrobe' => 'Füge Kleidungsstücke zu deinem Kleiderschrank hinzu, um Outfits zu erstellen!',
    'btn_new_outfit' => 'Neues Outfit',
    'btn_change_params' => 'Einstellungen ändern',

    // wardrobe.php and generateOutfit.php popup: wardrobe heading
    'my_wardrobe' => 'Mein Kleiderschrank',
    'items_ready' => 'Teile bereit zum Tragen',

    // wardrobe.php category filter, add-item tile, and addItem.php page heading
    'filter_all' => 'Alle',
    'filter_top' => 'Oberteile',
    'filter_bottom' => 'Unterteile',
    'filter_jacket' => 'Jacken',
    'filter_accessory' => 'Accessoires',
    'filter_shoes' => 'Schuhe',
    'add_item' => 'Kleidungsstück hinzufügen',

    // addItem.php photo-upload group and generateOutfit.php seed-item preview
    'add_item_description' => 'Déjà-vu - Kleidungsstück hinzufügen',
    'photo' => 'Foto',
    'preview' => 'Vorschau',
    'removing_background' => 'Hintergrund wird entfernt...',
    'bg_removed' => 'Hintergrund entfernt ✓',

    // addItem.php: category-select form group
    'type' => 'Art',
    'choose' => '-- Auswählen --',
    'categories' => [
        'top' => 'Oberteil',
        'bottom' => 'Unterteil',
        'jacket' => 'Jacke',
        'accessory' => 'Accessoire',
        'shoes' => 'Schuhe',
    ],

    // addItem.php and generateOutfit.php: season-select form groups
    'season' => 'Jahreszeit',
    'season_preference' => 'Bevorzugte Jahreszeit',
    'season_1' => 'Frühling',
    'season_2' => 'Sommer',
    'season_3' => 'Herbst',
    'season_4' => 'Winter',

    // addItem.php: color-select and rate-select form groups
    'color' => 'Farbe',
    'rating' => 'Bewertung',
    'rating_tip' => 'Je höher die Bewertung, desto öfter wird dir das Kleidungsstück vorgeschlagen',
    'btn_add' => 'Hinzufügen',

    // generateOutfit.php: page heading and seed-item form group
    'generate_title' => 'Ein individuelles Outfit erstellen',
    'generate_h1' => 'Outfit erstellen',
    'optional' => 'Optional',
    'seed_item' => 'Ausgangsstück',
    'select' => 'Auswählen',
    'change_item' => 'Kleidungsstück ändern',

    // generateOutfit.php: harmony-slider form group
    'harmony' => 'Harmonie',
    'harmony_color' => 'Farbe',
    'harmony_season' => 'Jahreszeit',

    // generateOutfit.php: wardrobe-picker popup
    'no_selection' => 'Keine Auswahl',

    // Error messages: form heading
    'form_has_errors' => 'Das Formular enthält Fehler:',

    // Error messages: addItem.php photo upload and background removal
    'remove_background_error' => 'Fehler beim Entfernen des Hintergrunds',
    'no_image_received' => 'Kein Bild empfangen oder Upload-Fehler.',
    'remove_bg_api_error' => 'Fehler beim Entfernen des Hintergrunds über den externen Dienst.',
    'error_image_move' => 'Fehler beim Verschieben des Bildes in den endgültigen Ordner.',
    'err_img_not_found' => 'Das Bild wurde nicht gefunden. Bitte versuche es erneut.',
    'err_img_format' => 'Fotoformat nicht unterstützt oder Fehler beim Hochladen.',

    // Error messages: addItem.php category, season, color, and rating
    'err_category' => 'Die ausgewählte Kategorie ist ungültig.',
    'err_season' => 'Die ausgewählte Jahreszeit ist ungültig.',
    'err_hue' => 'Der Farbtonwert ist ungültig.',
    'err_saturation' => 'Der Sättigungswert ist ungültig.',
    'err_brightness' => 'Der Helligkeitswert ist ungültig.',
    'err_rate' => 'Die ausgewählte Bewertung liegt nicht zwischen 1 und 5.',

    // Error messages: generateOutfit.php validation and generation
    'err_item_not_found' => 'Das Kleidungsstück wurde in deinem Kleiderschrank nicht gefunden.',
    'err_season_invalid' => 'Die Jahreszeit ist ungültig.',
    'err_color_harmony' => 'Die Farbharmonie ist ungültig.',
    'err_season_harmony' => 'Die Jahreszeitenharmonie ist ungültig.',
    'err_missing_pieces_in_outfit' => 'Outfit kann nicht erstellt werden: Oberteil, Unterteil und Schuhe sind erforderlich.',

    // Error messages: index.php reroll
    'err_no_params_defined' => 'Es sind keine Einstellungen festgelegt, um ein Outfit zu erstellen.',
    
    // register.php
    'register_title' => 'Konto erstellen',
    'name' => 'Name',
    'email' => 'E-Mail',
    'password_hint' => 'Passwort (mind. 8 Zeichen)',
    'confirm_password' => 'Passwort bestätigen',
    'btn_register' => 'Mein Konto erstellen',
    'already_account' => 'Du hast bereits ein Konto?',
    'login_link' => 'Anmelden',
    'err_register_empty' => 'Alle Felder sind erforderlich.',
    'err_email_invalid' => 'Die E-Mail-Adresse ist ungültig.',
    'err_password_match' => 'Die Passwörter stimmen nicht überein.',
    'err_password_length' => 'Das Passwort muss mindestens 8 Zeichen lang sein.',
    'err_email_taken' => 'Diese E-Mail-Adresse wird bereits verwendet.',
    'register_success' => 'Konto erfolgreich erstellt!',
    'register_success_link' => 'Du kannst dich jetzt anmelden.',
    'register_email_subject' => 'Willkommen bei Déjà-vu, %s!',
    'register_email_greeting' => 'Hallo %s!',
    'register_email_body' => 'Willkommen bei Déjà-vu.',

    // login.php
    'login_title' => 'Anmelden',
    'password' => 'Passwort',
    'btn_login' => 'Anmelden',
    'err_login_empty' => 'Alle Felder sind erforderlich.',
    'err_login_invalid' => 'E-Mail oder Passwort falsch.',
    'no_account' => 'Noch kein Konto?',
    'register_link' => 'Konto erstellen',

    // logout.php
    'logout_title' => 'Erfolgreich abgemeldet',
    'logout_message' => 'Du wurdest erfolgreich abgemeldet.',
    'back_home' => 'Zurück zur Startseite',
    'login_again' => 'Erneut anmelden',
    'logout' => 'Abmelden',

    // account.php
    'account_title' => 'Mein Konto',
    'account_profile' => 'Profil',
    'account_security' => 'Sicherheit',
    'account_current_password' => 'Aktuelles Passwort',
    'account_new_password' => 'Neues Passwort',
    'account_password_placeholder' => 'Dein Passwort',
    'account_show' => 'Anzeigen',
    'account_hide' => 'Verbergen',
    'account_save' => 'Speichern',
    'account_change_password' => 'Passwort ändern',
    'account_language' => 'Sprache',
    'account_french' => 'Français',
    'account_english' => 'English',
    'account_german' => 'Deutsch',
    'account_items_added' => 'Hinzugefügte Teile',
    'account_outfits_created' => 'Erstellte Outfits',
    'account_view_wardrobe' => 'Meine Garderobe ansehen',
    'account_stats' => 'Kontostatistiken',
    'account_name_required' => 'Der Name darf nicht leer sein.',
    'account_password_current' => 'Das aktuelle Passwort ist falsch.',
    'account_profile_updated' => 'Profil aktualisiert.',
    'account_password_updated' => 'Passwort geändert.',

    // admin.php
    'admin_dashboard' => 'Übersicht',
    'admin_statistics' => 'Gesamtstatistiken',
    'admin_registered_users' => 'Registrierte Benutzer',
    'admin_generated_outfits' => 'Generierte Outfits',
    'admin_added_items' => 'Hinzugefügte Teile',
    'admin_items_per_account' => 'Teile pro Konto',
    'admin_category_distribution' => 'Verteilung der Teile',

    // editItem.php
    'edit_item' => 'Kleidungsstück bearbeiten',
    'edit_item_description' => 'Déjà-vu - Kleidungsstück bearbeiten',
    'btn_save' => 'Speichern',
    'err_item_update' => 'Fehler beim Speichern des Kleidungsstücks.',
    'err_item_forbidden' => 'Du darfst dieses Kleidungsstück nicht bearbeiten.',
    'edit' => 'Bearbeiten',
    'btn_delete' => 'Löschen',
    'err_item_delete' => 'Fehler beim Löschen des Kleidungsstücks.',
    ];
