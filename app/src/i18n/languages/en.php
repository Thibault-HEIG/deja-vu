<?php
return [
    // Shared static copy
    'lang' => 'en',
    'back' => '← Back',
    'cancel' => '← Cancel',
    'site_description' => "Déjà-vu - The right outfit at the right time",
    'footer_project' => 'Project for the Server Programming 2 course at',

    // Shared components: top-menu, bottom-navigation, password toggle, status messages
    'top_menu_home' => 'Déjà-vu, back to home',
    'nav_back' => 'Back',
    'nav_cancel' => 'Cancel',
    'nav_my_account' => 'My account',
    'nav_main' => 'Main navigation',
    'nav_outfits' => 'Outfits',
    'nav_account' => 'Account',
    'password_show' => 'Show',
    'password_hide' => 'Hide',
    'status_error' => 'Error',
    'status_success' => 'Done',
    'status_warning' => 'Heads up',
    'status_information' => 'Good to know',

    // Shared components: season-select, wardrobe filters, photo upload, empty wardrobe, category select, color picker
    'filter_categories' => 'Categories',
    'photo_title' => 'Photo of the item',
    'photo_dropzone' => 'Camera or gallery',
    'photo_choose' => 'Choose a photo',
    'photo_change' => 'Change the photo',
    'photo_hint' => 'Pick a sharp photo on a plain background.',
    'wardrobe_empty_title' => 'Add your first piece.',
    'wardrobe_empty_text' => 'To compose your first outfits.',
    'category_select_label' => 'Type of item',
    'category_select_placeholder' => 'Choose a category',
    'color_hue' => 'Hue',
    'color_confirm' => 'Choose this color',

    // Shared components: garment tiles, rating, outfit preview, weather
    'garment_tile_alt' => 'Clothing item',
    'rating_value' => 'Rating: %d out of 5',
    'rating_unrated' => 'Not rated yet',
    'rating_legend' => 'Preference',
    'rating_option' => '%d out of 5',
    'outfit_preview_label' => 'Your outfit',
    'outfit_preview_empty' => 'Your outfit will show up here.',
    'weather_label' => 'Weather',
    'weather_today' => 'Today',
    'weather_sunny' => 'Sunny',
    'weather_cloudy' => 'Cloudy',
    'weather_rainy' => 'Rainy',
    'weather_snowy' => 'Snow',

    // index.php: page heading (with an outfit) and greeting (without an outfit); all_seasons also on generateOutfit.php
    'nav_wardrobe' => 'Wardrobe',
    'index_title' => 'Your outfit',
    'hello' => 'Hello',
    'all_seasons' => 'All seasons',
    'harmony_label_color' => 'Color harmony',
    'harmony_label_balanced' => 'Balanced harmony',
    'harmony_label_season' => 'Season harmony',

    // index.php: page actions and first-outfit card (wardrobe has items, no outfit yet)
    'btn_new_outfit' => 'Another outfit',
    'btn_change_params' => 'Change settings',
    'first_outfit_title' => 'Compose your first outfit.',
    'first_outfit_text' => 'Your wardrobe is ready: pick a season and a harmony.',
    'first_outfit_button' => 'Compose an outfit',

    // wardrobe.php and generateOutfit.php popup: wardrobe heading
    'my_wardrobe' => 'My wardrobe',
    'wardrobe_count_one' => '%d piece',
    'wardrobe_count_many' => '%d pieces',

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
    'preview' => 'Preview',
    'removing_background' => 'Removing background...',
    'bg_removed' => 'Background removed ✓',

    // addItem.php: category-select form group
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

    // addItem.php: color-picker, item-rating and submit action
    'color' => 'Color',
    'btn_add' => 'Add the piece',

    // generateOutfit.php: page heading and starting-piece button
    'generate_title' => 'Compose an outfit',
    'optional' => 'Optional',
    'seed_item' => 'Starting piece',
    'select' => 'Choose',
    'change_item' => 'Change',

    // generateOutfit.php: harmony-range form group and submit action
    'harmony' => 'Harmony',
    'harmony_color' => 'Color',
    'harmony_season' => 'Season',
    'btn_compose_outfit' => 'Compose my outfit',

    // generateOutfit.php: starting-piece picker (bottom sheet)
    'seed_picker_title' => 'Choose your starting piece',
    'seed_picker_close' => 'Close',
    'seed_picker_empty' => 'Your wardrobe is still empty.',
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
    'err_missing_pieces_in_outfit' => 'Unable to compose an outfit: you need at least a top, a bottom and shoes.',

    // Error messages: index.php reroll
    'err_no_params_defined' => 'No settings are defined to compose an outfit.',
    
    // welcome.php: page introduction, example wardrobe and actions
    'welcome_page_title' => 'Welcome to Déjà-vu',
    'welcome_title_line_1' => 'Less hesitation.',
    'welcome_title_line_2' => 'More you.',
    'welcome_subtitle' => 'Compose with what you already have.',
    'welcome_try_demo' => 'Try the demo wardrobe',
    'welcome_register' => 'Create an account',
    'welcome_login' => 'Log in',

    // login.php: login box introduction
    'login_title' => 'Log in',

    // login.php and register.php: e-mail and password fields
    'email' => 'Email address',
    'email_placeholder' => 'you@example.com',
    'password' => 'Password',
    'password_placeholder' => 'Your password',

    // login.php: forgotten password and actions
    'login_forgot_password' => 'Forgot your password?',
    'btn_login' => 'Log in',
    'register_link' => 'Create an account',

    // register.php: create-account box
    'register_title' => 'Create an account',
    'name' => 'First name',
    'name_placeholder' => 'Your first name',
    'confirm_password' => 'Confirm password',
    'register_consent' => 'I accept the terms of use and the privacy policy.',
    'btn_register' => 'Create my account',
    'login_link' => 'I already have an account',

    // 403.php: access denied message
    'forbidden_page_title' => 'Access denied',
    'forbidden_eyebrow' => '403 · Access denied',
    'forbidden_title' => 'This wardrobe is locked.',
    'forbidden_text' => 'This account cannot open this page. Try another account.',

    // 403.php and 404.php: error page actions
    'error_back_home' => 'Back to home',
    'forbidden_switch_account' => 'Switch account',

    // 404.php: page not found message
    'not_found_page_title' => 'Page not found',
    'not_found_eyebrow' => '404 · Page not found',
    'not_found_title' => 'Nothing to see here…',
    'not_found_text' => 'This page cannot be found. It may have been moved or deleted.',

    // Error messages: login.php
    'err_login_empty' => 'All fields are required.',
    'err_login_invalid' => 'Incorrect email or password.',

    // Error messages: register.php (err_password_length is also used by account.php)
    'err_register_empty' => 'All fields are required.',
    'err_email_invalid' => 'The email address is not valid.',
    'err_password_match' => 'The passwords do not match.',
    'err_password_length' => 'The password must be at least 8 characters long.',
    'err_email_taken' => 'This email address is already in use.',

    // logout.php
    'logout_title' => 'Logged out',
    'logout_message' => 'You have been logged out successfully.',
    'back_home' => 'Back to home',
    'login_again' => 'Log in again',
    'logout' => 'Log out',

    // account.php
    'account_title' => 'My account',
    'account_profile' => 'Profile',
    'account_first_name' => 'First name',
    'account_save' => 'Save',
    'account_security' => 'Security',
    'account_current_password' => 'Current password',
    'account_new_password' => 'New password',
    'account_password_placeholder' => 'Your password',
    'account_change_password' => 'Change password',
    'account_language' => 'Language',
    'account_french' => 'Français',
    'account_english' => 'English',
    'account_german' => 'Deutsch',
    'account_stats' => 'Account statistics',
    'account_items_added' => 'Items added',
    'account_outfits_created' => 'Outfits created',
    'account_view_wardrobe' => 'View my wardrobe',
    'account_delete' => 'Delete my account',
    'account_admin_link' => 'Administration',
    'account_name_required' => 'First name cannot be empty.',
    'account_password_current' => 'The current password is incorrect.',
    'account_profile_updated' => 'Profile updated.',
    'account_password_updated' => 'Password changed.',

    // admin.php
    'admin_dashboard' => 'Overview',
    'admin_statistics' => 'Overall statistics',
    'admin_registered_users' => 'Registered users',
    'admin_generated_outfits' => 'Outfits generated',
    'admin_added_items' => 'Items added',
    'admin_items_per_account' => 'Items per account',
    'admin_category_distribution' => 'Item distribution',
    'admin_share' => '%d%%',
    'admin_thousands_separator' => ',',

    // editItem.php
    'edit_item' => 'Edit item',
    'edit_item_description' => 'Déjà-vu - Edit an item',
    'btn_save' => 'Save',
    'err_item_update' => 'Error while saving the item.',
    'err_item_forbidden' => 'You are not allowed to edit this item.',
    'btn_delete' => 'Delete the piece',
    'err_item_delete' => 'Error while deleting the item.',
    ];
