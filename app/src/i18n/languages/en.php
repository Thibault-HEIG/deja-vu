<?php
return [
    // Shared static copy
    'lang' => 'en',
    'back' => '← Back',
    'cancel' => '← Cancel',
    'site_description' => "Déjà-vu - The right outfit at the right time",
    'footer_project' => 'A project made at',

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
    'hint_open' => 'Help: %s',
    'hint_close' => 'Got it',

    // Shared components: season-select, wardrobe filters, photo upload, empty wardrobe, category select, color picker
    'filter_categories' => 'Categories',
    'photo_title' => 'Photo of the item',
    'photo_dropzone' => 'Camera or gallery',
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
    'hint_rating' => 'Well-rated pieces show up more often in the outfits you compose.',
    'rating_option' => '%d out of 5',
    'outfit_preview_label' => 'Your outfit',
    'outfit_preview_empty' => 'Your outfit will show up here.',
    'weather_label' => 'Weather',
    'weather_today' => 'Today',
    'weather_sunny' => 'Sunny',
    'weather_cloudy' => 'Cloudy',
    'weather_rainy' => 'Rainy',
    'weather_snowy' => 'Snow',

    // index.php: page heading (with an outfit) and greeting (without an outfit); all_seasons is used by season-select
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
    'first_outfit_title' => 'No outfit yet',
    'first_outfit_text' => 'Compose your first outfit with your clothes.',
    'first_outfit_button' => 'Compose an outfit',

    // wardrobe.php: wardrobe heading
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

    // addItem.php and editItem.php: photo-upload group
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
    'season_adapted' => 'Suitable season',
    'hint_season_preference' => 'The outfit will favor the clothes best suited to this season.',
    'hint_season_adapted' => 'Pick the ideal temperature to wear this piece.',
    'season_1' => 'Winter',
    'season_2' => 'Spring',
    'season_3' => 'Summer',
    'season_4' => 'Autumn',

    // addItem.php: color-picker, item-rating and submit action
    'color' => 'Main color',
    'hint_color' => 'If the piece has several colors, pick the one that stands out most. Our algorithm uses it to find pieces that go well with it.',
    'btn_add' => 'Add the piece',

    // generateOutfit.php: page heading and starting-piece button
    'generate_title' => 'Compose an outfit',
    'optional' => 'Optional',
    'seed_item' => 'Starting piece',
    'select' => 'Choose',
    'none' => 'None',
    'change_item' => 'Change',

    // generateOutfit.php: harmony-range form group and submit action
    'harmony' => 'Harmony',
    'hint_harmony' => 'Favor matching colors or matching seasons. In the middle, both count equally. Our algorithm is homemade, so a suggestion may sometimes be off.',
    'harmony_color' => 'Color',
    'harmony_season' => 'Season',
    'btn_compose_outfit' => 'Compose my outfit',

    // generateOutfit.php: starting-piece picker (dialog)
    'seed_picker_title' => 'Choose a starting piece',
    'seed_picker_close' => 'Close',
    'seed_picker_empty' => 'Your wardrobe is still empty.',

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
    'login_sending' => 'Logging in…',
    'register_link' => 'Create an account',

    // register.php: create-account box
    'register_title' => 'Create an account',
    'name' => 'First name',
    'name_placeholder' => 'Your first name',
    'confirm_password' => 'Confirm password',
    'register_consent' => 'I accept the %1$s and the %2$s.',
    'terms_link' => 'terms of use',
    'privacy_link' => 'privacy policy',
    'btn_register' => 'Create my account',
    'login_link' => 'I already have an account',

    // 403.php: access denied message
    'forbidden_page_title' => 'Access denied',
    'forbidden_eyebrow' => '403 · Access denied',
    'forbidden_title' => 'This wardrobe is locked.',
    'forbidden_text' => 'This account cannot open this page. Try another account.',

    // 403.php, 404.php and 500.php: error page actions
    'error_back_home' => 'Back to home',
    'forbidden_switch_account' => 'Switch account',

    // 404.php: page not found message
    'not_found_page_title' => 'Page not found',
    'not_found_eyebrow' => '404 · Page not found',
    'not_found_title' => 'Nothing to see here…',
    'not_found_text' => 'This page cannot be found. It may have been moved or deleted.',

    // 500.php: technical failure message
    'server_error_page_title' => 'Technical error',
    'server_error_eyebrow' => '500 · Technical error',
    'server_error_title' => 'A thread came loose…',
    'server_error_text' => 'The problem is on our side. Try again in a few minutes.',

    // Logout (the logout button is on account.php)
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
    'account_profile_updated' => 'Profile updated.',
    'account_password_updated' => 'Password changed.',

    // admin.php
    'admin_dashboard' => 'Overview',
    'admin_statistics' => 'Overall statistics',
    'admin_registered_users' => 'Registered users',
    'admin_generated_outfits' => 'Outfits composed',
    'admin_added_items' => 'Items added',
    'admin_items_per_account' => 'Items per account',
    'admin_category_distribution' => 'Item distribution',
    'admin_share' => '%d%%',
    'admin_thousands_separator' => ',',

    // editItem.php
    'edit_item' => 'Edit item',
    'edit_item_description' => 'Déjà-vu - Edit an item',
    'btn_save' => 'Save',
    'btn_delete' => 'Delete',

    // Confirmation dialogs (account.php, editItem.php)
    'logout_dialog_title' => 'Log out?',
    'logout_dialog_text' => 'You can log back in at any time.',
    'delete_account_title' => 'Delete your account?',
    'delete_account_text' => 'Your clothes and outfits will be permanently deleted.',
    'delete_item_title' => 'Delete this item?',
    'delete_item_text' => 'This cannot be undone.',

    // addItem.php / editItem.php: colour picker
    'color_change' => 'Change the colour',

    // Demo account: banner
    'demo_banner' => '%s: these clothes are examples. Create your account to add your own.',
    'demo_banner_label' => 'Demo mode',
    'demo_try' => 'Try it',

    // forgotPassword.php and resetPassword.php
    'back_to_login' => 'Back to log in',
    'forgot_title' => 'Forgot your password',
    'forgot_intro' => 'Enter the email address of your account to receive a reset link.',
    'forgot_submit' => 'Send the link',
    'forgot_sent_title' => 'Check your emails',
    'forgot_sent_status' => 'Request sent',
    'forgot_sent_text' => 'If an account matches this address, you will receive a reset link. Remember to check your spam folder.',
    'reset_title' => 'New password',
    'reset_intro' => 'Choose a new password for your Déjà-vu account.',
    'reset_expired_status' => 'Link expired',
    'reset_expired_text' => 'This link is no longer valid. Request a new link to reset your password.',
    'reset_request_new' => 'Request a new link',

    // Emails: shared header and footer (app/src/emails/templates/partials)
    'email_logo_alt' => 'Déjà-vu',
    'email_footer_tagline' => 'The right outfit at the right time.',
    'email_footer_reason' => 'You are receiving this email because a Déjà-vu account uses this address.',

    // Emails: welcome (app/src/emails/templates/welcome.php)
    'welcome_email_subject' => 'Welcome to Déjà-vu, %s',
    'welcome_email_preheader' => 'Your wardrobe is ready. Three steps to compose your first outfit.',
    'welcome_email_title' => 'Welcome, %s',
    'welcome_email_intro' => 'Your Déjà-vu wardrobe is ready. No more standing in front of a full closet with nothing to wear: here is how to get started.',
    'welcome_email_steps' => [
        ['title' => 'Photograph your clothes', 'text' => 'Take a picture of each piece. The background is removed automatically, so your item stands out.'],
        ['title' => 'Describe each piece', 'text' => 'Choose its category, the seasons you wear it in and its main colors.'],
        ['title' => 'Compose your outfit', 'text' => 'Pick a starting piece if you like: Déjà-vu pairs it with the clothes whose colors and seasons match best.'],
    ],
    'welcome_email_button' => 'Add my first piece',
    'welcome_email_signoff' => 'See you soon in your wardrobe,',
    'welcome_email_signature' => 'The Déjà-vu team',

    // Emails: password reset (app/src/emails/templates/resetPassword.php)
    'reset_email_subject' => 'Reset your password',
    'reset_email_preheader' => 'Use this link within the next hour to choose a new password.',
    'reset_email_greeting' => 'Hi %s,',
    'reset_email_intro' => 'We received a request to reset the password of your Déjà-vu account. Click the button below to choose a new one.',
    'reset_email_button' => 'Choose a new password',
    'reset_email_expiry' => 'For your security, this link expires in 1 hour and works only once.',
    'reset_email_fallback' => 'Button not working? Copy this link into your browser:',
    'reset_email_ignore' => 'Didn’t ask for this? You can ignore this email: your password stays the same.',

    // terms.php and privacy.php (Figma long-text)
    'terms_title' => 'Terms of use',
    'terms_intro' => 'Déjà-vu is a school project made at HEIG-VD. The app lets you organise your clothes and compose outfits.',
    'terms_sections' => [
        ['title' => 'Your account', 'text' => 'Use your account to manage your wardrobe. Choose a password you do not share.'],
        ['title' => 'The photos you add', 'text' => 'Only add photos you have the right to use. The external service ClearBackdrop receives the photos only to remove their background.'],
        ['title' => 'Respecting your data', 'text' => 'We keep your account information, your clothing photos and your outfits. Apart from the photo cut-out, we share no data and we do not sell any.'],
    ],
    'privacy_title' => 'Privacy',
    'privacy_intro' => 'Déjà-vu is a school project at HEIG-VD. Here is which data is used to run your account and your wardrobe.',
    'privacy_sections' => [
        ['title' => 'Data we keep', 'text' => 'We keep your account information, your clothing photos and the outfits you compose.'],
        ['title' => 'Photo processing', 'text' => 'Only the photos sent to remove their background are passed to the external service ClearBackdrop, which receives them for that purpose only.'],
        ['title' => 'Data sharing', 'text' => 'Apart from this photo processing, we do not share your data with third parties. We do not sell any data.'],
    ],

    // Error messages: every page (title of the error box, unexpected failure)
    'form_has_errors' => 'Check your details',
    'err_unknown' => 'Something went wrong. Try again later.',

    // Error messages: addItem.php and editItem.php photo
    'err_remove_background' => 'Error while removing the background',
    'err_no_image_received' => 'No image received or upload error.',
    'err_remove_bg_api' => 'Failed to remove background via external service.',
    'err_img_format' => 'Photo format not accepted or upload error.',
    'err_img_too_large' => 'This photo is too large. Choose a smaller one.',
    'err_item_no_photo' => 'Your item is saved, but without its photo. Add it again.',

    // Error messages: addItem.php and editItem.php category, season, color, and rating
    'err_category' => 'The selected category is not valid.',
    'err_season' => 'The selected season is not valid.',
    'err_hue' => 'The hue value is not valid.',
    'err_saturation' => 'The saturation value is not valid.',
    'err_brightness' => 'The brightness value is not valid.',
    'err_rate' => 'The selected rating is not between 1 and 5.',

    // Error messages: addItem.php and editItem.php save and delete
    'err_item_save' => 'Error while saving the item.',
    'err_item_forbidden' => 'You are not allowed to edit this item.',
    'err_item_delete' => 'Error while deleting the item.',

    // Error messages: generateOutfit.php and index.php reroll
    'err_item_not_found' => 'This item was not found in your wardrobe.',
    'err_season_invalid' => 'The season is not valid.',
    'err_color_harmony' => 'The color harmony is not valid.',
    'err_season_harmony' => 'The season harmony is not valid.',
    'err_missing_pieces_in_outfit' => 'Unable to compose an outfit: you need at least a top, a bottom and shoes.',
    'err_no_params_defined' => 'No settings are defined to compose an outfit.',

    // Error messages: login.php
    'err_login_empty' => 'All fields are required.',
    'err_login_invalid' => 'Incorrect email or password.',

    // Error messages: register.php, forgotPassword.php and resetPassword.php
    'err_register_empty' => 'All fields are required.',
    'err_email_invalid' => 'The email address is not valid.',
    'err_email_check' => 'Check your email address.',
    'err_password_match' => 'The passwords do not match.',
    'err_password_length' => 'The password must be at least 8 characters long.',
    'err_email_taken' => 'This email address is already in use.',
    'err_input_too_long' => 'The name (max 100 characters) or e-mail (max 255) is too long.',

    // Error messages: account.php
    'err_name_required' => 'First name cannot be empty.',
    'err_password_current' => 'The current password is incorrect.',
    'err_password_wrong' => 'Incorrect password.',
    'err_account_delete' => 'Your account could not be deleted. Try again later.',
];
