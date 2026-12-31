<?php
return [
    // Shared static copy
    'lang' => 'de',
    'back' => '← Zurück',
    'cancel' => '← Abbrechen',
    'site_description' => "Déjà-vu - Das richtige Outfit zur richtigen Zeit",
    'footer_project' => 'Ein Projekt an der',

    // Shared components: top-menu, bottom-navigation, password toggle, status messages
    'top_menu_home' => 'Déjà-vu, zurück zur Startseite',
    'nav_back' => 'Zurück',
    'nav_cancel' => 'Abbrechen',
    'nav_my_account' => 'Mein Konto',
    'nav_main' => 'Hauptnavigation',
    'nav_outfits' => 'Outfits',
    'nav_account' => 'Konto',
    'password_show' => 'Anzeigen',
    'password_hide' => 'Verbergen',
    'status_error' => 'Fehler',
    'status_success' => 'Erledigt',
    'status_warning' => 'Achtung',
    'status_information' => 'Hinweis',
    'hint_open' => 'Hilfe: %s',
    'hint_close' => 'Verstanden',

    // Shared components: season-select, wardrobe filters, photo upload, empty wardrobe, category select, color picker
    'filter_categories' => 'Kategorien',
    'photo_title' => 'Foto des Kleidungsstücks',
    'photo_dropzone' => 'Kamera oder Galerie',
    'photo_change' => 'Foto ändern',
    'photo_hint' => 'Wähle ein scharfes Foto auf einfarbigem Hintergrund.',
    'wardrobe_empty_title' => 'Füge dein erstes Teil hinzu.',
    'wardrobe_empty_text' => 'Um deine ersten Outfits zusammenzustellen.',
    'category_select_label' => 'Art des Kleidungsstücks',
    'category_select_placeholder' => 'Kategorie auswählen',
    'color_hue' => 'Farbton',
    'color_confirm' => 'Diese Farbe wählen',

    // Shared components: garment tiles, rating, outfit preview, weather
    'garment_tile_alt' => 'Kleidungsstück',
    'rating_value' => 'Bewertung: %d von 5',
    'rating_unrated' => 'Noch nicht bewertet',
    'rating_legend' => 'Vorliebe',
    'hint_rating' => 'Gut bewertete Teile kommen öfter in den Outfits vor, die du zusammenstellst.',
    'rating_option' => '%d von 5',
    'outfit_preview_label' => 'Dein Outfit',
    'outfit_preview_empty' => 'Hier erscheint dein Outfit.',
    'weather_label' => 'Wetter',
    'weather_today' => 'Heute',
    'weather_sunny' => 'Sonnig',
    'weather_cloudy' => 'Bewölkt',
    'weather_rainy' => 'Regnerisch',
    'weather_snowy' => 'Schnee',

    // index.php: page heading (with an outfit) and greeting (without an outfit); all_seasons is used by season-select
    'nav_wardrobe' => 'Kleiderschrank',
    'index_title' => 'Dein Outfit',
    'hello' => 'Hallo',
    'all_seasons' => 'Alle Jahreszeiten',
    'harmony_label_color' => 'Farbharmonie',
    'harmony_label_balanced' => 'Ausgewogene Harmonie',
    'harmony_label_season' => 'Jahreszeitenharmonie',

    // index.php: page actions and first-outfit card (wardrobe has items, no outfit yet)
    'btn_new_outfit' => 'Ein anderes Outfit',
    'btn_change_params' => 'Einstellungen ändern',
    'first_outfit_title' => 'Noch kein Outfit',
    'first_outfit_text' => 'Stell dein erstes Outfit aus deinen Kleidern zusammen.',
    'first_outfit_button' => 'Outfit zusammenstellen',

    // wardrobe.php: wardrobe heading
    'my_wardrobe' => 'Mein Kleiderschrank',
    'wardrobe_count_one' => '%d Teil',
    'wardrobe_count_many' => '%d Teile',

    // wardrobe.php category filter, add-item tile, and addItem.php page heading
    'filter_all' => 'Alle',
    'filter_top' => 'Oberteile',
    'filter_bottom' => 'Unterteile',
    'filter_jacket' => 'Jacken',
    'filter_accessory' => 'Accessoires',
    'filter_shoes' => 'Schuhe',
    'add_item' => 'Kleidungsstück hinzufügen',

    // addItem.php and editItem.php: photo-upload group
    'add_item_description' => 'Déjà-vu - Kleidungsstück hinzufügen',
    'preview' => 'Vorschau',
    'removing_background' => 'Hintergrund wird entfernt...',
    'bg_removed' => 'Hintergrund entfernt ✓',

    // addItem.php: category-select form group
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
    'season_adapted' => 'Passende Jahreszeit',
    'hint_season_preference' => 'Das Outfit bevorzugt die Kleidung, die am besten zu dieser Jahreszeit passt.',
    'hint_season_adapted' => 'Wähle die ideale Temperatur, um dieses Teil zu tragen.',
    'season_1' => 'Winter',
    'season_2' => 'Frühling',
    'season_3' => 'Sommer',
    'season_4' => 'Herbst',

    // addItem.php: color-picker, item-rating and submit action
    'color' => 'Hauptfarbe',
    'hint_color' => 'Hat das Teil mehrere Farben, wähle die vorherrschende. Unser Algorithmus nutzt sie, um passende Teile zu finden.',
    'btn_add' => 'Teil hinzufügen',

    // generateOutfit.php: page heading and starting-piece button
    'generate_title' => 'Outfit zusammenstellen',
    'optional' => 'Optional',
    'seed_item' => 'Ausgangsstück',
    'select' => 'Auswählen',
    'none' => 'Keine',
    'change_item' => 'Ändern',

    // generateOutfit.php: harmony-range form group and submit action
    'harmony' => 'Harmonie',
    'hint_harmony' => 'Setze auf passende Farben oder passende Jahreszeiten. In der Mitte zählt beides gleich. Unser Algorithmus ist selbst gemacht, ein Vorschlag kann also mal danebenliegen.',
    'harmony_color' => 'Farbe',
    'harmony_season' => 'Jahreszeit',
    'btn_compose_outfit' => 'Mein Outfit zusammenstellen',

    // generateOutfit.php: starting-piece picker (dialog)
    'seed_picker_title' => 'Ausgangsstück wählen',
    'seed_picker_close' => 'Schließen',
    'seed_picker_empty' => 'Dein Kleiderschrank ist noch leer.',

    // welcome.php: page introduction, example wardrobe and actions
    'welcome_page_title' => 'Willkommen bei Déjà-vu',
    'welcome_title_line_1' => 'Weniger Zögern.',
    'welcome_title_line_2' => 'Mehr du.',
    'welcome_subtitle' => 'Stell Outfits aus dem zusammen, was du hast.',
    'welcome_try_demo' => 'Demo-Garderobe ausprobieren',
    'welcome_register' => 'Konto erstellen',
    'welcome_login' => 'Anmelden',

    // login.php: login box introduction
    'login_title' => 'Anmelden',

    // login.php and register.php: e-mail and password fields
    'email' => 'E-Mail-Adresse',
    'email_placeholder' => 'du@beispiel.ch',
    'password' => 'Passwort',
    'password_placeholder' => 'Dein Passwort',

    // login.php: forgotten password and actions
    'login_forgot_password' => 'Passwort vergessen?',
    'btn_login' => 'Anmelden',
    'login_sending' => 'Anmeldung…',
    'register_link' => 'Konto erstellen',

    // register.php: create-account box
    'register_title' => 'Konto erstellen',
    'name' => 'Vorname',
    'name_placeholder' => 'Dein Vorname',
    'confirm_password' => 'Passwort bestätigen',
    'register_consent' => 'Ich akzeptiere die %1$s und die %2$s.',
    'terms_link' => 'Nutzungsbedingungen',
    'privacy_link' => 'Datenschutzerklärung',
    'btn_register' => 'Mein Konto erstellen',
    'login_link' => 'Ich habe schon ein Konto',

    // 403.php: access denied message
    'forbidden_page_title' => 'Zugriff verweigert',
    'forbidden_eyebrow' => '403 · Zugriff verweigert',
    'forbidden_title' => 'Dieser Schrank bleibt zu.',
    'forbidden_text' => 'Dieses Konto hat keinen Zugriff auf diese Seite. Versuch es mit einem anderen Konto.',

    // 403.php, 404.php and 500.php: error page actions
    'error_back_home' => 'Zurück zur Startseite',
    'forbidden_switch_account' => 'Konto wechseln',

    // 404.php: page not found message
    'not_found_page_title' => 'Seite nicht gefunden',
    'not_found_eyebrow' => '404 · Seite nicht gefunden',
    'not_found_title' => 'Hier ist nichts…',
    'not_found_text' => 'Diese Seite wurde nicht gefunden. Vielleicht wurde sie verschoben oder gelöscht.',

    // 500.php: technical failure message
    'server_error_page_title' => 'Technischer Fehler',
    'server_error_eyebrow' => '500 · Technischer Fehler',
    'server_error_title' => 'Ein Faden hat sich gelöst…',
    'server_error_text' => 'Das Problem liegt bei uns. Versuche es in ein paar Minuten noch einmal.',

    // Logout (the logout button is on account.php)
    'logout_title' => 'Erfolgreich abgemeldet',
    'logout_message' => 'Du wurdest erfolgreich abgemeldet.',
    'back_home' => 'Zurück zur Startseite',
    'login_again' => 'Erneut anmelden',
    'logout' => 'Abmelden',

    // account.php
    'account_title' => 'Mein Konto',
    'account_profile' => 'Profil',
    'account_first_name' => 'Vorname',
    'account_save' => 'Speichern',
    'account_security' => 'Sicherheit',
    'account_current_password' => 'Aktuelles Passwort',
    'account_new_password' => 'Neues Passwort',
    'account_password_placeholder' => 'Dein Passwort',
    'account_change_password' => 'Passwort ändern',
    'account_language' => 'Sprache',
    'account_french' => 'Français',
    'account_english' => 'English',
    'account_german' => 'Deutsch',
    'account_stats' => 'Kontostatistiken',
    'account_items_added' => 'Hinzugefügte Teile',
    'account_outfits_created' => 'Erstellte Outfits',
    'account_view_wardrobe' => 'Meine Garderobe ansehen',
    'account_delete' => 'Mein Konto löschen',
    'account_admin_link' => 'Administration',
    'account_profile_updated' => 'Profil aktualisiert.',
    'account_password_updated' => 'Passwort geändert.',

    // admin.php
    'admin_dashboard' => 'Übersicht',
    'admin_statistics' => 'Gesamtstatistiken',
    'admin_registered_users' => 'Registrierte Benutzer',
    'admin_generated_outfits' => 'Zusammengestellte Outfits',
    'admin_added_items' => 'Hinzugefügte Teile',
    'admin_items_per_account' => 'Teile pro Konto',
    'admin_category_distribution' => 'Verteilung der Teile',
    'admin_share' => "%d\u{202F}%%",
    'admin_thousands_separator' => "\u{202F}",

    // editItem.php
    'edit_item' => 'Kleidungsstück bearbeiten',
    'edit_item_description' => 'Déjà-vu - Kleidungsstück bearbeiten',
    'btn_save' => 'Speichern',
    'btn_delete' => 'Löschen',

    // Confirmation dialogs (account.php, editItem.php)
    'logout_dialog_title' => 'Abmelden?',
    'logout_dialog_text' => 'Du kannst dich jederzeit wieder anmelden.',
    'delete_account_title' => 'Konto löschen?',
    'delete_account_text' => 'Deine Kleidungsstücke und Outfits werden endgültig gelöscht.',
    'delete_item_title' => 'Dieses Kleidungsstück löschen?',
    'delete_item_text' => 'Diese Aktion ist endgültig.',

    // addItem.php / editItem.php: colour picker
    'color_change' => 'Farbe ändern',

    // Demo account: banner
    'demo_banner' => '%s: Diese Kleidungsstücke sind Beispiele. Erstelle dein Konto für deine eigenen Kleider.',
    'demo_banner_label' => 'Demo-Modus',
    'demo_try' => 'Ausprobieren',

    // forgotPassword.php and resetPassword.php
    'back_to_login' => 'Zurück zur Anmeldung',
    'forgot_title' => 'Passwort vergessen',
    'forgot_intro' => 'Gib die E-Mail-Adresse deines Kontos ein, um einen Link zum Zurücksetzen zu erhalten.',
    'forgot_submit' => 'Link senden',
    'forgot_sent_title' => 'Schau in deine E-Mails',
    'forgot_sent_status' => 'Anfrage gesendet',
    'forgot_sent_text' => 'Wenn ein Konto zu dieser Adresse passt, erhältst du einen Link zum Zurücksetzen. Schau auch im Spam-Ordner nach.',
    'reset_title' => 'Neues Passwort',
    'reset_intro' => 'Wähle ein neues Passwort für dein Déjà-vu-Konto.',
    'reset_expired_status' => 'Link abgelaufen',
    'reset_expired_text' => 'Dieser Link ist nicht mehr gültig. Fordere einen neuen Link an, um dein Passwort zurückzusetzen.',
    'reset_request_new' => 'Neuen Link anfordern',

    // Emails: shared header and footer (app/src/emails/templates/partials)
    'email_logo_alt' => 'Déjà-vu',
    'email_footer_tagline' => 'Das richtige Outfit zur richtigen Zeit.',
    'email_footer_reason' => 'Du erhältst diese E-Mail, weil ein Déjà-vu-Konto diese Adresse verwendet.',

    // Emails: welcome (app/src/emails/templates/welcome.php)
    'welcome_email_subject' => 'Willkommen bei Déjà-vu, %s',
    'welcome_email_preheader' => 'Dein Kleiderschrank ist bereit. In drei Schritten zu deinem ersten Outfit.',
    'welcome_email_title' => 'Willkommen, %s',
    'welcome_email_intro' => 'Dein Déjà-vu-Kleiderschrank ist bereit. Schluss mit dem vollen Schrank, in dem du nichts zum Anziehen findest – so legst du los:',
    'welcome_email_steps' => [
        ['title' => 'Fotografiere deine Kleidung', 'text' => 'Mach von jedem Teil ein Foto. Der Hintergrund wird automatisch entfernt, damit es gut zur Geltung kommt.'],
        ['title' => 'Beschreibe jedes Teil', 'text' => 'Wähle seine Kategorie, die Jahreszeiten, in denen du es trägst, und seine Hauptfarben.'],
        ['title' => 'Stelle dein Outfit zusammen', 'text' => 'Wähle auf Wunsch ein Startteil: Déjà-vu kombiniert es mit den Kleidungsstücken, deren Farben und Jahreszeiten am besten passen.'],
    ],
    'welcome_email_button' => 'Mein erstes Teil hinzufügen',
    'welcome_email_signoff' => 'Bis bald in deinem Kleiderschrank,',
    'welcome_email_signature' => 'Dein Déjà-vu-Team',

    // Emails: password reset (app/src/emails/templates/resetPassword.php)
    'reset_email_subject' => 'Setze dein Passwort zurück',
    'reset_email_preheader' => 'Nutze diesen Link innerhalb einer Stunde, um ein neues Passwort zu wählen.',
    'reset_email_greeting' => 'Hallo %s,',
    'reset_email_intro' => 'Wir haben eine Anfrage zum Zurücksetzen des Passworts deines Déjà-vu-Kontos erhalten. Klicke auf den Button unten, um ein neues zu wählen.',
    'reset_email_button' => 'Neues Passwort wählen',
    'reset_email_expiry' => 'Zu deiner Sicherheit läuft dieser Link nach 1 Stunde ab und funktioniert nur einmal.',
    'reset_email_fallback' => 'Der Button funktioniert nicht? Kopiere diesen Link in deinen Browser:',
    'reset_email_ignore' => 'Du hast nichts angefordert? Dann kannst du diese E-Mail ignorieren – dein Passwort bleibt unverändert.',

    // terms.php and privacy.php (Figma long-text)
    'terms_title' => 'Nutzungsbedingungen',
    'terms_intro' => 'Déjà-vu ist ein Schulprojekt der HEIG-VD. Mit der App kannst du deine Kleider organisieren und Outfits zusammenstellen.',
    'terms_sections' => [
        ['title' => 'Dein Konto', 'text' => 'Nutze dein Konto, um deinen Kleiderschrank zu verwalten. Wähle ein Passwort, das du mit niemandem teilst.'],
        ['title' => 'Deine Fotos', 'text' => 'Füge nur Fotos hinzu, die du verwenden darfst. Der externe Dienst ClearBackdrop erhält die Fotos nur, um ihren Hintergrund zu entfernen.'],
        ['title' => 'Schutz deiner Daten', 'text' => 'Wir speichern deine Kontodaten, deine Kleiderfotos und deine Outfits. Abgesehen vom Freistellen der Fotos geben wir keine Daten weiter und verkaufen keine.'],
    ],
    'privacy_title' => 'Datenschutz',
    'privacy_intro' => 'Déjà-vu ist ein Schulprojekt der HEIG-VD. Hier siehst du, welche Daten für dein Konto und deinen Kleiderschrank verwendet werden.',
    'privacy_sections' => [
        ['title' => 'Gespeicherte Daten', 'text' => 'Wir speichern deine Kontodaten, deine Kleiderfotos und die Outfits, die du zusammenstellst.'],
        ['title' => 'Verarbeitung der Fotos', 'text' => 'Nur die Fotos, deren Hintergrund entfernt werden soll, gehen an den externen Dienst ClearBackdrop, der sie nur dafür erhält.'],
        ['title' => 'Weitergabe der Daten', 'text' => 'Abgesehen von dieser Fotoverarbeitung geben wir deine Daten nicht an Dritte weiter. Wir verkaufen keine Daten.'],
    ],

    // Error messages: every page (title of the error box, unexpected failure)
    'form_has_errors' => 'Überprüfe deine Angaben',
    'err_unknown' => 'Etwas ist schiefgelaufen. Versuche es später noch einmal.',

    // Error messages: addItem.php and editItem.php photo
    'err_remove_background' => 'Fehler beim Entfernen des Hintergrunds',
    'err_no_image_received' => 'Kein Bild empfangen oder Upload-Fehler.',
    'err_remove_bg_api' => 'Fehler beim Entfernen des Hintergrunds über den externen Dienst.',
    'err_img_format' => 'Fotoformat nicht unterstützt oder Fehler beim Hochladen.',
    'err_img_too_large' => 'Dieses Foto ist zu groß. Wähle ein kleineres.',
    'err_item_no_photo' => 'Dein Kleidungsstück ist gespeichert, aber ohne Foto. Lade das Foto noch einmal hoch.',

    // Error messages: addItem.php and editItem.php category, season, color, and rating
    'err_category' => 'Die ausgewählte Kategorie ist ungültig.',
    'err_season' => 'Die ausgewählte Jahreszeit ist ungültig.',
    'err_hue' => 'Der Farbtonwert ist ungültig.',
    'err_saturation' => 'Der Sättigungswert ist ungültig.',
    'err_brightness' => 'Der Helligkeitswert ist ungültig.',
    'err_rate' => 'Die ausgewählte Bewertung liegt nicht zwischen 1 und 5.',

    // Error messages: addItem.php and editItem.php save and delete
    'err_item_save' => 'Fehler beim Speichern des Kleidungsstücks.',
    'err_item_forbidden' => 'Du darfst dieses Kleidungsstück nicht bearbeiten.',
    'err_item_delete' => 'Fehler beim Löschen des Kleidungsstücks.',

    // Error messages: generateOutfit.php and index.php reroll
    'err_item_not_found' => 'Das Kleidungsstück wurde in deinem Kleiderschrank nicht gefunden.',
    'err_season_invalid' => 'Die Jahreszeit ist ungültig.',
    'err_color_harmony' => 'Die Farbharmonie ist ungültig.',
    'err_season_harmony' => 'Die Jahreszeitenharmonie ist ungültig.',
    'err_missing_pieces_in_outfit' => 'Outfit kann nicht zusammengestellt werden: Du brauchst mindestens ein Oberteil, ein Unterteil und Schuhe.',
    'err_no_params_defined' => 'Es sind keine Einstellungen festgelegt, um ein Outfit zusammenzustellen.',

    // Error messages: login.php
    'err_login_empty' => 'Alle Felder sind erforderlich.',
    'err_login_invalid' => 'E-Mail oder Passwort falsch.',

    // Error messages: register.php, forgotPassword.php and resetPassword.php
    'err_register_empty' => 'Alle Felder sind erforderlich.',
    'err_email_invalid' => 'Die E-Mail-Adresse ist ungültig.',
    'err_email_check' => 'Überprüfe deine E-Mail-Adresse.',
    'err_password_match' => 'Die Passwörter stimmen nicht überein.',
    'err_password_length' => 'Das Passwort muss mindestens 8 Zeichen lang sein.',
    'err_email_taken' => 'Diese E-Mail-Adresse wird bereits verwendet.',
    'err_input_too_long' => 'Der Name (max. 100 Zeichen) oder die E-Mail (max. 255) ist zu lang.',

    // Error messages: account.php
    'err_name_required' => 'Der Vorname darf nicht leer sein.',
    'err_password_current' => 'Das aktuelle Passwort ist falsch.',
    'err_password_wrong' => 'Falsches Passwort.',
    'err_account_delete' => 'Dein Konto konnte nicht gelöscht werden. Versuche es später erneut.',
];
