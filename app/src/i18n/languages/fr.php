<?php
return [
    // Shared static copy
    'lang' => 'fr',
    'back' => '← Retour',
    'cancel' => '← Annuler',
    'site_description' => "Déjà-vu - La bonne tenue au bon moment",
    'footer_project' => 'Un projet réalisé à la',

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
    'hint_open' => "Aide\u{00A0}: %s",
    'hint_close' => 'Compris',

    // Shared components: season-select, wardrobe filters, photo upload, empty wardrobe, category select, color picker
    'filter_categories' => 'Catégories',
    'photo_title' => 'Photo du vêtement',
    'photo_dropzone' => 'Appareil photo ou galerie',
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
    'hint_rating' => 'Les pièces bien notées reviennent plus souvent dans les tenues que tu composes.',
    'rating_option' => '%d sur 5',
    'outfit_preview_label' => 'Ta tenue',
    'outfit_preview_empty' => 'Ta tenue apparaîtra ici.',
    'weather_label' => 'Météo',
    'weather_today' => 'Aujourd’hui',
    'weather_sunny' => 'Ensoleillé',
    'weather_cloudy' => 'Nuageux',
    'weather_rainy' => 'Pluvieux',
    'weather_snowy' => 'Neige',

    // index.php: page heading (with an outfit) and greeting (without an outfit); all_seasons is used by season-select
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
    'first_outfit_title' => 'Aucune tenue pour l’instant',
    'first_outfit_text' => 'Compose ta première tenue avec tes vêtements.',
    'first_outfit_button' => 'Composer une tenue',

    // wardrobe.php: wardrobe heading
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

    // addItem.php and editItem.php: photo-upload group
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
    'season_adapted' => 'Saison adaptée',
    'hint_season_preference' => 'La tenue privilégiera les vêtements les plus adaptés à cette saison.',
    'hint_season_adapted' => 'Choisis la température idéale pour porter ce vêtement.',
    'season_1' => 'Hiver',
    'season_2' => 'Printemps',
    'season_3' => 'Été',
    'season_4' => 'Automne',

    // addItem.php: color-picker, item-rating and submit action
    'color' => 'Couleur principale',
    'hint_color' => "Si le vêtement a plusieurs couleurs, choisis celle qui domine. Notre algorithme s’en sert pour trouver les pièces qui vont bien avec.",
    'btn_add' => 'Ajouter la pièce',

    // generateOutfit.php: page heading and starting-piece button
    'generate_title' => 'Composer une tenue',
    'optional' => 'Optionnel',
    'seed_item' => 'Pièce de départ',
    'select' => 'Choisir',
    'none' => 'Aucun',
    'change_item' => 'Changer',

    // generateOutfit.php: harmony-range form group and submit action
    'harmony' => 'Harmonie',
    'hint_harmony' => "Tu peux choisir si tu veux privilégier un accordage de couleur, ou une uniformité de saison. Sélectionne le centre pour un accordage équilibré. A noter que les algorithmes d'accordage sont développés par nos soins avec peu de moyens, il peut arriver que les propositions ne soient pas adaptées.",
    'harmony_color' => 'Couleur',
    'harmony_season' => 'Saison',
    'btn_compose_outfit' => 'Composer ma tenue',

    // generateOutfit.php: starting-piece picker (dialog)
    'seed_picker_title' => 'Choisir une pièce de départ',
    'seed_picker_close' => 'Fermer',
    'seed_picker_empty' => 'Ta garde-robe est encore vide.',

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
    'login_sending' => 'Connexion…',
    'register_link' => 'Créer un compte',

    // register.php: create-account box
    'register_title' => 'Créer un compte',
    'name' => 'Prénom',
    'name_placeholder' => 'Ton prénom',
    'confirm_password' => 'Confirmer le mot de passe',
    'register_consent' => 'J’accepte les %1$s et la %2$s.',
    'terms_link' => 'conditions d’utilisation',
    'privacy_link' => 'politique de confidentialité',
    'btn_register' => 'Créer mon compte',
    'login_link' => 'J’ai déjà un compte',

    // 403.php: access denied message
    'forbidden_page_title' => 'Accès refusé',
    'forbidden_eyebrow' => '403 · Accès refusé',
    'forbidden_title' => 'Cette armoire est interdite.',
    'forbidden_text' => 'Ce compte n’a pas accès à cette page. Essaie avec un autre compte.',

    // 403.php, 404.php and 500.php: error page actions
    'error_back_home' => 'Retour à l’accueil',
    'forbidden_switch_account' => 'Changer de compte',

    // 404.php: page not found message
    'not_found_page_title' => 'Page introuvable',
    'not_found_eyebrow' => '404 · Page introuvable',
    'not_found_title' => 'Il n’y a rien ici…',
    'not_found_text' => 'Cette page est introuvable. Elle a peut-être été déplacée ou supprimée.',

    // 500.php: technical failure message
    'server_error_page_title' => 'Erreur technique',
    'server_error_eyebrow' => '500 · Erreur technique',
    'server_error_title' => 'Un fil s’est défait…',
    'server_error_text' => 'Le problème vient de chez nous. Réessaie dans quelques minutes.',

    // Logout (the logout button is on account.php)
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
    'account_profile_updated' => 'Profil mis à jour.',
    'account_password_updated' => 'Mot de passe modifié.',

    // admin.php
    'admin_dashboard' => 'Vue d’ensemble',
    'admin_statistics' => 'Statistiques globales',
    'admin_registered_users' => 'Utilisateurs inscrits',
    'admin_generated_outfits' => 'Tenues composées',
    'admin_added_items' => 'Pièces ajoutées',
    'admin_items_per_account' => 'Pièces par compte',
    'admin_category_distribution' => 'Répartition des pièces',
    'admin_share' => "%d\u{202F}%%",
    'admin_thousands_separator' => "\u{202F}",

    // editItem.php
    'edit_item' => 'Modifier le vêtement',
    'edit_item_description' => 'Déjà-vu - Modifier un vêtement',
    'btn_save' => 'Enregistrer',
    'btn_delete' => 'Supprimer',

    // Confirmation dialogs (account.php, editItem.php)
    'logout_dialog_title' => "Se déconnecter\u{00A0}?",
    'logout_dialog_text' => 'Tu pourras te reconnecter à tout moment.',
    'delete_account_title' => "Supprimer ton compte\u{00A0}?",
    'delete_account_text' => 'Tes vêtements et tes tenues seront supprimés définitivement.',
    'delete_item_title' => "Supprimer ce vêtement\u{00A0}?",
    'delete_item_text' => 'Cette action est définitive.',

    // addItem.php / editItem.php: colour picker
    'color_change' => 'Changer la couleur',

    // Demo account: banner
    'demo_banner' => '%s : ces vêtements sont des exemples. Crée ton compte pour avoir tes propres habits.',
    'demo_banner_label' => 'Mode démo',
    'demo_try' => 'Tester',

    // forgotPassword.php and resetPassword.php
    'back_to_login' => 'Retour à la connexion',
    'forgot_title' => 'Mot de passe oublié',
    'forgot_intro' => 'Saisis l’adresse e-mail de ton compte pour recevoir un lien de réinitialisation.',
    'forgot_submit' => 'Envoyer le lien',
    'forgot_sent_title' => 'Consulte tes e-mails',
    'forgot_sent_status' => 'Demande envoyée',
    'forgot_sent_text' => 'Si un compte correspond à cette adresse, tu recevras un lien de réinitialisation. Pense à vérifier tes indésirables.',
    'reset_title' => 'Nouveau mot de passe',
    'reset_intro' => 'Choisis un nouveau mot de passe pour ton compte Déjà-vu.',
    'reset_expired_status' => 'Lien expiré',
    'reset_expired_text' => 'Ce lien n’est plus valide. Demande un nouveau lien pour réinitialiser ton mot de passe.',
    'reset_request_new' => 'Demander un nouveau lien',

    // Emails: shared header and footer (app/src/emails/templates/partials)
    'email_logo_alt' => 'Déjà-vu',
    'email_footer_tagline' => 'La bonne tenue au bon moment.',
    'email_footer_reason' => 'Tu reçois cet e-mail parce qu’un compte Déjà-vu utilise cette adresse.',

    // Emails: welcome (app/src/emails/templates/welcome.php)
    'welcome_email_subject' => 'Bienvenue sur Déjà-vu, %s',
    'welcome_email_preheader' => 'Ton dressing est prêt. Trois étapes pour composer ta première tenue.',
    'welcome_email_title' => 'Bienvenue, %s',
    'welcome_email_intro' => 'Ton dressing Déjà-vu est prêt. Fini les matins devant une armoire pleine sans savoir quoi mettre : voici comment commencer.',
    'welcome_email_steps' => [
        ['title' => 'Photographie tes vêtements', 'text' => 'Prends chaque pièce en photo. L’arrière-plan est retiré automatiquement pour qu’elle ressorte bien.'],
        ['title' => 'Décris chaque pièce', 'text' => 'Choisis sa catégorie, les saisons où tu la portes et ses couleurs principales.'],
        ['title' => 'Compose ton outfit', 'text' => 'Choisis une pièce de départ si tu veux : Déjà-vu l’associe aux vêtements dont les couleurs et les saisons s’accordent le mieux.'],
    ],
    'welcome_email_button' => 'Ajouter ma première pièce',
    'welcome_email_signoff' => 'À très vite dans ton dressing,',
    'welcome_email_signature' => 'L’équipe Déjà-vu',

    // Emails: password reset (app/src/emails/templates/resetPassword.php)
    'reset_email_subject' => 'Réinitialise ton mot de passe',
    'reset_email_preheader' => 'Utilise ce lien dans l’heure pour choisir un nouveau mot de passe.',
    'reset_email_greeting' => 'Bonjour %s,',
    'reset_email_intro' => 'Nous avons reçu une demande de réinitialisation du mot de passe de ton compte Déjà-vu. Clique sur le bouton ci-dessous pour en choisir un nouveau.',
    'reset_email_button' => 'Choisir un nouveau mot de passe',
    'reset_email_expiry' => 'Pour ta sécurité, ce lien expire dans 1 heure et ne fonctionne qu’une seule fois.',
    'reset_email_fallback' => 'Le bouton ne fonctionne pas ? Copie ce lien dans ton navigateur :',
    'reset_email_ignore' => 'Tu n’as rien demandé ? Tu peux ignorer cet e-mail : ton mot de passe reste inchangé.',

    // terms.php and privacy.php (Figma long-text)
    'terms_title' => 'Conditions d’utilisation',
    'terms_intro' => 'Déjà-vu est un projet scolaire réalisé à la HEIG-VD. L’application te permet d’organiser tes vêtements et de composer des tenues.',
    'terms_sections' => [
        ['title' => 'Ton compte', 'text' => 'Utilise ton compte pour gérer ta garde-robe. Choisis un mot de passe que tu ne partages pas.'],
        ['title' => 'Les photos que tu ajoutes', 'text' => 'N’ajoute que des photos que tu as le droit d’utiliser. Le service externe ClearBackdrop reçoit les photos uniquement pour retirer leur arrière-plan.'],
        ['title' => 'Respect de tes données', 'text' => 'Nous conservons tes informations de compte, tes photos de vêtements et tes tenues. À part le détourage des photos, nous ne partageons aucune donnée et nous n’en vendons pas.'],
    ],
    'privacy_title' => 'Confidentialité',
    'privacy_intro' => 'Déjà-vu est un projet scolaire de la HEIG-VD. Voici quelles données sont utilisées pour faire fonctionner ton compte et ta garde-robe.',
    'privacy_sections' => [
        ['title' => 'Données conservées', 'text' => 'Nous conservons tes informations de compte, tes photos de vêtements et les tenues que tu composes.'],
        ['title' => 'Traitement des photos', 'text' => 'Seules les photos envoyées pour retirer leur arrière-plan sont transmises au service externe ClearBackdrop, qui les reçoit uniquement à cette fin.'],
        ['title' => 'Partage des données', 'text' => 'En dehors de ce traitement des photos, nous ne partageons pas tes données avec des tiers. Nous ne vendons aucune donnée.'],
    ],

    // Error messages: every page (title of the error box, unexpected failure)
    'form_has_errors' => 'Vérifie tes informations',
    'err_unknown' => 'Une erreur est survenue. Réessaie plus tard.',

    // Error messages: addItem.php and editItem.php photo
    'err_remove_background' => 'Erreur lors de la suppression du fond',
    'err_no_image_received' => 'Aucune image reçue ou erreur de téléchargement.',
    'err_remove_bg_api' => 'Échec du détourage par le service externe.',
    'err_img_format' => 'Format de photo non accepté ou erreur lors du téléchargement.',
    'err_img_too_large' => 'Cette photo est trop lourde. Choisis-en une plus légère.',
    'err_item_no_photo' => 'Ton vêtement est enregistré, mais sans photo. Ajoute-la à nouveau.',

    // Error messages: addItem.php and editItem.php category, season, color, and rating
    'err_category' => "La catégorie sélectionnée n'est pas valide.",
    'err_season' => "La saison sélectionnée n'est pas valide.",
    'err_hue' => "La valeur de teinte n'est pas valide.",
    'err_saturation' => "La valeur de saturation n'est pas valide.",
    'err_brightness' => "La valeur de luminosité n'est pas valide.",
    'err_rate' => "La note sélectionnée n'est pas entre 1 et 5.",

    // Error messages: addItem.php and editItem.php save and delete
    'err_item_save' => "Erreur lors de l'enregistrement du vêtement.",
    'err_item_forbidden' => "Tu n'as pas le droit de modifier ce vêtement.",
    'err_item_delete' => "Erreur lors de la suppression du vêtement.",

    // Error messages: generateOutfit.php and index.php reroll
    'err_item_not_found' => "Cette pièce n'a pas été trouvée dans ta garde-robe.",
    'err_season_invalid' => "La saison n'est pas valide.",
    'err_color_harmony' => "L'harmonie de couleur n'est pas valide.",
    'err_season_harmony' => "L'harmonie de saison n'est pas valide.",
    'err_missing_pieces_in_outfit' => 'Impossible de composer une tenue : il faut au moins un haut, un bas et des chaussures.',
    'err_no_params_defined' => "Aucun paramètre n'est défini pour composer une tenue.",

    // Error messages: login.php
    'err_login_empty' => 'Tous les champs sont obligatoires.',
    'err_login_invalid' => 'E-mail ou mot de passe incorrect.',

    // Error messages: register.php, forgotPassword.php and resetPassword.php
    'err_register_empty' => 'Tous les champs sont obligatoires.',
    'err_email_invalid' => "L'adresse e-mail n'est pas valide.",
    'err_email_check' => 'Vérifie ton adresse e-mail.',
    'err_password_match' => 'Les mots de passe ne correspondent pas.',
    'err_password_length' => 'Le mot de passe doit contenir au moins 8 caractères.',
    'err_email_taken' => 'Cette adresse e-mail est déjà utilisée.',
    'err_input_too_long' => 'Le nom (100 caractères max) ou l\'e-mail (255 max) est trop long.',


    // Error messages: account.php
    'err_name_required' => 'Le prénom ne peut pas être vide.',
    'err_password_current' => 'Le mot de passe actuel est incorrect.',
    'err_password_wrong' => 'Mot de passe incorrect.',
    'err_account_delete' => 'Ton compte n’a pas pu être supprimé. Réessaie plus tard.',
];
