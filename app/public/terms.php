<?php
/**
 * terms.php — "Conditions d’utilisation (Figma 110:3840)".
 * Public page (no login needed): linked from the consent checkbox of register.php.
 * The text lives in the translations ($t['terms_sections']).
 */
require_once __DIR__ . '/../src/renderer.php';
require_once __DIR__ . '/../src/utilsFunctions.php';
require_once __DIR__ . '/../src/i18n/translationsLoader.php';

session_start();

$t = setAndGetTranslations();

// "Retour": sign-up page for visitors (it links here), account page once logged in.
$backHref = isset($_SESSION['user_id']) ? 'account.php' : 'register.php';
?>

<!DOCTYPE html>
<html lang="<?= htmlspecialchars($t['lang']) ?>">

<?php render('head', ['title' => $t['terms_title'], 'description' => $t['site_description']]); ?>

<body>
    <?php render('top-menu', ['backHref' => $backHref, 'logoHref' => 'welcome.php']); ?>

    <main class="dv-container">
        <?php render('long-text', [
            'title' => $t['terms_title'],
            'intro' => $t['terms_intro'],
            'sections' => $t['terms_sections'],
        ]); ?>
    </main>

    <?php render('footer'); ?>
</body>

</html>
