<?php
return [
    // Shared static copy
    'lang' => 'en',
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
    'removing_background' => 'Removing background...',
    'bg_removed' => 'Background removed ✓',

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

    // Error messages: index.php reroll
    'err_no_params_defined' => 'No settings are defined to create an outfit.',
    
    // register.php
    'register_title' => 'Create an account',
    'name' => 'Name',
    'email' => 'Email',
    'password_hint' => 'Password (min. 8 characters)',
    'confirm_password' => 'Confirm password',
    'btn_register' => 'Create my account',
    'already_account' => 'Already have an account?',
    'login_link' => 'Log in',
    'err_register_empty' => 'All fields are required.',
    'err_email_invalid' => 'The email address is not valid.',
    'err_password_match' => 'The passwords do not match.',
    'err_password_length' => 'The password must be at least 8 characters long.',
    'err_email_taken' => 'This email address is already in use.',
    'register_success' => 'Account created successfully!',
    'register_success_link' => 'You can now log in.',
    'register_email_subject' => 'Welcome to Déjà-vu, %s!',
    'register_email_greeting' => 'Hi %s!',
    'register_email_body' => 'Welcome to Déjà-vu.',

    // login.php
    'login_title' => 'Log in',
    'password' => 'Password',
    'btn_login' => 'Log in',
    'err_login_empty' => 'All fields are required.',
    'err_login_invalid' => 'Incorrect email or password.',
    'no_account' => "Don't have an account yet?",
    'register_link' => 'Create an account',

    // logout.php
    'logout_title' => 'Logged out',
    'logout_message' => 'You have been logged out successfully.',
    'back_home' => 'Back to home',
    'login_again' => 'Log in again',
    'logout' => 'Log out',

    // account.php
    'account_title' => 'My account',
    'account_profile' => 'Profile',
    'account_security' => 'Security',
    'account_current_password' => 'Current password',
    'account_new_password' => 'New password',
    'account_password_placeholder' => 'Your password',
    'account_show' => 'Show',
    'account_hide' => 'Hide',
    'account_save' => 'Save',
    'account_change_password' => 'Change password',
    'account_language' => 'Language',
    'account_french' => 'Français',
    'account_english' => 'English',
    'account_german' => 'Deutsch',
    'account_items_added' => 'Items added',
    'account_outfits_created' => 'Outfits created',
    'account_view_wardrobe' => 'View my wardrobe',
    'account_stats' => 'Account statistics',
    'account_name_required' => 'Name cannot be empty.',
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

    // editItem.php
    'edit_item' => 'Edit item',
    'edit_item_description' => 'Déjà-vu - Edit an item',
    'btn_save' => 'Save',
    'err_item_update' => 'Error while saving the item.',
    'err_item_forbidden' => 'You are not allowed to edit this item.',
    'edit' => 'Edit',
    'btn_delete' => 'Delete',
    'err_item_delete' => 'Error while deleting the item.',
    ];
