<?php
return [
    // Shared static copy
    'lang' => 'fr',
    'back' => '← Retour',
    'cancel' => '← Annuler',
    'site_description' => "Déjà-vu - La bonne tenue au bon moment",
    'footer_project' => 'Projet pour le cours de Programmation Serveur 2 à la',

    // Shared components: top-menu, bottom-navigation, password toggle, status messages
    'top_menu_home' => "Déjà-vu, retour à l'accueil",
    'nav_back' => 'Retour',
    'nav_cancel' => 'Annuler',
    'nav_my_account' => 'Mon compte',
    'nav_main' => 'Navigation principale',
    'nav_outfits' => 'Tenues',
    'nav_account' => 'Compte',
    'password_show' => 'Afficher',
    'password_hide' => 'Masquer',
    'status_error' => 'Erreur',
    'status_success' => "C'est fait",
    'status_warning' => 'Attention',
    'status_information' => 'Information',

    // Shared components: season-select, wardrobe filters, photo upload, empty wardrobe, category select, color picker
    'filter_categories' => 'Catégories',
    'photo_title' => 'Photo du vêtement',
    'photo_dropzone' => 'Appareil photo ou galerie',
    'photo_choose' => 'Choisir une photo',
    'photo_change' => 'Changer la photo',
    'photo_hint' => 'Choisis une photo nette, sur fond uni.',
    'wardrobe_empty_title' => 'Ajoute ta première pièce.',
    'wardrobe_empty_text' => 'Pour composer tes premières tenues.',
    'category_select_label' => 'Type de vêtement',
    'category_select_placeholder' => 'Choisir une catégorie',
    'color_hue' => 'Teinte',
    'color_confirm' => 'Choisir cette couleur',

    // Shared components: garment tiles, rating, outfit preview, weather
    'garment_tile_alt' => 'Vêtement',
    'rating_value' => 'Note : %d sur 5',
    'rating_unrated' => 'Pas encore noté',
    'rating_legend' => 'Préférence',
    'rating_option' => '%d sur 5',
    'outfit_preview_label' => 'Ta tenue',
    'outfit_preview_empty' => 'Ta tenue apparaîtra ici.',
    'weather_label' => 'Météo',
    'weather_today' => 'Aujourd’hui',
    'weather_sunny' => 'Ensoleillé',
    'weather_cloudy' => 'Nuageux',
    'weather_rainy' => 'Pluvieux',
    'weather_snowy' => 'Neige',

    // index.php: page heading (with an outfit) and greeting (without an outfit); all_seasons also on generateOutfit.php
    'nav_wardrobe' => 'Garde-robe',
    'index_title' => 'Ta tenue',
    'hello' => 'Bonjour',
    'all_seasons' => 'Toutes saisons',
    'harmony_label_color' => 'Harmonie des couleurs',
    'harmony_label_balanced' => 'Harmonie équilibrée',
    'harmony_label_season' => 'Harmonie des saisons',

    // index.php: page actions and first-outfit card (wardrobe has items, no outfit yet)
    'btn_new_outfit' => 'Une autre tenue',
    'btn_change_params' => 'Changer les paramètres',
    'first_outfit_title' => 'Compose ta première tenue.',
    'first_outfit_text' => 'Ta garde-robe est prête : choisis une saison et une harmonie.',
    'first_outfit_button' => 'Composer une tenue',

    // wardrobe.php and generateOutfit.php popup: wardrobe heading
    'my_wardrobe' => 'Ma garde-robe',
    'wardrobe_count_one' => '%d pièce',
    'wardrobe_count_many' => '%d pièces',

    // wardrobe.php category filter, add-item tile, and addItem.php page heading
    'filter_all' => 'Tous',
    'filter_top' => 'Hauts',
    'filter_bottom' => 'Bas',
    'filter_jacket' => 'Vestes',
    'filter_accessory' => 'Accessoires',
    'filter_shoes' => 'Chaussures',
    'add_item' => 'Ajouter un vêtement',

    // addItem.php photo-upload group and generateOutfit.php seed-item preview
    'add_item_description' => 'Déjà-vu - Ajouter un vêtement',
    'preview' => 'Aperçu',
    'removing_background' => 'Suppression du fond en cours...',
    'bg_removed' => 'Fond supprimé ✓',

    // addItem.php: category-select form group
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

    // addItem.php: color-picker, item-rating and submit action
    'color' => 'Couleur',
    'btn_add' => 'Ajouter la pièce',

    // generateOutfit.php: page heading and starting-piece button
    'generate_title' => 'Composer une tenue',
    'optional' => 'Optionnel',
    'seed_item' => 'Pièce de départ',
    'select' => 'Choisir',
    'change_item' => 'Changer',

    // generateOutfit.php: harmony-range form group and submit action
    'harmony' => 'Harmonie',
    'harmony_color' => 'Couleur',
    'harmony_season' => 'Saison',
    'btn_compose_outfit' => 'Composer ma tenue',

    // generateOutfit.php: starting-piece picker (bottom sheet)
    'seed_picker_title' => 'Choisis ta pièce de départ',
    'seed_picker_close' => 'Fermer',
    'seed_picker_empty' => 'Ta garde-robe est encore vide.',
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
    'err_item_not_found' => "Cette pièce n'a pas été trouvée dans ta garde-robe.",
    'err_season_invalid' => "La saison n'est pas valide.",
    'err_color_harmony' => "L'harmonie de couleur n'est pas valide.",
    'err_season_harmony' => "L'harmonie de saison n'est pas valide.",
    'err_missing_pieces_in_outfit' => 'Impossible de composer une tenue : il faut au moins un haut, un bas et des chaussures.',

    // Error messages: index.php reroll
    'err_no_params_defined' => "Aucun paramètre n'est défini pour composer une tenue.",
    
    // welcome.php: page introduction, example wardrobe and actions
    'welcome_page_title' => 'Bienvenue sur Déjà-vu',
    'welcome_title_line_1' => 'Moins d’hésitation.',
    'welcome_title_line_2' => 'Plus de toi.',
    'welcome_subtitle' => 'Compose avec ce que tu as.',
    'welcome_try_demo' => 'Essayer la garde-robe démo',
    'welcome_register' => 'Créer un compte',
    'welcome_login' => 'Se connecter',

    // login.php: login box introduction
    'login_title' => 'Se connecter',

    // login.php and register.php: e-mail and password fields
    'email' => 'Adresse e-mail',
    'email_placeholder' => 'toi@exemple.ch',
    'password' => 'Mot de passe',
    'password_placeholder' => 'Ton mot de passe',

    // login.php: forgotten password and actions
    'login_forgot_password' => 'Mot de passe oublié ?',
    'btn_login' => 'Se connecter',
    'register_link' => 'Créer un compte',

    // register.php: create-account box
    'register_title' => 'Créer un compte',
    'name' => 'Prénom',
    'name_placeholder' => 'Ton prénom',
    'confirm_password' => 'Confirmer le mot de passe',
    'register_consent' => 'J’accepte les conditions d’utilisation et la politique de confidentialité.',
    'btn_register' => 'Créer mon compte',
    'login_link' => 'J’ai déjà un compte',

    // 403.php: access denied message
    'forbidden_page_title' => 'Accès refusé',
    'forbidden_eyebrow' => '403 · Accès refusé',
    'forbidden_title' => 'Cette armoire est interdite.',
    'forbidden_text' => 'Ce compte n’a pas accès à cette page. Essaie avec un autre compte.',

    // 403.php and 404.php: error page actions
    'error_back_home' => 'Retour à l’accueil',
    'forbidden_switch_account' => 'Changer de compte',

    // 404.php: page not found message
    'not_found_page_title' => 'Page introuvable',
    'not_found_eyebrow' => '404 · Page introuvable',
    'not_found_title' => 'Il n’y a rien ici…',
    'not_found_text' => 'Cette page est introuvable. Elle a peut-être été déplacée ou supprimée.',

    // Error messages: login.php
    'err_login_empty' => 'Tous les champs sont obligatoires.',
    'err_login_invalid' => 'E-mail ou mot de passe incorrect.',

    // Error messages: register.php (err_password_length is also used by account.php)
    'err_register_empty' => 'Tous les champs sont obligatoires.',
    'err_email_invalid' => "L'adresse e-mail n'est pas valide.",
    'err_password_match' => 'Les mots de passe ne correspondent pas.',
    'err_password_length' => 'Le mot de passe doit contenir au moins 8 caractères.',
    'err_email_taken' => 'Cette adresse e-mail est déjà utilisée.',

    // logout.php
    'logout_title' => 'Déconnexion réussie',
    'logout_message' => 'Vous avez été déconnecté·e avec succès.',
    'back_home' => "Retour à l'accueil",
    'login_again' => 'Se connecter à nouveau',
    'logout' => 'Se déconnecter',

    // account.php
    'account_title' => 'Mon compte',
    'account_profile' => 'Profil',
    'account_first_name' => 'Prénom',
    'account_save' => 'Enregistrer',
    'account_security' => 'Sécurité',
    'account_current_password' => 'Mot de passe actuel',
    'account_new_password' => 'Nouveau mot de passe',
    'account_password_placeholder' => 'Ton mot de passe',
    'account_change_password' => 'Modifier le mot de passe',
    'account_language' => 'Langue',
    'account_french' => 'Français',
    'account_english' => 'English',
    'account_german' => 'Deutsch',
    'account_stats' => 'Statistiques du compte',
    'account_items_added' => 'Pièces ajoutées',
    'account_outfits_created' => 'Tenues composées',
    'account_view_wardrobe' => 'Voir ma garde-robe',
    'account_delete' => 'Supprimer mon compte',
    'account_admin_link' => 'Administration',
    'account_name_required' => 'Le prénom ne peut pas être vide.',
    'account_password_current' => 'Le mot de passe actuel est incorrect.',
    'account_profile_updated' => 'Profil mis à jour.',
    'account_password_updated' => 'Mot de passe modifié.',

    // admin.php
    'admin_dashboard' => 'Vue d’ensemble',
    'admin_statistics' => 'Statistiques globales',
    'admin_registered_users' => 'Utilisateurs inscrits',
    'admin_generated_outfits' => 'Tenues générées',
    'admin_added_items' => 'Pièces ajoutées',
    'admin_items_per_account' => 'Pièces par compte',
    'admin_category_distribution' => 'Répartition des pièces',
    'admin_share' => "%d\u{202F}%%",
    'admin_thousands_separator' => "\u{202F}",

    // editItem.php
    'edit_item' => 'Modifier le vêtement',
    'edit_item_description' => 'Déjà-vu - Modifier un vêtement',
    'btn_save' => 'Enregistrer',
    'err_item_update' => "Erreur lors de l'enregistrement du vêtement.",
    'err_item_forbidden' => "Tu n'as pas le droit de modifier ce vêtement.",
    'btn_delete' => 'Supprimer la pièce',
    'err_item_delete' => "Erreur lors de la suppression du vêtement.",
    ];
