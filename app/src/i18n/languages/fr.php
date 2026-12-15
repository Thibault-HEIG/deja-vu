<?php
return [
    // Shared static copy
    'lang' => 'fr',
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

    // Error messages: index.php reroll
    'err_no_params_defined' => "Aucun paramètre n'est défini pour créer une tenue.",
    
    // register.php
    'register_title' => 'Créer un compte',
    'name' => 'Nom',
    'email' => 'E-mail',
    'password_hint' => 'Mot de passe (min. 8 caractères)',
    'confirm_password' => 'Confirmer le mot de passe',
    'btn_register' => 'Créer mon compte',
    'already_account' => 'Vous avez déjà un compte ?',
    'login_link' => 'Se connecter',
    'err_register_empty' => 'Tous les champs sont obligatoires.',
    'err_email_invalid' => "L'adresse e-mail n'est pas valide.",
    'err_password_match' => 'Les mots de passe ne correspondent pas.',
    'err_password_length' => 'Le mot de passe doit contenir au moins 8 caractères.',
    'err_email_taken' => 'Cette adresse e-mail est déjà utilisée.',
    'register_success' => 'Compte créé avec succès !',
    'register_success_link' => 'Vous pouvez maintenant vous connecter.',
    'register_email_subject' => 'Bienvenue sur Déjà-vu, %s !',
    'register_email_greeting' => 'Coucou %s !',
    'register_email_body' => 'Bienvenue sur Déjà-vu.',

    // login.php
    'login_title' => 'Se connecter',
    'password' => 'Mot de passe',
    'btn_login' => 'Se connecter',
    'err_login_empty' => 'Tous les champs sont obligatoires.',
    'err_login_invalid' => 'E-mail ou mot de passe incorrect.',
    'no_account' => 'Pas encore de compte ?',
    'register_link' => 'Créer un compte',

    // logout.php
    'logout_title' => 'Déconnexion réussie',
    'logout_message' => 'Vous avez été déconnecté·e avec succès.',
    'back_home' => "Retour à l'accueil",
    'login_again' => 'Se connecter à nouveau',
    'logout' => 'Se déconnecter',

    // account.php
    'account_title' => 'Mon compte',
    'account_profile' => 'Profil',
    'account_security' => 'Sécurité',
    'account_current_password' => 'Mot de passe actuel',
    'account_new_password' => 'Nouveau mot de passe',
    'account_password_placeholder' => 'Votre mot de passe',
    'account_show' => 'Afficher',
    'account_hide' => 'Masquer',
    'account_save' => 'Enregistrer',
    'account_change_password' => 'Modifier le mot de passe',
    'account_language' => 'Langue',
    'account_french' => 'Français',
    'account_english' => 'English',
    'account_german' => 'Deutsch',
    'account_items_added' => 'Pièces ajoutées',
    'account_outfits_created' => 'Tenues composées',
    'account_view_wardrobe' => 'Voir ma garde-robe',
    'account_stats' => 'Statistiques du compte',
    'account_name_required' => 'Le nom ne peut pas être vide.',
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

    // editItem.php
    'edit_item' => 'Modifier le vêtement',
    'edit_item_description' => 'Déjà-vu - Modifier un vêtement',
    'btn_save' => 'Enregistrer',
    'err_item_update' => "Erreur lors de l'enregistrement du vêtement.",
    'err_item_forbidden' => "Vous n'avez pas le droit de modifier ce vêtement.",
    'edit' => 'Modifier',
    'btn_delete' => 'Supprimer',
    'err_item_delete' => "Erreur lors de la suppression du vêtement.",
    ];
