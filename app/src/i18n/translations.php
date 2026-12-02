<?php
const TRANSLATIONS = [
    'fr' => [
        // Shared static copy
        'back' => '← Retour',
        'cancel' => '← Annuler',
        'site_description' => "Déjà-vu - La bonne tenue au bon moment",
        'footer_project' => 'Projet pour le cours de Programmation Serveur 2 à la',

        // index.php: header and hero
        'nav_wardrobe' => 'Garde-robe',
        'index_title' => "On porte quoi aujourd'hui ?",
        'hello' => 'Bonjour',
        'index_subtitle' => 'Une tenue pensée à partir de ce que vous possédez déjà',
        'days' => ['lundi', 'mardi', 'mercredi', 'jeudi', 'vendredi', 'samedi', 'dimanche'],
        'months' => [1 => 'janvier', 'février', 'mars', 'avril', 'mai', 'juin', 'juillet', 'août', 'septembre', 'octobre', 'novembre', 'décembre'],

        // index.php outfit section and generateOutfit.php submit action
        'empty_wardrobe' => 'Ajoute des vêtements à ta garde-robe pour créer des outfits !',
        'btn_new_outfit' => 'Créer un outfit',
        'btn_change_params' => 'Changer les paramètres',

        // wardrobe.php and generateOutfit.php popup: wardrobe heading
        'my_wardrobe' => 'Ma garde-robe',
        'items_ready' => 'pièces prêtes à être portées',

        // wardrobe.php category filter, add-item tile, and addItem.php page heading
        'filter_all' => 'Tout',
        'filter_top' => 'Hauts',
        'filter_bottom' => 'Bas',
        'filter_jacket' => 'Vestes',
        'filter_accessory' => 'Accessoires',
        'filter_shoes' => 'Chaussures',
        'add_item' => 'Ajouter un vêtement',

        // addItem.php photo-upload group and generateOutfit.php seed-item preview
        'add_item_description' => 'Déjà-vu - Ajouter un vêtement',
        'photo' => 'Photo',
        'preview' => 'Aperçu',
        'removing_background' => 'Suppression du fond en cours...',
        'bg_removed' => 'Fond supprimé ✓',

        // addItem.php: category-select form group
        'type' => 'Type',
        'choose' => '-- Choisir --',
        'categories' => [
            'top' => 'Haut',
            'bottom' => 'Bas',
            'jacket' => 'Veste',
            'accessory' => 'Accessoire',
            'shoes' => 'Chaussures',
        ],

        // addItem.php and generateOutfit.php: season-select form groups
        'season' => 'Saison',
        'season_preference' => 'Saison de préférence',
        'season_1' => 'Printemps',
        'season_2' => 'Été',
        'season_3' => 'Automne',
        'season_4' => 'Hiver',

        // addItem.php: color-select and rate-select form groups
        'color' => 'Couleur',
        'rating' => 'Note',
        'rating_tip' => 'Plus la note est haute, plus le vêtement te sera proposé souvent',
        'btn_add' => 'Ajouter',

        // generateOutfit.php: page heading and seed-item form group
        'generate_title' => 'Créer un outfit sur mesure',
        'generate_h1' => 'Créer une tenue',
        'optional' => 'Optionnel',
        'seed_item' => 'Vêtement de départ',
        'select' => 'Sélectionner',
        'change_item' => 'Changer le vêtement',

        // generateOutfit.php: harmony-slider form group
        'harmony' => 'Harmonie',
        'harmony_color' => 'de couleur',
        'harmony_season' => 'de saison',

        // generateOutfit.php: wardrobe-picker popup
        'no_selection' => 'Aucune sélection',

        // Error messages: form heading
        'form_has_errors' => 'Le formulaire contient des erreurs :',

        // Error messages: addItem.php photo upload and background removal
        'remove_background_error' => 'Erreur lors de la suppression du fond',
        'no_image_received' => 'Aucune image reçue ou erreur de téléchargement.',
        'remove_bg_api_error' => 'Échec du détourage par le service externe.',
        'error_image_move' => "Erreur lors du déplacement de l'image vers le dossier final.",
        'err_img_not_found' => "L'image n'a pas été trouvée. Veuillez réessayer.",
        'err_img_format' => 'Format de photo non accepté ou erreur lors du téléchargement.',

        // Error messages: addItem.php category, season, color, and rating
        'err_category' => "La catégorie sélectionnée n'est pas valide.",
        'err_season' => "La saison sélectionnée n'est pas valide.",
        'err_hue' => "La valeur de teinte n'est pas valide.",
        'err_saturation' => "La valeur de saturation n'est pas valide.",
        'err_brightness' => "La valeur de luminosité n'est pas valide.",
        'err_rate' => "La note sélectionnée n'est pas entre 1 et 5.",

        // Error messages: generateOutfit.php validation and generation
        'err_item_not_found' => "Le vêtement n'a pas été trouvé dans votre garde-robe.",
        'err_season_invalid' => "La saison n'est pas valide.",
        'err_color_harmony' => "L'harmonie de couleur n'est pas valide.",
        'err_season_harmony' => "L'harmonie de saison n'est pas valide.",
        'err_missing_pieces_in_outfit' => 'Impossible de générer une tenue : haut, bas et chaussures sont obligatoires.',
    ],
    'en' => [
        // Shared static copy
        'back' => '← Back',
        'cancel' => '← Cancel',
        'site_description' => "Déjà-vu - The right outfit at the right time",
        'footer_project' => 'Project for the Server Programming 2 course at',

        // index.php: header and hero
        'nav_wardrobe' => 'Wardrobe',
        'index_title' => 'What should I wear today?',
        'hello' => 'Hello',
        'index_subtitle' => 'An outfit built from what you already own',
        'days' => ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'],
        'months' => [1 => 'January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'],

        // index.php outfit section and generateOutfit.php submit action
        'empty_wardrobe' => 'Add clothes to your wardrobe to create outfits!',
        'btn_new_outfit' => 'New outfit',
        'btn_change_params' => 'Change settings',

        // wardrobe.php and generateOutfit.php popup: wardrobe heading
        'my_wardrobe' => 'My wardrobe',
        'items_ready' => 'pieces ready to wear',

        // wardrobe.php category filter, add-item tile, and addItem.php page heading
        'filter_all' => 'All',
        'filter_top' => 'Tops',
        'filter_bottom' => 'Bottoms',
        'filter_jacket' => 'Jackets',
        'filter_accessory' => 'Accessories',
        'filter_shoes' => 'Shoes',
        'add_item' => 'Add an item',

        // addItem.php photo-upload group and generateOutfit.php seed-item preview
        'add_item_description' => 'Déjà-vu - Add an item',
        'photo' => 'Photo',
        'preview' => 'Preview',

        // addItem.php: category-select form group
        'type' => 'Type',
        'choose' => '-- Choose --',
        'categories' => [
            'top' => 'Top',
            'bottom' => 'Bottom',
            'jacket' => 'Jacket',
            'accessory' => 'Accessory',
            'shoes' => 'Shoes',
        ],

        // addItem.php and generateOutfit.php: season-select form groups
        'season' => 'Season',
        'season_preference' => 'Preferred season',
        'season_1' => 'Spring',
        'season_2' => 'Summer',
        'season_3' => 'Autumn',
        'season_4' => 'Winter',

        // addItem.php: color-select and rate-select form groups
        'color' => 'Color',
        'rating' => 'Rating',
        'rating_tip' => 'The higher the rating, the more often this item will be suggested',
        'btn_add' => 'Add',

        // generateOutfit.php: page heading and seed-item form group
        'generate_title' => 'Create a custom outfit',
        'generate_h1' => 'Create an outfit',
        'optional' => 'Optional',
        'seed_item' => 'Starting item',
        'select' => 'Select',
        'change_item' => 'Change item',

        // generateOutfit.php: harmony-slider form group
        'harmony' => 'Harmony',
        'harmony_color' => 'color',
        'harmony_season' => 'season',

        // generateOutfit.php: wardrobe-picker popup
        'no_selection' => 'No selection',

        // Error messages: form heading
        'form_has_errors' => 'The form contains errors:',

        // Error messages: addItem.php photo upload and background removal
        'remove_background_error' => 'Error while removing the background',
        'no_image_received' => 'No image received or upload error.',
        'remove_bg_api_error' => 'Failed to remove background via external service.',
        'error_image_move' => 'Error while moving the image to its final folder.',
        'err_img_not_found' => 'The image was not found. Please try again.',
        'err_img_format' => 'Photo format not accepted or upload error.',

        // Error messages: addItem.php category, season, color, and rating
        'err_category' => 'The selected category is not valid.',
        'err_season' => 'The selected season is not valid.',
        'err_hue' => 'The hue value is not valid.',
        'err_saturation' => 'The saturation value is not valid.',
        'err_brightness' => 'The brightness value is not valid.',
        'err_rate' => 'The selected rating is not between 1 and 5.',

        // Error messages: generateOutfit.php validation and generation
        'err_item_not_found' => 'This item was not found in your wardrobe.',
        'err_season_invalid' => 'The season is not valid.',
        'err_color_harmony' => 'The color harmony is not valid.',
        'err_season_harmony' => 'The season harmony is not valid.',
        'err_missing_pieces_in_outfit' => 'Unable to create an outfit: a top, a bottom and shoes are required.',
    ],
    'de' => [
        // Shared static copy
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
    ],
];
