<?php
require_once __DIR__ . '/../src/renderer.php';
require_once __DIR__ . '/../src/utilsFunctions.php';
require_once __DIR__ . '/../src/i18n/translationsLoader.php';

$t = setAndGetTranslations();

$userId = verifyLogin();

// Refuser l'accès et afficher un message d'erreur avec un code 403 Forbidden
http_response_code(403);
?>

<!DOCTYPE html>
<html lang="<?= htmlspecialchars($t['lang']) ?>">

<?php render('head', ['title' => $t['forbidden_page_title'], 'description' => $t['site_description']]); ?>

<body>
    <?php render('top-menu'); ?>

    <main class="dv-container error-page">
        <div class="error-illustration">
            <img src="img/illustrations/locked-wardrobe.svg" alt="" width="302" height="228">
        </div>

        <div class="dv-page-heading display">
            <p class="eyebrow"><?= htmlspecialchars($t['forbidden_eyebrow']) ?></p>
            <h1><?= htmlspecialchars($t['forbidden_title']) ?></h1>
            <p><?= htmlspecialchars($t['forbidden_text']) ?></p>
        </div>

        <div class="error-actions">
            <a class="dv-button secondary" href="index.php"><?= htmlspecialchars($t['error_back_home']) ?></a>

            <!-- "Changer de compte": logs out with the handler of account.php, which then opens login.php -->
            <form method="post" action="account.php">
                <button class="dv-button tertiary" type="submit" name="logout"><?= htmlspecialchars($t['forbidden_switch_account']) ?></button>
            </form>
        </div>
    </main>

    <?php render('footer'); ?>
</body>

</html>
